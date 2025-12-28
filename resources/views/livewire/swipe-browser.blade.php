<div class="min-h-screen bg-gradient-to-br from-[#C1C1C1]/10 via-white to-[#D16666]/5">
    <div class="mx-auto max-w-2xl px-4 py-6">
        
        <!-- Header Section -->
        <div class="mb-6 flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-[#2C4251]">
                    <span class="bg-gradient-to-r from-[#D16666] to-rose-400 bg-clip-text text-transparent">Swiply</span>
                </h1>
                <p class="text-sm text-[#C1C1C1]">Find your next treasure</p>
            </div>
            <div class="flex items-center gap-2 sm:gap-3">
                <!-- Stats - Compact on mobile, expanded on desktop -->
                @auth
                <div class="flex items-center gap-2 sm:gap-4 rounded-full bg-white px-3 sm:px-4 py-1.5 sm:py-2 shadow-md ring-1 ring-[#C1C1C1]/30">
                    <div class="flex items-center gap-1 sm:gap-1.5">
                        <div class="flex h-5 w-5 sm:h-6 sm:w-6 items-center justify-center rounded-full bg-[#2C4251]/10 text-[#2C4251]">
                            <svg class="h-3 w-3 sm:h-3.5 sm:w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </div>
                        <span class="text-xs sm:text-sm font-medium text-[#2C4251]">{{ $viewedCount }}</span>
                    </div>
                    <div class="h-3 sm:h-4 w-px bg-[#C1C1C1]/50"></div>
                    <div class="flex items-center gap-1 sm:gap-1.5">
                        <div class="flex h-5 w-5 sm:h-6 sm:w-6 items-center justify-center rounded-full bg-[#B6C649]/20 text-[#B6C649]">
                            <svg class="h-3 w-3 sm:h-3.5 sm:w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                            </svg>
                        </div>
                        <span class="text-xs sm:text-sm font-medium text-[#2C4251]">{{ $savedCount }}</span>
                    </div>
                </div>
                @endauth
                
                <!-- Filter Button -->
                <button 
                    wire:click="toggleFilters"
                    class="flex h-10 w-10 items-center justify-center rounded-full bg-white shadow-md ring-1 ring-[#C1C1C1]/30 transition-all duration-200 hover:bg-[#D16666]/10 hover:ring-[#D16666]/30 {{ $showFilters ? 'bg-[#D16666]/20 ring-[#D16666]/50 text-[#D16666]' : 'text-[#C1C1C1]' }}"
                >
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Filters Panel -->
        @if($showFilters)
        <div 
            x-data="{ show: true }"
            x-show="show"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 -translate-y-4"
            x-transition:enter-end="opacity-100 translate-y-0"
            class="mb-6 rounded-2xl bg-white p-5 shadow-lg ring-1 ring-silver/30"
        >
            <div class="mb-4 flex items-center justify-between">
                <h3 class="font-semibold text-jet">Filter Items</h3>
                <button wire:click="clearFilters" class="text-sm text-rose hover:text-rose/80">Clear all</button>
            </div>
            
            <div class="grid gap-4 sm:grid-cols-2">
                <!-- Category -->
                <div>
                    <label class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate">Category</label>
                    <select wire:model="selectedCategory" class="w-full rounded-xl border-0 bg-zinc-50 py-2.5 px-3 text-sm text-jet ring-1 ring-silver/50 focus:bg-white focus:ring-2 focus:ring-lavender">
                        <option value="">All Categories</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->slug }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                
                <!-- Condition -->
                <div>
                    <label class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate">Condition</label>
                    <select wire:model="selectedCondition" class="w-full rounded-xl border-0 bg-zinc-50 py-2.5 px-3 text-sm text-jet ring-1 ring-silver/50 focus:bg-white focus:ring-2 focus:ring-lavender">
                        <option value="">Any Condition</option>
                        <option value="new">New</option>
                        <option value="used">Used</option>
                        <option value="refurbished">Refurbished</option>
                    </select>
                </div>
                
                <!-- Price Range -->
                <div>
                    <label class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate">Price Range</label>
                    <div class="flex gap-2">
                        <input wire:model="minPrice" type="number" placeholder="Min" class="w-full rounded-xl border-0 bg-zinc-50 py-2.5 px-3 text-sm text-jet ring-1 ring-silver/50 focus:bg-white focus:ring-2 focus:ring-lavender">
                        <input wire:model="maxPrice" type="number" placeholder="Max" class="w-full rounded-xl border-0 bg-zinc-50 py-2.5 px-3 text-sm text-jet ring-1 ring-silver/50 focus:bg-white focus:ring-2 focus:ring-lavender">
                    </div>
                </div>
                
                <!-- Location -->
                <div>
                    <label class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate">Location</label>
                    <input wire:model="location" type="text" placeholder="City or area..." class="w-full rounded-xl border-0 bg-zinc-50 py-2.5 px-3 text-sm text-jet ring-1 ring-silver/50 focus:bg-white focus:ring-2 focus:ring-lavender">
                </div>
            </div>
            
            <!-- Location Range Selector -->
            <div class="mt-4">
                <label class="mb-2 block text-xs font-medium uppercase tracking-wide text-slate">Location Range</label>
                <div class="flex flex-wrap gap-2">
                    <button 
                        wire:click="$set('locationRange', '')"
                        class="rounded-full px-4 py-2 text-sm font-medium transition-all {{ $locationRange === '' ? 'bg-gradient-to-r from-sky to-mint text-white shadow-md' : 'bg-zinc-100 text-slate hover:bg-zinc-200' }}"
                    >
                        Any Distance
                    </button>
                    <button 
                        wire:click="$set('locationRange', 'exact')"
                        class="rounded-full px-4 py-2 text-sm font-medium transition-all {{ $locationRange === 'exact' ? 'bg-gradient-to-r from-sky to-mint text-white shadow-md' : 'bg-zinc-100 text-slate hover:bg-zinc-200' }}"
                    >
                        Exact Match
                    </button>
                    <button 
                        wire:click="$set('locationRange', 'nearby')"
                        class="rounded-full px-4 py-2 text-sm font-medium transition-all {{ $locationRange === 'nearby' ? 'bg-gradient-to-r from-sky to-mint text-white shadow-md' : 'bg-zinc-100 text-slate hover:bg-zinc-200' }}"
                    >
                        Nearby (~10km)
                    </button>
                    <button 
                        wire:click="$set('locationRange', 'city')"
                        class="rounded-full px-4 py-2 text-sm font-medium transition-all {{ $locationRange === 'city' ? 'bg-gradient-to-r from-sky to-mint text-white shadow-md' : 'bg-zinc-100 text-slate hover:bg-zinc-200' }}"
                    >
                        Same City
                    </button>
                    <button 
                        wire:click="$set('locationRange', 'region')"
                        class="rounded-full px-4 py-2 text-sm font-medium transition-all {{ $locationRange === 'region' ? 'bg-gradient-to-r from-sky to-mint text-white shadow-md' : 'bg-zinc-100 text-slate hover:bg-zinc-200' }}"
                    >
                        Same Region
                    </button>
                </div>
            </div>
            
            <div class="mt-4 flex gap-2">
                <button wire:click="applyFilters" class="flex-1 rounded-xl bg-gradient-to-r from-lavender to-sky py-2.5 text-sm font-semibold text-white shadow-md transition-all hover:shadow-lg">
                    Apply Filters
                </button>
            </div>
        </div>
        @endif

        <!-- Active Filters Pills -->
        @if($selectedCategory || $selectedCondition || $minPrice || $maxPrice || $location || $locationRange)
        <div class="mb-4 flex flex-wrap gap-2">
            @if($selectedCategory)
                <span class="inline-flex items-center gap-1 rounded-full bg-lavender/10 px-3 py-1 text-xs font-medium text-lavender">
                    {{ $selectedCategory }}
                    <button wire:click="$set('selectedCategory', '')" class="ml-1 hover:text-lavender/70">&times;</button>
                </span>
            @endif
            @if($selectedCondition)
                <span class="inline-flex items-center gap-1 rounded-full bg-mint/10 px-3 py-1 text-xs font-medium text-mint">
                    {{ ucfirst($selectedCondition) }}
                    <button wire:click="$set('selectedCondition', '')" class="ml-1 hover:text-mint/70">&times;</button>
                </span>
            @endif
            @if($minPrice || $maxPrice)
                <span class="inline-flex items-center gap-1 rounded-full bg-gold/10 px-3 py-1 text-xs font-medium text-gold">
                    ${{ $minPrice ?: '0' }} - ${{ $maxPrice ?: '∞' }}
                    <button wire:click="$set('minPrice', ''); $set('maxPrice', '')" class="ml-1 hover:text-gold/70">&times;</button>
                </span>
            @endif
            @if($location)
                <span class="inline-flex items-center gap-1 rounded-full bg-sky/10 px-3 py-1 text-xs font-medium text-sky">
                    {{ $location }}
                    <button wire:click="$set('location', '')" class="ml-1 hover:text-sky/70">&times;</button>
                </span>
            @endif
            @if($locationRange)
                <span class="inline-flex items-center gap-1 rounded-full bg-coral/10 px-3 py-1 text-xs font-medium text-coral">
                    @switch($locationRange)
                        @case('exact') Exact Match @break
                        @case('nearby') Nearby @break
                        @case('city') Same City @break
                        @case('region') Same Region @break
                    @endswitch
                    <button wire:click="$set('locationRange', '')" class="ml-1 hover:text-coral/70">&times;</button>
                </span>
            @endif
        </div>
        @endif

        @if($noMoreItems)
            <!-- No More Items State -->
            <div class="flex flex-col items-center justify-center rounded-3xl bg-white p-12 text-center shadow-xl ring-1 ring-silver/30">
                <div class="mb-6 flex h-24 w-24 items-center justify-center rounded-full bg-gradient-to-br from-lavender/20 to-sky/20">
                    <svg class="h-12 w-12 text-lavender" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                    </svg>
                </div>
                <h2 class="text-2xl font-bold text-jet">All caught up!</h2>
                <p class="mt-2 max-w-sm text-slate">You've explored all available items. Skipped items will cycle back soon.</p>
                <div class="mt-8 flex flex-wrap justify-center gap-3">
                    <a href="{{ route('home') }}" class="rounded-full bg-gradient-to-r from-coral to-rose px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-coral/30 transition-all hover:shadow-xl">
                        Browse All Listings
                    </a>
                    <a href="{{ route('dashboard') }}" class="rounded-full bg-white px-6 py-3 text-sm font-semibold text-jet ring-1 ring-silver/50 transition-all hover:bg-zinc-50">
                        View Saved Items
                    </a>
                </div>
            </div>
        @else
            <!-- Swipe Card -->
            <div 
                x-data="discoverCard()"
                x-on:swiped.window="onSwiped($event.detail)"
                class="relative"
            >
                <!-- Card Stack Effect -->
                <div class="absolute inset-x-4 top-4 h-full rounded-3xl bg-lavender/10 blur-sm"></div>
                <div class="absolute inset-x-2 top-2 h-full rounded-3xl bg-sky/10 blur-sm"></div>
                
                <!-- Main Card -->
                <div 
                    x-ref="card"
                    x-on:mousedown="startDrag($event)"
                    x-on:touchstart.passive="startDrag($event)"
                    :style="cardStyle"
                    class="relative cursor-grab overflow-hidden rounded-3xl bg-white shadow-2xl ring-1 ring-silver/20 transition-shadow active:cursor-grabbing"
                    :class="cardBorderClass"
                >
                    <!-- Swipe Indicators -->
                    <div 
                        x-show="deltaX > 50" 
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 scale-75"
                        x-transition:enter-end="opacity-100 scale-100"
                        class="absolute right-4 top-4 z-20 flex items-center gap-2 rounded-full bg-gradient-to-r from-mint to-lime px-5 py-2.5 text-sm font-bold text-white shadow-lg"
                    >
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                        </svg>
                        SAVE
                    </div>
                    <div 
                        x-show="deltaX < -50" 
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 scale-75"
                        x-transition:enter-end="opacity-100 scale-100"
                        class="absolute left-4 top-4 z-20 flex items-center gap-2 rounded-full bg-gradient-to-r from-slate to-jet px-5 py-2.5 text-sm font-bold text-white shadow-lg"
                    >
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 5l7 7-7 7M5 5l7 7-7 7"/>
                        </svg>
                        SKIP
                    </div>

                    <!-- Image -->
                    <div class="relative aspect-[4/5] w-full overflow-hidden bg-gradient-to-br from-zinc-100 to-zinc-50">
                        @if($currentListing->images->count() > 0)
                            <img 
                                src="{{ asset('storage/' . $currentListing->images->first()->image_path) }}" 
                                alt="{{ $currentListing->title }}"
                                class="h-full w-full object-cover"
                                draggable="false"
                            >
                        @else
                            <div class="flex h-full w-full flex-col items-center justify-center">
                                <svg class="h-20 w-20 text-silver" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <span class="mt-2 text-sm text-slate">No image</span>
                            </div>
                        @endif
                        
                        <!-- Price Badge -->
                        <div class="absolute bottom-4 right-4 z-10">
                            <span class="rounded-2xl bg-white/95 px-4 py-2 text-lg font-bold text-jet shadow-lg backdrop-blur-sm">
                                ${{ number_format($currentListing->price, 2) }}
                            </span>
                        </div>
                        
                        <!-- Gradient Overlay -->
                        <div class="absolute inset-x-0 bottom-0 h-32 bg-gradient-to-t from-black/40 to-transparent"></div>
                    </div>

                    <!-- Content -->
                    <div class="relative -mt-8 rounded-t-3xl bg-white p-6">
                        <h2 class="text-xl font-bold text-jet">{{ $currentListing->title }}</h2>

                        <div class="mt-3 flex flex-wrap gap-2">
                            <span class="rounded-full bg-lavender/10 px-3 py-1 text-xs font-medium text-lavender">
                                {{ $currentListing->category?->name ?? 'Uncategorized' }}
                            </span>
                            <span class="rounded-full bg-mint/10 px-3 py-1 text-xs font-medium capitalize text-mint">
                                {{ $currentListing->condition ?? 'used' }}
                            </span>
                            @if($currentListing->location)
                                <span class="inline-flex items-center gap-1 rounded-full bg-sky/10 px-3 py-1 text-xs font-medium text-sky">
                                    <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    </svg>
                                    {{ $currentListing->location }}
                                </span>
                            @endif
                        </div>

                        <p class="mt-3 line-clamp-2 text-sm text-slate">
                            {{ $currentListing->description }}
                        </p>

                        <div class="mt-4 flex items-center justify-between border-t border-silver/20 pt-4">
                            <div class="flex items-center gap-2">
                                <div class="flex h-8 w-8 items-center justify-center rounded-full bg-gradient-to-br from-coral/20 to-rose/20 text-xs font-bold text-coral">
                                    {{ $currentListing->user?->initials() ?? '?' }}
                                </div>
                                <span class="text-sm font-medium text-jet">{{ $currentListing->user?->name ?? 'Unknown' }}</span>
                            </div>
                            <a href="{{ route('listing.show', $currentListing->id) }}?from=swiply" class="text-sm font-medium text-lavender hover:text-lavender/80">
                                View Details →
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="mt-8 flex items-center justify-center gap-5">
                    <!-- Skip Button -->
                    <button 
                        x-on:click="animateSwipe('left')"
                        class="group flex h-16 w-16 items-center justify-center rounded-full bg-white shadow-lg ring-1 ring-silver/30 transition-all duration-300 hover:scale-110 hover:bg-slate/5 hover:shadow-xl active:scale-95"
                    >
                        <svg class="h-7 w-7 text-slate transition-colors group-hover:text-jet" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>

                    <!-- Info Button -->
                    <a 
                        href="{{ route('listing.show', $currentListing->id) }}?from=swiply"
                        class="flex h-12 w-12 items-center justify-center rounded-full bg-white shadow-md ring-1 ring-silver/30 transition-all duration-300 hover:scale-110 hover:bg-sky/5 hover:ring-sky/30"
                    >
                        <svg class="h-5 w-5 text-sky" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </a>

                    <!-- Save Button -->
                    <button 
                        x-on:click="animateSwipe('right')"
                        class="group flex h-16 w-16 items-center justify-center rounded-full bg-gradient-to-br from-mint to-lime shadow-lg shadow-mint/30 transition-all duration-300 hover:scale-110 hover:shadow-xl active:scale-95"
                    >
                        <svg class="h-7 w-7 text-white" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                        </svg>
                    </button>
                </div>
            </div>
        @endif

        <!-- Instructions -->
        <div class="mt-8 text-center space-y-2">
            <p class="text-sm text-slate">Drag card or use buttons • Save items you like</p>
            <div class="flex items-center justify-center gap-4 text-xs text-silver">
                <span class="inline-flex items-center gap-1">
                    <kbd class="rounded bg-white px-1.5 py-0.5 font-mono text-[10px] shadow ring-1 ring-silver/30">←</kbd>
                    <span>Skip</span>
                </span>
                <span class="inline-flex items-center gap-1">
                    <kbd class="rounded bg-white px-1.5 py-0.5 font-mono text-[10px] shadow ring-1 ring-silver/30">→</kbd>
                    <span>Save</span>
                </span>
            </div>
        </div>
    </div>

    <!-- Message Modal -->
    @if($showMessageModal && $likedProduct)
    <div 
        x-data="{ show: true }"
        x-show="show"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        class="fixed inset-0 z-50 flex items-center justify-center bg-jet/50 backdrop-blur-sm p-4"
    >
        <div 
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-90"
            x-transition:enter-end="opacity-100 scale-100"
            class="w-full max-w-md rounded-3xl bg-white p-6 shadow-2xl"
        >
            <div class="text-center">
                <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-gradient-to-br from-mint/20 to-lime/20">
                    <svg class="h-8 w-8 text-mint" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-jet">Item Saved!</h3>
                <p class="mt-2 text-sm text-slate">Would you like to message the seller about this item?</p>
                
                <div class="mt-4 rounded-xl bg-zinc-50 p-3">
                    <div class="flex items-center gap-3">
                        @if($likedProduct->images->count() > 0)
                            <img src="{{ asset('storage/' . $likedProduct->images->first()->image_path) }}" class="h-16 w-16 rounded-lg object-cover">
                        @endif
                        <div class="flex-1 text-left">
                            <p class="font-medium text-jet">{{ Str::limit($likedProduct->title, 30) }}</p>
                            <p class="text-sm font-bold text-coral">${{ number_format($likedProduct->price, 2) }}</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="mt-6 flex flex-col gap-2">
                <a 
                    href="{{ route('conversation', ['user' => $likedProduct->user_id, 'listing' => $likedProduct->id]) }}"
                    wire:navigate
                    class="flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-coral to-rose py-3 text-sm font-semibold text-white shadow-md transition-all hover:shadow-lg"
                >
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                    </svg>
                    Message Seller
                </a>
                <button 
                    wire:click="continueWithoutMessage"
                    class="rounded-xl py-3 text-sm font-medium text-slate transition-colors hover:bg-zinc-50"
                >
                    Continue Browsing
                </button>
            </div>
        </div>
    </div>
    @endif
