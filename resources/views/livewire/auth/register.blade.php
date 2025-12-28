<div class="flex flex-col gap-6">
    <!-- Custom Header -->
    <div class="text-center">
        <h1 class="text-2xl font-bold text-[#2C4251]">Create Account</h1>
        <p class="mt-2 text-sm text-[#C1C1C1]">Join our marketplace community today</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="text-center" :status="session('status')" />

    <form method="POST" wire:submit="register" class="flex flex-col gap-5">
        <!-- Account Information Section -->
        <div class="space-y-4">
            <div class="flex items-center gap-2 border-b border-[#B6C649]/30 pb-2">
                <div class="flex h-6 w-6 items-center justify-center rounded-full bg-[#B6C649] text-xs font-bold text-white">1</div>
                <h3 class="text-sm font-semibold text-[#2C4251]">Account Information</h3>
            </div>
            
            <!-- Name -->
            <div>
                <label class="mb-2 block text-sm font-medium text-[#2C4251]">Full Name</label>
                <input wire:model="name" type="text" required autofocus autocomplete="name" placeholder="John Doe"
                    class="w-full rounded-xl border-0 bg-[#C1C1C1]/10 px-4 py-3 text-[#2C4251] ring-1 ring-[#C1C1C1]/30 transition-all duration-200 placeholder:text-[#C1C1C1] focus:bg-white focus:ring-2 focus:ring-[#B6C649] focus:outline-none" />
                @error('name') <span class="mt-1 text-xs text-[#D16666]">{{ $message }}</span> @enderror
            </div>

            <!-- Email Address -->
            <div>
                <label class="mb-2 block text-sm font-medium text-[#2C4251]">Email Address</label>
                <input wire:model="email" type="email" required autocomplete="email" placeholder="email@example.com"
                    class="w-full rounded-xl border-0 bg-[#C1C1C1]/10 px-4 py-3 text-[#2C4251] ring-1 ring-[#C1C1C1]/30 transition-all duration-200 placeholder:text-[#C1C1C1] focus:bg-white focus:ring-2 focus:ring-[#B6C649] focus:outline-none" />
                @error('email') <span class="mt-1 text-xs text-[#D16666]">{{ $message }}</span> @enderror
            </div>

            <!-- Phone -->
            <div>
                <label class="mb-2 block text-sm font-medium text-[#2C4251]">Phone Number</label>
                <input wire:model="phone" type="tel" required autocomplete="tel" placeholder="+32 123 456 789"
                    class="w-full rounded-xl border-0 bg-[#C1C1C1]/10 px-4 py-3 text-[#2C4251] ring-1 ring-[#C1C1C1]/30 transition-all duration-200 placeholder:text-[#C1C1C1] focus:bg-white focus:ring-2 focus:ring-[#B6C649] focus:outline-none" />
                @error('phone') <span class="mt-1 text-xs text-[#D16666]">{{ $message }}</span> @enderror
            </div>

            <!-- Date of Birth -->
            <div>
                <label class="mb-2 block text-sm font-medium text-[#2C4251]">Date of Birth</label>
                <input wire:model="date_of_birth" type="date" required
                    class="w-full rounded-xl border-0 bg-[#C1C1C1]/10 px-4 py-3 text-[#2C4251] ring-1 ring-[#C1C1C1]/30 transition-all duration-200 focus:bg-white focus:ring-2 focus:ring-[#B6C649] focus:outline-none" />
                @error('date_of_birth') <span class="mt-1 text-xs text-[#D16666]">{{ $message }}</span> @enderror
            </div>
        </div>

        <!-- Address Section -->
        <div class="space-y-4">
            <div class="flex items-center gap-2 border-b border-[#D16666]/30 pb-2">
                <div class="flex h-6 w-6 items-center justify-center rounded-full bg-[#D16666] text-xs font-bold text-white">2</div>
                <h3 class="text-sm font-semibold text-[#2C4251]">Shipping Address</h3>
            </div>
            
            <!-- Street Address -->
            <div>
                <label class="mb-2 block text-sm font-medium text-[#2C4251]">Street Address</label>
                <input wire:model="address" type="text" required autocomplete="street-address" placeholder="123 Main Street"
                    class="w-full rounded-xl border-0 bg-[#C1C1C1]/10 px-4 py-3 text-[#2C4251] ring-1 ring-[#C1C1C1]/30 transition-all duration-200 placeholder:text-[#C1C1C1] focus:bg-white focus:ring-2 focus:ring-[#B6C649] focus:outline-none" />
                @error('address') <span class="mt-1 text-xs text-[#D16666]">{{ $message }}</span> @enderror
            </div>

            <!-- City and Postal Code -->
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="mb-2 block text-sm font-medium text-[#2C4251]">City</label>
                    <input wire:model="city" type="text" required autocomplete="address-level2" placeholder="Brussels"
                        class="w-full rounded-xl border-0 bg-[#C1C1C1]/10 px-4 py-3 text-[#2C4251] ring-1 ring-[#C1C1C1]/30 transition-all duration-200 placeholder:text-[#C1C1C1] focus:bg-white focus:ring-2 focus:ring-[#B6C649] focus:outline-none" />
                    @error('city') <span class="mt-1 text-xs text-[#D16666]">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-[#2C4251]">Postal Code</label>
                    <input wire:model="postal_code" type="text" required autocomplete="postal-code" placeholder="1000"
                        class="w-full rounded-xl border-0 bg-[#C1C1C1]/10 px-4 py-3 text-[#2C4251] ring-1 ring-[#C1C1C1]/30 transition-all duration-200 placeholder:text-[#C1C1C1] focus:bg-white focus:ring-2 focus:ring-[#B6C649] focus:outline-none" />
                    @error('postal_code') <span class="mt-1 text-xs text-[#D16666]">{{ $message }}</span> @enderror
                </div>
            </div>

            <!-- Country -->
            <div>
                <label class="mb-2 block text-sm font-medium text-[#2C4251]">Country</label>
                <input wire:model="country" type="text" required autocomplete="country-name" placeholder="Belgium"
                    class="w-full rounded-xl border-0 bg-[#C1C1C1]/10 px-4 py-3 text-[#2C4251] ring-1 ring-[#C1C1C1]/30 transition-all duration-200 placeholder:text-[#C1C1C1] focus:bg-white focus:ring-2 focus:ring-[#B6C649] focus:outline-none" />
                @error('country') <span class="mt-1 text-xs text-[#D16666]">{{ $message }}</span> @enderror
            </div>
        </div>

        <!-- Password Section -->
        <div class="space-y-4">
            <div class="flex items-center gap-2 border-b border-[#2C4251]/30 pb-2">
                <div class="flex h-6 w-6 items-center justify-center rounded-full bg-[#2C4251] text-xs font-bold text-white">3</div>
                <h3 class="text-sm font-semibold text-[#2C4251]">Security</h3>
            </div>
            
            <!-- Password -->
            <div>
                <label class="mb-2 block text-sm font-medium text-[#2C4251]">Password</label>
                <input wire:model="password" type="password" required autocomplete="new-password" placeholder="••••••••"
                    class="w-full rounded-xl border-0 bg-[#C1C1C1]/10 px-4 py-3 text-[#2C4251] ring-1 ring-[#C1C1C1]/30 transition-all duration-200 placeholder:text-[#C1C1C1] focus:bg-white focus:ring-2 focus:ring-[#B6C649] focus:outline-none" />
                @error('password') <span class="mt-1 text-xs text-[#D16666]">{{ $message }}</span> @enderror
            </div>

            <!-- Confirm Password -->
            <div>
                <label class="mb-2 block text-sm font-medium text-[#2C4251]">Confirm Password</label>
                <input wire:model="password_confirmation" type="password" required autocomplete="new-password" placeholder="••••••••"
                    class="w-full rounded-xl border-0 bg-[#C1C1C1]/10 px-4 py-3 text-[#2C4251] ring-1 ring-[#C1C1C1]/30 transition-all duration-200 placeholder:text-[#C1C1C1] focus:bg-white focus:ring-2 focus:ring-[#B6C649] focus:outline-none" />
            </div>
        </div>

        <button
            type="submit"
            class="w-full rounded-xl bg-[#B6C649] py-3.5 text-sm font-semibold text-white shadow-lg shadow-[#B6C649]/30 transition-all duration-200 hover:scale-[1.02] hover:shadow-xl"
        >
            Create account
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

    <div class="text-center">
        <span class="text-sm text-[#C1C1C1]">Already have an account?</span>
        <a href="{{ route('login') }}" class="ml-1 text-sm font-semibold text-[#2C4251] transition-colors hover:text-[#2C4251]/80" wire:navigate>Log in</a>
    </div>
</div>
