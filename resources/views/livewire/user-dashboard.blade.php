<div class="p-6">
    <h1 class="text-2xl font-bold mb-6 dark:text-white">Dashboard</h1>

    @if (session('success'))
        <div class="mb-4 rounded-lg bg-green-100 p-4 text-green-700 dark:bg-green-900 dark:text-green-300">
            {{ session('success') }}
        </div>
    @endif

    <!-- Tabs Navigation -->
    <div class="mb-6 border-b dark:border-zinc-700">
        <nav class="flex gap-4">
            <button 
                wire:click="setTab('listings')"
                class="relative px-1 pb-3 text-sm font-medium transition {{ $activeTab === 'listings' ? 'text-zinc-900 dark:text-white' : 'text-zinc-500 hover:text-zinc-700 dark:text-zinc-400 dark:hover:text-zinc-300' }}"
            >
                <span class="flex items-center gap-2">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                    </svg>
                    My Listings
                    <span class="rounded-full bg-zinc-200 px-2 py-0.5 text-xs dark:bg-zinc-700">{{ $listingsCount }}</span>
                </span>
                @if($activeTab === 'listings')
                    <span class="absolute bottom-0 left-0 right-0 h-0.5 bg-zinc-900 dark:bg-white"></span>
                @endif
            </button>

            <button 
                wire:click="setTab('favourites')"
                class="relative px-1 pb-3 text-sm font-medium transition {{ $activeTab === 'favourites' ? 'text-zinc-900 dark:text-white' : 'text-zinc-500 hover:text-zinc-700 dark:text-zinc-400 dark:hover:text-zinc-300' }}"
            >
                <span class="flex items-center gap-2">
                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                    </svg>
                    My Likes
                    <span class="rounded-full bg-pink-100 px-2 py-0.5 text-xs text-pink-700 dark:bg-pink-900 dark:text-pink-300">{{ $favouritesCount }}</span>
                </span>
                @if($activeTab === 'favourites')
                    <span class="absolute bottom-0 left-0 right-0 h-0.5 bg-zinc-900 dark:bg-white"></span>
                @endif
            </button>
        </nav>
    </div>

    <!-- My Listings Tab -->
    @if($activeTab === 'listings')
        <div>
            <div class="flex items-center justify-between mb-4">
                <p class="text-sm text-zinc-500 dark:text-zinc-400">Items you're selling</p>
                <a href="{{ route('listing.create') }}" class="rounded-lg bg-zinc-900 px-4 py-2 text-sm font-semibold text-white hover:bg-zinc-800 dark:bg-zinc-100 dark:text-zinc-900 dark:hover:bg-zinc-200">
                    + New Listing
                </a>
            </div>

            @if($listings->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($listings as $listing)
                        <div class="border rounded-lg overflow-hidden dark:border-zinc-700 dark:bg-zinc-800">
                            <div class="aspect-[4/3] bg-zinc-100 dark:bg-zinc-700">
                                @if($listing->images->count() > 0)
                                    <img src="{{ asset('storage/' . $listing->images->first()->image_path) }}" alt="{{ $listing->title }}" class="h-full w-full object-cover">
                                @else
                                    <div class="flex h-full w-full items-center justify-center text-xs text-zinc-400">No image</div>
                                @endif
                            </div>

                            <div class="p-4">
                                <div class="flex items-start justify-between gap-2">
                                    <h3 class="font-semibold dark:text-white truncate">{{ $listing->title }}</h3>
                                    <span class="shrink-0 rounded-full bg-zinc-900 px-2 py-1 text-xs font-semibold text-white dark:bg-zinc-100 dark:text-zinc-900">
                                        ${{ number_format($listing->price, 2) }}
                                    </span>
                                </div>

                                <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">
                                    {{ $listing->category?->name ?? 'No category' }} · {{ ucfirst($listing->condition ?? 'used') }}
                                </p>

                                <div class="mt-3 flex gap-2">
                                    <a href="{{ route('listing.show', $listing->id) }}" class="flex-1 rounded bg-zinc-100 px-3 py-1.5 text-center text-sm font-medium text-zinc-700 hover:bg-zinc-200 dark:bg-zinc-700 dark:text-zinc-300 dark:hover:bg-zinc-600">
                                        View
                                    </a>
                                    <a href="{{ route('listing.edit', $listing->id) }}" class="flex-1 rounded bg-blue-100 px-3 py-1.5 text-center text-sm font-medium text-blue-700 hover:bg-blue-200 dark:bg-blue-900 dark:text-blue-300 dark:hover:bg-blue-800">
                                        Edit
                                    </a>
                                    <button 
                                        wire:click="deleteListing({{ $listing->id }})"
                                        wire:confirm="Are you sure you want to delete this listing?"
                                        class="flex-1 rounded bg-red-100 px-3 py-1.5 text-sm font-medium text-red-700 hover:bg-red-200 dark:bg-red-900 dark:text-red-300 dark:hover:bg-red-800"
                                    >
                                        Delete
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="rounded-lg border border-dashed p-8 text-center dark:border-zinc-700">
                    <svg class="mx-auto h-12 w-12 text-zinc-300 dark:text-zinc-600" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z"></path>
                    </svg>
                    <p class="mt-2 text-zinc-500 dark:text-zinc-400">You haven't created any listings yet.</p>
                    <a href="{{ route('listing.create') }}" class="mt-3 inline-block rounded-lg bg-zinc-900 px-4 py-2 text-sm font-semibold text-white hover:bg-zinc-800 dark:bg-zinc-100 dark:text-zinc-900 dark:hover:bg-zinc-200">
                        Create your first listing
                    </a>
                </div>
            @endif
        </div>
    @endif

    <!-- My Favourites/Likes Tab -->
    @if($activeTab === 'favourites')
        <div>
            <div class="flex items-center justify-between mb-4">
                <p class="text-sm text-zinc-500 dark:text-zinc-400">Items you've liked or swiped right on</p>
                <a href="{{ route('swipe') }}" class="inline-flex items-center gap-1 rounded-lg bg-gradient-to-r from-pink-500 to-rose-500 px-4 py-2 text-sm font-semibold text-white hover:from-pink-600 hover:to-rose-600">
                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
                    Find More
                </a>
            </div>

            @if($favourites->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($favourites as $favourite)
                        <div class="group border rounded-lg overflow-hidden dark:border-zinc-700 dark:bg-zinc-800 hover:shadow-md transition">
                            <a href="{{ route('listing.show', $favourite->id) }}">
                                <div class="aspect-[4/3] bg-zinc-100 dark:bg-zinc-700">
                                    @if($favourite->images->count() > 0)
                                        <img src="{{ asset('storage/' . $favourite->images->first()->image_path) }}" alt="{{ $favourite->title }}" class="h-full w-full object-cover">
                                    @else
                                        <div class="flex h-full w-full items-center justify-center text-xs text-zinc-400">No image</div>
                                    @endif
                                </div>

                                <div class="p-4">
                                    <div class="flex items-start justify-between gap-2">
                                        <h3 class="font-semibold dark:text-white truncate group-hover:underline">{{ $favourite->title }}</h3>
                                        <span class="shrink-0 rounded-full bg-zinc-900 px-2 py-1 text-xs font-semibold text-white dark:bg-zinc-100 dark:text-zinc-900">
                                            ${{ number_format($favourite->price, 2) }}
                                        </span>
                                    </div>

                                    <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">
                                        {{ $favourite->category?->name ?? 'No category' }} · by {{ $favourite->user?->name ?? 'Unknown' }}
                                    </p>
                                </div>
                            </a>
                            
                            <div class="border-t px-4 py-2 dark:border-zinc-700">
                                <button 
                                    wire:click="removeFavourite({{ $favourite->id }})"
                                    class="flex w-full items-center justify-center gap-1 rounded py-1 text-sm text-zinc-500 hover:bg-zinc-100 hover:text-red-600 dark:text-zinc-400 dark:hover:bg-zinc-700 dark:hover:text-red-400"
                                >
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                    Remove from likes
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="rounded-lg border border-dashed p-8 text-center dark:border-zinc-700">
                    <svg class="mx-auto h-12 w-12 text-pink-200 dark:text-pink-900" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                    </svg>
                    <p class="mt-2 text-zinc-500 dark:text-zinc-400">You haven't liked any items yet.</p>
                    <div class="mt-4 flex justify-center gap-3">
                        <a href="{{ route('swipe') }}" class="inline-flex items-center gap-1 rounded-lg bg-gradient-to-r from-pink-500 to-rose-500 px-4 py-2 text-sm font-semibold text-white hover:from-pink-600 hover:to-rose-600">
                            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
                            Start Swiping
                        </a>
                        <a href="{{ route('home') }}" class="rounded-lg border border-zinc-300 px-4 py-2 text-sm font-semibold text-zinc-700 hover:bg-zinc-50 dark:border-zinc-600 dark:text-zinc-300 dark:hover:bg-zinc-800">
                            Browse Listings
                        </a>
                    </div>
                </div>
            @endif
        </div>
    @endif
</div>
