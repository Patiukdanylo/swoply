<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-gradient-to-b from-[#C1C1C1]/10 to-white">
        <!-- Custom Sidebar -->
        <aside class="fixed inset-y-0 left-0 z-50 hidden w-72 flex-col bg-[#2C4251] lg:flex">
            <!-- Logo -->
            <div class="flex h-20 items-center px-6">
                <a href="{{ route('dashboard') }}" class="transition-transform hover:scale-105" wire:navigate>
                    <img src="{{ asset('images/Logo.svg') }}" alt="Logo" class="h-10 w-auto brightness-0 invert">
                </a>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 space-y-2 overflow-y-auto px-4 py-4">
                <!-- Platform Section -->
                <div class="mb-6">
                    <p class="mb-3 px-3 text-xs font-semibold uppercase tracking-wider text-white/40">Platform</p>
                    <a href="{{ route('dashboard') }}" wire:navigate
                        class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-all duration-200 {{ request()->routeIs('dashboard') ? 'bg-[#B6C649] text-white shadow-lg' : 'text-white/70 hover:bg-white/10 hover:text-white' }}">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                        Dashboard
                    </a>
                    <a href="{{ route('inbox') }}" wire:navigate
                        class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-all duration-200 {{ request()->routeIs('inbox') || request()->routeIs('conversation') ? 'bg-[#B6C649] text-white shadow-lg' : 'text-white/70 hover:bg-white/10 hover:text-white' }}">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                        </svg>
                        Messages
                        @php $unreadCount = \App\Models\Message::where('receiver_id', auth()->id())->whereNull('read_at')->count(); @endphp
                        @if($unreadCount > 0)
                            <span class="ml-auto flex h-5 min-w-5 items-center justify-center rounded-full bg-[#D16666] px-1.5 text-xs font-bold text-white">
                                {{ $unreadCount > 99 ? '99+' : $unreadCount }}
                            </span>
                        @endif
                    </a>
                </div>

                <!-- Marketplace Section -->
                <div class="mb-6">
                    <p class="mb-3 px-3 text-xs font-semibold uppercase tracking-wider text-white/40">Marketplace</p>
                    <a href="{{ route('home') }}" wire:navigate
                        class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-all duration-200 {{ request()->routeIs('home') ? 'bg-[#B6C649] text-white shadow-lg' : 'text-white/70 hover:bg-white/10 hover:text-white' }}">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                        </svg>
                        Browse Listings
                    </a>
                    <a href="{{ route('swipe') }}" wire:navigate
                        class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-all duration-200 {{ request()->routeIs('swipe') ? 'bg-[#D16666] text-white shadow-lg' : 'text-white/70 hover:bg-white/10 hover:text-white' }}">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                        </svg>
                        Swiply
                    </a>
                    <a href="{{ route('listing.create') }}" wire:navigate
                        class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-all duration-200 {{ request()->routeIs('listing.create') ? 'bg-[#B6C649] text-white shadow-lg' : 'text-white/70 hover:bg-white/10 hover:text-white' }}">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Sell Item
                    </a>
                </div>

                <!-- Orders Section -->
                <div class="mb-6">
                    <p class="mb-3 px-3 text-xs font-semibold uppercase tracking-wider text-white/40">Orders</p>
                    <a href="{{ route('orders.my') }}" wire:navigate
                        class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-all duration-200 {{ request()->routeIs('orders.my') ? 'bg-[#B6C649] text-white shadow-lg' : 'text-white/70 hover:bg-white/10 hover:text-white' }}">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        My Purchases
                    </a>
                    <a href="{{ route('orders.selling') }}" wire:navigate
                        class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-all duration-200 {{ request()->routeIs('orders.selling') ? 'bg-[#B6C649] text-white shadow-lg' : 'text-white/70 hover:bg-white/10 hover:text-white' }}">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                        </svg>
                        Selling Orders
                        @php $pendingOrdersCount = \App\Models\Order::where('seller_id', auth()->id())->where('status', 'pending')->count(); @endphp
                        @if($pendingOrdersCount > 0)
                            <span class="ml-auto flex h-5 min-w-5 items-center justify-center rounded-full bg-[#B6C649] px-1.5 text-xs font-bold text-white">
                                {{ $pendingOrdersCount > 9 ? '9+' : $pendingOrdersCount }}
                            </span>
                        @endif
                    </a>
                </div>

                @if(auth()->user()->isAdmin())
                <!-- Admin Section -->
                <div class="mb-6">
                    <p class="mb-3 px-3 text-xs font-semibold uppercase tracking-wider text-white/40">Admin</p>
                    <a href="{{ route('admin.dashboard') }}" wire:navigate
                        class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-all duration-200 {{ request()->routeIs('admin.dashboard') ? 'bg-[#D16666] text-white shadow-lg' : 'text-white/70 hover:bg-white/10 hover:text-white' }}">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                        Admin Dashboard
                    </a>
                    <a href="{{ route('admin.listings') }}" wire:navigate
                        class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-all duration-200 {{ request()->routeIs('admin.listings') ? 'bg-[#D16666] text-white shadow-lg' : 'text-white/70 hover:bg-white/10 hover:text-white' }}">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                        </svg>
                        Manage Listings
                    </a>
                    <a href="{{ route('admin.categories') }}" wire:navigate
                        class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-all duration-200 {{ request()->routeIs('admin.categories') ? 'bg-[#D16666] text-white shadow-lg' : 'text-white/70 hover:bg-white/10 hover:text-white' }}">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                        </svg>
                        Categories
                    </a>
                    <a href="{{ route('admin.users') }}" wire:navigate
                        class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-all duration-200 {{ request()->routeIs('admin.users') ? 'bg-[#D16666] text-white shadow-lg' : 'text-white/70 hover:bg-white/10 hover:text-white' }}">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                        Users
                    </a>
                </div>
                @endif
            </nav>

            <!-- Notifications -->
            <div class="border-t border-white/10 px-4 py-3">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold uppercase tracking-wider text-white/40">Notifications</span>
                    <div class="[&_.notification-bell]:text-white/70 [&_.notification-bell]:hover:bg-white/10 [&_.notification-bell]:hover:text-white">
                        <livewire:notification-dropdown />
                    </div>
                </div>
            </div>

            <!-- User Profile -->
            <div class="border-t border-white/10 p-4">
                <div class="flex items-center gap-3 rounded-xl bg-white/5 p-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-[#B6C649] text-sm font-bold text-white">
                        {{ auth()->user()->initials() }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="truncate text-sm font-semibold text-white">{{ auth()->user()->name }}</p>
                        <p class="truncate text-xs text-white/50">{{ auth()->user()->email }}</p>
                    </div>
                </div>
                <div class="mt-3 flex gap-2">
                    <a href="{{ route('settings.profile') }}" wire:navigate class="flex-1 rounded-lg bg-white/10 py-2 text-center text-xs font-medium text-white transition-all hover:bg-white/20">
                        Settings
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="flex-1">
                        @csrf
                        <button type="submit" class="w-full rounded-lg bg-[#D16666]/20 py-2 text-center text-xs font-medium text-[#D16666] transition-all hover:bg-[#D16666]/30">
                            Log Out
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Mobile Header -->
        <header class="sticky top-0 z-40 flex h-14 items-center justify-between border-b border-[#C1C1C1]/20 bg-white px-3 lg:hidden">
            <!-- Left: Menu button -->
            <button onclick="document.getElementById('mobile-menu').classList.toggle('hidden')" class="rounded-lg p-2 text-[#2C4251] hover:bg-[#C1C1C1]/10">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
            
            <!-- Center: Logo + Notifications -->
            <div class="flex items-center gap-3">
                <a href="{{ route('home') }}" wire:navigate>
                    <img src="{{ asset('images/Logo.svg') }}" alt="Logo" class="h-7 w-auto">
                </a>
                <div class="[&_.notification-bell]:text-[#2C4251] [&_.notification-bell]:hover:bg-zinc-100">
                    <livewire:notification-dropdown />
                </div>
            </div>
            
            <!-- Right: Logout button -->
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="rounded-lg p-2 text-[#D16666] hover:bg-[#D16666]/10">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                </button>
            </form>
        </header>

        <!-- Mobile Menu -->
        <div id="mobile-menu" class="fixed inset-0 z-50 hidden lg:hidden">
            <div class="absolute inset-0 bg-black/50" onclick="document.getElementById('mobile-menu').classList.add('hidden')"></div>
            <aside class="absolute inset-y-0 left-0 w-72 overflow-y-auto bg-[#2C4251] p-4">
                <div class="mb-4 flex items-center justify-between">
                    <img src="{{ asset('images/Logo.svg') }}" alt="Logo" class="h-8 w-auto brightness-0 invert">
                    <button onclick="document.getElementById('mobile-menu').classList.add('hidden')" class="rounded-lg p-2 text-white hover:bg-white/10">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
                
                <!-- Navigation matching desktop sidebar -->
                <nav class="space-y-4">
                    <!-- Platform -->
                    <div>
                        <p class="mb-2 px-3 text-xs font-semibold uppercase tracking-wider text-white/40">Platform</p>
                        <a href="{{ route('dashboard') }}" onclick="document.getElementById('mobile-menu').classList.add('hidden')" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium {{ request()->routeIs('dashboard') ? 'bg-[#B6C649] text-white' : 'text-white/70 hover:bg-white/10 hover:text-white' }}">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                            Dashboard
                        </a>
                        <a href="{{ route('inbox') }}" onclick="document.getElementById('mobile-menu').classList.add('hidden')" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium {{ request()->routeIs('inbox') ? 'bg-[#B6C649] text-white' : 'text-white/70 hover:bg-white/10 hover:text-white' }}">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                            Messages
                        </a>
                    </div>
                    
                    <!-- Marketplace -->
                    <div>
                        <p class="mb-2 px-3 text-xs font-semibold uppercase tracking-wider text-white/40">Marketplace</p>
                        <a href="{{ route('home') }}" onclick="document.getElementById('mobile-menu').classList.add('hidden')" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-white/70 hover:bg-white/10 hover:text-white">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                            Browse Listings
                        </a>
                        <a href="{{ route('swipe') }}" onclick="document.getElementById('mobile-menu').classList.add('hidden')" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-white/70 hover:bg-white/10 hover:text-white">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                            Swiply
                        </a>
                        <a href="{{ route('listing.create') }}" onclick="document.getElementById('mobile-menu').classList.add('hidden')" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-white/70 hover:bg-white/10 hover:text-white">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Sell Item
                        </a>
                    </div>
                    
                    <!-- Orders -->
                    <div>
                        <p class="mb-2 px-3 text-xs font-semibold uppercase tracking-wider text-white/40">Orders</p>
                        <a href="{{ route('orders.my') }}" onclick="document.getElementById('mobile-menu').classList.add('hidden')" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-white/70 hover:bg-white/10 hover:text-white">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                            My Purchases
                        </a>
                        <a href="{{ route('orders.selling') }}" onclick="document.getElementById('mobile-menu').classList.add('hidden')" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-white/70 hover:bg-white/10 hover:text-white">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                            Selling Orders
                        </a>
                    </div>
                    
                    @if(auth()->user()->isAdmin())
                    <!-- Admin Section -->
                    <div>
                        <p class="mb-2 px-3 text-xs font-semibold uppercase tracking-wider text-white/40">Admin</p>
                        <a href="{{ route('admin.dashboard') }}" onclick="document.getElementById('mobile-menu').classList.add('hidden')" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium {{ request()->routeIs('admin.dashboard') ? 'bg-[#D16666] text-white' : 'text-white/70 hover:bg-white/10 hover:text-white' }}">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                            Admin Dashboard
                        </a>
                        <a href="{{ route('admin.listings') }}" onclick="document.getElementById('mobile-menu').classList.add('hidden')" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium {{ request()->routeIs('admin.listings') ? 'bg-[#D16666] text-white' : 'text-white/70 hover:bg-white/10 hover:text-white' }}">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                            Manage Listings
                        </a>
                        <a href="{{ route('admin.categories') }}" onclick="document.getElementById('mobile-menu').classList.add('hidden')" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium {{ request()->routeIs('admin.categories') ? 'bg-[#D16666] text-white' : 'text-white/70 hover:bg-white/10 hover:text-white' }}">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                            Categories
                        </a>
                        <a href="{{ route('admin.users') }}" onclick="document.getElementById('mobile-menu').classList.add('hidden')" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium {{ request()->routeIs('admin.users') ? 'bg-[#D16666] text-white' : 'text-white/70 hover:bg-white/10 hover:text-white' }}">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                            Users
                        </a>
                    </div>
                    @endif
                    
                    <!-- Settings -->
                    <div class="border-t border-white/10 pt-4">
                        <a href="{{ route('settings.profile') }}" onclick="document.getElementById('mobile-menu').classList.add('hidden')" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-white/70 hover:bg-white/10 hover:text-white">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            Settings
                        </a>
                    </div>
                </nav>
            </aside>
        </div>

        <!-- Main Content -->
        <main class="lg:pl-72">
            {{ $slot }}
        </main>

        <!-- Toast Notifications -->
        <x-toast />

        @fluxScripts
        @stack('scripts')
    </body>
</html>
