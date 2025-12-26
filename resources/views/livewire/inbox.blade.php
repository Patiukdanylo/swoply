<div class="p-6">
    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-2xl font-bold dark:text-white">Messages</h1>
        <a href="{{ route('dashboard') }}" class="text-sm text-zinc-500 hover:text-zinc-700 dark:text-zinc-400 dark:hover:text-zinc-300">
            ← Back to Dashboard
        </a>
    </div>

    @if($conversations->count() > 0)
        <div class="divide-y rounded-lg border dark:divide-zinc-700 dark:border-zinc-700">
            @foreach($conversations as $conversation)
                <a 
                    href="{{ route('conversation', ['user' => $conversation->other_user_id, 'listing' => $conversation->product_id]) }}"
                    class="flex items-center gap-4 p-4 transition hover:bg-zinc-50 dark:hover:bg-zinc-800"
                >
                    <!-- User Avatar -->
                    <div class="relative shrink-0">
                        <div class="flex h-12 w-12 items-center justify-center rounded-full bg-zinc-200 text-lg font-medium text-zinc-600 dark:bg-zinc-700 dark:text-zinc-300">
                            {{ strtoupper(substr($conversation->other_user->name ?? '?', 0, 1)) }}
                        </div>
                        @if($conversation->unread_count > 0)
                            <span class="absolute -right-1 -top-1 flex h-5 w-5 items-center justify-center rounded-full bg-pink-500 text-xs font-bold text-white">
                                {{ $conversation->unread_count > 9 ? '9+' : $conversation->unread_count }}
                            </span>
                        @endif
                    </div>

                    <!-- Conversation Info -->
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center gap-2">
                            <span class="font-semibold dark:text-white {{ $conversation->unread_count > 0 ? 'text-zinc-900' : 'text-zinc-700' }}">
                                {{ $conversation->other_user->name ?? 'Unknown User' }}
                            </span>
                            @if($conversation->listing)
                                <span class="truncate rounded bg-zinc-100 px-2 py-0.5 text-xs text-zinc-600 dark:bg-zinc-700 dark:text-zinc-400">
                                    Re: {{ Str::limit($conversation->listing->title, 20) }}
                                </span>
                            @endif
                        </div>
                        <p class="mt-1 truncate text-sm {{ $conversation->unread_count > 0 ? 'font-medium text-zinc-900 dark:text-white' : 'text-zinc-500 dark:text-zinc-400' }}">
                            @if($conversation->latest_message->sender_id === auth()->id())
                                <span class="text-zinc-400">You: </span>
                            @endif
                            {{ Str::limit($conversation->latest_message->body, 50) }}
                        </p>
                    </div>

                    <!-- Listing Thumbnail + Time -->
                    <div class="flex shrink-0 items-center gap-3">
                        @if($conversation->listing && $conversation->listing->images->count() > 0)
                            <div class="h-10 w-10 overflow-hidden rounded bg-zinc-100 dark:bg-zinc-700">
                                <img 
                                    src="{{ asset('storage/' . $conversation->listing->images->first()->image_path) }}" 
                                    alt="" 
                                    class="h-full w-full object-cover"
                                >
                            </div>
                        @endif
                        <span class="text-xs text-zinc-400 dark:text-zinc-500">
                            {{ $conversation->latest_message->created_at->diffForHumans(null, true) }}
                        </span>
                    </div>
                </a>
            @endforeach
        </div>
    @else
        <div class="rounded-lg border border-dashed p-12 text-center dark:border-zinc-700">
            <svg class="mx-auto h-12 w-12 text-zinc-300 dark:text-zinc-600" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a5.969 5.969 0 01-.474-.065 4.48 4.48 0 00.978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z"></path>
            </svg>
            <h3 class="mt-4 text-lg font-semibold dark:text-white">No messages yet</h3>
            <p class="mt-2 text-sm text-zinc-500 dark:text-zinc-400">
                When you contact a seller or receive a message, it will appear here.
            </p>
            <a href="{{ route('home') }}" class="mt-4 inline-block rounded-lg bg-zinc-900 px-4 py-2 text-sm font-semibold text-white hover:bg-zinc-800 dark:bg-zinc-100 dark:text-zinc-900 dark:hover:bg-zinc-200">
                Browse Listings
            </a>
        </div>
    @endif
</div>
