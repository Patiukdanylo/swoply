<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-zinc-50">
        <flux:sidebar sticky stashable class="border-e border-silver/30 bg-white">
            <flux:sidebar.toggle class="lg:hidden" icon="x-mark" />

            <a href="{{ route('dashboard') }}" class="me-5 flex items-center space-x-2 rtl:space-x-reverse" wire:navigate>
                <img src="{{ asset('images/Logo.svg') }}" alt="Logo" class="h-8 w-auto">
            </a>

            <flux:navlist variant="outline">
                <flux:navlist.group :heading="__('Platform')" class="grid">
                    <flux:navlist.item icon="home" :href="route('dashboard')" :current="request()->routeIs('dashboard')" wire:navigate>{{ __('Dashboard') }}</flux:navlist.item>
                    <flux:navlist.item icon="chat-bubble-left-right" :href="route('inbox')" :current="request()->routeIs('inbox') || request()->routeIs('conversation')" wire:navigate>
                        <span class="flex items-center gap-2">
                            {{ __('Messages') }}
                            @php
                                $unreadCount = \App\Models\Message::where('receiver_id', auth()->id())->whereNull('read_at')->count();
                            @endphp
                            @if($unreadCount > 0)
                                <span class="flex h-5 min-w-5 items-center justify-center rounded-full bg-coral px-1 text-xs font-bold text-white">
                                    {{ $unreadCount > 99 ? '99+' : $unreadCount }}
                                </span>
                            @endif
                        </span>
                    </flux:navlist.item>
                </flux:navlist.group>

                <flux:navlist.group :heading="__('Marketplace')" class="grid">
                    <flux:navlist.item icon="shopping-bag" :href="route('home')" :current="request()->routeIs('home') || request()->routeIs('public.home')" wire:navigate>{{ __('Browse Listings') }}</flux:navlist.item>
                    <flux:navlist.item icon="squares-2x2" :href="route('swipe')" :current="request()->routeIs('swipe')" wire:navigate>{{ __('Swiply') }}</flux:navlist.item>
                    <flux:navlist.item icon="plus-circle" :href="route('listing.create')" :current="request()->routeIs('listing.create')" wire:navigate>{{ __('Sell Item') }}</flux:navlist.item>
                </flux:navlist.group>

                <flux:navlist.group :heading="__('Orders')" class="grid">
                    <flux:navlist.item icon="shopping-cart" :href="route('orders.my')" :current="request()->routeIs('orders.my')" wire:navigate>{{ __('My Purchases') }}</flux:navlist.item>
                    <flux:navlist.item icon="clipboard-document-list" :href="route('orders.selling')" :current="request()->routeIs('orders.selling')" wire:navigate>
                        <span class="flex items-center gap-2">
                            {{ __('Selling Orders') }}
                            @php
                                $pendingOrdersCount = \App\Models\Order::where('seller_id', auth()->id())->where('status', 'pending')->count();
                            @endphp
                            @if($pendingOrdersCount > 0)
                                <span class="flex h-5 min-w-5 items-center justify-center rounded-full bg-gold px-1 text-xs font-bold text-white">
                                    {{ $pendingOrdersCount > 9 ? '9+' : $pendingOrdersCount }}
                                </span>
                            @endif
                        </span>
                    </flux:navlist.item>
                </flux:navlist.group>

                @if(auth()->user()->isAdmin())
                <flux:navlist.group :heading="__('Admin')" class="grid">
                    <flux:navlist.item icon="chart-bar" :href="route('admin.dashboard')" :current="request()->routeIs('admin.dashboard')" wire:navigate>{{ __('Admin Dashboard') }}</flux:navlist.item>
                    <flux:navlist.item icon="rectangle-stack" :href="route('admin.listings')" :current="request()->routeIs('admin.listings')" wire:navigate>{{ __('Manage Listings') }}</flux:navlist.item>
                    <flux:navlist.item icon="tag" :href="route('admin.categories')" :current="request()->routeIs('admin.categories')" wire:navigate>{{ __('Manage Categories') }}</flux:navlist.item>
                    <flux:navlist.item icon="users" :href="route('admin.users')" :current="request()->routeIs('admin.users')" wire:navigate>{{ __('Manage Users') }}</flux:navlist.item>
                </flux:navlist.group>
                @endif
            </flux:navlist>

            <flux:spacer />

            <!-- Desktop User Menu -->
            <flux:dropdown class="hidden lg:block" position="bottom" align="start">
                <flux:profile
                    :name="auth()->user()->name"
                    :initials="auth()->user()->initials()"
                    icon:trailing="chevrons-up-down"
                />

                <flux:menu class="w-[220px]">
                    <flux:menu.radio.group>
                        <div class="p-0 text-sm font-normal">
                            <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                                <span class="relative flex h-8 w-8 shrink-0 overflow-hidden rounded-lg">
                                    <span
                                        class="flex h-full w-full items-center justify-center rounded-lg bg-coral/20 text-coral font-semibold"
                                    >
                                        {{ auth()->user()->initials() }}
                                    </span>
                                </span>

                                <div class="grid flex-1 text-start text-sm leading-tight">
                                    <span class="truncate font-semibold text-jet">{{ auth()->user()->name }}</span>
                                    <span class="truncate text-xs text-slate">{{ auth()->user()->email }}</span>
                                </div>
                            </div>
                        </div>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <flux:menu.radio.group>
                        <flux:menu.item :href="route('settings.profile')" icon="cog" wire:navigate>{{ __('Settings') }}</flux:menu.item>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle" class="w-full">
                            {{ __('Log Out') }}
                        </flux:menu.item>
                    </form>
                </flux:menu>
            </flux:dropdown>
        </flux:sidebar>

        <!-- Mobile User Menu -->
        <flux:header class="lg:hidden bg-white border-b border-silver/30">
            <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

            <flux:spacer />

            <flux:dropdown position="top" align="end">
                <flux:profile
                    :initials="auth()->user()->initials()"
                    icon-trailing="chevron-down"
                />

                <flux:menu>
                    <flux:menu.radio.group>
                        <div class="p-0 text-sm font-normal">
                            <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                                <span class="relative flex h-8 w-8 shrink-0 overflow-hidden rounded-lg">
                                    <span
                                        class="flex h-full w-full items-center justify-center rounded-lg bg-coral/20 text-coral font-semibold"
                                    >
                                        {{ auth()->user()->initials() }}
                                    </span>
                                </span>

                                <div class="grid flex-1 text-start text-sm leading-tight">
                                    <span class="truncate font-semibold text-jet">{{ auth()->user()->name }}</span>
                                    <span class="truncate text-xs text-slate">{{ auth()->user()->email }}</span>
                                </div>
                            </div>
                        </div>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <flux:menu.radio.group>
                        <flux:menu.item :href="route('settings.profile')" icon="cog" wire:navigate>{{ __('Settings') }}</flux:menu.item>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle" class="w-full">
                            {{ __('Log Out') }}
                        </flux:menu.item>
                    </form>
                </flux:menu>
            </flux:dropdown>
        </flux:header>

        {{ $slot }}

        <!-- Toast Notifications -->
        <x-toast />

        @fluxScripts
    </body>
</html>
