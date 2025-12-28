<section class="w-full">
    @include('partials.settings-heading')

    <x-settings.layout :heading="__('Profile')" :subheading="__('Update your personal information and address')">
        
        <!-- Profile Header Card -->
        <div class="mb-8 rounded-2xl bg-gradient-to-r from-[#2C4251] to-[#2C4251]/80 p-6 text-white shadow-xl">
            <div class="flex flex-col items-center gap-6 sm:flex-row">
                <!-- Avatar Section -->
                <div class="relative">
                    <div class="group relative h-28 w-28 overflow-hidden rounded-full ring-4 ring-white/30">
                        @if($avatar)
                            <img src="{{ $avatar->temporaryUrl() }}" alt="Preview" class="h-full w-full object-cover">
                        @elseif($currentAvatar)
                            <img src="{{ asset('storage/' . $currentAvatar) }}" alt="{{ auth()->user()->name }}" class="h-full w-full object-cover">
                        @else
                            <div class="flex h-full w-full items-center justify-center bg-[#B6C649] text-3xl font-bold text-white">
                                {{ auth()->user()->initials() }}
                            </div>
                        @endif
                        
                        <!-- Upload Overlay -->
                        <label for="avatar-upload" class="absolute inset-0 flex cursor-pointer items-center justify-center bg-black/50 opacity-0 transition-opacity group-hover:opacity-100">
                            <svg class="h-8 w-8 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </label>
                        <input type="file" id="avatar-upload" wire:model="avatar" accept="image/*" class="hidden">
                    </div>
                    
                    @if($currentAvatar)
                        <button 
                            type="button"
                            wire:click="removeAvatar"
                            class="absolute -bottom-1 -right-1 flex h-8 w-8 items-center justify-center rounded-full bg-[#D16666] text-white shadow-lg transition-transform hover:scale-110"
                            title="Remove photo"
                        >
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    @endif
                </div>
                
                <!-- Profile Info -->
                <div class="flex-1 text-center sm:text-left">
                    <h2 class="text-2xl font-bold">{{ auth()->user()->name }}</h2>
                    <p class="mt-1 flex items-center justify-center gap-2 text-white/80 sm:justify-start">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        {{ auth()->user()->email }}
                    </p>
                    @if(auth()->user()->phone)
                        <p class="mt-1 flex items-center justify-center gap-2 text-white/80 sm:justify-start">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                            {{ auth()->user()->phone }}
                        </p>
                    @endif
                    <div class="mt-3 flex items-center justify-center gap-2 sm:justify-start">
                        <span class="rounded-full bg-[#B6C649] px-3 py-1 text-xs font-semibold text-white">
                            {{ ucfirst(auth()->user()->role ?? 'Member') }}
                        </span>
                        <span class="rounded-full bg-white/20 px-3 py-1 text-xs font-medium">
                            Joined {{ auth()->user()->created_at->format('M Y') }}
                        </span>
                    </div>
                </div>
            </div>
            
            @error('avatar')
                <p class="mt-3 text-center text-sm text-[#D16666]">{{ $message }}</p>
            @enderror
            
            <p class="mt-4 text-center text-xs text-white/60 sm:text-left">
                Click on the avatar to upload a new photo. Max 2MB.
            </p>
        </div>

        <form wire:submit="updateProfileInformation" class="my-6 w-full space-y-6">
            
            <!-- Account Information -->
            <div class="rounded-2xl bg-white p-6 shadow-lg ring-1 ring-[#C1C1C1]/20">
                <div class="mb-5 flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#2C4251]/10">
                        <svg class="h-5 w-5 text-[#2C4251]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-semibold text-[#2C4251]">{{ __('Account Information') }}</h3>
                        <p class="text-sm text-[#C1C1C1]">Your personal details</p>
                    </div>
                </div>
                
                <div class="space-y-4">
                    <div>
                        <label for="name" class="mb-2 block text-sm font-medium text-[#2C4251]">{{ __('Full Name') }}</label>
                        <input 
                            wire:model="name" 
                            type="text" 
                            id="name"
                            required 
                            autofocus 
                            autocomplete="name"
                            class="w-full rounded-xl border-0 bg-[#C1C1C1]/10 px-4 py-3 text-[#2C4251] ring-1 ring-[#C1C1C1]/30 transition-all placeholder:text-[#C1C1C1] focus:bg-white focus:ring-2 focus:ring-[#B6C649]"
                        >
                        @error('name') <p class="mt-1 text-sm text-[#D16666]">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="email" class="mb-2 block text-sm font-medium text-[#2C4251]">{{ __('Email') }}</label>
                        <input 
                            wire:model="email" 
                            type="email" 
                            id="email"
                            required 
                            autocomplete="email"
                            class="w-full rounded-xl border-0 bg-[#C1C1C1]/10 px-4 py-3 text-[#2C4251] ring-1 ring-[#C1C1C1]/30 transition-all placeholder:text-[#C1C1C1] focus:bg-white focus:ring-2 focus:ring-[#B6C649]"
                        >
                        @error('email') <p class="mt-1 text-sm text-[#D16666]">{{ $message }}</p> @enderror

                        @if (auth()->user() instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && !auth()->user()->hasVerifiedEmail())
                            <div class="mt-3 rounded-xl bg-amber-50 p-3">
                                <p class="text-sm text-amber-800">
                                    {{ __('Your email address is unverified.') }}
                                    <button type="button" wire:click.prevent="resendVerificationNotification" class="font-medium text-[#D16666] underline hover:no-underline">
                                        {{ __('Click here to re-send the verification email.') }}
                                    </button>
                                </p>

                                @if (session('status') === 'verification-link-sent')
                                    <p class="mt-2 text-sm font-medium text-[#B6C649]">
                                        {{ __('A new verification link has been sent to your email address.') }}
                                    </p>
                                @endif
                            </div>
                        @endif
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="phone" class="mb-2 block text-sm font-medium text-[#2C4251]">{{ __('Phone Number') }}</label>
                            <input 
                                wire:model="phone" 
                                type="tel" 
                                id="phone"
                                required 
                                autocomplete="tel"
                                placeholder="+32 123 456 789"
                                class="w-full rounded-xl border-0 bg-[#C1C1C1]/10 px-4 py-3 text-[#2C4251] ring-1 ring-[#C1C1C1]/30 transition-all placeholder:text-[#C1C1C1] focus:bg-white focus:ring-2 focus:ring-[#B6C649]"
                            >
                            @error('phone') <p class="mt-1 text-sm text-[#D16666]">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="date_of_birth" class="mb-2 block text-sm font-medium text-[#2C4251]">{{ __('Date of Birth') }}</label>
                            <input 
                                wire:model="date_of_birth" 
                                type="date" 
                                id="date_of_birth"
                                required
                                class="w-full rounded-xl border-0 bg-[#C1C1C1]/10 px-4 py-3 text-[#2C4251] ring-1 ring-[#C1C1C1]/30 transition-all placeholder:text-[#C1C1C1] focus:bg-white focus:ring-2 focus:ring-[#B6C649]"
                            >
                            @error('date_of_birth') <p class="mt-1 text-sm text-[#D16666]">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Shipping Address -->
            <div class="rounded-2xl bg-white p-6 shadow-lg ring-1 ring-[#C1C1C1]/20">
                <div class="mb-5 flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#B6C649]/10">
                        <svg class="h-5 w-5 text-[#B6C649]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-semibold text-[#2C4251]">{{ __('Shipping Address') }}</h3>
                        <p class="text-sm text-[#C1C1C1]">Where your purchases will be delivered</p>
                    </div>
                </div>
                
                <div class="space-y-4">
                    <div>
                        <label for="address" class="mb-2 block text-sm font-medium text-[#2C4251]">{{ __('Street Address') }}</label>
                        <input 
                            wire:model="address" 
                            type="text" 
                            id="address"
                            required 
                            autocomplete="street-address"
                            placeholder="123 Main Street"
                            class="w-full rounded-xl border-0 bg-[#C1C1C1]/10 px-4 py-3 text-[#2C4251] ring-1 ring-[#C1C1C1]/30 transition-all placeholder:text-[#C1C1C1] focus:bg-white focus:ring-2 focus:ring-[#B6C649]"
                        >
                        @error('address') <p class="mt-1 text-sm text-[#D16666]">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="city" class="mb-2 block text-sm font-medium text-[#2C4251]">{{ __('City') }}</label>
                            <input 
                                wire:model="city" 
                                type="text" 
                                id="city"
                                required 
                                autocomplete="address-level2"
                                placeholder="Brussels"
                                class="w-full rounded-xl border-0 bg-[#C1C1C1]/10 px-4 py-3 text-[#2C4251] ring-1 ring-[#C1C1C1]/30 transition-all placeholder:text-[#C1C1C1] focus:bg-white focus:ring-2 focus:ring-[#B6C649]"
                            >
                            @error('city') <p class="mt-1 text-sm text-[#D16666]">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="postal_code" class="mb-2 block text-sm font-medium text-[#2C4251]">{{ __('Postal Code') }}</label>
                            <input 
                                wire:model="postal_code" 
                                type="text" 
                                id="postal_code"
                                required 
                                autocomplete="postal-code"
                                placeholder="1000"
                                class="w-full rounded-xl border-0 bg-[#C1C1C1]/10 px-4 py-3 text-[#2C4251] ring-1 ring-[#C1C1C1]/30 transition-all placeholder:text-[#C1C1C1] focus:bg-white focus:ring-2 focus:ring-[#B6C649]"
                            >
                            @error('postal_code') <p class="mt-1 text-sm text-[#D16666]">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label for="country" class="mb-2 block text-sm font-medium text-[#2C4251]">{{ __('Country') }}</label>
                        <input 
                            wire:model="country" 
                            type="text" 
                            id="country"
                            required 
                            autocomplete="country-name"
                            placeholder="Belgium"
                            class="w-full rounded-xl border-0 bg-[#C1C1C1]/10 px-4 py-3 text-[#2C4251] ring-1 ring-[#C1C1C1]/30 transition-all placeholder:text-[#C1C1C1] focus:bg-white focus:ring-2 focus:ring-[#B6C649]"
                        >
                        @error('country') <p class="mt-1 text-sm text-[#D16666]">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-4">
                <button 
                    type="submit" 
                    class="rounded-xl bg-[#B6C649] px-8 py-3 font-semibold text-white shadow-lg shadow-[#B6C649]/30 transition-all hover:scale-105 hover:shadow-xl"
                >
                    {{ __('Save Changes') }}
                </button>

                <x-action-message class="text-sm font-medium text-[#B6C649]" on="profile-updated">
                    {{ __('Saved successfully!') }}
                </x-action-message>
            </div>
        </form>

        <livewire:settings.delete-user-form />
    </x-settings.layout>
</section>
