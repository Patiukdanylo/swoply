<footer class="mt-10 border-t">
    <div class="mx-auto max-w-6xl px-4 py-6 text-sm text-gray-600">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>&copy; {{ date('Y') }} Swipe Marketplace</div>
            <div class="flex gap-4">
                <a href="{{ route('home') }}" class="hover:underline">Home</a>
                <a href="{{ route('listing.create') }}" class="hover:underline">Add Item</a>
            </div>
        </div>
    </div>
</footer>
