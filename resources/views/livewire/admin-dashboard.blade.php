<div class="p-4 sm:p-6">
    <div class="mb-6 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
        <h1 class="text-xl sm:text-2xl font-bold dark:text-white">Admin Dashboard</h1>
        <p class="text-xs sm:text-sm text-zinc-500 dark:text-zinc-400">{{ now()->format('l, F j, Y') }}</p>
    </div>

    <!-- Quick Actions -->
    <div class="mb-6 flex flex-wrap gap-2 sm:gap-3">
        <a href="{{ route('admin.listings') }}" class="inline-flex items-center gap-2 rounded-lg bg-zinc-900 px-4 py-2 text-sm font-semibold text-white hover:bg-zinc-800 dark:bg-zinc-100 dark:text-zinc-900 dark:hover:bg-zinc-200">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
            Manage Listings
        </a>
        <a href="{{ route('admin.categories') }}" class="inline-flex items-center gap-2 rounded-lg border border-zinc-300 px-4 py-2 text-sm font-semibold text-zinc-700 hover:bg-zinc-50 dark:border-zinc-600 dark:text-zinc-300 dark:hover:bg-zinc-800">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
            Manage Categories
        </a>
        <a href="{{ route('admin.users') }}" class="inline-flex items-center gap-2 rounded-lg border border-zinc-300 px-4 py-2 text-sm font-semibold text-zinc-700 hover:bg-zinc-50 dark:border-zinc-600 dark:text-zinc-300 dark:hover:bg-zinc-800">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
            Manage Users
        </a>
    </div>

    <!-- Stats Grid -->
    <div class="mb-8 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
        <div class="rounded-lg border p-4 dark:border-zinc-700 dark:bg-zinc-800">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-100 text-blue-600 dark:bg-blue-900 dark:text-blue-300">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                </div>
                <div>
                    <p class="text-2xl font-bold dark:text-white">{{ $totalUsers }}</p>
                    <p class="text-xs text-zinc-500 dark:text-zinc-400">Total Users</p>
                </div>
            </div>
            @if($newUsersToday > 0)
                <p class="mt-2 text-xs text-green-600 dark:text-green-400">+{{ $newUsersToday }} today</p>
            @endif
        </div>

        <div class="rounded-lg border p-4 dark:border-zinc-700 dark:bg-zinc-800">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-green-100 text-green-600 dark:bg-green-900 dark:text-green-300">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                </div>
                <div>
                    <p class="text-2xl font-bold dark:text-white">{{ $totalListings }}</p>
                    <p class="text-xs text-zinc-500 dark:text-zinc-400">Total Listings</p>
                </div>
            </div>
            @if($newListingsToday > 0)
                <p class="mt-2 text-xs text-green-600 dark:text-green-400">+{{ $newListingsToday }} today</p>
            @endif
        </div>

        <div class="rounded-lg border p-4 dark:border-zinc-700 dark:bg-zinc-800">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-emerald-100 text-emerald-600 dark:bg-emerald-900 dark:text-emerald-300">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div>
                    <p class="text-2xl font-bold dark:text-white">{{ $activeListings }}</p>
                    <p class="text-xs text-zinc-500 dark:text-zinc-400">Active Listings</p>
                </div>
            </div>
        </div>

        <div class="rounded-lg border p-4 dark:border-zinc-700 dark:bg-zinc-800">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-purple-100 text-purple-600 dark:bg-purple-900 dark:text-purple-300">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                </div>
                <div>
                    <p class="text-2xl font-bold dark:text-white">{{ $totalCategories }}</p>
                    <p class="text-xs text-zinc-500 dark:text-zinc-400">Categories</p>
                </div>
            </div>
        </div>

        <div class="rounded-lg border p-4 dark:border-zinc-700 dark:bg-zinc-800">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-pink-100 text-pink-600 dark:bg-pink-900 dark:text-pink-300">
                    <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
                </div>
                <div>
                    <p class="text-2xl font-bold dark:text-white">{{ $totalFavourites }}</p>
                    <p class="text-xs text-zinc-500 dark:text-zinc-400">Favourites</p>
                </div>
            </div>
        </div>

        <div class="rounded-lg border p-4 dark:border-zinc-700 dark:bg-zinc-800">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-orange-100 text-orange-600 dark:bg-orange-900 dark:text-orange-300">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path></svg>
                </div>
                <div>
                    <p class="text-2xl font-bold dark:text-white">{{ $totalSwipes }}</p>
                    <p class="text-xs text-zinc-500 dark:text-zinc-400">Total Swipes</p>
                </div>
            </div>
        </div>

        <div class="rounded-lg border p-4 dark:border-zinc-700 dark:bg-zinc-800">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-red-100 text-red-600 dark:bg-red-900 dark:text-red-300">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"></path></svg>
                </div>
                <div>
                    <p class="text-2xl font-bold dark:text-white">{{ $bannedUsers }}</p>
                    <p class="text-xs text-zinc-500 dark:text-zinc-400">Banned Users</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="grid gap-6 lg:grid-cols-2">
        <!-- Recent Listings -->
        <div class="rounded-lg border dark:border-zinc-700">
            <div class="border-b px-4 py-3 dark:border-zinc-700">
                <h2 class="font-semibold dark:text-white">Recent Listings</h2>
            </div>
            <div class="divide-y dark:divide-zinc-700">
                @forelse($recentListings as $listing)
                    <div class="flex items-center gap-3 px-4 py-3">
                        <div class="h-10 w-10 shrink-0 overflow-hidden rounded bg-zinc-100 dark:bg-zinc-800">
                            @if($listing->images && $listing->images->count() > 0)
                                <img src="{{ asset('storage/' . $listing->images->first()->image_path) }}" alt="" class="h-full w-full object-cover">
                            @endif
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="truncate font-medium dark:text-white">{{ $listing->title }}</p>
                            <p class="text-xs text-zinc-500 dark:text-zinc-400">
                                by {{ $listing->user?->name ?? 'Unknown' }} · {{ $listing->created_at->diffForHumans() }}
                            </p>
                        </div>
                        <span class="shrink-0 rounded-full bg-zinc-900 px-2 py-1 text-xs font-semibold text-white dark:bg-zinc-100 dark:text-zinc-900">
                            ${{ number_format($listing->price, 2) }}
                        </span>
                    </div>
                @empty
                    <p class="px-4 py-8 text-center text-sm text-zinc-500 dark:text-zinc-400">No listings yet.</p>
                @endforelse
            </div>
            <div class="border-t px-4 py-2 dark:border-zinc-700">
                <a href="{{ route('admin.listings') }}" class="text-sm text-zinc-600 hover:underline dark:text-zinc-400">View all listings →</a>
            </div>
        </div>

        <!-- Recent Users -->
        <div class="rounded-lg border dark:border-zinc-700">
            <div class="border-b px-4 py-3 dark:border-zinc-700">
                <h2 class="font-semibold dark:text-white">Recent Users</h2>
            </div>
            <div class="divide-y dark:divide-zinc-700">
                @forelse($recentUsers as $user)
                    <div class="flex items-center gap-3 px-4 py-3">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-zinc-200 text-sm font-medium text-zinc-600 dark:bg-zinc-700 dark:text-zinc-300">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="truncate font-medium dark:text-white">{{ $user->name }}</p>
                            <p class="text-xs text-zinc-500 dark:text-zinc-400">
                                {{ $user->email }} · {{ $user->created_at->diffForHumans() }}
                            </p>
                        </div>
                        <div class="shrink-0 text-right">
                            <span class="rounded-full {{ $user->role === 'admin' ? 'bg-purple-100 text-purple-700 dark:bg-purple-900 dark:text-purple-300' : 'bg-zinc-100 text-zinc-600 dark:bg-zinc-700 dark:text-zinc-400' }} px-2 py-1 text-xs font-medium">
                                {{ ucfirst($user->role) }}
                            </span>
                            <p class="mt-1 text-xs text-zinc-500 dark:text-zinc-400">{{ $user->listings_count }} listings</p>
                        </div>
                    </div>
                @empty
                    <p class="px-4 py-8 text-center text-sm text-zinc-500 dark:text-zinc-400">No users yet.</p>
                @endforelse
            </div>
            <div class="border-t px-4 py-2 dark:border-zinc-700">
                <a href="{{ route('admin.users') }}" class="text-sm text-zinc-600 hover:underline dark:text-zinc-400">View all users →</a>
            </div>
        </div>
    </div>
</div>
