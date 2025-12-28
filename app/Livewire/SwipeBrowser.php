<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Product;
use App\Models\Category;
use App\Models\Swipe;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class SwipeBrowser extends Component
{
    public ?Product $currentListing = null;
    public bool $noMoreItems = false;
    public bool $showFilters = false;
    public bool $showMessageModal = false;
    public ?Product $likedProduct = null;
    
    // Filters
    public string $selectedCategory = '';
    public string $minPrice = '';
    public string $maxPrice = '';
    public string $selectedCondition = '';
    public string $location = '';
    public string $locationRange = ''; // any, nearby, city, region
    
    // Stats
    public int $viewedCount = 0;
    public int $savedCount = 0;

    public function mount(): void
    {
        // Check if resuming from a specific listing (coming back from details view)
        $resumeId = request()->query('resume');
        
        if ($resumeId) {
            $this->loadSpecificListing((int) $resumeId);
        } else {
            $this->loadNextListing();
        }
        
        $this->loadStats();
    }
    
    public function loadSpecificListing(int $productId): void
    {
        $user = Auth::user();
        
        // Load the specific product
        $product = Product::with(['user', 'category', 'images'])
            ->where('id', $productId)
            ->where('status', 'active')
            ->first();
        
        // Verify the product exists and user can view it (not their own listing)
        if ($product && (!$user || $product->user_id !== $user->id)) {
            $this->currentListing = $product;
            $this->noMoreItems = false;
        } else {
            // Fall back to loading next listing if product not found or invalid
            $this->loadNextListing();
        }
    }

    public function loadStats(): void
    {
        if (Auth::check()) {
            $user = Auth::user();
            $this->viewedCount = Swipe::where('user_id', $user->id)->count();
            $this->savedCount = Swipe::where('user_id', $user->id)->where('direction', 'right')->count();
        }
    }

    public function loadNextListing(): void
    {
        $user = Auth::user();

        // Get IDs of products with active orders (pending, approved, shipped)
        $reservedProductIds = Order::whereIn('status', ['pending', 'approved', 'shipped'])
            ->pluck('product_id')
            ->toArray();

        $query = Product::query()
            ->with(['user', 'category', 'images'])
            ->where('status', 'active')
            ->whereNotIn('id', $reservedProductIds);

        // Apply filters
        if ($this->selectedCategory !== '') {
            $query->whereHas('category', fn($q) => $q->where('slug', $this->selectedCategory));
        }
        if ($this->minPrice !== '') {
            $query->where('price', '>=', (float) $this->minPrice);
        }
        if ($this->maxPrice !== '') {
            $query->where('price', '<=', (float) $this->maxPrice);
        }
        if ($this->selectedCondition !== '') {
            $query->where('condition', $this->selectedCondition);
        }
        if ($this->location !== '') {
            // Apply location range logic
            if ($this->locationRange === 'exact') {
                // Exact match
                $query->where('location', $this->location);
            } elseif ($this->locationRange === 'nearby' || $this->locationRange === '') {
                // Fuzzy search for nearby/default
                $query->where('location', 'like', '%' . $this->location . '%');
            } elseif ($this->locationRange === 'city') {
                // Match city name (first part before comma typically)
                $locationParts = explode(',', $this->location);
                $city = trim($locationParts[0]);
                $query->where('location', 'like', '%' . $city . '%');
            } elseif ($this->locationRange === 'region') {
                // Broader match - just needs to contain any word from location
                $words = preg_split('/[\s,]+/', $this->location);
                $query->where(function($q) use ($words) {
                    foreach ($words as $word) {
                        if (strlen($word) > 2) {
                            $q->orWhere('location', 'like', '%' . $word . '%');
                        }
                    }
                });
            }
        } elseif ($this->locationRange !== '' && $this->locationRange !== 'exact') {
            // If only range selected without location text, we can't filter by distance
            // This would require geolocation - for now just show all
        }

        if ($user) {
            // Exclude own listings
            $query->where('user_id', '!=', $user->id);
            
            // Get swiped IDs
            $swipedIds = Swipe::where('user_id', $user->id)->pluck('product_id');
            
            // Try to find unswiped items first
            $unswipedQuery = clone $query;
            $unswipedQuery->whereNotIn('id', $swipedIds);
            $this->currentListing = $unswipedQuery->inRandomOrder()->first();
            
            // If no unswiped items, reset "left" swipes and try again (loop feature)
            if (is_null($this->currentListing)) {
                $leftSwipedIds = Swipe::where('user_id', $user->id)
                    ->where('direction', 'left')
                    ->pluck('product_id');
                
                if ($leftSwipedIds->isNotEmpty()) {
                    // Delete left swipes to allow re-showing
                    Swipe::where('user_id', $user->id)
                        ->where('direction', 'left')
                        ->delete();
                    
                    // Reload excluding only right-swiped (saved) items
                    $rightSwipedIds = Swipe::where('user_id', $user->id)
                        ->where('direction', 'right')
                        ->pluck('product_id');
                    
                    $query->whereNotIn('id', $rightSwipedIds);
                    $this->currentListing = $query->inRandomOrder()->first();
                }
            }
        } else {
            $this->currentListing = $query->inRandomOrder()->first();
        }

        $this->noMoreItems = is_null($this->currentListing);
    }

    public function applyFilters(): void
    {
        $this->showFilters = false;
        $this->loadNextListing();
    }

    public function clearFilters(): void
    {
        $this->selectedCategory = '';
        $this->minPrice = '';
        $this->maxPrice = '';
        $this->selectedCondition = '';
        $this->location = '';
        $this->locationRange = '';
        $this->showFilters = false;
        $this->loadNextListing();
    }

    public function toggleFilters(): void
    {
        $this->showFilters = !$this->showFilters;
    }

    public function swipe(string $direction): void
    {
        if (!$this->currentListing) {
            return;
        }

        // Redirect guests to login
        if (!Auth::check()) {
            $this->redirect(route('login'), navigate: true);
            return;
        }

        $user = Auth::user();

        Swipe::create([
            'user_id' => $user->id,
            'product_id' => $this->currentListing->id,
            'direction' => $direction,
        ]);

        if ($direction === 'right') {
            if (!$user->favourites()->where('product_id', $this->currentListing->id)->exists()) {
                $user->favourites()->attach($this->currentListing->id);
            }
            // Show message modal option
            $this->likedProduct = $this->currentListing;
            $this->showMessageModal = true;
        }

        $this->dispatch('swiped', direction: $direction);
        $this->loadStats();
        
        if ($direction === 'left') {
            $this->loadNextListing();
        }
    }

    public function closeMessageModal(): void
    {
        $this->showMessageModal = false;
        $this->likedProduct = null;
        $this->loadNextListing();
    }

    public function continueWithoutMessage(): void
    {
        $this->closeMessageModal();
    }

    public function swipeLeft(): void
    {
        $this->swipe('left');
    }

    public function swipeRight(): void
    {
        $this->swipe('right');
    }

    public function getCategories()
    {
        return Category::orderBy('name')->get();
    }

    public function render()
    {
        $layout = Auth::check() ? 'components.layouts.app' : 'components.layouts.marketplace';
        
        return view('livewire.swipe-browser', [
            'categories' => $this->getCategories(),
        ])->layout($layout, ['title' => 'Discover']);
    }
}
