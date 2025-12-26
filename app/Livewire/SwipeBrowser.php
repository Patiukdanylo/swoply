<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Product;
use App\Models\Swipe;
use Illuminate\Support\Facades\Auth;

class SwipeBrowser extends Component
{
    public ?Product $currentListing = null;
    public bool $noMoreItems = false;

    public function mount(): void
    {
        $this->loadNextListing();
    }

    public function loadNextListing(): void
    {
        $user = Auth::user();

        $query = Product::query()
            ->with(['user', 'category', 'images'])
            ->where('status', 'active');

        if ($user) {
            // For logged-in users, exclude their own listings and already swiped
            $swipedIds = Swipe::where('user_id', $user->id)->pluck('product_id');
            $query->where('user_id', '!=', $user->id)
                  ->whereNotIn('id', $swipedIds);
        }

        $this->currentListing = $query->inRandomOrder()->first();
        $this->noMoreItems = is_null($this->currentListing);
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
        }

        $this->dispatch('swiped', direction: $direction);

        $this->loadNextListing();
    }

    public function swipeLeft(): void
    {
        $this->swipe('left');
    }

    public function swipeRight(): void
    {
        $this->swipe('right');
    }

    public function render()
    {
        $layout = Auth::check() ? 'components.layouts.app' : 'components.layouts.marketplace';
        
        return view('livewire.swipe-browser')
            ->layout($layout, ['title' => 'Swipe Mode']);
    }
}
