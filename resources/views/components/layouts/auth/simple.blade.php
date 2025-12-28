<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-[#2C4251] antialiased">
        <!-- Decorative elements -->
        <div class="fixed inset-0 overflow-hidden pointer-events-none">
            <div class="absolute -top-40 -right-40 h-96 w-96 rounded-full bg-[#B6C649]/20 blur-3xl"></div>
            <div class="absolute -bottom-40 -left-40 h-96 w-96 rounded-full bg-[#D16666]/20 blur-3xl"></div>
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 h-[600px] w-[600px] rounded-full bg-[#B6C649]/10 blur-3xl"></div>
        </div>

        <div class="relative flex min-h-svh flex-col items-center justify-center gap-8 p-6 md:p-10">
            <div class="flex w-full max-w-md lg:max-w-xl flex-col gap-6">
                <!-- Logo -->
                <a href="{{ route('home') }}" class="flex flex-col items-center gap-4 transition-all duration-300 hover:scale-105" wire:navigate>
                    <img src="{{ asset('images/Logo.svg') }}" alt="Logo" class="h-20 w-auto brightness-0 invert drop-shadow-lg">
                </a>
                
                <!-- Auth Card -->
                <div class="rounded-2xl bg-white p-8 shadow-2xl shadow-black/20 ring-1 ring-white/20">
                    {{ $slot }}
                </div>
                
                <!-- Back to home link -->
                <div class="text-center">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-sm text-white/70 transition-all duration-200 hover:text-white hover:scale-105">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        Back to Marketplace
                    </a>
                </div>
            </div>
        </div>
        @fluxScripts
    </body>
</html>
