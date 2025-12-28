<div class="flex flex-col gap-6">
    <!-- Custom Header -->
    <div class="text-center">
        <h1 class="text-2xl font-bold text-[#2C4251]">Welcome Back!</h1>
        <p class="mt-2 text-sm text-[#C1C1C1]">Enter your credentials to access your account</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="text-center" :status="session('status')" />

    <form method="POST" wire:submit="login" class="flex flex-col gap-5">
        <!-- Email Address -->
        <div>
            <label for="email" class="mb-2 block text-sm font-medium text-[#2C4251]">Email address</label>
            <input
                wire:model="email"
                id="email"
                type="email"
                required
                autofocus
                autocomplete="email"
                placeholder="email@example.com"
                class="w-full rounded-xl border-0 bg-[#C1C1C1]/10 px-4 py-3 text-[#2C4251] ring-1 ring-[#C1C1C1]/30 transition-all duration-200 placeholder:text-[#C1C1C1] focus:bg-white focus:ring-2 focus:ring-[#B6C649] focus:outline-none"
            />
            @error('email') <span class="mt-1 text-xs text-[#D16666]">{{ $message }}</span> @enderror
        </div>

        <!-- Password -->
        <div>
            <div class="mb-2 flex items-center justify-between">
                <label for="password" class="text-sm font-medium text-[#2C4251]">Password</label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-xs text-[#D16666] transition-colors hover:text-[#D16666]/80" wire:navigate>
                        Forgot password?
                    </a>
                @endif
            </div>
            <input
                wire:model="password"
                id="password"
                type="password"
                required
                autocomplete="current-password"
                placeholder="••••••••"
                class="w-full rounded-xl border-0 bg-[#C1C1C1]/10 px-4 py-3 text-[#2C4251] ring-1 ring-[#C1C1C1]/30 transition-all duration-200 placeholder:text-[#C1C1C1] focus:bg-white focus:ring-2 focus:ring-[#B6C649] focus:outline-none"
            />
            @error('password') <span class="mt-1 text-xs text-[#D16666]">{{ $message }}</span> @enderror
        </div>

        <!-- Remember Me -->
        <label class="flex items-center gap-2 cursor-pointer">
            <input type="checkbox" wire:model="remember" class="h-4 w-4 rounded border-[#C1C1C1] text-[#B6C649] focus:ring-[#B6C649]">
            <span class="text-sm text-[#2C4251]/70">Remember me</span>
        </label>

        <button
            type="submit"
            class="w-full rounded-xl bg-[#2C4251] py-3.5 text-sm font-semibold text-white shadow-lg shadow-[#2C4251]/30 transition-all duration-200 hover:scale-[1.02] hover:shadow-xl"
            data-test="login-button"
        >
            Log in
        </button>
    </form>

    <!-- Divider -->
    <div class="relative">
        <div class="absolute inset-0 flex items-center">
            <div class="w-full border-t border-[#C1C1C1]/30"></div>
        </div>
        <div class="relative flex justify-center text-xs">
            <span class="bg-white px-4 text-[#C1C1C1]">or</span>
        </div>
    </div>

    @if (Route::has('register'))
        <div class="text-center">
            <span class="text-sm text-[#C1C1C1]">Don't have an account?</span>
            <a href="{{ route('register') }}" class="ml-1 text-sm font-semibold text-[#B6C649] transition-colors hover:text-[#B6C649]/80" wire:navigate>Sign up</a>
        </div>
    @endif
</div>
