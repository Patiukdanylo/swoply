<header class="sticky top-0 z-50 bg-white shadow-sm">
    <div class="mx-auto max-w-7xl px-6">
        <nav class="flex items-center justify-between py-4">
            <!-- Left: Home -->
            <a href="{{ route('home') }}" class="flex items-center gap-2 text-lg font-semibold text-[#2C4251] transition-all duration-200 hover:scale-105 hover:drop-shadow-md">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                Home
            </a>
            <div class="flex items-center gap-3">
                @auth
                <a href="{{ route('inbox') }}" class="relative flex items-center gap-2 rounded-full px-4 py-2 text-sm font-medium text-[#2C4251] transition-all duration-200 hover:scale-105 hover:bg-[#C1C1C1]/20 hover:shadow-md">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                        </svg>
                        Inbox
                        @php
                            $unreadCount = \App\Models\Message::where('receiver_id', auth()->id())->whereNull('read_at')->count();
                        @endphp
                        @if($unreadCount > 0)
                            <span class="flex h-5 min-w-5 items-center justify-center rounded-full bg-[#D16666] px-1.5 text-xs font-bold text-white">
                                {{ $unreadCount > 9 ? '9+' : $unreadCount }}
                            </span>
                        @endif
                    </a>
                     <a href="{{ route('dashboard') }}" class="rounded-full px-4 py-2 text-sm font-medium text-[#2C4251] transition-all duration-200 hover:scale-105 hover:bg-[#C1C1C1]/20 hover:shadow-md">
                        Dashboard
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="rounded-full px-4 py-2 text-sm font-medium text-[#D16666] transition-all duration-200 hover:scale-105 hover:bg-[#D16666]/10 hover:shadow-md">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="rounded-full px-4 py-2 text-sm font-medium text-[#2C4251] transition-all duration-200 hover:scale-105 hover:bg-[#C1C1C1]/20 hover:shadow-md">
                        Sign In
                    </a>
                    <a href="{{ route('register') }}" class="rounded-full bg-[#2C4251] px-5 py-2 text-sm font-medium text-white shadow-sm transition-all duration-200 hover:scale-105 hover:shadow-lg">
                        Register
                    </a>
                    @endauth
                    </div>
        </nav>
    </div>
</header>