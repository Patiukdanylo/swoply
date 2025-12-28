<div class="mx-auto max-w-4xl px-4 py-6 sm:py-8" x-data="{ fromSwiply: new URLSearchParams(window.location.search).get('from') === 'swiply' }">
    <!-- Back Button -->
    <div class="mb-6 flex items-center justify-between">
        <a :href="fromSwiply ? '{{ route('swipe') }}?resume={{ $listing->id }}' : '{{ route('home') }}'" class="inline-flex items-center gap-1 text-sm text-gray-600 hover:text-gray-900">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
            <span x-text="fromSwiply ? 'Back to Swiply' : 'Back to listings'"></span>
        </a>
        
        <!-- Back to Swiply Button (only show when came from Swiply) -->
        <a 
            x-show="fromSwiply"
            x-cloak
            href="{{ route('swipe') }}?resume={{ $listing->id }}" 
            class="inline-flex items-center gap-2 rounded-full bg-gradient-to-r from-[#D16666] to-rose-400 px-4 py-2 text-sm font-semibold text-white shadow-lg shadow-[#D16666]/30 transition-all hover:scale-105 hover:shadow-xl"
        >
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
            </svg>
            Continue Swiping
        </a>
    </div>

    @if (session('success'))
        <div class="mb-4 rounded-lg bg-green-100 p-4 text-green-700">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 gap-8 lg:grid-cols-2">
        <!-- Images Section with Alpine.js Lightbox -->
        <div x-data="{ 
            lightboxOpen: false, 
            currentImage: 0,
            images: {{ $listing->images->pluck('image_path')->map(fn($p) => asset('storage/' . $p))->toJson() }},
            openLightbox(index) { this.currentImage = index; this.lightboxOpen = true; },
            next() { this.currentImage = (this.currentImage + 1) % this.images.length; },
            prev() { this.currentImage = (this.currentImage - 1 + this.images.length) % this.images.length; }
        }" @keydown.escape.window="lightboxOpen = false" @keydown.arrow-right.window="if(lightboxOpen) next()" @keydown.arrow-left.window="if(lightboxOpen) prev()">
            @if($listing->images->count() > 0)
                <div class="space-y-4">
                    <div class="aspect-square cursor-zoom-in overflow-hidden rounded-xl bg-gray-100" @click="openLightbox(0)">
                        <img 
                            src="{{ asset('storage/' . $listing->images->first()->image_path) }}" 
                            alt="{{ $listing->title }}"
                            class="h-full w-full object-cover transition duration-300 hover:scale-105"
                        >
                    </div>
                    @if($listing->images->count() > 1)
                        <div class="grid grid-cols-4 gap-2">
                            @foreach($listing->images as $index => $image)
                                <div class="aspect-square cursor-zoom-in overflow-hidden rounded-lg bg-gray-100" @click="openLightbox({{ $index }})">
                                    <img 
                                        src="{{ asset('storage/' . $image->image_path) }}" 
                                        alt="{{ $listing->title }}"
                                        class="h-full w-full object-cover transition duration-300 hover:scale-105"
                                    >
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Lightbox Modal -->
                <div x-show="lightboxOpen" 
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100"
                     x-transition:leave="transition ease-in duration-200"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     class="fixed inset-0 z-50 flex items-center justify-center bg-black/90 p-4"
                     @click.self="lightboxOpen = false"
                     style="display: none;">
                    
                    <!-- Close button -->
                    <button @click="lightboxOpen = false" class="absolute right-4 top-4 rounded-full bg-white/10 p-2 text-white transition hover:bg-white/20">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>

                    <!-- Previous button -->
                    <button @click="prev()" x-show="images.length > 1" class="absolute left-4 rounded-full bg-white/10 p-3 text-white transition hover:bg-white/20">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </button>

                    <!-- Image -->
                    <img :src="images[currentImage]" class="max-h-[85vh] max-w-[85vw] rounded-lg object-contain">

                    <!-- Next button -->
                    <button @click="next()" x-show="images.length > 1" class="absolute right-4 rounded-full bg-white/10 p-3 text-white transition hover:bg-white/20">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </button>

                    <!-- Image counter -->
                    <div x-show="images.length > 1" class="absolute bottom-4 left-1/2 -translate-x-1/2 rounded-full bg-white/10 px-4 py-2 text-sm text-white">
                        <span x-text="currentImage + 1"></span> / <span x-text="images.length"></span>
                    </div>
                </div>
            @else
                <div class="flex aspect-square items-center justify-center rounded-xl bg-gray-100">
                    <div class="text-center text-gray-400">
                        <svg class="mx-auto h-16 w-16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        <p class="mt-2">No images</p>
                    </div>
                </div>
            @endif
        </div> <!-- End of Alpine x-data -->

        <!-- Details Section -->
        <div>
            <div class="flex items-start justify-between gap-3 sm:gap-4">
                <div class="min-w-0 flex-1">
                    <h1 class="text-xl sm:text-2xl font-bold text-gray-900">{{ $listing->title }}</h1>
                    <p class="mt-1 text-2xl sm:text-3xl font-bold text-gray-900">${{ number_format($listing->price, 2) }}</p>
                </div>
                
                <!-- Favourite Button -->
                @auth
                    <button
                        wire:click="toggleFavourite"
                        class="rounded-full p-2 transition {{ $isFavourited ? 'bg-red-100 text-red-500' : 'bg-gray-100 text-gray-400 hover:bg-gray-200' }}"
                    >
                        <svg class="h-6 w-6" fill="{{ $isFavourited ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                        </svg>
                    </button>
                @endauth
            </div>

            <!-- Meta Info -->
            <div class="mt-4 flex flex-wrap gap-2">
                <span class="rounded-full bg-gray-100 px-3 py-1 text-sm text-gray-700">
                    {{ $listing->category?->name ?? 'No category' }}
                </span>
                <span class="rounded-full bg-gray-100 px-3 py-1 text-sm capitalize text-gray-700">
                    {{ $listing->condition ?? 'Unknown' }}
                </span>
                @if($listing->location)
                    <span class="rounded-full bg-gray-100 px-3 py-1 text-sm text-gray-700">
                        📍 {{ $listing->location }}
                    </span>
                @endif
            </div>

            <!-- Description -->
            <div class="mt-6">
                <h2 class="font-semibold text-gray-900">Description</h2>
                <p class="mt-2 whitespace-pre-line text-gray-600">{{ $listing->description }}</p>
            </div>

            <!-- Seller Info -->
            <div class="mt-6 rounded-xl border bg-gray-50 p-4">
                <h2 class="font-semibold text-gray-900">Seller</h2>
                <div class="mt-2 flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-gray-200 font-semibold text-gray-600">
                        {{ $listing->user?->initials() ?? '?' }}
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <p class="font-medium text-gray-900">{{ $listing->user?->name ?? 'Unknown' }}</p>
                            @if($listing->user?->averageRating())
                                <span class="rounded-full bg-yellow-100 px-2 py-0.5 text-xs font-medium text-yellow-700">
                                    ★ {{ $listing->user->averageRating() }}
                                </span>
                            @endif
                        </div>
                        <p class="text-sm text-gray-500">Member since {{ $listing->user?->created_at?->format('M Y') }}</p>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="mt-6 space-y-3">
                @auth
                    @if(Auth::id() === $listing->user_id)
                        <a 
                            href="{{ route('listing.edit', $listing->id) }}" 
                            class="block w-full rounded-xl bg-jet px-4 py-3 text-center font-semibold text-white transition hover:bg-jet/90"
                        >
                            Edit Listing
                        </a>
                    @else
                        @if($listing->status === 'active')
                            <a 
                                href="{{ route('checkout', $listing->id) }}"
                                class="flex w-full items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-coral to-rose px-4 py-3 font-semibold text-white shadow-lg shadow-coral/30 transition hover:shadow-xl"
                            >
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                                </svg>
                                Buy Now
                            </a>
                        @else
                            <div class="flex w-full items-center justify-center gap-2 rounded-xl bg-slate/20 px-4 py-3 font-semibold text-slate">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                                </svg>
                                Item Sold
                            </div>
                        @endif
                        <a 
                            href="{{ route('conversation', ['user' => $listing->user_id, 'listing' => $listing->id]) }}"
                            class="flex w-full items-center justify-center gap-2 rounded-xl bg-jet px-4 py-3 font-semibold text-white transition hover:bg-jet/90"
                        >
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a5.969 5.969 0 01-.474-.065 4.48 4.48 0 00.978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z"></path>
                            </svg>
                            Contact Seller
                        </a>
                    @endif
                @else
                    <a 
                        href="{{ route('login') }}" 
                        class="block w-full rounded-xl bg-gradient-to-r from-coral to-rose px-4 py-3 text-center font-semibold text-white shadow-lg shadow-coral/30 transition hover:shadow-xl"
                    >
                        Login to Buy
                    </a>
                @endauth
            </div>

            <!-- Listing Meta -->
            <div class="mt-6 text-sm text-gray-500">
                <p>Listed {{ $listing->created_at->diffForHumans() }}</p>
            </div>
        </div>
    </div>

    <!-- Reviews Section -->
    <div class="mt-12">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-bold text-gray-900">
                Reviews
                @if($listing->reviews->count() > 0)
                    <span class="ml-2 text-sm font-normal text-gray-500">
                        ({{ $listing->reviews->count() }}) · {{ $listing->averageRating() }} ★
                    </span>
                @endif
            </h2>
            @auth
                @if(Auth::id() !== $listing->user_id && !$hasReviewed)
                    <button 
                        wire:click="$toggle('showReviewForm')"
                        class="rounded-lg bg-gray-900 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-800"
                    >
                        Write Review
                    </button>
                @endif
            @endauth
        </div>

        <!-- Review Form -->
        @if($showReviewForm)
            <div class="mt-4 rounded-xl border bg-gray-50 p-4">
                <form wire:submit="submitReview">
                    <div class="mb-4">
                        <label class="mb-2 block text-sm font-medium text-gray-700">Rating</label>
                        <div class="flex gap-2">
                            @for($i = 1; $i <= 5; $i++)
                                <button 
                                    type="button" 
                                    wire:click="$set('reviewRating', {{ $i }})"
                                    class="text-2xl {{ $reviewRating >= $i ? 'text-yellow-400' : 'text-gray-300' }} hover:text-yellow-400"
                                >
                                    ★
                                </button>
                            @endfor
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="mb-2 block text-sm font-medium text-gray-700">Comment (optional)</label>
                        <textarea
                            wire:model="reviewComment"
                            rows="3"
                            class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-gray-500 focus:outline-none"
                            placeholder="Share your experience..."
                        ></textarea>
                        @error('reviewComment') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div class="flex gap-2">
                        <button type="submit" class="rounded-lg bg-gray-900 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-800">
                            Submit Review
                        </button>
                        <button type="button" wire:click="$set('showReviewForm', false)" class="rounded-lg border px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-100">
                            Cancel
                        </button>
                    </div>
                </form>
            </div>
        @endif

        <!-- Reviews List -->
        <div class="mt-6 space-y-4">
            @forelse($listing->reviews as $review)
                <div class="rounded-xl border bg-white p-4">
                    <div class="flex items-start justify-between">
                        <div class="flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-gray-200 font-semibold text-gray-600">
                                {{ $review->user?->initials() ?? '?' }}
                            </div>
                            <div>
                                <p class="font-medium text-gray-900">{{ $review->user?->name ?? 'Anonymous' }}</p>
                                <div class="flex items-center gap-2">
                                    <span class="text-yellow-400">
                                        @for($i = 1; $i <= 5; $i++)
                                            <span class="{{ $review->rating >= $i ? '' : 'text-gray-300' }}">★</span>
                                        @endfor
                                    </span>
                                    <span class="text-xs text-gray-500">{{ $review->created_at->diffForHumans() }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    @if($review->comment)
                        <p class="mt-3 text-gray-600">{{ $review->comment }}</p>
                    @endif
                </div>
            @empty
                <p class="text-center text-gray-500">No reviews yet. Be the first to review!</p>
            @endforelse
        </div>
    </div>
</div>
