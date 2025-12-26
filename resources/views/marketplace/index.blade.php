<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Marketplace</title>
    @vite('resources/css/app.css')
    @vite('resources/js/app.js')
</head>
<body class="min-h-screen bg-white">
    @include('marketplace.partials.header')

    <main class="mx-auto max-w-6xl px-4 py-8">
        <!-- Hero / Search Section -->
        <div class="rounded-2xl border bg-gradient-to-br from-gray-50 to-white p-6 sm:p-10">
            <div class="max-w-2xl">
                <h1 class="text-3xl font-bold tracking-tight sm:text-4xl">Marketplace</h1>
                <p class="mt-3 text-sm text-gray-600 sm:text-base">
                    Discover listings from the community. Search, filter by category, and find your next deal.
                </p>

                <!-- Search & Filter Form -->
                <form method="GET" action="{{ route('home') }}" class="mt-6 space-y-4">
                    <!-- Row 1: Search + Category + Submit -->
                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-12">
                        <div class="sm:col-span-6">
                            <label for="q" class="sr-only">Search</label>
                            <input
                                id="q"
                                name="q"
                                value="{{ $search ?? '' }}"
                                type="text"
                                placeholder="Search items (title or description)…"
                                class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-gray-900 focus:outline-none focus:ring-1 focus:ring-gray-900"
                            >
                        </div>

                        <div class="sm:col-span-3">
                            <label for="category" class="sr-only">Category</label>
                            <select
                                id="category"
                                name="category"
                                class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-gray-900 focus:outline-none focus:ring-1 focus:ring-gray-900"
                            >
                                <option value="">All categories</option>
                                @foreach(($categories ?? []) as $category)
                                    <option value="{{ $category->slug }}" @selected(($categorySlug ?? '') === $category->slug)>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="sm:col-span-3">
                            <label for="condition" class="sr-only">Condition</label>
                            <select
                                id="condition"
                                name="condition"
                                class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-gray-900 focus:outline-none focus:ring-1 focus:ring-gray-900"
                            >
                                <option value="">All conditions</option>
                                <option value="new" @selected(($condition ?? '') === 'new')>New</option>
                                <option value="used" @selected(($condition ?? '') === 'used')>Used</option>
                                <option value="refurbished" @selected(($condition ?? '') === 'refurbished')>Refurbished</option>
                            </select>
                        </div>
                    </div>

                    <!-- Row 2: Price Range + Location + Submit -->
                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-12">
                        <div class="sm:col-span-2">
                            <label for="min_price" class="sr-only">Min Price</label>
                            <input
                                id="min_price"
                                name="min_price"
                                value="{{ $minPrice ?? '' }}"
                                type="number"
                                min="0"
                                step="0.01"
                                placeholder="Min $"
                                class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-gray-900 focus:outline-none focus:ring-1 focus:ring-gray-900"
                            >
                        </div>

                        <div class="sm:col-span-2">
                            <label for="max_price" class="sr-only">Max Price</label>
                            <input
                                id="max_price"
                                name="max_price"
                                value="{{ $maxPrice ?? '' }}"
                                type="number"
                                min="0"
                                step="0.01"
                                placeholder="Max $"
                                class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-gray-900 focus:outline-none focus:ring-1 focus:ring-gray-900"
                            >
                        </div>

                        <div class="sm:col-span-4">
                            <label for="location" class="sr-only">Location</label>
                            <input
                                id="location"
                                name="location"
                                value="{{ $location ?? '' }}"
                                type="text"
                                placeholder="Filter by location…"
                                class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-gray-900 focus:outline-none focus:ring-1 focus:ring-gray-900"
                            >
                        </div>

                        <div class="sm:col-span-4">
                            <button
                                type="submit"
                                class="w-full rounded-lg bg-gray-900 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-800"
                            >
                                Apply Filters
                            </button>
                        </div>
                    </div>
                </form>

                @if(($search ?? '') !== '' || ($categorySlug ?? '') !== '' || ($minPrice ?? '') !== '' || ($maxPrice ?? '') !== '' || ($condition ?? '') !== '' || ($location ?? '') !== '')
                    <div class="mt-4 flex flex-wrap items-center gap-2 text-sm">
                        <span class="text-gray-500">Active filters:</span>
                        @if(($search ?? '') !== '')
                            <span class="rounded-full bg-gray-100 px-2 py-1 text-xs">Search: "{{ $search }}"</span>
                        @endif
                        @if(($categorySlug ?? '') !== '')
                            <span class="rounded-full bg-gray-100 px-2 py-1 text-xs">Category: {{ $categorySlug }}</span>
                        @endif
                        @if(($condition ?? '') !== '')
                            <span class="rounded-full bg-gray-100 px-2 py-1 text-xs">Condition: {{ ucfirst($condition) }}</span>
                        @endif
                        @if(($minPrice ?? '') !== '' || ($maxPrice ?? '') !== '')
                            <span class="rounded-full bg-gray-100 px-2 py-1 text-xs">
                                Price: ${{ $minPrice ?? '0' }} - ${{ $maxPrice ?? '∞' }}
                            </span>
                        @endif
                        @if(($location ?? '') !== '')
                            <span class="rounded-full bg-gray-100 px-2 py-1 text-xs">Location: {{ $location }}</span>
                        @endif
                        <a href="{{ route('home') }}" class="text-gray-600 underline hover:text-gray-900">Clear all</a>
                    </div>
                @endif

                @auth
                    <div class="mt-6 flex items-center gap-3 rounded-xl bg-gradient-to-r from-pink-500 to-rose-500 p-4 text-white">
                        <div class="flex h-10 w-10 items-center justify-center rounded-full bg-white/20">
                            <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
                        </div>
                        <div class="flex-1">
                            <p class="font-semibold">Try Swipe Mode!</p>
                            <p class="text-sm text-white/80">Swipe through items like a dating app</p>
                        </div>
                        <a href="{{ route('swipe') }}" class="rounded-lg bg-white px-4 py-2 text-sm font-semibold text-rose-600 hover:bg-white/90">
                            Start Swiping
                        </a>
                    </div>
                @endauth
            </div>
        </div>

        <!-- Listings Header -->
        <div class="mt-8 flex items-center justify-between">
            <h2 class="text-lg font-semibold text-gray-900">Latest listings</h2>
            <p class="text-sm text-gray-500">
                @if(isset($products) && method_exists($products, 'total'))
                    {{ $products->total() }} items
                @endif
            </p>
        </div>

        <!-- Product Grid -->
        <div class="mt-4">
            @if(isset($products) && $products->count() > 0)
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach($products as $product)
                        <a href="{{ route('listing.show', $product->id) }}" class="group">
                            <article class="overflow-hidden rounded-xl border bg-white transition hover:shadow-md">
                                <!-- Image -->
                                <div class="aspect-[4/3] w-full bg-gray-100">
                                    @if($product->images && $product->images->count() > 0)
                                        <img 
                                            src="{{ asset('storage/' . $product->images->first()->image_path) }}" 
                                            alt="{{ $product->title }}"
                                            class="h-full w-full object-cover"
                                        >
                                    @else
                                        <div class="flex h-full w-full items-center justify-center text-xs text-gray-400">
                                            No image
                                        </div>
                                    @endif
                                </div>

                                <div class="p-4">
                                    <div class="flex items-start justify-between gap-3">
                                        <h3 class="font-semibold text-gray-900 group-hover:underline">
                                            {{ $product->title }}
                                        </h3>
                                        <div class="shrink-0 rounded-full bg-gray-900 px-3 py-1 text-xs font-semibold text-white">
                                            ${{ number_format((float) $product->price, 2) }}
                                        </div>
                                    </div>

                                    <p class="mt-2 line-clamp-2 text-sm text-gray-600">
                                        {{ Str::limit($product->description ?? 'No description', 110) }}
                                    </p>

                                    <div class="mt-3 flex flex-wrap gap-2 text-xs text-gray-500">
                                        <span class="rounded-full bg-gray-100 px-2 py-1">
                                            {{ $product->category?->name ?? 'No category' }}
                                        </span>
                                        <span class="rounded-full bg-gray-100 px-2 py-1">
                                            Seller: {{ $product->user?->name ?? 'Unknown' }}
                                        </span>
                                        @if($product->averageRating())
                                            <span class="rounded-full bg-yellow-100 px-2 py-1 text-yellow-700">
                                                ★ {{ $product->averageRating() }}
                                            </span>
                                        @endif
                                        @if($product->condition)
                                            <span class="rounded-full bg-blue-50 px-2 py-1 capitalize text-blue-700">
                                                {{ $product->condition }}
                                            </span>
                                        @endif
                                        @if($product->location)
                                            <span class="rounded-full bg-green-50 px-2 py-1 text-green-700">
                                                📍 {{ $product->location }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </article>
                        </a>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-8">
                    {{ $products->links() }}
                </div>
            @else
                <!-- Empty State -->
                <div class="rounded-xl border bg-white p-8 text-center">
                    <h3 class="text-lg font-semibold">No listings found</h3>
                    <p class="mt-2 text-sm text-gray-600">
                        Try changing your search terms or clearing filters.
                    </p>
                    <div class="mt-4">
                        <a href="{{ route('home') }}" class="inline-flex rounded-lg bg-gray-900 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-800">
                            Reset
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </main>

    @include('marketplace.partials.footer')
</body>
</html>
