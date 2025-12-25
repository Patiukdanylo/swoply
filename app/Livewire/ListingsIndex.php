<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Product;

class ListingsIndex extends Component
{
    public function render()
    {
        $listings = Product::with(['user', 'category'])->latest()->get();

        return view('livewire.listings-index', [
            'listings' => $listings,
        ])->layout('components.layouts.app', ['title' => 'Listings']);
    }
}
