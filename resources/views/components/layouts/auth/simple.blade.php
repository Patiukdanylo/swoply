<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-gradient-to-br from-zinc-50 via-white to-coral/5 antialiased">
        <div class="flex min-h-svh flex-col items-center justify-center gap-8 p-6 md:p-10">
            <div class="flex w-full max-w-md flex-col gap-6">
                <!-- Logo -->
                <a href="{{ route('home') }}" class="flex flex-col items-center gap-4 transition-transform duration-300 hover:scale-105" wire:navigate>
                    <img src="{{ asset('images/Logo.svg') }}" alt="Logo" class="h-16 w-auto">
                </a>
                
                <!-- Auth Card -->
                <div class="rounded-2xl bg-white p-8 shadow-xl shadow-slate/10 ring-1 ring-silver/30">
                    {{ $slot }}
                </div>
                
                <!-- Back to home link -->
                <div class="text-center">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-sm text-slate transition-colors hover:text-coral">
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
