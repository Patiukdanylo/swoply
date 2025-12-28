<div class="min-h-screen bg-gradient-to-b from-[#C1C1C1]/10 to-white p-4 sm:p-6 lg:p-8">
    <div class="mx-auto max-w-4xl">
        <!-- Header -->
        <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-[#2C4251]">Notifications</h1>
                <p class="mt-1 text-sm text-[#C1C1C1]">
                    @if($unreadCount > 0)
                        You have {{ $unreadCount }} unread notification{{ $unreadCount > 1 ? 's' : '' }}
                    @else
                        All caught up!
                    @endif
                </p>
            </div>
            <div class="flex gap-2">
                @if($unreadCount > 0)
                    <button wire:click="markAllAsRead" class="rounded-xl bg-[#B6C649] px-4 py-2 text-sm font-medium text-white transition-all hover:bg-[#9eb33a]">
                        Mark all as read
                    </button>
                @endif
                @if($notifications->count() > 0)
                    <button wire:click="clearAll" wire:confirm="Are you sure you want to delete all notifications?" class="rounded-xl bg-zinc-100 px-4 py-2 text-sm font-medium text-zinc-600 transition-all hover:bg-zinc-200">
                        Clear all
                    </button>
                @endif
            </div>
        </div>

        <!-- Notifications List -->
        <div class="space-y-3">
            @forelse($notifications as $notification)
                @php
                    $data = $notification->data;
                    $isUnread = is_null($notification->read_at);
                @endphp
                <div class="group relative overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-[#C1C1C1]/20 transition-all hover:shadow-md {{ $isUnread ? 'ring-[#B6C649]/50' : '' }}">
                    <a href="{{ $this->getNotificationUrl($data) }}" 
                       wire:click="markAsRead('{{ $notification->id }}')"
                       class="flex gap-4 p-4 sm:p-5">
                        
                        <!-- Icon -->
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl {{ $isUnread ? 'bg-[#B6C649]/20 text-[#B6C649]' : 'bg-zinc-100 text-zinc-500' }}">
                            @if(($data['type'] ?? '') === 'new_order')
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                                </svg>
                            @elseif(($data['type'] ?? '') === 'new_message')
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                                </svg>
                            @else
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                                </svg>
                            @endif
                        </div>

                        <!-- Content -->
                        <div class="min-w-0 flex-1">
                            <div class="flex items-start justify-between gap-2">
                                <p class="text-sm {{ $isUnread ? 'font-semibold text-[#2C4251]' : 'text-zinc-600' }}">
                                    {{ $data['message'] ?? 'New notification' }}
                                </p>
                                @if($isUnread)
                                    <span class="shrink-0 rounded-full bg-[#B6C649] px-2 py-0.5 text-xs font-medium text-white">New</span>
                                @endif
                            </div>
                            @if(isset($data['preview']))
                                <p class="mt-1 truncate text-sm text-zinc-500">"{{ $data['preview'] }}"</p>
                            @endif
                            @if(isset($data['product_name']))
                                <p class="mt-1 text-sm text-zinc-500">
                                    Product: <span class="font-medium text-[#2C4251]">{{ $data['product_name'] }}</span>
                                    @if(isset($data['amount']))
                                        · <span class="font-medium text-[#B6C649]">€{{ number_format($data['amount'], 2) }}</span>
                                    @endif
                                </p>
                            @endif
                            <p class="mt-2 text-xs text-zinc-400">
                                {{ $notification->created_at->diffForHumans() }}
                            </p>
                        </div>
                    </a>

                    <!-- Delete Button -->
                    <button wire:click="deleteNotification('{{ $notification->id }}')" 
                            class="absolute right-2 top-2 rounded-lg p-2 text-zinc-400 opacity-0 transition-all hover:bg-zinc-100 hover:text-[#D16666] group-hover:opacity-100">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            @empty
                <div class="rounded-2xl bg-white p-12 text-center shadow-sm ring-1 ring-[#C1C1C1]/20">
                    <svg class="mx-auto h-16 w-16 text-zinc-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                    <h3 class="mt-4 text-lg font-semibold text-[#2C4251]">No notifications yet</h3>
                    <p class="mt-2 text-sm text-zinc-500">When you receive orders or messages, they'll appear here.</p>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($notifications->hasPages())
            <div class="mt-6">
                {{ $notifications->links() }}
            </div>
        @endif
    </div>
</div>
