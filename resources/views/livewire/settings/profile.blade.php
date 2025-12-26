<section class="w-full">
    @include('partials.settings-heading')

    <x-settings.layout :heading="__('Profile')" :subheading="__('Update your personal information and address')">
        <form wire:submit="updateProfileInformation" class="my-6 w-full space-y-6">
            
            <!-- Account Information -->
            <div class="space-y-4">
                <h3 class="text-sm font-semibold text-zinc-900 dark:text-white border-b border-zinc-200 dark:border-zinc-700 pb-2">
                    {{ __('Account Information') }}
                </h3>
                
                <flux:input wire:model="name" :label="__('Full Name')" type="text" required autofocus autocomplete="name" />

                <div>
                    <flux:input wire:model="email" :label="__('Email')" type="email" required autocomplete="email" />

                    @if (auth()->user() instanceof \Illuminate\Contracts\Auth\MustVerifyEmail &&! auth()->user()->hasVerifiedEmail())
                        <div>
                            <flux:text class="mt-4">
                                {{ __('Your email address is unverified.') }}

                                <flux:link class="text-sm cursor-pointer" wire:click.prevent="resendVerificationNotification">
                                    {{ __('Click here to re-send the verification email.') }}
                                </flux:link>
                            </flux:text>

                            @if (session('status') === 'verification-link-sent')
                                <flux:text class="mt-2 font-medium !dark:text-green-400 !text-green-600">
                                    {{ __('A new verification link has been sent to your email address.') }}
                                </flux:text>
                            @endif
                        </div>
                    @endif
                </div>

                <flux:input wire:model="phone" :label="__('Phone Number')" type="tel" required autocomplete="tel" placeholder="+32 123 456 789" />

                <flux:input wire:model="date_of_birth" :label="__('Date of Birth')" type="date" required />
            </div>

            <!-- Shipping Address -->
            <div class="space-y-4">
                <h3 class="text-sm font-semibold text-zinc-900 dark:text-white border-b border-zinc-200 dark:border-zinc-700 pb-2">
                    {{ __('Shipping Address') }}
                </h3>
                
                <flux:input wire:model="address" :label="__('Street Address')" type="text" required autocomplete="street-address" placeholder="123 Main Street" />

                <div class="grid grid-cols-2 gap-4">
                    <flux:input wire:model="city" :label="__('City')" type="text" required autocomplete="address-level2" placeholder="Brussels" />
                    <flux:input wire:model="postal_code" :label="__('Postal Code')" type="text" required autocomplete="postal-code" placeholder="1000" />
                </div>

                <flux:input wire:model="country" :label="__('Country')" type="text" required autocomplete="country-name" placeholder="Belgium" />
            </div>

            <div class="flex items-center gap-4">
                <div class="flex items-center justify-end">
                    <flux:button variant="primary" type="submit" class="w-full">{{ __('Save') }}</flux:button>
                </div>

                <x-action-message class="me-3" on="profile-updated">
                    {{ __('Saved.') }}
                </x-action-message>
            </div>
        </form>

        <livewire:settings.delete-user-form />
    </x-settings.layout>
</section>
