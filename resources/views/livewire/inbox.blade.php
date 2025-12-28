<div class="min-h-screen bg-gradient-to-b from-[#C1C1C1]/10 to-white">
    <div class="mx-auto max-w-4xl px-6 py-8">
        <!-- Header -->
        <div class="mb-8 flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-[#2C4251]">Messages</h1>
                <p class="mt-1 text-[#C1C1C1]">Your conversations with buyers and sellers</p>
            </div>
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 rounded-full bg-[#B6C649] px-5 py-2.5 text-sm font-semibold text-white shadow-lg transition-all hover:scale-105">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                </svg>
                Browse
            </a>
        </div>

        @if($conversations->count() > 0)
            <div class="space-y-3">
                @foreach($conversations as $conversation)
                    <a 
                        href="{{ route('conversation', ['user' => $conversation->other_user_id, 'listing' => $conversation->product_id]) }}"
                        class="group flex items-center gap-4 rounded-2xl bg-white p-5 shadow-lg ring-1 ring-[#C1C1C1]/20 transition-all duration-200 hover:scale-[1.01] hover:shadow-xl {{ $conversation->unread_count > 0 ? 'ring-[#D16666]/50' : '' }}"
                    >
                        <!-- User Avatar -->
                        <div class="relative shrink-0">
                            <div class="flex h-14 w-14 items-center justify-center rounded-full bg-[#2C4251] text-lg font-bold text-white">
                                {{ strtoupper(substr($conversation->other_user->name ?? '?', 0, 1)) }}
                            </div>
                            @if($conversation->unread_count > 0)
                                <span class="absolute -right-1 -top-1 flex h-6 w-6 items-center justify-center rounded-full bg-[#D16666] text-xs font-bold text-white ring-2 ring-white">
                                    {{ $conversation->unread_count > 9 ? '9+' : $conversation->unread_count }}
                                </span>
                            @endif
                        </div>

                        <!-- Conversation Info -->
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center gap-2">
                                <span class="font-semibold text-[#2C4251] {{ $conversation->unread_count > 0 ? 'text-[#2C4251]' : '' }}">
                                    {{ $conversation->other_user->name ?? 'Unknown User' }}
                                </span>
                                @if($conversation->listing)
                                    <span class="truncate rounded-full bg-[#B6C649]/20 px-3 py-0.5 text-xs font-medium text-[#2C4251]">
                                        {{ Str::limit($conversation->listing->title, 20) }}
                                    </span>
                                @endif
                            </div>
                            <p class="mt-1 truncate text-sm {{ $conversation->unread_count > 0 ? 'font-medium text-[#2C4251]' : 'text-[#C1C1C1]' }}">
                                @if($conversation->latest_message->sender_id === auth()->id())
                                    <span class="text-[#C1C1C1]">You: </span>
                                @endif
                                {{ Str::limit($conversation->latest_message->body, 50) }}
                            </p>
                        </div>

                        <!-- Listing Thumbnail + Time -->
                        <div class="flex shrink-0 items-center gap-4">
                            @if($conversation->listing && $conversation->listing->images->count() > 0)
                                <div class="h-12 w-12 overflow-hidden rounded-xl bg-[#C1C1C1]/20">
                                    <img 
                                        src="{{ asset('storage/' . $conversation->listing->images->first()->image_path) }}" 
                                        alt="" 
                                        class="h-full w-full object-cover"
                                    >
                                </div>
                            @endif
                            <div class="text-right">
                                <span class="text-xs text-[#C1C1C1]">
                                    {{ $conversation->latest_message->created_at->diffForHumans(null, true) }}
                                </span>
                                <svg class="ml-auto mt-1 h-5 w-5 text-[#C1C1C1] transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                                </svg>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <div class="rounded-2xl border-2 border-dashed border-[#C1C1C1]/30 p-16 text-center">
                <div class="mx-auto mb-4 flex h-20 w-20 items-center justify-center rounded-full bg-[#2C4251]/10">
                    <svg class="h-10 w-10 text-[#2C4251]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a5.969 5.969 0 01-.474-.065 4.48 4.48 0 00.978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-[#2C4251]">No messages yet</h3>
                <p class="mt-2 text-[#C1C1C1]">
                    When you contact a seller or receive a message, it will appear here.
                </p>
                <a href="{{ route('home') }}" class="mt-6 inline-flex items-center gap-2 rounded-full bg-[#B6C649] px-6 py-3 font-semibold text-white shadow-lg transition-all hover:scale-105">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                    Browse Listings
                </a>
            </div>
        @endif
    </div>
</div>
