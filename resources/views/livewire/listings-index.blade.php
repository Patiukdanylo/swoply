<div class="p-6">
    <h1 class="text-2xl font-bold mb-6">All Listings</h1>

    <div class="space-y-4">
        @forelse($listings as $listing)
            <div class="border rounded p-4">
                <h2 class="font-semibold">{{ $listing->title }}</h2>
                <p class="text-sm text-gray-600">
                    {{ $listing->category?->name ?? 'No category' }} · 
                    ${{ number_format($listing->price, 2) }} · 
                    By {{ $listing->user?->name ?? 'Unknown' }}
                </p>
                <p class="mt-2 text-sm">{{ Str::limit($listing->description, 100) }}</p>
            </div>
        @empty
            <p class="text-gray-500">No listings found.</p>
        @endforelse
    </div>
</div>