</div>

@script
<script>
    Alpine.data('discoverCard', () => ({
        isDragging: false,
        startX: 0,
        startY: 0,
        deltaX: 0,
        deltaY: 0,
        isAnimating: false,
        velocityX: 0,
        lastX: 0,
        lastTime: 0,
        animationFrame: null,

        init() {
            // Keyboard shortcuts
            document.addEventListener('keydown', (e) => {
                if (this.isAnimating) return;
                if (e.key === 'ArrowLeft' || e.key === 'a') {
                    e.preventDefault();
                    this.animateSwipe('left');
                } else if (e.key === 'ArrowRight' || e.key === 'd') {
                    e.preventDefault();
                    this.animateSwipe('right');
                }
            });
        },

        get cardStyle() {
            if (this.isAnimating) return '';
            if (!this.isDragging && this.deltaX === 0) return '';
            
            // Smoother rotation and scale based on drag distance
            const maxRotation = 15;
            const rotationProgress = Math.min(Math.abs(this.deltaX) / 150, 1);
            const rotate = Math.sign(this.deltaX) * rotationProgress * maxRotation;
            
            // Subtle scale effect
            const scale = 1 - rotationProgress * 0.03;
            
            // Add slight Y offset for more natural feel
            const yOffset = Math.abs(this.deltaX) * 0.05;
            
            return `transform: translateX(${this.deltaX}px) translateY(${yOffset}px) rotate(${rotate}deg) scale(${scale}); will-change: transform;`;
        },

        get cardBorderClass() {
            const threshold = 60;
            if (this.deltaX > threshold) return 'ring-4 ring-mint/60 shadow-mint/20';
            if (this.deltaX < -threshold) return 'ring-4 ring-rose/40 shadow-rose/20';
            return '';
        },

        get swipeProgress() {
            // Returns 0-1 based on how close to swiping
            return Math.min(Math.abs(this.deltaX) / 100, 1);
        },

        startDrag(e) {
            if (this.isAnimating) return;
            
            // Prevent default to avoid text selection
            if (e.type === 'mousedown') e.preventDefault();
            
            this.isDragging = true;
            const point = e.touches ? e.touches[0] : e;
            this.startX = point.clientX;
            this.startY = point.clientY;
            this.lastX = point.clientX;
            this.lastTime = Date.now();
            this.velocityX = 0;

            const onDrag = this.onDrag.bind(this);
            const endDrag = this.endDrag.bind(this);

            document.addEventListener('mousemove', onDrag);
            document.addEventListener('mouseup', endDrag);
            document.addEventListener('touchmove', onDrag, { passive: false });
            document.addEventListener('touchend', endDrag);

            this._onDrag = onDrag;
            this._endDrag = endDrag;
        },

        onDrag(e) {
            if (!this.isDragging) return;
            
            // Prevent scrolling while swiping
            if (e.cancelable) e.preventDefault();
            
            const point = e.touches ? e.touches[0] : e;
            const currentX = point.clientX;
            const currentTime = Date.now();
            
            // Calculate velocity for momentum
            const dt = currentTime - this.lastTime;
            if (dt > 0) {
                this.velocityX = (currentX - this.lastX) / dt * 16; // Normalize to ~60fps
            }
            
            this.lastX = currentX;
            this.lastTime = currentTime;
            
            this.deltaX = currentX - this.startX;
            this.deltaY = point.clientY - this.startY;
        },

        endDrag() {
            this.isDragging = false;
            document.removeEventListener('mousemove', this._onDrag);
            document.removeEventListener('mouseup', this._endDrag);
            document.removeEventListener('touchmove', this._onDrag);
            document.removeEventListener('touchend', this._endDrag);

            // Use velocity for faster/more responsive swipes
            const velocityThreshold = 5;
            const distanceThreshold = 80;
            
            const shouldSwipeRight = this.deltaX > distanceThreshold || (this.deltaX > 30 && this.velocityX > velocityThreshold);
            const shouldSwipeLeft = this.deltaX < -distanceThreshold || (this.deltaX < -30 && this.velocityX < -velocityThreshold);

            if (shouldSwipeRight) {
                this.animateSwipe('right');
            } else if (shouldSwipeLeft) {
                this.animateSwipe('left');
            } else {
                this.springBack();
            }
        },

        springBack() {
            // Smooth spring animation back to center
            const card = this.$refs.card;
            card.style.transition = 'transform 0.5s cubic-bezier(0.34, 1.56, 0.64, 1)';
            card.style.transform = '';
            
            setTimeout(() => {
                card.style.transition = '';
                this.deltaX = 0;
                this.deltaY = 0;
            }, 500);
        },

        animateSwipe(direction) {
            if (this.isAnimating) return;
            this.isAnimating = true;
            
            const card = this.$refs.card;
            
            // Calculate exit position based on velocity for more natural feel
            const baseDistance = 600;
            const velocityBoost = Math.abs(this.velocityX) * 20;
            const targetX = direction === 'right' ? baseDistance + velocityBoost : -(baseDistance + velocityBoost);
            const rotation = direction === 'right' ? 25 : -25;
            
            // Faster, snappier animation with bounce
            card.style.transition = 'transform 0.35s cubic-bezier(0.4, 0, 0.2, 1), opacity 0.25s ease-out';
            card.style.transform = `translateX(${targetX}px) rotate(${rotation}deg) scale(0.9)`;
            card.style.opacity = '0';
            
            // Trigger haptic feedback if available
            if (navigator.vibrate) {
                navigator.vibrate(direction === 'right' ? [30, 20, 30] : 20);
            }
            
            // Show visual feedback
            this.showSwipeFeedback(direction);
            
            setTimeout(() => {
                if (direction === 'right') {
                    this.$wire.swipeRight();
                } else {
                    this.$wire.swipeLeft();
                }
            }, 280);
        },

        showSwipeFeedback(direction) {
            // Create floating particles for visual feedback
            if (direction === 'right') {
                this.createParticles('save');
            }
        },

        createParticles(type) {
            const colors = type === 'save' ? ['#B6C649', '#8ED6B4', '#B6C649'] : ['#C1C1C1', '#9CA3AF'];
            const container = this.$refs.card?.parentElement;
            if (!container) return;
            
            for (let i = 0; i < 8; i++) {
                const particle = document.createElement('div');
                particle.className = 'absolute pointer-events-none';
                particle.style.cssText = `
                    width: 10px;
                    height: 10px;
                    background: ${colors[i % colors.length]};
                    border-radius: 50%;
                    left: 50%;
                    top: 40%;
                    z-index: 100;
                `;
                container.appendChild(particle);
                
                const angle = (i / 8) * Math.PI * 2;
                const distance = 80 + Math.random() * 60;
                const x = Math.cos(angle) * distance;
                const y = Math.sin(angle) * distance;
                
                particle.animate([
                    { transform: 'translate(-50%, -50%) scale(1)', opacity: 1 },
                    { transform: `translate(calc(-50% + ${x}px), calc(-50% + ${y}px)) scale(0)`, opacity: 0 }
                ], {
                    duration: 600,
                    easing: 'cubic-bezier(0, 0.5, 0.5, 1)'
                }).onfinish = () => particle.remove();
            }
        },

        onSwiped(detail) {
            setTimeout(() => {
                this.resetCard();
            }, 50);
        },

        resetCard() {
            this.deltaX = 0;
            this.deltaY = 0;
            this.velocityX = 0;
            this.isAnimating = false;
            
            const card = this.$refs.card;
            if (card) {
                // Quick fade-in for new card
                card.style.transition = 'none';
                card.style.transform = 'scale(0.95) translateY(20px)';
                card.style.opacity = '0';
                
                // Force reflow
                card.offsetHeight;
                
                card.style.transition = 'transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1), opacity 0.3s ease-out';
                card.style.transform = '';
                card.style.opacity = '1';
                
                setTimeout(() => {
                    card.style.transition = '';
                }, 300);
            }
        },

        resetPosition() {
            this.deltaX = 0;
            this.deltaY = 0;
        }
    }));
</script>
@endscript
