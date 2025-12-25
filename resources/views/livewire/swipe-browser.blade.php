<div class="mx-auto max-w-lg px-4 py-8">
    <div class="mb-6 text-center">
        <h1 class="text-2xl font-bold">Swipe Mode</h1>
        <p class="mt-1 text-sm text-gray-600">Swipe right to save, left to skip</p>
    </div>

    @if($noMoreItems)
        <!-- No More Items State -->
        <div class="flex flex-col items-center justify-center rounded-2xl border-2 border-dashed border-gray-300 bg-gray-50 p-12 text-center">
            <svg class="h-16 w-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <h2 class="mt-4 text-xl font-semibold text-gray-900">No more items!</h2>
            <p class="mt-2 text-gray-600">You've seen all available listings. Check back later for new items.</p>
            <div class="mt-6 flex gap-3">
                <a href="{{ route('home') }}" class="rounded-lg bg-gray-900 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-800">
                    Browse Listings
                </a>
                <a href="{{ route('dashboard') }}" class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                    View Favourites
                </a>
            </div>
        </div>
    @else
        <!-- Swipe Card -->
        <div 
            x-data="swipeCard()"
            x-on:swiped.window="resetPosition()"
            class="relative"
        >
            <!-- Card -->
            <div 
                x-ref="card"
                x-on:mousedown="startDrag($event)"
                x-on:touchstart="startDrag($event)"
                :style="cardStyle"
                :class="cardClass"
                class="relative cursor-grab overflow-hidden rounded-2xl border bg-white shadow-lg transition-shadow hover:shadow-xl active:cursor-grabbing"
            >
                <!-- Swipe Indicators -->
                <div 
                    x-show="deltaX > 50" 
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 scale-90"
                    x-transition:enter-end="opacity-100 scale-100"
                    class="absolute right-4 top-4 z-10 rounded-full bg-green-500 px-4 py-2 text-sm font-bold text-white shadow-lg"
                >
                    LIKE ❤️
                </div>
                <div 
                    x-show="deltaX < -50" 
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 scale-90"
                    x-transition:enter-end="opacity-100 scale-100"
                    class="absolute left-4 top-4 z-10 rounded-full bg-red-500 px-4 py-2 text-sm font-bold text-white shadow-lg"
                >
                    SKIP ✕
                </div>

                <!-- Image -->
                <div class="aspect-[3/4] w-full bg-gray-100">
                    @if($currentListing->images->count() > 0)
                        <img 
                            src="{{ asset('storage/' . $currentListing->images->first()->image_path) }}" 
                            alt="{{ $currentListing->title }}"
                            class="h-full w-full object-cover"
                            draggable="false"
                        >
                    @else
                        <div class="flex h-full w-full items-center justify-center">
                            <svg class="h-20 w-20 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                    @endif
                </div>

                <!-- Content -->
                <div class="p-5">
                    <div class="flex items-start justify-between gap-3">
                        <h2 class="text-xl font-bold text-gray-900">{{ $currentListing->title }}</h2>
                        <span class="shrink-0 rounded-full bg-gray-900 px-3 py-1 text-sm font-bold text-white">
                            ${{ number_format($currentListing->price, 2) }}
                        </span>
                    </div>

                    <div class="mt-2 flex flex-wrap gap-2">
                        <span class="rounded-full bg-gray-100 px-2 py-1 text-xs text-gray-600">
                            {{ $currentListing->category?->name ?? 'No category' }}
                        </span>
                        <span class="rounded-full bg-gray-100 px-2 py-1 text-xs capitalize text-gray-600">
                            {{ $currentListing->condition ?? 'used' }}
                        </span>
                        @if($currentListing->location)
                            <span class="rounded-full bg-gray-100 px-2 py-1 text-xs text-gray-600">
                                📍 {{ $currentListing->location }}
                            </span>
                        @endif
                    </div>

                    <p class="mt-3 line-clamp-2 text-sm text-gray-600">
                        {{ $currentListing->description }}
                    </p>

                    <div class="mt-3 flex items-center gap-2 text-sm text-gray-500">
                        <div class="flex h-6 w-6 items-center justify-center rounded-full bg-gray-200 text-xs font-medium">
                            {{ $currentListing->user?->initials() ?? '?' }}
                        </div>
                        <span>{{ $currentListing->user?->name ?? 'Unknown' }}</span>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="mt-6 flex items-center justify-center gap-6">
                <button 
                    x-on:click="$wire.swipeLeft()"
                    class="flex h-16 w-16 items-center justify-center rounded-full border-2 border-red-200 bg-white text-red-500 shadow-lg transition hover:scale-110 hover:bg-red-50 hover:shadow-xl active:scale-95"
                >
                    <svg class="h-8 w-8" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>

                <a 
                    href="{{ route('listing.show', $currentListing->id) }}"
                    class="flex h-12 w-12 items-center justify-center rounded-full border-2 border-gray-200 bg-white text-gray-500 shadow transition hover:scale-110 hover:bg-gray-50"
                    title="View Details"
                >
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </a>

                <button 
                    x-on:click="$wire.swipeRight()"
                    class="flex h-16 w-16 items-center justify-center rounded-full border-2 border-green-200 bg-white text-green-500 shadow-lg transition hover:scale-110 hover:bg-green-50 hover:shadow-xl active:scale-95"
                >
                    <svg class="h-8 w-8" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"></path>
                    </svg>
                </button>
            </div>
        </div>
    @endif

    <!-- Instructions -->
    <div class="mt-8 text-center text-xs text-gray-400">
        <p>Drag card or use buttons • Right = Save to favourites • Left = Skip</p>
    </div>
</div>

@script
<script>
    Alpine.data('swipeCard', () => ({
        isDragging: false,
        startX: 0,
        startY: 0,
        deltaX: 0,
        deltaY: 0,

        get cardStyle() {
            if (!this.isDragging && this.deltaX === 0) return '';
            const rotate = this.deltaX * 0.1;
            return `transform: translateX(${this.deltaX}px) rotate(${rotate}deg);`;
        },

        get cardClass() {
            if (this.deltaX > 100) return 'border-green-400';
            if (this.deltaX < -100) return 'border-red-400';
            return '';
        },

        startDrag(e) {
            this.isDragging = true;
            const point = e.touches ? e.touches[0] : e;
            this.startX = point.clientX;
            this.startY = point.clientY;

            document.addEventListener('mousemove', this.onDrag.bind(this));
            document.addEventListener('mouseup', this.endDrag.bind(this));
            document.addEventListener('touchmove', this.onDrag.bind(this));
            document.addEventListener('touchend', this.endDrag.bind(this));
        },

        onDrag(e) {
            if (!this.isDragging) return;
            const point = e.touches ? e.touches[0] : e;
            this.deltaX = point.clientX - this.startX;
            this.deltaY = point.clientY - this.startY;
        },

        endDrag() {
            this.isDragging = false;
            document.removeEventListener('mousemove', this.onDrag);
            document.removeEventListener('mouseup', this.endDrag);
            document.removeEventListener('touchmove', this.onDrag);
            document.removeEventListener('touchend', this.endDrag);

            if (this.deltaX > 100) {
                this.$wire.swipeRight();
            } else if (this.deltaX < -100) {
                this.$wire.swipeLeft();
            } else {
                this.resetPosition();
            }
        },

        resetPosition() {
            this.deltaX = 0;
            this.deltaY = 0;
        }
    }));
</script>
@endscript
