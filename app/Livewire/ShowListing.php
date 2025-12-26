<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Support\Facades\Auth;

class ShowListing extends Component
{
    public Product $listing;
    public bool $isFavourited = false;
    public int $reviewRating = 5;
    public string $reviewComment = '';
    public bool $showReviewForm = false;
    public bool $hasReviewed = false;

    public function mount(Product $listing): void
    {
        $this->listing = $listing->load(['user', 'category', 'images', 'reviews.user']);
        
        if (Auth::check()) {
            $this->isFavourited = Auth::user()->favourites()->where('product_id', $listing->id)->exists();
            $this->hasReviewed = $listing->reviews()->where('user_id', Auth::id())->exists();
        }
    }

    public function toggleFavourite()
    {
        if (!Auth::check()) {
            return $this->redirect(route('login'), navigate: true);
        }

        $user = Auth::user();
        
        if ($this->isFavourited) {
            $user->favourites()->detach($this->listing->id);
            $this->isFavourited = false;
        } else {
            $user->favourites()->attach($this->listing->id);
            $this->isFavourited = true;
        }
    }

    public function submitReview(): void
    {
        if (!Auth::check()) {
            $this->redirect(route('login'), navigate: true);
            return;
        }

        if ($this->hasReviewed) {
            session()->flash('error', 'You have already reviewed this listing.');
            return;
        }

        if (Auth::id() === $this->listing->user_id) {
            session()->flash('error', 'You cannot review your own listing.');
            return;
        }

        $this->validate([
            'reviewRating' => 'required|integer|min:1|max:5',
            'reviewComment' => 'nullable|string|max:1000',
        ]);

        Review::create([
            'user_id' => Auth::id(),
            'product_id' => $this->listing->id,
            'rating' => $this->reviewRating,
            'comment' => $this->reviewComment,
        ]);

        $this->hasReviewed = true;
        $this->showReviewForm = false;
        $this->reviewRating = 5;
        $this->reviewComment = '';
        $this->listing->load('reviews.user');

        session()->flash('success', 'Review submitted successfully!');
    }

    public function render()
    {
        $layout = Auth::check() ? 'components.layouts.app' : 'components.layouts.marketplace';
        
        return view('livewire.show-listing')
            ->layout($layout, ['title' => $this->listing->title]);
    }
}
