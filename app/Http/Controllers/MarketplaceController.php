<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;

class MarketplaceController extends Controller
{
    public function index()
    {
        // later this will fetch products from DB
        $items = [
            ['title' => 'Used iPhone 12', 'price' => 450, 'description' => 'Good condition, 128GB.'],
            ['title' => 'Mountain Bike', 'price' => 300, 'description' => 'Almost new, rarely used.'],
        ];

        return view('marketplace.index', compact('items'));
    }

    public function create()
    {
        return view('marketplace.create');
    }
}
