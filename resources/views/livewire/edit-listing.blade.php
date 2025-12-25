<div class="mx-auto max-w-2xl px-4 py-8">
    <div class="mb-6">
        <h1 class="text-2xl font-bold">Edit Listing</h1>
        <p class="mt-1 text-sm text-gray-600">Update your listing details below.</p>
    </div>

    @if (session('success'))
        <div class="mb-4 rounded-lg bg-green-100 p-4 text-green-700">
            {{ session('success') }}
        </div>
    @endif

    <form wire:submit="save" class="space-y-6">
        <!-- Title -->
        <div>
            <label for="title" class="block text-sm font-medium text-gray-700">Title *</label>
            <input
                type="text"
                id="title"
                wire:model="title"
                class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-gray-900 focus:outline-none focus:ring-1 focus:ring-gray-900 @error('title') border-red-500 @enderror"
            >
            @error('title')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Description -->
        <div>
            <label for="description" class="block text-sm font-medium text-gray-700">Description *</label>
            <textarea
                id="description"
                wire:model="description"
                rows="4"
                class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-gray-900 focus:outline-none focus:ring-1 focus:ring-gray-900 @error('description') border-red-500 @enderror"
            ></textarea>
            @error('description')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Price and Category Row -->
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <label for="price" class="block text-sm font-medium text-gray-700">Price ($) *</label>
                <input
                    type="number"
                    id="price"
                    wire:model="price"
                    step="0.01"
                    min="0"
                    class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-gray-900 focus:outline-none focus:ring-1 focus:ring-gray-900 @error('price') border-red-500 @enderror"
                >
                @error('price')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="category_id" class="block text-sm font-medium text-gray-700">Category *</label>
                <select
                    id="category_id"
                    wire:model="category_id"
                    class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-gray-900 focus:outline-none focus:ring-1 focus:ring-gray-900 @error('category_id') border-red-500 @enderror"
                >
                    <option value="">Select a category</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
                @error('category_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Condition and Location Row -->
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <label for="condition" class="block text-sm font-medium text-gray-700">Condition *</label>
                <select
                    id="condition"
                    wire:model="condition"
                    class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-gray-900 focus:outline-none focus:ring-1 focus:ring-gray-900"
                >
                    <option value="new">New</option>
                    <option value="used">Used</option>
                    <option value="refurbished">Refurbished</option>
                </select>
                @error('condition')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="location" class="block text-sm font-medium text-gray-700">Location</label>
                <input
                    type="text"
                    id="location"
                    wire:model="location"
                    class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-gray-900 focus:outline-none focus:ring-1 focus:ring-gray-900"
                    placeholder="e.g., Brussels, Belgium"
                >
                @error('location')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Existing Photos -->
        @if(count($existingImages) > 0)
            <div>
                <label class="block text-sm font-medium text-gray-700">Current Photos</label>
                <div class="mt-2 grid grid-cols-2 gap-4 sm:grid-cols-3 md:grid-cols-5">
                    @foreach($existingImages as $image)
                        <div class="group relative">
                            <img src="{{ asset('storage/' . $image['image_path']) }}" class="h-24 w-full rounded-lg object-cover">
                            <button
                                type="button"
                                wire:click="removeExistingImage({{ $image['id'] }})"
                                wire:confirm="Are you sure you want to remove this photo?"
                                class="absolute -right-2 -top-2 rounded-full bg-red-500 p-1 text-white opacity-0 transition group-hover:opacity-100"
                            >
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Add New Photos -->
        <div>
            <label class="block text-sm font-medium text-gray-700">Add New Photos</label>
            <div class="mt-1">
                <label class="flex cursor-pointer items-center justify-center rounded-lg border-2 border-dashed border-gray-300 px-6 py-8 transition hover:border-gray-400">
                    <div class="text-center">
                        <svg class="mx-auto h-10 w-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        <p class="mt-2 text-sm text-gray-600">Click to upload new photos</p>
                        <p class="mt-1 text-xs text-gray-500">PNG, JPG, GIF up to 2MB each</p>
                    </div>
                    <input type="file" wire:model="newPhotos" multiple accept="image/*" class="hidden">
                </label>
            </div>
            @error('newPhotos')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
            @error('newPhotos.*')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror

            <!-- New Photo Previews -->
            @if(count($newPhotos) > 0)
                <div class="mt-4 grid grid-cols-2 gap-4 sm:grid-cols-3 md:grid-cols-5">
                    @foreach($newPhotos as $index => $photo)
                        <div class="group relative">
                            <img src="{{ $photo->temporaryUrl() }}" class="h-24 w-full rounded-lg object-cover">
                            <button
                                type="button"
                                wire:click="removeNewPhoto({{ $index }})"
                                class="absolute -right-2 -top-2 rounded-full bg-red-500 p-1 text-white opacity-0 transition group-hover:opacity-100"
                            >
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        </div>
                    @endforeach
                </div>
            @endif

            <!-- Upload Progress -->
            <div wire:loading wire:target="newPhotos" class="mt-2">
                <div class="flex items-center gap-2 text-sm text-gray-600">
                    <svg class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                    </svg>
                    Uploading...
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex items-center justify-between border-t pt-6">
            <button
                type="button"
                wire:click="delete"
                wire:confirm="Are you sure you want to delete this listing? This action cannot be undone."
                class="rounded-lg bg-red-600 px-4 py-2 font-semibold text-white transition hover:bg-red-700"
            >
                Delete Listing
            </button>

            <div class="flex items-center gap-4">
                <a href="{{ route('listing.show', $listing->id) }}" class="text-sm text-gray-600 hover:underline">Cancel</a>
                <button
                    type="submit"
                    class="rounded-lg bg-gray-900 px-6 py-2 font-semibold text-white transition hover:bg-gray-800 disabled:opacity-50"
                    wire:loading.attr="disabled"
                >
                    <span wire:loading.remove wire:target="save">Save Changes</span>
                    <span wire:loading wire:target="save">Saving...</span>
                </button>
            </div>
        </div>
    </form>
</div>
