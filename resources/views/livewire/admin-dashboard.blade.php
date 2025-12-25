<div class="p-6">
    <h1 class="text-2xl font-bold mb-6">Admin Dashboard</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="border rounded p-4">
            <h2 class="text-lg font-semibold">Total Users</h2>
            <p class="text-3xl font-bold">{{ $totalUsers }}</p>
        </div>

        <div class="border rounded p-4">
            <h2 class="text-lg font-semibold">Total Listings</h2>
            <p class="text-3xl font-bold">{{ $totalListings }}</p>
        </div>
    </div>
</div>
