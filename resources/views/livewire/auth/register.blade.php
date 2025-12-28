<div class="flex flex-col gap-6">
    <x-auth-header :title="__('Create an account')" :description="__('Enter your details below to create your account')" />

    <!-- Session Status -->
    <x-auth-session-status class="text-center" :status="session('status')" />

    <form method="POST" wire:submit="register" class="flex flex-col gap-5">
        <!-- Account Information Section -->
        <div class="space-y-4">
            <h3 class="text-sm font-semibold text-jet border-b border-silver/30 pb-2">Account Information</h3>
            
            <!-- Name -->
            <flux:input
                wire:model="name"
                :label="__('Full Name')"
                type="text"
                required
                autofocus
                autocomplete="name"
                :placeholder="__('John Doe')"
            />

            <!-- Email Address -->
            <flux:input
                wire:model="email"
                :label="__('Email Address')"
                type="email"
                required
                autocomplete="email"
                placeholder="email@example.com"
            />

            <!-- Phone -->
            <flux:input
                wire:model="phone"
                :label="__('Phone Number')"
                type="tel"
                required
                autocomplete="tel"
                placeholder="+32 123 456 789"
            />

            <!-- Date of Birth -->
            <flux:input
                wire:model="date_of_birth"
                :label="__('Date of Birth')"
                type="date"
                required
            />
        </div>

        <!-- Address Section -->
        <div class="space-y-4">
            <h3 class="text-sm font-semibold text-jet border-b border-silver/30 pb-2">Shipping Address</h3>
            
            <!-- Street Address -->
            <flux:input
                wire:model="address"
                :label="__('Street Address')"
                type="text"
                required
                autocomplete="street-address"
                :placeholder="__('123 Main Street')"
            />

            <!-- City and Postal Code -->
            <div class="grid grid-cols-2 gap-3">
                <flux:input
                    wire:model="city"
                    :label="__('City')"
                    type="text"
                    required
                    autocomplete="address-level2"
                    :placeholder="__('Brussels')"
                />
                <flux:input
                    wire:model="postal_code"
                    :label="__('Postal Code')"
                    type="text"
                    required
                    autocomplete="postal-code"
                    :placeholder="__('1000')"
                />
            </div>

            <!-- Country -->
            <flux:input
                wire:model="country"
                :label="__('Country')"
                type="text"
                required
                autocomplete="country-name"
                :placeholder="__('Belgium')"
            />
        </div>

        <!-- Password Section -->
        <div class="space-y-4">
            <h3 class="text-sm font-semibold text-jet border-b border-silver/30 pb-2">Security</h3>
            
            <!-- Password -->
            <flux:input
                wire:model="password"
                :label="__('Password')"
                type="password"
                required
                autocomplete="new-password"
                :placeholder="__('Password')"
                viewable
            />

            <!-- Confirm Password -->
            <flux:input
                wire:model="password_confirmation"
                :label="__('Confirm Password')"
                type="password"
                required
                autocomplete="new-password"
                :placeholder="__('Confirm password')"
                viewable
            />
        </div>

        <div class="flex items-center justify-end pt-2">
            <flux:button type="submit" variant="primary" class="w-full">
                {{ __('Create account') }}
            </flux:button>
        </div>
    </form>

    <div class="space-x-1 rtl:space-x-reverse text-center text-sm text-zinc-600 dark:text-zinc-400">
        <span>{{ __('Already have an account?') }}</span>
        <flux:link :href="route('login')" wire:navigate>{{ __('Log in') }}</flux:link>
    </div>
</div>
