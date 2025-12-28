<footer class="mt-16 border-t border-[#C1C1C1]/30 bg-[#2C4251]">
    <div class="mx-auto max-w-7xl px-6 py-12">
        <div class="grid grid-cols-1 gap-8 md:grid-cols-4">
            <!-- Brand -->
            <div class="md:col-span-2">
                <a href="{{ route('home') }}" class="inline-block transition-all duration-200 hover:scale-105">
                    <img src="{{ asset('images/Logo.svg') }}" alt="Logo" class="h-10 w-auto brightness-0 invert">
                </a>
                <p class="mt-4 max-w-md text-sm text-white/70">
                    Your go-to platform for buying and selling items in your community. Discover amazing deals or list your items in seconds.
                </p>
            </div>

            <!-- Quick Links -->
            <div>
                <h4 class="font-semibold text-[#B6C649]">Quick Links</h4>
                <ul class="mt-4 space-y-3">
                    <li>
                        <a href="{{ route('home') }}" class="text-sm text-white/70 transition-all duration-200 hover:text-white hover:translate-x-1 inline-block">Browse Listings</a>
                    </li>
                    @auth
                    <li>
                        <a href="{{ route('listing.create') }}" class="text-sm text-white/70 transition-all duration-200 hover:text-white hover:translate-x-1 inline-block">Sell an Item</a>
                    </li>
                    <li>
                        <a href="{{ route('swipe') }}" class="text-sm text-white/70 transition-all duration-200 hover:text-white hover:translate-x-1 inline-block">Discover</a>
                    </li>
                    <li>
                        <a href="{{ route('dashboard') }}" class="text-sm text-white/70 transition-all duration-200 hover:text-white hover:translate-x-1 inline-block">My Dashboard</a>
                    </li>
                    @else
                    <li>
                        <a href="{{ route('login') }}" class="text-sm text-white/70 transition-all duration-200 hover:text-white hover:translate-x-1 inline-block">Sign In</a>
                    </li>
                    <li>
                        <a href="{{ route('register') }}" class="text-sm text-white/70 transition-all duration-200 hover:text-white hover:translate-x-1 inline-block">Create Account</a>
                    </li>
                    @endauth
                </ul>
            </div>

            <!-- Support -->
            <div>
                <h4 class="font-semibold text-[#B6C649]">Support</h4>
                <ul class="mt-4 space-y-3">
                    <li>
                        <a href="#" class="text-sm text-white/70 transition-all duration-200 hover:text-white hover:translate-x-1 inline-block">Help Center</a>
                    </li>
                    <li>
                        <a href="#" class="text-sm text-white/70 transition-all duration-200 hover:text-white hover:translate-x-1 inline-block">Safety Tips</a>
                    </li>
                    <li>
                        <a href="{{ route('contact') }}" class="text-sm text-white/70 transition-all duration-200 hover:text-white hover:translate-x-1 inline-block">Contact Us</a>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Bottom Bar -->
        <div class="mt-10 flex flex-col items-center justify-between gap-4 border-t border-white/10 pt-8 sm:flex-row">
            <p class="text-sm text-white/50">&copy; {{ date('Y') }} Marketplace. All rights reserved.</p>
            <div class="flex gap-6">
                <a href="#" class="text-sm text-white/50 transition-all duration-200 hover:text-white">Privacy Policy</a>
                <a href="#" class="text-sm text-white/50 transition-all duration-200 hover:text-white">Terms of Service</a>
            </div>
        </div>
    </div>
</footer>
