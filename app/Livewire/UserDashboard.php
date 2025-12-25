<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Product;

class UserDashboard extends Component
{
    public int $listingsCount = 0;
    public int $favouritesCount = 0;
    public string $activeTab = 'listings';

    public function mount(): void
    {
        $user = Auth::user();
        $this->listingsCount = $user->listings()->count();
        $this->favouritesCount = $user->favourites()->count();
    }

    public function setTab(string $tab): void
    {
        $this->activeTab = $tab;
    }

    public function removeFavourite(int $productId): void
    {
        Auth::user()->favourites()->detach($productId);
        $this->favouritesCount--;
        session()->flash('success', 'Removed from favourites.');
    }

    public function deleteListing(int $listingId): void
    {
        $listing = Product::where('id', $listingId)
            ->where('user_id', Auth::id())
            ->first();

        if ($listing) {
            foreach ($listing->images as $image) {
                Storage::disk('public')->delete($image->image_path);
                $image->delete();
            }
            $listing->delete();
            $this->listingsCount--;
            session()->flash('success', 'Listing deleted successfully.');
        }
    }

    public function render()
    {
        $user = Auth::user();
        $listings = $user->listings()->with(['category', 'images'])->latest()->get();
        $favourites = $user->favourites()->with(['category', 'images', 'user'])->get();

        return view('livewire.user-dashboard', [
            'listings' => $listings,
            'favourites' => $favourites,
        ])->layout('components.layouts.app', ['title' => 'Dashboard']);
    }
}
