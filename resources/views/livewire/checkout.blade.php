<div id="checkout-component" class="min-h-screen bg-gradient-to-br from-zinc-50 via-white to-mint/5 py-8">
    <div class="mx-auto max-w-5xl px-4">
        
        <!-- Header with Back Link -->
        <div class="mb-6">
            <a href="{{ route('listing.show', $product->id) }}" class="inline-flex items-center gap-2 text-sm text-slate hover:text-jet transition-colors">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                Back to listing
            </a>
        </div>

        <!-- Progress Steps -->
        <div class="mb-8 overflow-x-auto">
            <div class="flex items-center justify-center min-w-max px-4 sm:px-0">
                <div class="flex items-center">
                    <!-- Step 1 -->
                    <div class="flex items-center">
                        <div class="flex h-8 w-8 sm:h-10 sm:w-10 items-center justify-center rounded-full {{ $step >= 1 ? 'bg-[#B6C649] text-white' : 'bg-zinc-200 text-zinc-500' }} text-sm sm:text-base font-semibold transition-all">
                            @if($step > 1)
                                <svg class="h-4 w-4 sm:h-5 sm:w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            @else
                                1
                            @endif
                        </div>
                        <span class="ml-2 text-xs sm:text-sm font-medium {{ $step >= 1 ? 'text-[#2C4251]' : 'text-zinc-400' }}">Details</span>
                    </div>
                    
                    <div class="mx-2 sm:mx-4 h-0.5 w-8 sm:w-16 {{ $step >= 2 ? 'bg-[#B6C649]' : 'bg-zinc-200' }} transition-all"></div>
                    
                    <!-- Step 2 -->
                    <div class="flex items-center">
                        <div class="flex h-8 w-8 sm:h-10 sm:w-10 items-center justify-center rounded-full {{ $step >= 2 ? 'bg-[#B6C649] text-white' : 'bg-zinc-200 text-zinc-500' }} text-sm sm:text-base font-semibold transition-all">
                            @if($step > 2)
                                <svg class="h-4 w-4 sm:h-5 sm:w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            @else
                                2
                            @endif
                        </div>
                        <span class="ml-2 text-xs sm:text-sm font-medium {{ $step >= 2 ? 'text-[#2C4251]' : 'text-zinc-400' }}">Payment</span>
                    </div>
                    
                    <div class="mx-2 sm:mx-4 h-0.5 w-8 sm:w-16 {{ $step >= 3 ? 'bg-[#B6C649]' : 'bg-zinc-200' }} transition-all"></div>
                    
                    <!-- Step 3 -->
                    <div class="flex items-center">
                        <div class="flex h-8 w-8 sm:h-10 sm:w-10 items-center justify-center rounded-full {{ $step >= 3 ? 'bg-[#B6C649] text-white' : 'bg-zinc-200 text-zinc-500' }} text-sm sm:text-base font-semibold transition-all">
                            3
                        </div>
                        <span class="ml-2 text-xs sm:text-sm font-medium {{ $step >= 3 ? 'text-[#2C4251]' : 'text-zinc-400' }}">Confirm</span>
                    </div>
                </div>
            </div>
        </div>

        @if(session('error'))
            <div class="mb-6 rounded-xl bg-rose/10 p-4 text-sm text-rose">
                {{ session('error') }}
            </div>
        @endif

        <div class="grid gap-8 lg:grid-cols-3">
            <!-- Main Content -->
            <div class="lg:col-span-2">
                
                <!-- STEP 1: Shipping Details -->
                <div class="space-y-6 {{ $step !== 1 ? 'hidden' : '' }}">
                    <div class="rounded-2xl bg-white p-6 shadow-lg ring-1 ring-[#C1C1C1]/30">
                        <h2 class="mb-6 text-xl font-bold text-[#2C4251]">Shipping Information</h2>
                        
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div class="sm:col-span-2">
                                <label class="mb-1.5 block text-sm font-medium text-[#2C4251]">Full Name *</label>
                                <input type="text" wire:model="shipping_name"
                                    class="w-full rounded-xl border-0 bg-zinc-50 px-4 py-3 text-[#2C4251] ring-1 ring-[#C1C1C1]/50 transition-all focus:bg-white focus:ring-2 focus:ring-[#B6C649]"
                                    placeholder="John Doe">
                                @error('shipping_name') <span class="mt-1 text-xs text-[#D16666]">{{ $message }}</span> @enderror
                            </div>
                            
                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-[#2C4251]">Email *</label>
                                <input type="email" wire:model="shipping_email"
                                    class="w-full rounded-xl border-0 bg-zinc-50 px-4 py-3 text-[#2C4251] ring-1 ring-[#C1C1C1]/50 transition-all focus:bg-white focus:ring-2 focus:ring-[#B6C649]"
                                    placeholder="john@example.com">
                                @error('shipping_email') <span class="mt-1 text-xs text-[#D16666]">{{ $message }}</span> @enderror
                            </div>
                            
                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-[#2C4251]">Phone Number *</label>
                                <input type="tel" wire:model="shipping_phone"
                                    class="w-full rounded-xl border-0 bg-zinc-50 px-4 py-3 text-[#2C4251] ring-1 ring-[#C1C1C1]/50 transition-all focus:bg-white focus:ring-2 focus:ring-[#B6C649]"
                                    placeholder="+32 xxx xxx xxx">
                                @error('shipping_phone') <span class="mt-1 text-xs text-[#D16666]">{{ $message }}</span> @enderror
                            </div>
                            
                            <div class="sm:col-span-2">
                                <label class="mb-1.5 block text-sm font-medium text-[#2C4251]">Street Address *</label>
                                <input type="text" wire:model="shipping_address"
                                    class="w-full rounded-xl border-0 bg-zinc-50 px-4 py-3 text-[#2C4251] ring-1 ring-[#C1C1C1]/50 transition-all focus:bg-white focus:ring-2 focus:ring-[#B6C649]"
                                    placeholder="Street name and number">
                                @error('shipping_address') <span class="mt-1 text-xs text-[#D16666]">{{ $message }}</span> @enderror
                            </div>
                            
                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-[#2C4251]">City *</label>
                                <input type="text" wire:model="shipping_city"
                                    class="w-full rounded-xl border-0 bg-zinc-50 px-4 py-3 text-[#2C4251] ring-1 ring-[#C1C1C1]/50 transition-all focus:bg-white focus:ring-2 focus:ring-[#B6C649]"
                                    placeholder="Brussels">
                                @error('shipping_city') <span class="mt-1 text-xs text-[#D16666]">{{ $message }}</span> @enderror
                            </div>
                            
                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-[#2C4251]">Postal Code *</label>
                                <input type="text" wire:model="shipping_postal_code"
                                    class="w-full rounded-xl border-0 bg-zinc-50 px-4 py-3 text-[#2C4251] ring-1 ring-[#C1C1C1]/50 transition-all focus:bg-white focus:ring-2 focus:ring-[#B6C649]"
                                    placeholder="1000">
                                @error('shipping_postal_code') <span class="mt-1 text-xs text-[#D16666]">{{ $message }}</span> @enderror
                            </div>
                            
                            <div class="sm:col-span-2">
                                <label class="mb-1.5 block text-sm font-medium text-[#2C4251]">Country *</label>
                                <select wire:model="shipping_country"
                                    class="w-full rounded-xl border-0 bg-zinc-50 px-4 py-3 text-[#2C4251] ring-1 ring-[#C1C1C1]/50 transition-all focus:bg-white focus:ring-2 focus:ring-[#B6C649]">
                                    <option value="Belgium">Belgium</option>
                                    <option value="Netherlands">Netherlands</option>
                                    <option value="Germany">Germany</option>
                                    <option value="France">France</option>
                                    <option value="Luxembourg">Luxembourg</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="rounded-2xl bg-white p-6 shadow-lg ring-1 ring-[#C1C1C1]/30">
                        <h2 class="mb-4 text-lg font-semibold text-[#2C4251]">Notes for Seller (Optional)</h2>
                        <textarea wire:model="buyer_notes" rows="3"
                            class="w-full rounded-xl border-0 bg-zinc-50 px-4 py-3 text-[#2C4251] ring-1 ring-[#C1C1C1]/50 transition-all focus:bg-white focus:ring-2 focus:ring-[#B6C649]"
                            placeholder="Any special instructions or questions for the seller..."></textarea>
                    </div>

                    <button wire:click="nextStep" type="button"
                        class="w-full rounded-xl bg-[#B6C649] py-4 text-center font-semibold text-white shadow-lg shadow-[#B6C649]/30 transition-all hover:shadow-xl hover:scale-[1.01]">
                        Continue to Payment
                    </button>
                </div>

                <!-- STEP 2: Payment -->
                <div class="space-y-6 {{ $step !== 2 ? 'hidden' : '' }}">
                    <div class="rounded-2xl bg-white p-6 shadow-lg ring-1 ring-[#C1C1C1]/30">
                        <h2 class="mb-6 text-xl font-bold text-[#2C4251]">Payment Method</h2>
                        
                        <div class="space-y-4">
                            @if($stripeKey && $clientSecret)
                            <label class="group flex cursor-pointer flex-col sm:flex-row sm:items-center gap-3 sm:gap-4 rounded-2xl border-2 p-4 sm:p-5 transition-all {{ $payment_method === 'card' ? 'border-[#B6C649] bg-[#B6C649]/5' : 'border-zinc-200 hover:border-zinc-300' }}">
                                <input type="radio" wire:model.live="payment_method" value="card" class="sr-only">
                                <div class="flex items-center gap-3 sm:gap-4">
                                    <div class="flex h-10 w-10 sm:h-12 sm:w-12 shrink-0 items-center justify-center rounded-xl {{ $payment_method === 'card' ? 'bg-[#B6C649] text-white' : 'bg-zinc-100 text-zinc-500' }} transition-all">
                                        <svg class="h-5 w-5 sm:h-6 sm:w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                                        </svg>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <span class="text-base sm:text-lg font-semibold text-[#2C4251]">Credit or Debit Card</span>
                                        <p class="text-xs sm:text-sm text-[#C1C1C1]">Pay securely with Stripe</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-1.5 sm:gap-2 pl-[52px] sm:pl-0">
                                    <img src="https://js.stripe.com/v3/fingerprinted/img/visa-365725566f9578a9589553aa9296d178.svg" class="h-6 sm:h-8" alt="Visa">
                                    <img src="https://js.stripe.com/v3/fingerprinted/img/mastercard-4d8844094130711885b5e41b28c9848f.svg" class="h-6 sm:h-8" alt="Mastercard">
                                    <img src="https://js.stripe.com/v3/fingerprinted/img/amex-a49b82f46c5cd6a96a6e418a6ca1717c.svg" class="h-6 sm:h-8" alt="Amex">
                                </div>
                            </label>
                            @endif
                            
                            <label class="group flex cursor-pointer items-center gap-3 sm:gap-4 rounded-2xl border-2 p-4 sm:p-5 transition-all {{ $payment_method === 'cash_on_delivery' ? 'border-[#B6C649] bg-[#B6C649]/5' : 'border-zinc-200 hover:border-zinc-300' }}">
                                <input type="radio" wire:model.live="payment_method" value="cash_on_delivery" class="sr-only">
                                <div class="flex h-10 w-10 sm:h-12 sm:w-12 shrink-0 items-center justify-center rounded-xl {{ $payment_method === 'cash_on_delivery' ? 'bg-[#B6C649] text-white' : 'bg-zinc-100 text-zinc-500' }} transition-all">
                                    <svg class="h-5 w-5 sm:h-6 sm:w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                                    </svg>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <span class="text-base sm:text-lg font-semibold text-[#2C4251]">Cash on Delivery</span>
                                    <p class="text-xs sm:text-sm text-[#C1C1C1]">Pay when you receive the item</p>
                                </div>
                            </label>
                        </div>

                        @if($stripeKey && $clientSecret)
                        <div class="mt-6 rounded-2xl bg-zinc-50 p-6 {{ $payment_method !== 'card' ? 'hidden' : '' }}">
                            <h3 class="mb-4 font-semibold text-[#2C4251]">Card Details</h3>
                            <div class="space-y-4">
                                <div>
                                    <label class="mb-2 block text-sm font-medium text-[#2C4251]">Card Number</label>
                                    <div id="card-element" wire:ignore class="rounded-xl border border-[#C1C1C1]/50 bg-white p-4 transition-all focus-within:border-[#B6C649] focus-within:ring-2 focus-within:ring-[#B6C649]/20" style="min-height: 40px;"></div>
                                </div>
                                <div id="card-errors" class="text-sm text-[#D16666]"></div>
                            </div>
                            
                            <div class="mt-4 flex items-center gap-2 text-xs text-[#C1C1C1]">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                </svg>
                                Your payment information is encrypted and secure
                            </div>
                        </div>
                        @endif
                    </div>

                    <div class="flex gap-4">
                        <button wire:click="previousStep" type="button"
                            class="flex-1 rounded-xl bg-zinc-100 py-4 text-center font-semibold text-[#2C4251] transition-all hover:bg-zinc-200">
                            Back
                        </button>
                        <button wire:click="nextStep" type="button"
                            class="flex-1 rounded-xl bg-[#B6C649] py-4 text-center font-semibold text-white shadow-lg shadow-[#B6C649]/30 transition-all hover:shadow-xl hover:scale-[1.01]">
                            Review Order
                        </button>
                    </div>
                </div>

                <!-- STEP 3: Confirm -->
                <div class="space-y-6 {{ $step !== 3 ? 'hidden' : '' }}">
                    <div class="rounded-2xl bg-white p-6 shadow-lg ring-1 ring-[#C1C1C1]/30">
                        <h2 class="mb-6 text-xl font-bold text-[#2C4251]">Review Your Order</h2>
                        
                        <!-- Order Details Summary -->
                        <div class="space-y-6">
                            <!-- Product -->
                            <div class="flex gap-4 rounded-xl bg-zinc-50 p-4">
                                <div class="h-24 w-24 shrink-0 overflow-hidden rounded-xl bg-zinc-200">
                                    @if($product->images->count() > 0)
                                        <img src="{{ asset('storage/' . $product->images->first()->image_path) }}" class="h-full w-full object-cover">
                                    @endif
                                </div>
                                <div class="flex-1">
                                    <h3 class="font-semibold text-[#2C4251]">{{ $product->title }}</h3>
                                    <p class="mt-1 text-sm text-[#C1C1C1]">Condition: {{ ucfirst($product->condition) }}</p>
                                    <p class="mt-1 text-sm text-[#C1C1C1]">Seller: {{ $product->user->name }}</p>
                                    <p class="mt-2 text-lg font-bold text-[#D16666]">€{{ number_format($product->price, 2) }}</p>
                                </div>
                            </div>

                            <!-- Shipping -->
                            <div>
                                <div class="mb-3 flex items-center justify-between">
                                    <h3 class="font-semibold text-[#2C4251]">Shipping Address</h3>
                                    <button wire:click="goToStep(1)" class="text-sm text-[#B6C649] hover:underline">Edit</button>
                                </div>
                                <div class="rounded-xl bg-zinc-50 p-4 text-sm text-[#2C4251]">
                                    <p class="font-medium">{{ $shipping_name }}</p>
                                    <p class="mt-1">{{ $shipping_address }}</p>
                                    <p>{{ $shipping_postal_code }} {{ $shipping_city }}</p>
                                    <p>{{ $shipping_country }}</p>
                                    <p class="mt-2 text-[#C1C1C1]">{{ $shipping_email }} • {{ $shipping_phone }}</p>
                                </div>
                            </div>

                            <!-- Payment Method -->
                            <div>
                                <div class="mb-3 flex items-center justify-between">
                                    <h3 class="font-semibold text-[#2C4251]">Payment Method</h3>
                                    <button wire:click="goToStep(2)" class="text-sm text-[#B6C649] hover:underline">Edit</button>
                                </div>
                                <div class="rounded-xl bg-zinc-50 p-4">
                                    <div class="flex items-center gap-3">
                                        @if($payment_method === 'card')
                                            <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#B6C649]/10 text-[#B6C649]">
                                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                                                </svg>
                                            </div>
                                            <div>
                                                <p class="font-medium text-[#2C4251]">Credit/Debit Card</p>
                                                <p class="text-sm text-[#C1C1C1]">Secure payment via Stripe</p>
                                            </div>
                                        @else
                                            <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#B6C649]/10 text-[#B6C649]">
                                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                                                </svg>
                                            </div>
                                            <div>
                                                <p class="font-medium text-[#2C4251]">Cash on Delivery</p>
                                                <p class="text-sm text-[#C1C1C1]">Pay when you receive the item</p>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            @if($buyer_notes)
                            <div>
                                <h3 class="mb-3 font-semibold text-[#2C4251]">Notes</h3>
                                <div class="rounded-xl bg-zinc-50 p-4 text-sm text-[#2C4251]">
                                    {{ $buyer_notes }}
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>

                    <!-- Price Summary -->
                    <div class="rounded-2xl bg-[#2C4251] p-6 text-white">
                        <div class="space-y-3">
                            <div class="flex justify-between">
                                <span class="text-white/70">Subtotal</span>
                                <span>€{{ number_format($product->price, 2) }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-white/70">Shipping</span>
                                <span class="text-[#B6C649]">Arranged with seller</span>
                            </div>
                            <div class="border-t border-white/20 pt-3">
                                <div class="flex justify-between text-lg font-bold">
                                    <span>Total</span>
                                    <span>€{{ number_format($product->price, 2) }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex gap-4">
                        <button wire:click="previousStep" type="button"
                            class="flex-1 rounded-xl bg-zinc-100 py-4 text-center font-semibold text-[#2C4251] transition-all hover:bg-zinc-200">
                            Back
                        </button>
                        
                        @if($payment_method === 'card' && $stripeKey && $clientSecret)
                        <button type="button" id="pay-button"
                            class="flex-1 rounded-xl bg-gradient-to-r from-[#D16666] to-[#e07777] py-4 text-center font-semibold text-white shadow-lg shadow-[#D16666]/30 transition-all hover:shadow-xl hover:scale-[1.01] disabled:opacity-50 disabled:cursor-not-allowed">
                            <span id="button-text" class="flex items-center justify-center gap-2">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                </svg>
                                Pay €{{ number_format($product->price, 2) }}
                            </span>
                            <span id="spinner" class="hidden flex items-center justify-center gap-2">
                                <svg class="h-5 w-5 animate-spin" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                Processing...
                            </span>
                        </button>
                        @else
                        <button wire:click="placeOrder" type="button" wire:loading.attr="disabled"
                            class="flex-1 rounded-xl bg-gradient-to-r from-[#D16666] to-[#e07777] py-4 text-center font-semibold text-white shadow-lg shadow-[#D16666]/30 transition-all hover:shadow-xl hover:scale-[1.01] disabled:opacity-50">
                            <span wire:loading.remove class="flex items-center justify-center gap-2">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                Place Order
                            </span>
                            <span wire:loading class="flex items-center justify-center gap-2">
                                <svg class="h-5 w-5 animate-spin" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                Processing...
                            </span>
                        </button>
                        @endif
                    </div>
                    
                    <div id="card-errors" class="text-center text-sm text-[#D16666]"></div>
                </div>
            </div>

            <!-- Order Summary Sidebar -->
            <div class="lg:col-span-1">
                <div class="sticky top-4 rounded-2xl bg-white p-6 shadow-lg ring-1 ring-[#C1C1C1]/30">
                    <h2 class="mb-4 text-lg font-bold text-[#2C4251]">Order Summary</h2>
                    
                    <div class="flex gap-4">
                        <div class="h-20 w-20 shrink-0 overflow-hidden rounded-xl bg-zinc-100">
                            @if($product->images->count() > 0)
                                <img src="{{ asset('storage/' . $product->images->first()->image_path) }}" class="h-full w-full object-cover">
                            @endif
                        </div>
                        <div class="flex-1">
                            <h3 class="font-medium text-[#2C4251]">{{ Str::limit($product->title, 30) }}</h3>
                            <p class="mt-1 text-sm text-[#C1C1C1]">{{ ucfirst($product->condition) }}</p>
                        </div>
                    </div>

                    <div class="my-4 border-t border-[#C1C1C1]/30"></div>

                    <div class="space-y-2">
                        <div class="flex justify-between text-sm">
                            <span class="text-[#C1C1C1]">Subtotal</span>
                            <span class="text-[#2C4251]">€{{ number_format($product->price, 2) }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-[#C1C1C1]">Shipping</span>
                            <span class="text-[#B6C649] font-medium">TBD</span>
                        </div>
                    </div>

                    <div class="my-4 border-t border-[#C1C1C1]/30"></div>

                    <div class="flex justify-between">
                        <span class="text-lg font-semibold text-[#2C4251]">Total</span>
                        <span class="text-xl font-bold text-[#D16666]">€{{ number_format($product->price, 2) }}</span>
                    </div>

                    <div class="mt-4 rounded-xl bg-[#B6C649]/10 p-3">
                        <div class="flex items-start gap-2">
                            <svg class="mt-0.5 h-4 w-4 shrink-0 text-[#B6C649]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                            <p class="text-xs text-[#2C4251]">Secure checkout. Your payment info is protected.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const STRIPE_KEY = @json($stripeKey);
        const CLIENT_SECRET = @json($clientSecret);
        
        if (!STRIPE_KEY || !CLIENT_SECRET) return;
        
        // Initialize Stripe once
        if (!window.stripeInstance) {
            window.stripeInstance = Stripe(STRIPE_KEY);
            window.stripeClientSecret = CLIENT_SECRET;
        }
        
        function createAndMountCard() {
            const el = document.getElementById('card-element');
            if (!el) return;
            
            // Skip if already has Stripe element
            if (el.querySelector('iframe') || el.classList.contains('StripeElement')) return;
            
            // Create new card element each time
            const elements = window.stripeInstance.elements();
            window.cardElement = elements.create('card', {
                style: {
                    base: {
                        fontSize: '16px',
                        color: '#2C4251',
                        fontFamily: 'system-ui, sans-serif',
                        '::placeholder': { color: '#9CA3AF' }
                    },
                    invalid: { color: '#D16666', iconColor: '#D16666' }
                },
                hidePostalCode: true
            });
            
            window.cardElement.mount('#card-element');
            
            window.cardElement.on('change', function(event) {
                const errEl = document.getElementById('card-errors');
                if (errEl) errEl.textContent = event.error ? event.error.message : '';
            });
        }
        
        // Mount immediately and on interval (for step changes)
        createAndMountCard();
        setInterval(createAndMountCard, 500);
        
        // Payment handler
        document.addEventListener('click', async function(e) {
            const payButton = e.target.closest('#pay-button');
            if (!payButton || !window.cardElement) return;
            
            const buttonText = document.getElementById('button-text');
            const spinner = document.getElementById('spinner');
            
            payButton.disabled = true;
            if (buttonText) buttonText.classList.add('hidden');
            if (spinner) spinner.classList.remove('hidden');

            try {
                const { paymentIntent, error } = await window.stripeInstance.confirmCardPayment(window.stripeClientSecret, {
                    payment_method: { card: window.cardElement }
                });

                if (error) {
                    document.getElementById('card-errors').textContent = error.message;
                    payButton.disabled = false;
                    if (buttonText) buttonText.classList.remove('hidden');
                    if (spinner) spinner.classList.add('hidden');
                } else if (paymentIntent.status === 'succeeded') {
                    // Get the Checkout Livewire component specifically and call confirmPayment
                    const checkoutEl = document.getElementById('checkout-component');
                    if (checkoutEl) {
                        const wireId = checkoutEl.getAttribute('wire:id');
                        Livewire.find(wireId).call('confirmPayment', paymentIntent.id);
                    }
                }
            } catch (err) {
                console.error(err);
                payButton.disabled = false;
                if (buttonText) buttonText.classList.remove('hidden');
                if (spinner) spinner.classList.add('hidden');
            }
        });
    });
</script>
@endpush
