<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Product;
use App\Models\Category;
use App\Models\ProductImage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class EditListing extends Component
{
    use WithFileUploads;

    public Product $listing;
    
    public string $title = '';
    public string $description = '';
    public string $price = '';
    public string $category_id = '';
    public string $condition = 'used';
    public string $location = '';
    public array $newPhotos = [];
    public array $existingImages = [];

    protected function rules(): array
    {
        return [
            'title' => 'required|string|min:3|max:255',
            'description' => 'required|string|min:10|max:5000',
            'price' => 'required|numeric|min:0|max:999999.99',
            'category_id' => 'required|exists:categories,id',
            'condition' => 'required|in:new,used,refurbished',
            'location' => 'nullable|string|max:255',
            'newPhotos' => 'nullable|array|max:5',
            'newPhotos.*' => 'image|max:2048',
        ];
    }

    public function mount(Product $listing): void
    {
        if (Auth::id() !== $listing->user_id) {
            abort(403, 'You are not authorized to edit this listing.');
        }

        $this->listing = $listing;
        $this->title = $listing->title;
        $this->description = $listing->description ?? '';
        $this->price = (string) $listing->price;
        $this->category_id = (string) $listing->category_id;
        $this->condition = $listing->condition ?? 'used';
        $this->location = $listing->location ?? '';
        $this->existingImages = $listing->images->toArray();
    }

    public function updatedNewPhotos()
    {
        $this->validateOnly('newPhotos');
        $this->validateOnly('newPhotos.*');
    }

    public function removeNewPhoto(int $index): void
    {
        unset($this->newPhotos[$index]);
        $this->newPhotos = array_values($this->newPhotos);
    }

    public function removeExistingImage(int $imageId): void
    {
        $image = ProductImage::find($imageId);
        if ($image && $image->product_id === $this->listing->id) {
            Storage::disk('public')->delete($image->image_path);
            $image->delete();
            $this->existingImages = array_filter($this->existingImages, fn($img) => $img['id'] !== $imageId);
            $this->existingImages = array_values($this->existingImages);
        }
    }

    public function save()
    {
        $this->validate();

        $this->listing->update([
            'title' => $this->title,
            'description' => $this->description,
            'price' => $this->price,
            'category_id' => $this->category_id,
            'condition' => $this->condition,
            'location' => $this->location ?: null,
        ]);

        foreach ($this->newPhotos as $photo) {
            $path = $photo->store('listings', 'public');
            ProductImage::create([
                'product_id' => $this->listing->id,
                'image_path' => $path,
            ]);
        }

        session()->flash('success', 'Listing updated successfully!');

        return redirect()->route('listing.show', $this->listing->id);
    }

    public function delete()
    {
        foreach ($this->listing->images as $image) {
            Storage::disk('public')->delete($image->image_path);
            $image->delete();
        }

        $this->listing->delete();

        session()->flash('success', 'Listing deleted successfully.');

        return redirect()->route('home');
    }

    public function render()
    {
        return view('livewire.edit-listing', [
            'categories' => Category::orderBy('name')->get(),
        ])->layout('components.layouts.app', ['title' => 'Edit Listing']);
    }
}
