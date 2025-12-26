<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Order;

class MarketplaceController extends Controller
{
    public function index()
    {
        $search = request()->string('q')->toString();
        $categorySlug = request()->string('category')->toString();
        $minPrice = request()->input('min_price');
        $maxPrice = request()->input('max_price');
        $condition = request()->string('condition')->toString();
        $location = request()->string('location')->toString();

        // Get IDs of products with active orders (pending, approved, shipped)
        $reservedProductIds = Order::whereIn('status', ['pending', 'approved', 'shipped'])
            ->pluck('product_id')
            ->toArray();

        $categories = Category::query()
            ->withCount(['products' => function($query) use ($reservedProductIds) {
                $query->where('status', 'active')
                      ->whereNotIn('id', $reservedProductIds);
            }])
            ->orderBy('name')
            ->get(['id', 'name', 'slug']);

        $productsQuery = Product::query()
            ->with(['user', 'category', 'images'])
            ->where('status', 'active')
            ->whereNotIn('id', $reservedProductIds)
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when($categorySlug !== '', function ($query) use ($categorySlug) {
                $query->whereHas('category', function ($q) use ($categorySlug) {
                    $q->where('slug', $categorySlug);
                });
            })
            ->when($minPrice !== null && $minPrice !== '', function ($query) use ($minPrice) {
                $query->where('price', '>=', (float) $minPrice);
            })
            ->when($maxPrice !== null && $maxPrice !== '', function ($query) use ($maxPrice) {
                $query->where('price', '<=', (float) $maxPrice);
            })
            ->when($condition !== '', function ($query) use ($condition) {
                $query->where('condition', $condition);
            })
            ->when($location !== '', function ($query) use ($location) {
                $query->where('location', 'like', "%{$location}%");
            })
            ->latest();

        $products = $productsQuery->paginate(12)->withQueryString();

        return view('marketplace.index', [
            'categories' => $categories,
            'products' => $products,
            'search' => $search,
            'categorySlug' => $categorySlug,
            'minPrice' => $minPrice,
            'maxPrice' => $maxPrice,
            'condition' => $condition,
            'location' => $location,
        ]);
    }

    public function create()
    {
        return view('marketplace.create');
    }
}
