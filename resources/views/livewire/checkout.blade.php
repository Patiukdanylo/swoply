<div class="min-h-screen bg-gradient-to-br from-zinc-50 via-white to-mint/5 py-8">
    <div class="mx-auto max-w-4xl px-4">
        
        <!-- Header -->
        <div class="mb-8">
            <a href="{{ route('listing.show', $product->id) }}" class="inline-flex items-center gap-2 text-sm text-slate hover:text-jet">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                Back to listing
            </a>
            <h1 class="mt-4 text-3xl font-bold text-jet">Checkout</h1>
            <p class="mt-1 text-slate">Complete your order details</p>
        </div>

        @if(session('error'))
            <div class="mb-6 rounded-xl bg-rose/10 p-4 text-sm text-rose">
                {{ session('error') }}
            </div>
        @endif

        <div class="grid gap-8 lg:grid-cols-3">
            <!-- Order Form -->
            <div class="lg:col-span-2">
                <form wire:submit="placeOrder" class="space-y-6">
                    <!-- Shipping Information -->
                    <div class="rounded-2xl bg-white p-6 shadow-lg ring-1 ring-silver/30">
                        <h2 class="mb-4 flex items-center gap-2 text-lg font-semibold text-jet">
                            <div class="flex h-8 w-8 items-center justify-center rounded-full bg-coral/10 text-coral">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </div>
                            Shipping Information
                        </h2>
                        
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div class="sm:col-span-2">
                                <label class="mb-1.5 block text-sm font-medium text-jet">Full Name</label>
                                <input 
                                    type="text" 
                                    wire:model="shipping_name"
                                    class="w-full rounded-xl border-0 bg-zinc-50 px-4 py-3 text-jet ring-1 ring-silver/50 focus:bg-white focus:ring-2 focus:ring-coral"
                                    placeholder="John Doe"
                                >
                                @error('shipping_name') <span class="mt-1 text-xs text-rose">{{ $message }}</span> @enderror
                            </div>
                            
                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-jet">Email</label>
                                <input 
                                    type="email" 
                                    wire:model="shipping_email"
                                    class="w-full rounded-xl border-0 bg-zinc-50 px-4 py-3 text-jet ring-1 ring-silver/50 focus:bg-white focus:ring-2 focus:ring-coral"
                                    placeholder="john@example.com"
                                >
                                @error('shipping_email') <span class="mt-1 text-xs text-rose">{{ $message }}</span> @enderror
                            </div>
                            
                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-jet">Phone Number</label>
                                <input 
                                    type="tel" 
                                    wire:model="shipping_phone"
                                    class="w-full rounded-xl border-0 bg-zinc-50 px-4 py-3 text-jet ring-1 ring-silver/50 focus:bg-white focus:ring-2 focus:ring-coral"
                                    placeholder="+32 xxx xxx xxx"
                                >
                                @error('shipping_phone') <span class="mt-1 text-xs text-rose">{{ $message }}</span> @enderror
                            </div>
                            
                            <div class="sm:col-span-2">
                                <label class="mb-1.5 block text-sm font-medium text-jet">Street Address</label>
                                <input 
                                    type="text" 
                                    wire:model="shipping_address"
                                    class="w-full rounded-xl border-0 bg-zinc-50 px-4 py-3 text-jet ring-1 ring-silver/50 focus:bg-white focus:ring-2 focus:ring-coral"
                                    placeholder="Street name and number"
                                >
                                @error('shipping_address') <span class="mt-1 text-xs text-rose">{{ $message }}</span> @enderror
                            </div>
                            
                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-jet">City</label>
                                <input 
                                    type="text" 
                                    wire:model="shipping_city"
                                    class="w-full rounded-xl border-0 bg-zinc-50 px-4 py-3 text-jet ring-1 ring-silver/50 focus:bg-white focus:ring-2 focus:ring-coral"
                                    placeholder="Brussels"
                                >
                                @error('shipping_city') <span class="mt-1 text-xs text-rose">{{ $message }}</span> @enderror
                            </div>
                            
                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-jet">Postal Code</label>
                                <input 
                                    type="text" 
                                    wire:model="shipping_postal_code"
                                    class="w-full rounded-xl border-0 bg-zinc-50 px-4 py-3 text-jet ring-1 ring-silver/50 focus:bg-white focus:ring-2 focus:ring-coral"
                                    placeholder="1000"
                                >
                                @error('shipping_postal_code') <span class="mt-1 text-xs text-rose">{{ $message }}</span> @enderror
                            </div>
                            
                            <div class="sm:col-span-2">
                                <label class="mb-1.5 block text-sm font-medium text-jet">Country</label>
                                <select 
                                    wire:model="shipping_country"
                                    class="w-full rounded-xl border-0 bg-zinc-50 px-4 py-3 text-jet ring-1 ring-silver/50 focus:bg-white focus:ring-2 focus:ring-coral"
                                >
                                    <option value="Belgium">Belgium</option>
                                    <option value="Netherlands">Netherlands</option>
                                    <option value="Germany">Germany</option>
                                    <option value="France">France</option>
                                    <option value="Luxembourg">Luxembourg</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Additional Notes -->
                    <div class="rounded-2xl bg-white p-6 shadow-lg ring-1 ring-silver/30">
                        <h2 class="mb-4 flex items-center gap-2 text-lg font-semibold text-jet">
                            <div class="flex h-8 w-8 items-center justify-center rounded-full bg-lavender/10 text-lavender">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/>
                                </svg>
                            </div>
                            Notes for Seller (Optional)
                        </h2>
                        <textarea 
                            wire:model="buyer_notes"
                            rows="3"
                            class="w-full rounded-xl border-0 bg-zinc-50 px-4 py-3 text-jet ring-1 ring-silver/50 focus:bg-white focus:ring-2 focus:ring-lavender"
                            placeholder="Any special instructions or questions for the seller..."
                        ></textarea>
                    </div>

                    <!-- Payment Method -->
                    <div class="rounded-2xl bg-white p-6 shadow-lg ring-1 ring-silver/30">
                        <h2 class="mb-4 flex items-center gap-2 text-lg font-semibold text-jet">
                            <div class="flex h-8 w-8 items-center justify-center rounded-full bg-mint/10 text-mint">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                            </div>
                            Payment Method
                        </h2>
                        <div class="space-y-3">
                            <label class="flex cursor-pointer items-center gap-3 rounded-xl bg-mint/5 p-4 ring-2 ring-mint">
                                <input type="radio" wire:model="payment_method" value="cash_on_delivery" checked class="h-4 w-4 text-mint focus:ring-mint">
                                <div>
                                    <span class="font-medium text-jet">Cash on Delivery</span>
                                    <p class="text-sm text-slate">Pay when you receive the item</p>
                                </div>
                            </label>
                        </div>
                        <p class="mt-3 text-xs text-slate">* More payment methods coming soon</p>
                    </div>

                    <!-- Submit Button -->
                    <button 
                        type="submit"
                        wire:loading.attr="disabled"
                        class="w-full rounded-xl bg-gradient-to-r from-coral to-rose py-4 text-center font-semibold text-white shadow-lg shadow-coral/30 transition-all hover:shadow-xl disabled:opacity-50"
                    >
                        <span wire:loading.remove>Place Order</span>
                        <span wire:loading>Processing...</span>
                    </button>
                </form>
            </div>

            <!-- Order Summary -->
            <div class="lg:col-span-1">
                <div class="sticky top-4 rounded-2xl bg-white p-6 shadow-lg ring-1 ring-silver/30">
                    <h2 class="mb-4 text-lg font-semibold text-jet">Order Summary</h2>
                    
                    <!-- Product -->
                    <div class="flex gap-4">
                        <div class="h-20 w-20 shrink-0 overflow-hidden rounded-xl bg-zinc-100">
                            @if($product->images->count() > 0)
                                <img src="{{ asset('storage/' . $product->images->first()->image_path) }}" class="h-full w-full object-cover">
                            @endif
                        </div>
                        <div class="flex-1">
                            <h3 class="font-medium text-jet">{{ Str::limit($product->title, 40) }}</h3>
                            <p class="mt-1 text-sm text-slate">{{ $product->condition }}</p>
                            <p class="mt-1 text-sm text-slate">Seller: {{ $product->user->name }}</p>
                        </div>
                    </div>

                    <div class="my-4 border-t border-silver/30"></div>

                    <!-- Price Breakdown -->
                    <div class="space-y-2">
                        <div class="flex justify-between text-sm">
                            <span class="text-slate">Item Price</span>
                            <span class="text-jet">${{ number_format($product->price, 2) }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-slate">Shipping</span>
                            <span class="text-mint font-medium">Arranged with seller</span>
                        </div>
                    </div>

                    <div class="my-4 border-t border-silver/30"></div>

                    <div class="flex justify-between">
                        <span class="text-lg font-semibold text-jet">Total</span>
                        <span class="text-xl font-bold text-coral">${{ number_format($product->price, 2) }}</span>
                    </div>

                    <div class="mt-4 rounded-xl bg-sky/10 p-3">
                        <div class="flex items-start gap-2">
                            <svg class="mt-0.5 h-4 w-4 shrink-0 text-sky" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <p class="text-xs text-sky">Your order will be sent to the seller for approval. They will confirm availability and shipping details.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
