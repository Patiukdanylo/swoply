<div class="mx-auto max-w-7xl px-6 py-10">
    @guest
    <!-- Hero Section with Logo (only for guests) -->
    <section class="mb-16 flex flex-col items-center justify-center py-16 text-center">
        <a href="{{ route('home') }}" class="mb-8 transition-transform duration-300 hover:scale-105">
            <img src="{{ asset('images/Logo.svg') }}" alt="Logo" class="h-24 w-auto">
        </a>
        <p class="mt-4 max-w-2xl text-lg text-[#2C4251]/70">
            Discover amazing deals from your community. Buy and sell with ease — your next treasure is just a click away.
        </p>
    

        <!-- Search Form -->
        <div class="mt-12 flex justify-center">
            <form method="GET" action="{{ route('home') }}" class="w-full">
                <div class="relative">
                    <input
                        name="q"
                        value="{{ request('q') }}"
                        type="text"
                        placeholder="Search for anything..."
                        class="w-full rounded-full border-0 bg-white py-4 pl-16 pr-100 text-lg text-[#2C4251] placeholder-[#C1C1C1] shadow-xl ring-2 ring-[#C1C1C1]/50 transition-all duration-200 focus:ring-4 focus:ring-[#B6C649] focus:shadow-2xl focus:outline-none"
                    >
                    <svg class="absolute left-6 top-1/2 h-7 w-7 -translate-y-1/2 text-[#C1C1C1]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
            </form>
        </div>
    </section>
    @endguest

    <!-- Popular Categories Section (3-column) -->
    <section class="mb-12">
        <div class="mb-6 flex items-center justify-between">
            <h2 class="text-xl font-semibold text-[#2C4251]">Popular Categories</h2>
            <a href="{{ route('home') }}" class="text-sm font-medium text-[#2C4251] transition-all duration-200 hover:scale-105 hover:drop-shadow-md">View all</a>
        </div>
        @php
            $categoryColors = ['coral', 'mint', 'lavender', 'gold', 'rose', 'sky'];
            $categoryIcons = [
                'electronics' => 'responsive.png',
                'clothing' => 'fashion.png',
                'home-kitchen' => 'kitchen-set.png',
                'beauty' => 'skin-care.png',
                'sports' => 'sports.png',
                'auto' => 'car(1).png',
                
            ];
        @endphp
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @foreach(($categories ?? [])->take(6) as $index => $category)
                @php 
                    $color = $categoryColors[$index % count($categoryColors)];
                    $icon = $categoryIcons[$category->slug] ?? null;
                @endphp
                <a href="{{ route('home', ['category' => $category->slug]) }}" 
                   class="group relative flex items-center gap-4 rounded-2xl bg-[#2C4251] p-5 shadow-md transition-all duration-300 hover:scale-[1.02] hover:shadow-xl">
                    @if($icon)
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-white/10">
                            <img src="{{ asset('icons_listing/' . $icon) }}" alt="{{ $category->name }}" class="h-8 w-8 object-contain brightness-0 invert">
                        </div>
                    @endif
                    <div class="flex-1">
                        <span class="font-semibold text-white">{{ $category->name }}</span>
                        <p class="mt-0.5 text-sm text-white/70">{{ $category->products_count }} {{ Str::plural('item', $category->products_count) }}</p>
                    </div>
                    <svg class="h-5 w-5 text-white/60 transition-all duration-300 group-hover:translate-x-1 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            @endforeach
        </div>
    </section>

    <!-- Filters Section -->
    <section class="mb-10 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-[#C1C1C1]/30">
        <form method="GET" action="{{ route('home') }}" class="space-y-5">
            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="md:col-span-4">
                    <label for="q" class="mb-2 block text-xs font-medium uppercase tracking-wide text-[#2C4251]/70">Search</label>
                    <div class="relative">
                        <input
                            id="q"
                            name="q"
                            value="{{ $search ?? '' }}"
                            type="text"
                            placeholder="What are you looking for?"
                            class="w-full rounded-full border-0 bg-[#C1C1C1]/10 py-3 pl-11 pr-4 text-sm text-[#2C4251] ring-1 ring-[#C1C1C1]/50 transition-all duration-200 placeholder:text-[#C1C1C1] focus:bg-white focus:ring-2 focus:ring-[#B6C649] focus:outline-none"
                        >
                        <svg class="absolute left-4 top-1/2 h-4 w-4 -translate-y-1/2 text-[#C1C1C1]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                </div>

                <div class="md:col-span-2">
                    <label for="category" class="mb-2 block text-xs font-medium uppercase tracking-wide text-[#2C4251]/70">Category</label>
                    <select
                        id="category"
                        name="category"
                        class="w-full appearance-none rounded-full border-0 bg-[#C1C1C1]/10 py-3 pl-4 pr-10 text-sm text-[#2C4251] ring-1 ring-[#C1C1C1]/50 transition-all duration-200 focus:bg-white focus:ring-2 focus:ring-[#B6C649] focus:outline-none"
                    >
                        <option value="">All categories</option>
                        @foreach(($categories ?? []) as $category)
                            <option value="{{ $category->slug }}" @selected(($categorySlug ?? '') === $category->slug)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-2">
                    <label for="condition" class="mb-2 block text-xs font-medium uppercase tracking-wide text-[#2C4251]/70">Condition</label>
                    <select
                        id="condition"
                        name="condition"
                        class="w-full appearance-none rounded-full border-0 bg-[#C1C1C1]/10 py-3 pl-4 pr-10 text-sm text-[#2C4251] ring-1 ring-[#C1C1C1]/50 transition-all duration-200 focus:bg-white focus:ring-2 focus:ring-[#B6C649] focus:outline-none"
                    >
                        <option value="">All conditions</option>
                        <option value="new" @selected(($condition ?? '') === 'new')>New</option>
                        <option value="used" @selected(($condition ?? '') === 'used')>Used</option>
                        <option value="refurbished" @selected(($condition ?? '') === 'refurbished')>Refurbished</option>
                    </select>
                </div>

                <div class="md:col-span-2">
                    <label class="mb-2 block text-xs font-medium uppercase tracking-wide text-[#2C4251]/70">Price Range</label>
                    <div class="flex gap-2">
                        <input
                            id="min_price"
                            name="min_price"
                            value="{{ $minPrice ?? '' }}"
                            type="number"
                            min="0"
                            step="0.01"
                            placeholder="Min"
                            class="w-full rounded-full border-0 bg-[#C1C1C1]/10 py-3 px-4 text-sm text-[#2C4251] ring-1 ring-[#C1C1C1]/50 transition-all duration-200 placeholder:text-[#C1C1C1] focus:bg-white focus:ring-2 focus:ring-[#B6C649] focus:outline-none"
                        >
                        <input
                            id="max_price"
                            name="max_price"
                            value="{{ $maxPrice ?? '' }}"
                            type="number"
                            min="0"
                            step="0.01"
                            placeholder="Max"
                            class="w-full rounded-full border-0 bg-[#C1C1C1]/10 py-3 px-4 text-sm text-[#2C4251] ring-1 ring-[#C1C1C1]/50 transition-all duration-200 placeholder:text-[#C1C1C1] focus:bg-white focus:ring-2 focus:ring-[#B6C649] focus:outline-none"
                        >
                    </div>
                </div>

                <div class="md:col-span-2 flex items-end">
                    <button
                        type="submit"
                        class="w-full rounded-full bg-[#B6C649] py-3 px-6 text-sm font-semibold text-white shadow-md shadow-[#B6C649]/30 transition-all duration-200 hover:scale-105 hover:shadow-lg"
                    >
                        Apply Filters
                    </button>
                </div>
            </div>

            @if(($search ?? '') !== '' || ($categorySlug ?? '') !== '' || ($minPrice ?? '') !== '' || ($maxPrice ?? '') !== '' || ($condition ?? '') !== '' || ($location ?? '') !== '')
                <div class="flex flex-wrap items-center gap-2 border-t border-[#C1C1C1]/30 pt-4">
                    <span class="text-xs font-medium uppercase tracking-wide text-[#2C4251]/70">Active:</span>
                    @if(($search ?? '') !== '')
                        <span class="inline-flex items-center gap-1 rounded-full bg-[#2C4251]/10 px-3 py-1.5 text-xs font-medium text-[#2C4251]">
                            <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            "{{ $search }}"
                        </span>
                    @endif
                    @if(($categorySlug ?? '') !== '')
                        <span class="inline-flex items-center gap-1 rounded-full bg-[#B6C649]/10 px-3 py-1.5 text-xs font-medium text-[#B6C649]">
                            <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                            {{ $categorySlug }}
                        </span>
                    @endif
                    @if(($condition ?? '') !== '')
                        <span class="inline-flex items-center gap-1 rounded-full bg-[#B6C649]/10 px-3 py-1.5 text-xs font-medium text-[#B6C649]">
                            <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            {{ ucfirst($condition) }}
                        </span>
                    @endif
                    @if(($minPrice ?? '') !== '' || ($maxPrice ?? '') !== '')
                        <span class="inline-flex items-center gap-1 rounded-full bg-[#2C4251]/10 px-3 py-1.5 text-xs font-medium text-[#2C4251]">
                            <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            ${{ $minPrice ?? '0' }} - ${{ $maxPrice ?? '∞' }}
                        </span>
                    @endif
                    <a href="{{ route('home') }}" class="ml-2 inline-flex items-center gap-1 rounded-full bg-[#D16666]/10 px-3 py-1.5 text-xs font-medium text-[#D16666] transition-all duration-200 hover:scale-105 hover:bg-[#D16666]/20">
                        <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        Clear all
                    </a>
                </div>
            @endif
        </form>
    </section>

    <!-- Discover Banner -->
    <section class="mb-10">
        <div class="relative overflow-hidden rounded-2xl bg-[#D16666] p-8 shadow-lg">
            <div class="absolute -right-10 -top-10 h-40 w-40 rounded-full bg-white/20 blur-2xl"></div>
            <div class="absolute -bottom-10 -left-10 h-40 w-40 rounded-full bg-white/20 blur-2xl"></div>
            <div class="relative flex items-center gap-6">
                <div class="hidden h-16 w-16 items-center justify-center rounded-2xl bg-white/20 backdrop-blur-sm sm:flex">
                    <svg class="h-8 w-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                    </svg>
                </div>
                <div class="flex-1">
                    <h3 class="text-xl font-bold text-white">Try Discover Mode!</h3>
                    <p class="mt-1 text-white/80">Explore items one by one with filters — save what you like!</p>
                </div>
                <a href="{{ route('swipe') }}" class="rounded-full bg-white px-6 py-3 text-sm font-semibold text-[#D16666] shadow-md transition-all duration-200 hover:scale-105 hover:shadow-lg">
                    Start Exploring
                </a>
            </div>
        </div>
    </section>

    <!-- Listings Section -->
    <section>
        <div class="mb-6 flex items-center justify-between">
            <div>
                <h2 class="text-xl font-semibold text-[#2C4251]">Latest Listings</h2>
                <p class="mt-1 text-sm text-[#C1C1C1]">
                    @if(isset($products) && method_exists($products, 'total'))
                        {{ $products->total() }} items available
                    @endif
                </p>
            </div>
        </div>

        <!-- Product Grid (4-column) -->
        @if(isset($products) && $products->count() > 0)
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach($products as $product)
                    <a href="{{ route('listing.show', $product->id) }}" class="group">
                        <article class="flex h-full flex-col overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-[#C1C1C1]/30 transition-all duration-300 hover:scale-[1.02] hover:shadow-xl hover:ring-[#B6C649]/50">
                            <!-- Image Container (Square) -->
                            <div class="relative aspect-square w-full overflow-hidden bg-zinc-100">
                                @if($product->images && $product->images->count() > 0)
                                    <img 
                                        src="{{ asset('storage/' . $product->images->first()->image_path) }}" 
                                        alt="{{ $product->title }}"
                                        class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-110"
                                    >
                                @else
                                    <div class="flex h-full w-full items-center justify-center">
                                        <svg class="h-12 w-12 text-[#C1C1C1]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                    </div>
                                @endif
                                
                                <!-- Overlay on hover -->
                                <div class="absolute inset-0 bg-gradient-to-t from-[#2C4251]/30 via-transparent to-transparent opacity-0 transition-opacity duration-300 group-hover:opacity-100"></div>
                                
                                <!-- Price Badge -->
                                <div class="absolute right-3 top-3">
                                    <span class="rounded-full bg-white/95 px-3 py-1.5 text-sm font-bold text-[#2C4251] shadow-md backdrop-blur-sm">
                                        ${{ number_format((float) $product->price, 2) }}
                                    </span>
                                </div>

                                <!-- Favorite Button -->
                                <button class="absolute left-3 top-3 flex h-9 w-9 items-center justify-center rounded-full bg-white/95 text-[#C1C1C1] shadow-md backdrop-blur-sm transition-all duration-200 hover:scale-110 hover:bg-white hover:text-[#D16666]">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                                    </svg>
                                </button>

                                <!-- Condition Badge -->
                                @if($product->condition)
                                    <div class="absolute bottom-3 left-3">
                                        <span class="rounded-full bg-white/95 px-2.5 py-1 text-xs font-medium capitalize text-[#2C4251] shadow-sm backdrop-blur-sm">
                                            {{ $product->condition }}
                                        </span>
                                    </div>
                                @endif
                            </div>

                            <div class="flex flex-1 flex-col p-4">
                                <!-- Title -->
                                <h3 class="font-semibold text-[#2C4251] transition-colors group-hover:text-[#B6C649]">
                                    {{ Str::limit($product->title, 35) }}
                                </h3>

                                <!-- Description -->
                                <p class="mt-1.5 line-clamp-2 flex-1 text-sm text-[#C1C1C1]">
                                    {{ Str::limit($product->description ?? 'No description available', 70) }}
                                </p>

                                <!-- Meta Info -->
                                <div class="mt-auto pt-4 flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <div class="flex h-7 w-7 items-center justify-center rounded-full bg-[#2C4251]/10 text-xs font-medium text-[#2C4251]">
                                            {{ substr($product->user?->name ?? 'U', 0, 1) }}
                                        </div>
                                        <span class="text-xs text-[#C1C1C1]">{{ Str::limit($product->user?->name ?? 'Unknown', 10) }}</span>
                                    </div>
                                    @if($product->averageRating())
                                        <div class="flex items-center gap-1">
                                            <svg class="h-4 w-4 text-amber-400" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                            </svg>
                                            <span class="text-xs font-medium text-[#2C4251]">{{ $product->averageRating() }}</span>
                                        </div>
                                    @endif
                                </div>

                                <!-- Tags -->
                                <div class="mt-3 flex flex-wrap gap-1.5">
                                    <span class="rounded-full bg-[#B6C649]/10 px-2.5 py-1 text-xs font-medium text-[#B6C649]">
                                        {{ $product->category?->name ?? 'Uncategorized' }}
                                    </span>
                                    @if($product->location)
                                        <span class="inline-flex items-center gap-1 rounded-full bg-[#C1C1C1]/10 px-2.5 py-1 text-xs font-medium text-[#C1C1C1]">
                                            <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                            </svg>
                                            {{ Str::limit($product->location, 12) }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </article>
                    </a>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-12 flex justify-center">
                {{ $products->links() }}
            </div>
        @else
            <!-- Empty State -->
            <div class="rounded-2xl bg-white p-12 text-center shadow-sm ring-1 ring-[#C1C1C1]/30">
                <div class="mx-auto mb-6 flex h-20 w-20 items-center justify-center rounded-2xl bg-[#C1C1C1]/10">
                    <svg class="h-10 w-10 text-[#C1C1C1]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-[#2C4251]">No listings found</h3>
                <p class="mx-auto mt-2 max-w-md text-[#C1C1C1]">
                    We couldn't find any items matching your criteria. Try adjusting your filters or search terms.
                </p>
                <div class="mt-6 flex justify-center gap-3">
                    <a href="{{ route('home') }}" class="rounded-full bg-[#B6C649] px-6 py-3 text-sm font-semibold text-white shadow-md shadow-[#B6C649]/30 transition-all duration-200 hover:scale-105 hover:shadow-lg">
                        Clear Filters
                    </a>
                    <a href="{{ route('listing.create') }}" class="rounded-full bg-white px-6 py-3 text-sm font-semibold text-[#2C4251] ring-1 ring-[#C1C1C1]/50 transition-all duration-200 hover:scale-105 hover:shadow-md">
                        Create Listing
                    </a>
                </div>
            </div>
        @endif
    </section>
</div>
