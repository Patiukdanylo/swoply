<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class ShowListing extends Component
{
    public Product $listing;
    public bool $isFavourited = false;

    public function mount(Product $listing): void
    {
        $this->listing = $listing->load(['user', 'category', 'images']);
        
        if (Auth::check()) {
            $this->isFavourited = Auth::user()->favourites()->where('product_id', $listing->id)->exists();
        }
    }

    public function toggleFavourite()
    {
        if (!Auth::check()) {
            return $this->redirect(route('login'), navigate: true);
        }

        $user = Auth::user();
        
        if ($this->isFavourited) {
            $user->favourites()->detach($this->listing->id);
            $this->isFavourited = false;
        } else {
            $user->favourites()->attach($this->listing->id);
            $this->isFavourited = true;
        }
    }

    public function render()
    {
        return view('livewire.show-listing')
            ->layout('components.layouts.marketplace', ['title' => $this->listing->title]);
    }
}
