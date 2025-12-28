<div class="min-h-screen bg-gradient-to-b from-[#C1C1C1]/10 to-white">
    <div class="mx-auto max-w-3xl px-6 py-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-[#2C4251]">Sell Your Item</h1>
            <p class="mt-1 text-[#C1C1C1]">Fill in the details below to list your item for sale</p>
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

        <form wire:submit="save" class="space-y-6">
            <!-- Item Details Card -->
            <div class="rounded-2xl bg-white p-6 shadow-lg ring-1 ring-[#C1C1C1]/20">
                <div class="mb-4 flex items-center gap-2">
                    <div class="flex h-8 w-8 items-center justify-center rounded-full bg-[#B6C649] text-sm font-bold text-white">1</div>
                    <h2 class="text-lg font-semibold text-[#2C4251]">Item Details</h2>
                </div>

                <div class="space-y-4">
                    <!-- Title -->
                    <div>
                        <label for="title" class="block text-sm font-medium text-[#2C4251]">Title *</label>
                        <input type="text" id="title" wire:model="title" placeholder="e.g., iPhone 12 Pro Max 256GB"
                            class="mt-1 w-full rounded-xl border-0 bg-[#C1C1C1]/10 px-4 py-3 text-[#2C4251] ring-1 ring-[#C1C1C1]/30 transition-all placeholder:text-[#C1C1C1] focus:bg-white focus:ring-2 focus:ring-[#B6C649] focus:outline-none @error('title') ring-[#D16666] @enderror">
                        @error('title') <p class="mt-1 text-sm text-[#D16666]">{{ $message }}</p> @enderror
                    </div>

                    <!-- Description -->
                    <div>
                        <label for="description" class="block text-sm font-medium text-[#2C4251]">Description *</label>
                        <textarea id="description" wire:model="description" rows="4" placeholder="Describe your item in detail..."
                            class="mt-1 w-full rounded-xl border-0 bg-[#C1C1C1]/10 px-4 py-3 text-[#2C4251] ring-1 ring-[#C1C1C1]/30 transition-all placeholder:text-[#C1C1C1] focus:bg-white focus:ring-2 focus:ring-[#B6C649] focus:outline-none @error('description') ring-[#D16666] @enderror"></textarea>
                        @error('description') <p class="mt-1 text-sm text-[#D16666]">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            <!-- Pricing & Category Card -->
            <div class="rounded-2xl bg-white p-6 shadow-lg ring-1 ring-[#C1C1C1]/20">
                <div class="mb-4 flex items-center gap-2">
                    <div class="flex h-8 w-8 items-center justify-center rounded-full bg-[#D16666] text-sm font-bold text-white">2</div>
                    <h2 class="text-lg font-semibold text-[#2C4251]">Pricing & Category</h2>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <!-- Price -->
                    <div>
                        <label for="price" class="block text-sm font-medium text-[#2C4251]">Price ($) *</label>
                        <input type="number" id="price" wire:model="price" step="0.01" min="0" placeholder="0.00"
                            class="mt-1 w-full rounded-xl border-0 bg-[#C1C1C1]/10 px-4 py-3 text-[#2C4251] ring-1 ring-[#C1C1C1]/30 transition-all placeholder:text-[#C1C1C1] focus:bg-white focus:ring-2 focus:ring-[#B6C649] focus:outline-none @error('price') ring-[#D16666] @enderror">
                        @error('price') <p class="mt-1 text-sm text-[#D16666]">{{ $message }}</p> @enderror
                    </div>

                    <!-- Category -->
                    <div>
                        <label for="category_id" class="block text-sm font-medium text-[#2C4251]">Category *</label>
                        <select id="category_id" wire:model="category_id"
                            class="mt-1 w-full rounded-xl border-0 bg-[#C1C1C1]/10 px-4 py-3 text-[#2C4251] ring-1 ring-[#C1C1C1]/30 transition-all focus:bg-white focus:ring-2 focus:ring-[#B6C649] focus:outline-none @error('category_id') ring-[#D16666] @enderror">
                            <option value="">Select a category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id') <p class="mt-1 text-sm text-[#D16666]">{{ $message }}</p> @enderror
                    </div>

                    <!-- Condition -->
                    <div>
                        <label for="condition" class="block text-sm font-medium text-[#2C4251]">Condition *</label>
                        <select id="condition" wire:model="condition"
                            class="mt-1 w-full rounded-xl border-0 bg-[#C1C1C1]/10 px-4 py-3 text-[#2C4251] ring-1 ring-[#C1C1C1]/30 transition-all focus:bg-white focus:ring-2 focus:ring-[#B6C649] focus:outline-none">
                            <option value="new">New</option>
                            <option value="used">Used</option>
                            <option value="refurbished">Refurbished</option>
                        </select>
                        @error('condition') <p class="mt-1 text-sm text-[#D16666]">{{ $message }}</p> @enderror
                    </div>

                    <!-- Location -->
                    <div>
                        <label for="location" class="block text-sm font-medium text-[#2C4251]">Location</label>
                        <input type="text" id="location" wire:model="location" placeholder="e.g., Brussels, Belgium"
                            class="mt-1 w-full rounded-xl border-0 bg-[#C1C1C1]/10 px-4 py-3 text-[#2C4251] ring-1 ring-[#C1C1C1]/30 transition-all placeholder:text-[#C1C1C1] focus:bg-white focus:ring-2 focus:ring-[#B6C649] focus:outline-none">
                        @error('location') <p class="mt-1 text-sm text-[#D16666]">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            <!-- Photos Card -->
            <div class="rounded-2xl bg-white p-6 shadow-lg ring-1 ring-[#C1C1C1]/20">
                <div class="mb-4 flex items-center gap-2">
                    <div class="flex h-8 w-8 items-center justify-center rounded-full bg-[#2C4251] text-sm font-bold text-white">3</div>
                    <h2 class="text-lg font-semibold text-[#2C4251]">Photos</h2>
                    <span class="ml-auto text-sm text-[#C1C1C1]">Max 5 photos</span>
                </div>

                <label class="flex cursor-pointer items-center justify-center rounded-xl border-2 border-dashed border-[#C1C1C1]/50 px-6 py-10 transition-all hover:border-[#B6C649] hover:bg-[#B6C649]/5">
                    <div class="text-center">
                        <svg class="mx-auto h-12 w-12 text-[#C1C1C1]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        <p class="mt-3 text-sm font-medium text-[#2C4251]">Click to upload photos</p>
                        <p class="mt-1 text-xs text-[#C1C1C1]">PNG, JPG, GIF up to 2MB each</p>
                    </div>
                    <input type="file" wire:model="newPhotos" multiple accept="image/*" class="hidden">
                </label>

                @error('newPhotos.*') <p class="mt-2 text-sm text-[#D16666]">{{ $message }}</p> @enderror

                <!-- Photo Previews -->
                @if(count($photos) > 0)
                    <div class="mt-4 grid grid-cols-3 gap-3 sm:grid-cols-5">
                        @foreach($photos as $index => $photo)
                            <div class="group relative aspect-square">
                                <img src="{{ $photo->temporaryUrl() }}" class="h-full w-full rounded-xl object-cover ring-1 ring-[#C1C1C1]/30">
                                <button type="button" wire:click="removePhoto({{ $index }})"
                                    class="absolute -right-2 -top-2 flex h-6 w-6 items-center justify-center rounded-full bg-[#D16666] text-white opacity-0 shadow-lg transition-all group-hover:opacity-100">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                </button>
                            </div>
                        @endforeach
                    </div>
                    <p class="mt-3 text-center text-sm text-[#B6C649] font-medium">{{ count($photos) }}/5 photos added</p>
                @endif

                <!-- Upload Progress -->
                <div wire:loading wire:target="newPhotos" class="mt-4">
                    <div class="flex items-center justify-center gap-2 text-sm text-[#2C4251]">
                        <svg class="h-5 w-5 animate-spin text-[#B6C649]" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                        </svg>
                        Uploading photos...
                    </div>
                </div>
            </div>

            <!-- Submit -->
            <div class="flex items-center justify-between rounded-2xl bg-white p-6 shadow-lg ring-1 ring-[#C1C1C1]/20">
                <a href="{{ route('dashboard') }}" class="text-sm font-medium text-[#C1C1C1] transition-colors hover:text-[#2C4251]">← Cancel</a>
                <button type="submit"
                    class="inline-flex items-center gap-2 rounded-full bg-[#B6C649] px-8 py-3 font-semibold text-white shadow-lg shadow-[#B6C649]/30 transition-all hover:scale-105 hover:shadow-xl disabled:opacity-50"
                    wire:loading.attr="disabled">
                    <span wire:loading.remove wire:target="save">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                        </svg>
                    </span>
                    <span wire:loading.remove wire:target="save">Create Listing</span>
                    <span wire:loading wire:target="save">Creating...</span>
                </button>
            </div>
        </form>
    </div>
</div>
