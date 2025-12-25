<header class="border-b">
    <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-4">
        <a href="{{ route('home') }}" class="flex items-center">
            <img src="{{ asset('images/logo.png') }}" alt="Logo" class="h-8 w-auto sm:h-30">
        </a>

        <nav class="flex items-center gap-4 text-sm">
            <a href="{{ route('home') }}" class="hover:underline">Home</a>
            @auth
                <a href="{{ route('listing.create') }}" class="hover:underline">Sell Item</a>
            @endauth

            @guest
                <a href="{{ route('login') }}" class="hover:underline">Login</a>
                <a href="{{ route('register') }}" class="hover:underline">Register</a>
            @else
                <a href="{{ route('dashboard') }}" class="hover:underline">Dashboard</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="hover:underline">Logout</button>
                </form>
            @endguest
        </nav>
    </div>
</header>
