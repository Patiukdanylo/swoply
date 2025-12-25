<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class MarketplaceController extends Controller
{
    public function index()
    {
        // later this will fetch products from DB
        $search = request()->string('q')->toString();
        $categorySlug = request()->string('category')->toString();

        $categories = Category::query()
            ->orderBy('name')
            ->get(['id', 'name', 'slug']);

        $productsQuery = Product::query()
            ->with(['user', 'category', 'images'])
            ->where('status', 'active')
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
            ->latest();

        $products = $productsQuery->paginate(12)->withQueryString();

        return view('marketplace.index', [
            'categories' => $categories,
            'products' => $products,
            'search' => $search,
            'categorySlug' => $categorySlug,
        ]);
    }

    public function create()
    {
        return view('marketplace.create');
    }
}
