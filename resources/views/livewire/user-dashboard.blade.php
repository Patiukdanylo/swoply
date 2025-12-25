<div class="p-6">
    <h1 class="text-2xl font-bold mb-6 dark:text-white">Dashboard</h1>

    @if (session('success'))
        <div class="mb-4 rounded-lg bg-green-100 p-4 text-green-700 dark:bg-green-900 dark:text-green-300">
            {{ session('success') }}
        </div>
    @endif

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">
        <div class="border rounded-lg p-4 dark:border-zinc-700 dark:bg-zinc-800">
            <h2 class="text-lg font-semibold dark:text-white">My Listings</h2>
            <p class="text-3xl font-bold dark:text-white">{{ $listingsCount }}</p>
        </div>

        <div class="border rounded-lg p-4 dark:border-zinc-700 dark:bg-zinc-800">
            <h2 class="text-lg font-semibold dark:text-white">My Favourites</h2>
            <p class="text-3xl font-bold dark:text-white">{{ $favouritesCount }}</p>
        </div>
    </div>

    <!-- My Listings Section -->
    <div class="mb-8">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-xl font-bold dark:text-white">My Listings</h2>
            <a href="{{ route('listing.create') }}" class="rounded-lg bg-zinc-900 px-4 py-2 text-sm font-semibold text-white hover:bg-zinc-800 dark:bg-zinc-100 dark:text-zinc-900 dark:hover:bg-zinc-200">
                + New Listing
            </a>
        </div>

        @if($listings->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($listings as $listing)
                    <div class="border rounded-lg overflow-hidden dark:border-zinc-700 dark:bg-zinc-800">
                        <!-- Image -->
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

                            <!-- Action Buttons -->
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
                <p class="text-zinc-500 dark:text-zinc-400">You haven't created any listings yet.</p>
                <a href="{{ route('listing.create') }}" class="mt-2 inline-block text-sm font-medium text-blue-600 hover:underline dark:text-blue-400">
                    Create your first listing
                </a>
            </div>
        @endif
    </div>

    <!-- My Favourites Section -->
    <div>
        <h2 class="text-xl font-bold mb-4 dark:text-white">My Favourites</h2>

        @if($favourites->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($favourites as $favourite)
                    <a href="{{ route('listing.show', $favourite->id) }}" class="group border rounded-lg overflow-hidden dark:border-zinc-700 dark:bg-zinc-800 hover:shadow-md transition">
                        <!-- Image -->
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
                @endforeach
            </div>
        @else
            <div class="rounded-lg border border-dashed p-8 text-center dark:border-zinc-700">
                <p class="text-zinc-500 dark:text-zinc-400">You haven't saved any favourites yet.</p>
                <a href="{{ route('home') }}" class="mt-2 inline-block text-sm font-medium text-blue-600 hover:underline dark:text-blue-400">
                    Browse listings
                </a>
            </div>
        @endif
    </div>
</div>
