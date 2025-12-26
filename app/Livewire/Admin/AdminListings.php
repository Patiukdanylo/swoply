<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;

class AdminListings extends Component
{
    use WithPagination;

    public string $search = '';
    public string $status = '';
    public string $sortField = 'created_at';
    public string $sortDirection = 'desc';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingStatus(): void
    {
        $this->resetPage();
    }

    public function sortBy(string $field): void
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
    }

    public function toggleStatus(int $listingId): void
    {
        $listing = Product::findOrFail($listingId);
        $listing->status = $listing->status === 'active' ? 'inactive' : 'active';
        $listing->save();
        session()->flash('success', 'Listing status updated.');
    }

    public function deleteListing(int $listingId): void
    {
        $listing = Product::findOrFail($listingId);
        
        foreach ($listing->images as $image) {
            Storage::disk('public')->delete($image->image_path);
            $image->delete();
        }
        
        $listing->delete();
        session()->flash('success', 'Listing deleted successfully.');
    }

    public function render()
    {
        $listings = Product::query()
            ->with(['user', 'category', 'images'])
            ->when($this->search !== '', function ($query) {
                $query->where(function ($q) {
                    $q->where('title', 'like', "%{$this->search}%")
                        ->orWhere('description', 'like', "%{$this->search}%")
                        ->orWhereHas('user', function ($q) {
                            $q->where('name', 'like', "%{$this->search}%");
                        });
                });
            })
            ->when($this->status !== '', function ($query) {
                $query->where('status', $this->status);
            })
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate(15);

        return view('livewire.admin.admin-listings', [
            'listings' => $listings,
        ])->layout('components.layouts.app', ['title' => 'Manage Listings']);
    }
}
