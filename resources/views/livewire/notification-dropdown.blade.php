<div class="relative" x-data="{ open: false }" @click.outside="open = false" wire:poll.30s>
    <!-- Notification Bell Button -->
    <button @click="open = !open" class="notification-bell relative flex h-10 w-10 items-center justify-center rounded-xl transition-all">
        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
        </svg>
        @if($unreadCount > 0)
            <span class="absolute -right-0.5 -top-0.5 flex h-5 w-5 items-center justify-center rounded-full bg-[#D16666] text-xs font-bold text-white">
                {{ $unreadCount > 9 ? '9+' : $unreadCount }}
            </span>
        @endif
    </button>

    <!-- Dropdown Panel -->
    <div x-show="open" 
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-95"
         class="fixed left-1/2 top-14 z-50 w-[calc(100vw-2rem)] max-w-80 -translate-x-1/2 origin-top rounded-2xl bg-white shadow-xl ring-1 ring-black/5 sm:absolute sm:left-auto sm:right-0 sm:top-full sm:mt-2 sm:translate-x-0 sm:origin-top-right lg:left-full lg:right-auto lg:top-0 lg:ml-2 lg:mt-0 lg:origin-top-left"
         style="display: none;">
        
        <!-- Header -->
        <div class="flex items-center justify-between border-b border-zinc-100 px-4 py-3">
            <h3 class="font-semibold text-[#2C4251]">Notifications</h3>
            @if($unreadCount > 0)
                <button wire:click="markAllAsRead" class="text-xs font-medium text-[#B6C649] hover:text-[#9eb33a]">
                    Mark all as read
                </button>
            @endif
        </div>

        <!-- Notifications List -->
        <div class="max-h-96 overflow-y-auto">
            @forelse($notifications as $notification)
                @php
                    $data = $notification->data;
                    $isUnread = is_null($notification->read_at);
                @endphp
                <a href="{{ $this->getNotificationUrl($data) }}" 
                   wire:click="markAsRead('{{ $notification->id }}')"
                   class="flex gap-3 px-4 py-3 transition-colors hover:bg-zinc-50 {{ $isUnread ? 'bg-[#B6C649]/5' : '' }}">
                    
                    <!-- Icon -->
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full {{ $isUnread ? 'bg-[#B6C649]/20 text-[#B6C649]' : 'bg-zinc-100 text-zinc-500' }}">
                        @if(($data['type'] ?? '') === 'new_order')
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                            </svg>
                        @elseif(($data['type'] ?? '') === 'new_message')
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                            </svg>
                        @else
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                            </svg>
                        @endif
                    </div>

                    <!-- Content -->
                    <div class="min-w-0 flex-1">
                        <p class="text-sm {{ $isUnread ? 'font-medium text-[#2C4251]' : 'text-zinc-600' }}">
                            {{ $data['message'] ?? 'New notification' }}
                        </p>
                        @if(isset($data['preview']))
                            <p class="truncate text-xs text-zinc-400">{{ $data['preview'] }}</p>
                        @endif
                        <p class="mt-1 text-xs text-zinc-400">
                            {{ $notification->created_at->diffForHumans() }}
                        </p>
                    </div>

                    <!-- Unread indicator -->
                    @if($isUnread)
                        <div class="flex items-center">
                            <span class="h-2 w-2 rounded-full bg-[#B6C649]"></span>
                        </div>
                    @endif
                </a>
            @empty
                <div class="px-4 py-8 text-center">
                    <svg class="mx-auto h-12 w-12 text-zinc-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                    <p class="mt-2 text-sm text-zinc-500">No notifications yet</p>
                </div>
            @endforelse
        </div>

        <!-- Footer -->
        @if($notifications->count() > 0)
            <div class="border-t border-zinc-100 px-4 py-3">
                <a href="{{ route('notifications') }}" class="block text-center text-sm font-medium text-[#B6C649] hover:text-[#9eb33a]">
                    View all notifications
                </a>
            </div>
        @endif
    </div>
</div>
