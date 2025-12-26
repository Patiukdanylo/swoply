<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class ListingsIndex extends Component
{
    public function render()
    {
        $listings = Product::with(['user', 'category'])->latest()->get();
        $layout = Auth::check() ? 'components.layouts.app' : 'components.layouts.marketplace';

        return view('livewire.listings-index', [
            'listings' => $listings,
        ])->layout($layout, ['title' => 'Listings']);
    }
}
