<div class="min-h-screen bg-gradient-to-b from-[#C1C1C1]/10 to-white">
    <div class="mx-auto max-w-7xl px-6 py-8">
        <!-- Header -->
        <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-3xl font-bold text-[#2C4251]">My Dashboard</h1>
                <p class="mt-1 text-[#C1C1C1]">Manage your listings and favorites</p>
            </div>
            <a href="{{ route('listing.create') }}" class="inline-flex items-center gap-2 rounded-full bg-[#B6C649] px-6 py-3 font-semibold text-white shadow-lg shadow-[#B6C649]/30 transition-all duration-200 hover:scale-105 hover:shadow-xl">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                New Listing
            </a>
        </div>

        @if (session('success'))
            <div class="mb-6 rounded-xl bg-[#B6C649]/20 p-4 text-[#2C4251] ring-1 ring-[#B6C649]/30">
                <div class="flex items-center gap-2">
                    <svg class="h-5 w-5 text-[#B6C649]" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    {{ session('success') }}
                </div>
            </div>
        @endif

        <!-- Tabs Navigation -->
        <div class="mb-6 sm:mb-8">
            <nav class="flex flex-wrap gap-2">
                <button 
                    wire:click="setTab('listings')"
                    class="relative rounded-full px-4 sm:px-6 py-2.5 sm:py-3 text-sm font-semibold transition-all duration-200 {{ $activeTab === 'listings' ? 'bg-[#2C4251] text-white shadow-lg' : 'bg-white text-[#2C4251] ring-1 ring-[#C1C1C1]/30 hover:bg-[#C1C1C1]/10' }}"
                >
                    <span class="flex items-center gap-1.5 sm:gap-2">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                        </svg>
                        <span class="hidden xs:inline">My </span>Listings
                        <span class="rounded-full {{ $activeTab === 'listings' ? 'bg-white/20' : 'bg-[#2C4251] text-white' }} px-2 py-0.5 text-xs">{{ $listingsCount }}</span>
                    </span>
                </button>

                <button 
                    wire:click="setTab('favourites')"
                    class="relative rounded-full px-4 sm:px-6 py-2.5 sm:py-3 text-sm font-semibold transition-all duration-200 {{ $activeTab === 'favourites' ? 'bg-[#D16666] text-white shadow-lg' : 'bg-white text-[#2C4251] ring-1 ring-[#C1C1C1]/30 hover:bg-[#C1C1C1]/10' }}"
                >
                    <span class="flex items-center gap-1.5 sm:gap-2">
                        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                        </svg>
                        <span class="hidden xs:inline">My </span>Likes
                        <span class="rounded-full {{ $activeTab === 'favourites' ? 'bg-white/20' : 'bg-[#D16666] text-white' }} px-2 py-0.5 text-xs">{{ $favouritesCount }}</span>
                    </span>
                </button>
            </nav>
        </div>

        <!-- My Listings Tab -->
        @if($activeTab === 'listings')
            <div>
                <p class="mb-4 text-sm text-[#C1C1C1]">Items you're selling</p>

                @if($listings->count() > 0)
                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach($listings as $listing)
                            <div class="group overflow-hidden rounded-2xl bg-white shadow-lg ring-1 ring-[#C1C1C1]/20 transition-all duration-200 hover:shadow-xl hover:scale-[1.02]">
                                <div class="aspect-[4/3] bg-[#C1C1C1]/10">
                                    @if($listing->images->count() > 0)
                                        <img src="{{ asset('storage/' . $listing->images->first()->image_path) }}" alt="{{ $listing->title }}" class="h-full w-full object-cover">
                                    @else
                                        <div class="flex h-full w-full items-center justify-center">
                                            <svg class="h-12 w-12 text-[#C1C1C1]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                            </svg>
                                        </div>
                                    @endif
                                </div>

                                <div class="p-4">
                                    <div class="flex items-start justify-between gap-2">
                                        <h3 class="font-semibold text-[#2C4251] truncate">{{ $listing->title }}</h3>
                                        <span class="shrink-0 rounded-full bg-[#B6C649] px-3 py-1 text-xs font-bold text-white">
                                            ${{ number_format($listing->price, 2) }}
                                        </span>
                                    </div>

                                    <p class="mt-1 text-sm text-[#C1C1C1]">
                                        {{ $listing->category?->name ?? 'No category' }} · {{ ucfirst($listing->condition ?? 'used') }}
                                    </p>

                                    <div class="mt-4 flex gap-2">
                                        <a href="{{ route('listing.show', $listing->id) }}" class="flex-1 rounded-lg bg-[#C1C1C1]/10 px-3 py-2 text-center text-sm font-medium text-[#2C4251] transition-all hover:bg-[#C1C1C1]/20">
                                            View
                                        </a>
                                        <a href="{{ route('listing.edit', $listing->id) }}" class="flex-1 rounded-lg bg-[#2C4251]/10 px-3 py-2 text-center text-sm font-medium text-[#2C4251] transition-all hover:bg-[#2C4251]/20">
                                            Edit
                                        </a>
                                        <button 
                                            wire:click="deleteListing({{ $listing->id }})"
                                            wire:confirm="Are you sure you want to delete this listing?"
                                            class="flex-1 rounded-lg bg-[#D16666]/10 px-3 py-2 text-sm font-medium text-[#D16666] transition-all hover:bg-[#D16666]/20"
                                        >
                                            Delete
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="rounded-2xl border-2 border-dashed border-[#C1C1C1]/30 p-12 text-center">
                        <svg class="mx-auto h-16 w-16 text-[#C1C1C1]/50" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z"></path>
                        </svg>
                        <p class="mt-4 text-lg font-medium text-[#2C4251]">No listings yet</p>
                        <p class="mt-1 text-[#C1C1C1]">Start selling by creating your first listing</p>
                        <a href="{{ route('listing.create') }}" class="mt-6 inline-flex items-center gap-2 rounded-full bg-[#B6C649] px-6 py-3 font-semibold text-white shadow-lg transition-all hover:scale-105">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                            </svg>
                            Create your first listing
                        </a>
                    </div>
                @endif
            </div>
        @endif

        <!-- My Favourites/Likes Tab -->
        @if($activeTab === 'favourites')
            <div>
                <p class="mb-4 text-sm text-[#C1C1C1]">Items you've liked or swiped right on</p>

                @if($favourites->count() > 0)
                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach($favourites as $favourite)
                            <div class="group overflow-hidden rounded-2xl bg-white shadow-lg ring-1 ring-[#C1C1C1]/20 transition-all duration-200 hover:shadow-xl hover:scale-[1.02]">
                                <a href="{{ route('listing.show', $favourite->id) }}">
                                    <div class="aspect-[4/3] bg-[#C1C1C1]/10">
                                        @if($favourite->images->count() > 0)
                                            <img src="{{ asset('storage/' . $favourite->images->first()->image_path) }}" alt="{{ $favourite->title }}" class="h-full w-full object-cover">
                                        @else
                                            <div class="flex h-full w-full items-center justify-center">
                                                <svg class="h-12 w-12 text-[#C1C1C1]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                                </svg>
                                            </div>
                                        @endif
                                    </div>

                                    <div class="p-4">
                                        <div class="flex items-start justify-between gap-2">
                                            <h3 class="font-semibold text-[#2C4251] truncate group-hover:text-[#D16666]">{{ $favourite->title }}</h3>
                                            <span class="shrink-0 rounded-full bg-[#B6C649] px-3 py-1 text-xs font-bold text-white">
                                                ${{ number_format($favourite->price, 2) }}
                                            </span>
                                        </div>

                                        <p class="mt-1 text-sm text-[#C1C1C1]">
                                            {{ $favourite->category?->name ?? 'No category' }} · by {{ $favourite->user?->name ?? 'Unknown' }}
                                        </p>
                                    </div>
                                </a>
                                
                                <div class="border-t border-[#C1C1C1]/20 px-4 py-3">
                                    <button 
                                        wire:click="removeFavourite({{ $favourite->id }})"
                                        class="flex w-full items-center justify-center gap-2 rounded-lg py-2 text-sm font-medium text-[#C1C1C1] transition-all hover:bg-[#D16666]/10 hover:text-[#D16666]"
                                    >
                                        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                                        </svg>
                                        Remove from likes
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="rounded-2xl border-2 border-dashed border-[#D16666]/30 p-12 text-center">
                        <svg class="mx-auto h-16 w-16 text-[#D16666]/30" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                        </svg>
                        <p class="mt-4 text-lg font-medium text-[#2C4251]">No likes yet</p>
                        <p class="mt-1 text-[#C1C1C1]">Start exploring to find items you love</p>
                        <div class="mt-6 flex justify-center gap-3">
                            <a href="{{ route('swipe') }}" class="inline-flex items-center gap-2 rounded-full bg-[#D16666] px-6 py-3 font-semibold text-white shadow-lg transition-all hover:scale-105">
                                <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
                                Start Swiping
                            </a>
                            <a href="{{ route('home') }}" class="rounded-full bg-white px-6 py-3 font-semibold text-[#2C4251] ring-1 ring-[#C1C1C1]/30 transition-all hover:bg-[#C1C1C1]/10">
                                Browse Listings
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        @endif
    </div>
</div>
