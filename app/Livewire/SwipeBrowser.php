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

        $swipedIds = Swipe::where('user_id', $user->id)->pluck('product_id');

        $this->currentListing = Product::query()
            ->with(['user', 'category', 'images'])
            ->where('status', 'active')
            ->where('user_id', '!=', $user->id)
            ->whereNotIn('id', $swipedIds)
            ->inRandomOrder()
            ->first();

        $this->noMoreItems = is_null($this->currentListing);
    }

    public function swipe(string $direction): void
    {
        if (!$this->currentListing) {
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
        return view('livewire.swipe-browser')
            ->layout('components.layouts.marketplace', ['title' => 'Swipe Mode']);
    }
}
