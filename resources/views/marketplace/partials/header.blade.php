<header class="sticky top-0 z-50 bg-white shadow-md">
    <div class="w-full">
        <nav class="grid grid-cols-3 gap-0">
            @auth
                <a href="{{ route('inbox') }}" class="group relative flex items-center justify-center border-r border-silver/30 py-3 transition-all duration-200 hover:bg-coral/5">
                    <div class="flex flex-col items-center gap-2">
                        <div class="relative">
                            <svg class="h-6 w-6 text-slate transition-colors group-hover:text-coral" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                            </svg>
                            @php
                                $unreadCount = \App\Models\Message::where('receiver_id', auth()->id())->whereNull('read_at')->count();
                            @endphp
                            @if($unreadCount > 0)
                                <span class="absolute -right-2 -top-2 flex h-5 min-w-5 items-center justify-center rounded-full bg-coral px-1.5 text-xs font-bold text-white shadow-md">
                                    {{ $unreadCount > 9 ? '9+' : $unreadCount }}
                                </span>
                            @endif
                        </div>
                        <span class="text-sm font-medium text-slate transition-colors group-hover:text-coral">Inbox</span>
                    </div>
                </a>
                <a href="{{ route('home') }}" class="group flex items-center justify-center border-r border-silver/30 py-1 transition-all duration-200 {{ request()->routeIs('home') && !request('category') ? 'bg-coral text-white' : 'hover:bg-jet/5' }}">
                    <div class="flex flex-col items-center gap-2">
                        <svg class="h-6 w-6 transition-colors {{ request()->routeIs('home') && !request('category') ? 'text-white' : 'text-slate group-hover:text-jet' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                        <span class="text-sm font-medium transition-colors {{ request()->routeIs('home') && !request('category') ? 'text-white' : 'text-slate group-hover:text-jet' }}">Home</span>
                    </div>
                </a>
                <a href="{{ route('dashboard') }}" class="group flex items-center justify-center py-1 transition-all duration-200 hover:bg-jet/5">
                    <div class="flex flex-col items-center gap-2">
                        <svg class="h-6 w-6 text-slate transition-colors group-hover:text-jet" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        <span class="text-sm font-medium text-slate transition-colors group-hover:text-jet">Dashboard</span>
                    </div>
                </a>
            @else
                <a href="{{ route('login') }}" class="group flex items-center justify-center border-r border-silver/30 py-1 transition-all duration-200 hover:bg-lime/10">
                    <div class="flex flex-col items-center gap-2">
                        <svg class="h-6 w-6 text-slate transition-colors group-hover:text-jet" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                        </svg>
                        <span class="text-sm font-medium text-slate transition-colors group-hover:text-jet">Sign In</span>
                    </div>
                </a>
                <a href="{{ route('home') }}" class="group flex items-center justify-center border-r border-silver/30 py-3 transition-all duration-200 {{ request()->routeIs('home') && !request('category') ? 'bg-coral text-white' : 'hover:bg-jet/5' }}">
                    <div class="flex flex-col items-center gap-2">
                        <svg class="h-6 w-6 transition-colors {{ request()->routeIs('home') && !request('category') ? 'text-white' : 'text-slate group-hover:text-jet' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                        <span class="text-sm font-medium transition-colors {{ request()->routeIs('home') && !request('category') ? 'text-white' : 'text-slate group-hover:text-jet' }}">Home</span>
                    </div>
                </a>
                <a href="{{ route('register') }}" class="group flex items-center justify-center py-3 transition-all duration-200 hover:bg-coral/10">
                    <div class="flex flex-col items-center gap-2">
                        <svg class="h-6 w-6 text-coral transition-colors group-hover:text-coral/80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                        </svg>
                        <span class="text-sm font-medium text-coral transition-colors group-hover:text-coral/80">Get Started</span>
                    </div>
                </a>
            @endauth
        </nav>
    </div>

    <!-- Bottom Tier: Navigation Menu
        <div class="">
            <nav class="flex items-center gap-1 overflow-x-auto py-2 scrollbar-hide">
                @auth
                    <a href="{{ route('swipe') }}" class="flex items-center gap-2 rounded-full px-4 py-2 text-sm font-medium transition-all duration-200 {{ request()->routeIs('swipe') ? 'bg-coral text-white shadow-md shadow-coral/30' : 'text-slate hover:bg-coral/10 hover:text-coral' }}">
                        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                        </svg>
                        Swipe
                    </a>
                    <a href="{{ route('listing.create') }}" class="flex items-center gap-2 rounded-full px-4 py-2 text-sm font-medium transition-all duration-200 {{ request()->routeIs('listing.create') ? 'bg-jet text-white shadow-md' : 'text-slate hover:bg-white hover:text-jet hover:shadow-sm' }}">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        Sell Item
                    </a>
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2 rounded-full px-4 py-2 text-sm font-medium transition-all duration-200 {{ request()->routeIs('dashboard') ? 'bg-jet text-white shadow-md' : 'text-slate hover:bg-white hover:text-jet hover:shadow-sm' }}">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                        </svg>
                        Dashboard
                    </a>
                @endauth

                <div class="ml-auto flex items-center">
                    @auth
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="flex items-center gap-2 rounded-full px-4 py-2 text-sm font-medium text-slate transition-all duration-200 hover:bg-red-50 hover:text-red-600">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                </svg>
                                Logout
                            </button>
                        </form>
                    @endauth
                </div>
            </nav>
        </div> -->
</header>
