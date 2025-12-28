<header class="sticky top-0 z-50 bg-white shadow-sm">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <nav class="flex items-center justify-between py-3 sm:py-4">
            <!-- Left: Back to Top Button -->
            <button onclick="window.scrollTo({ top: 0, behavior: 'smooth' })" class="flex items-center gap-2 rounded-full bg-[#2C4251] px-3 py-2 text-white transition-all duration-200 hover:scale-105 hover:bg-[#B6C649]">
                <svg class="h-4 w-4 sm:h-5 sm:w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/>
                </svg>
                <span class="text-xs sm:text-sm font-medium">Top</span>
            </button>

            <!-- Right: Navigation (always visible) -->
            <div class="flex items-center gap-2 sm:gap-3">
                @auth
                    @php
                        $unreadMessages = \App\Models\Message::where('receiver_id', auth()->id())->whereNull('read_at')->count();
                        $unreadNotifications = auth()->user()->unreadNotifications->count();
                    @endphp
                    
                    <!-- Notifications -->
                    <div class="relative" x-data="{ open: false }" @click.outside="open = false">
                        <button @click="open = !open" class="relative flex h-9 w-9 sm:h-10 sm:w-10 items-center justify-center rounded-full text-[#2C4251] hover:bg-[#C1C1C1]/20 transition-all">
                            <svg class="h-5 w-5 sm:h-6 sm:w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                            </svg>
                            @if($unreadNotifications > 0)
                                <span class="absolute -right-0.5 -top-0.5 flex h-4 w-4 sm:h-5 sm:w-5 items-center justify-center rounded-full bg-[#D16666] text-[10px] sm:text-xs font-bold text-white">
                                    {{ $unreadNotifications > 9 ? '9+' : $unreadNotifications }}
                                </span>
                            @endif
                        </button>
                        
                        <!-- Notification Dropdown -->
                        <div x-show="open" x-cloak
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 scale-95"
                             x-transition:enter-end="opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-150"
                             x-transition:leave-start="opacity-100 scale-100"
                             x-transition:leave-end="opacity-0 scale-95"
                             class="absolute right-0 top-full z-50 mt-2 w-72 sm:w-80 origin-top-right rounded-2xl bg-white shadow-xl ring-1 ring-black/5">
                            <div class="p-4 text-center">
                                <a href="{{ route('notifications') }}" class="text-sm font-medium text-[#2C4251] hover:text-[#B6C649]">
                                    View all notifications
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Inbox -->
                    <a href="{{ route('inbox') }}" class="relative flex h-9 w-9 sm:h-10 sm:w-10 items-center justify-center rounded-full text-[#2C4251] hover:bg-[#C1C1C1]/20 transition-all">
                        <svg class="h-5 w-5 sm:h-6 sm:w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                        </svg>
                        @if($unreadMessages > 0)
                            <span class="absolute -right-0.5 -top-0.5 flex h-4 w-4 sm:h-5 sm:w-5 items-center justify-center rounded-full bg-[#D16666] text-[10px] sm:text-xs font-bold text-white">
                                {{ $unreadMessages > 9 ? '9+' : $unreadMessages }}
                            </span>
                        @endif
                    </a>

                    <!-- Dashboard (hidden on small mobile) -->
                    <a href="{{ route('dashboard') }}" class="hidden sm:flex rounded-full px-4 py-2 text-sm font-medium text-[#2C4251] transition-all duration-200 hover:bg-[#C1C1C1]/20">
                        Dashboard
                    </a>

                    <!-- User Menu -->
                    <div class="relative" x-data="{ open: false }" @click.outside="open = false">
                        <button @click="open = !open" class="flex h-9 w-9 sm:h-10 sm:w-10 items-center justify-center rounded-full bg-[#2C4251] text-sm font-bold text-white transition-all hover:scale-105">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </button>
                        
                        <!-- User Dropdown -->
                        <div x-show="open" x-cloak
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 scale-95"
                             x-transition:enter-end="opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-150"
                             x-transition:leave-start="opacity-100 scale-100"
                             x-transition:leave-end="opacity-0 scale-95"
                             class="absolute right-0 top-full z-50 mt-2 w-48 origin-top-right rounded-xl bg-white py-2 shadow-xl ring-1 ring-black/5">
                            <a href="{{ route('dashboard') }}" class="block px-4 py-2 text-sm text-[#2C4251] hover:bg-[#C1C1C1]/10">
                                Dashboard
                            </a>
                            <a href="{{ route('settings.profile') }}" class="block px-4 py-2 text-sm text-[#2C4251] hover:bg-[#C1C1C1]/10">
                                Settings
                            </a>
                            <div class="my-1 border-t border-[#C1C1C1]/20"></div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="block w-full px-4 py-2 text-left text-sm text-[#D16666] hover:bg-[#D16666]/10">
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <!-- Guest: Sign In & Register -->
                    <a href="{{ route('login') }}" class="rounded-full bg-[#B6C649] px-4 py-2 text-xs sm:text-sm font-medium text-white transition-all hover:scale-105">
                        Sign In
                    </a>
                    <a href="{{ route('register') }}" class="rounded-full bg-[#2C4251] px-4 py-2 text-xs sm:text-sm font-medium text-white transition-all hover:scale-105">
                        Register
                    </a>
                @endauth
            </div>
        </nav>
    </div>
</header>