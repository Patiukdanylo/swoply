<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Product;
use App\Models\Category;
use App\Models\ProductImage;
use Illuminate\Support\Facades\Auth;

class CreateListing extends Component
{
    use WithFileUploads;

    public string $title = '';
    public string $description = '';
    public string $price = '';
    public string $category_id = '';
    public string $condition = 'used';
    public string $location = '';
    public array $photos = [];
    public $newPhotos = [];

    protected function rules(): array
    {
        return [
            'title' => 'required|string|min:3|max:255',
            'description' => 'required|string|min:10|max:5000',
            'price' => 'required|numeric|min:0|max:999999.99',
            'category_id' => 'required|exists:categories,id',
            'condition' => 'required|in:new,used,refurbished',
            'location' => 'nullable|string|max:255',
            'photos' => 'nullable|array|max:5',
            'photos.*' => 'image|max:2048',
        ];
    }

    protected $messages = [
        'title.required' => 'Please enter a title for your listing.',
        'title.min' => 'Title must be at least 3 characters.',
        'description.required' => 'Please provide a description.',
        'description.min' => 'Description must be at least 10 characters.',
        'price.required' => 'Please enter a price.',
        'price.numeric' => 'Price must be a number.',
        'category_id.required' => 'Please select a category.',
        'category_id.exists' => 'Selected category is invalid.',
        'photos.max' => 'You can upload a maximum of 5 photos.',
        'photos.*.image' => 'Each file must be an image.',
        'photos.*.max' => 'Each image must be less than 2MB.',
    ];

    public function updatedNewPhotos()
    {
        $this->validate([
            'newPhotos.*' => 'image|max:2048',
        ]);

        // Append new photos to existing ones (max 5 total)
        foreach ($this->newPhotos as $photo) {
            if (count($this->photos) < 5) {
                $this->photos[] = $photo;
            }
        }
        
        $this->newPhotos = [];
    }

    public function removePhoto(int $index): void
    {
        unset($this->photos[$index]);
        $this->photos = array_values($this->photos);
    }

    public function save()
    {
        $this->validate();

        $product = Product::create([
            'user_id' => Auth::id(),
            'category_id' => $this->category_id,
            'title' => $this->title,
            'description' => $this->description,
            'price' => $this->price,
            'condition' => $this->condition,
            'location' => $this->location ?: null,
            'status' => 'active',
            'stock' => 1,
        ]);

        foreach ($this->photos as $photo) {
            $path = $photo->store('listings', 'public');
            ProductImage::create([
                'product_id' => $product->id,
                'image_path' => $path,
            ]);
        }

        session()->flash('success', 'Listing created successfully!');

        return redirect()->route('listing.show', $product->id);
    }

    public function render()
    {
        return view('livewire.create-listing', [
            'categories' => Category::orderBy('name')->get(),
        ])->layout('components.layouts.app', ['title' => 'Create Listing']);
    }
}
