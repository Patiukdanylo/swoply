<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use App\Models\Favourite;
use App\Models\Swipe;

class AdminDashboard extends Component
{
    public int $totalUsers = 0;
    public int $totalListings = 0;
    public int $activeListings = 0;
    public int $totalCategories = 0;
    public int $totalFavourites = 0;
    public int $totalSwipes = 0;
    public int $newUsersToday = 0;
    public int $newListingsToday = 0;
    public int $bannedUsers = 0;

    public function mount(): void
    {
        $this->totalUsers = User::count();
        $this->totalListings = Product::count();
        $this->activeListings = Product::where('status', 'active')->count();
        $this->totalCategories = Category::count();
        $this->totalFavourites = Favourite::count();
        $this->totalSwipes = Swipe::count();
        $this->newUsersToday = User::whereDate('created_at', today())->count();
        $this->newListingsToday = Product::whereDate('created_at', today())->count();
        $this->bannedUsers = User::whereNotNull('banned_at')->count();
    }

    public function render()
    {
        $recentListings = Product::with(['user', 'category'])
            ->latest()
            ->take(5)
            ->get();

        $recentUsers = User::withCount('listings')
            ->latest()
            ->take(5)
            ->get();

        return view('livewire.admin-dashboard', [
            'recentListings' => $recentListings,
            'recentUsers' => $recentUsers,
        ])->layout('components.layouts.app', ['title' => 'Admin Dashboard']);
    }
}
