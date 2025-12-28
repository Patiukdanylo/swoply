<div class="min-h-screen bg-gradient-to-b from-[#C1C1C1]/10 to-white">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 py-8 sm:py-12 lg:py-16">
        
        <!-- Header -->
        <div class="text-center mb-8 sm:mb-12">
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-[#2C4251]">Contact Us</h1>
            <p class="mt-3 sm:mt-4 text-base sm:text-lg text-[#C1C1C1] max-w-2xl mx-auto">
                Have a question or feedback? We'd love to hear from you. Send us a message and we'll respond as soon as possible.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12">
            
            <!-- Contact Form -->
            <div class="order-2 lg:order-1">
                <div class="bg-white rounded-2xl shadow-xl ring-1 ring-[#C1C1C1]/20 p-6 sm:p-8">
                    @if($submitted)
                        <div class="text-center py-8">
                            <div class="mx-auto w-16 h-16 sm:w-20 sm:h-20 bg-[#B6C649]/20 rounded-full flex items-center justify-center mb-4">
                                <svg class="w-8 h-8 sm:w-10 sm:h-10 text-[#B6C649]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                            </div>
                            <h3 class="text-xl sm:text-2xl font-bold text-[#2C4251]">Message Sent!</h3>
                            <p class="mt-2 text-[#C1C1C1]">Thank you for reaching out. We'll get back to you soon.</p>
                            <button wire:click="$set('submitted', false)" class="mt-6 inline-flex items-center gap-2 rounded-full bg-[#2C4251] px-6 py-3 text-sm font-semibold text-white transition-all hover:scale-105">
                                Send Another Message
                            </button>
                        </div>
                    @else
                        <form wire:submit="submit" class="space-y-5 sm:space-y-6">
                            <!-- Name -->
                            <div>
                                <label for="name" class="block text-sm font-medium text-[#2C4251] mb-2">Your Name</label>
                                <input 
                                    type="text" 
                                    id="name"
                                    wire:model="name"
                                    placeholder="John Doe"
                                    class="w-full rounded-xl border-0 bg-[#C1C1C1]/10 px-4 py-3 text-[#2C4251] ring-1 ring-[#C1C1C1]/30 transition-all placeholder:text-[#C1C1C1] focus:bg-white focus:ring-2 focus:ring-[#B6C649] focus:outline-none"
                                >
                                @error('name') <span class="text-sm text-[#D16666] mt-1">{{ $message }}</span> @enderror
                            </div>

                            <!-- Email -->
                            <div>
                                <label for="email" class="block text-sm font-medium text-[#2C4251] mb-2">Email Address</label>
                                <input 
                                    type="email" 
                                    id="email"
                                    wire:model="email"
                                    placeholder="john@example.com"
                                    class="w-full rounded-xl border-0 bg-[#C1C1C1]/10 px-4 py-3 text-[#2C4251] ring-1 ring-[#C1C1C1]/30 transition-all placeholder:text-[#C1C1C1] focus:bg-white focus:ring-2 focus:ring-[#B6C649] focus:outline-none"
                                >
                                @error('email') <span class="text-sm text-[#D16666] mt-1">{{ $message }}</span> @enderror
                            </div>

                            <!-- Subject -->
                            <div>
                                <label for="subject" class="block text-sm font-medium text-[#2C4251] mb-2">Subject</label>
                                <input 
                                    type="text" 
                                    id="subject"
                                    wire:model="subject"
                                    placeholder="How can we help?"
                                    class="w-full rounded-xl border-0 bg-[#C1C1C1]/10 px-4 py-3 text-[#2C4251] ring-1 ring-[#C1C1C1]/30 transition-all placeholder:text-[#C1C1C1] focus:bg-white focus:ring-2 focus:ring-[#B6C649] focus:outline-none"
                                >
                                @error('subject') <span class="text-sm text-[#D16666] mt-1">{{ $message }}</span> @enderror
                            </div>

                            <!-- Message -->
                            <div>
                                <label for="message" class="block text-sm font-medium text-[#2C4251] mb-2">Message</label>
                                <textarea 
                                    id="message"
                                    wire:model="message"
                                    rows="5"
                                    placeholder="Tell us more about your inquiry..."
                                    class="w-full rounded-xl border-0 bg-[#C1C1C1]/10 px-4 py-3 text-[#2C4251] ring-1 ring-[#C1C1C1]/30 transition-all placeholder:text-[#C1C1C1] focus:bg-white focus:ring-2 focus:ring-[#B6C649] focus:outline-none resize-none"
                                ></textarea>
                                @error('message') <span class="text-sm text-[#D16666] mt-1">{{ $message }}</span> @enderror
                            </div>

                            <!-- Submit Button -->
                            <button 
                                type="submit"
                                class="w-full rounded-xl bg-[#B6C649] py-3 sm:py-4 text-sm sm:text-base font-semibold text-white shadow-lg shadow-[#B6C649]/30 transition-all hover:scale-[1.02] hover:shadow-xl disabled:opacity-50"
                                wire:loading.attr="disabled"
                            >
                                <span wire:loading.remove>Send Message</span>
                                <span wire:loading class="inline-flex items-center gap-2">
                                    <svg class="animate-spin h-4 w-4" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    Sending...
                                </span>
                            </button>
                        </form>
                    @endif
                </div>
            </div>

            <!-- Contact Info -->
            <div class="order-1 lg:order-2">
                <div class="space-y-6">
                    <!-- Info Cards -->
                    <div class="bg-white rounded-2xl shadow-lg ring-1 ring-[#C1C1C1]/20 p-5 sm:p-6">
                        <div class="flex items-start gap-4">
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#B6C649]/20 text-[#B6C649]">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-semibold text-[#2C4251]">Email Us</h3>
                                <p class="mt-1 text-sm text-[#C1C1C1]">We'll respond within 24 hours</p>
                                <a href="mailto:support@swoply.com" class="mt-2 inline-block text-[#B6C649] font-medium hover:underline">support@swoply.com</a>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl shadow-lg ring-1 ring-[#C1C1C1]/20 p-5 sm:p-6">
                        <div class="flex items-start gap-4">
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#2C4251]/10 text-[#2C4251]">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-semibold text-[#2C4251]">Location</h3>
                                <p class="mt-1 text-sm text-[#C1C1C1]">Based in Belgium</p>
                                <p class="mt-2 text-[#2C4251]">Mechelen, Belgium</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl shadow-lg ring-1 ring-[#C1C1C1]/20 p-5 sm:p-6">
                        <div class="flex items-start gap-4">
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#D16666]/10 text-[#D16666]">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-semibold text-[#2C4251]">Response Time</h3>
                                <p class="mt-1 text-sm text-[#C1C1C1]">We aim to respond quickly</p>
                                <p class="mt-2 text-[#2C4251]">Within 24-48 hours</p>
                            </div>
                        </div>
                    </div>

                    <!-- FAQ Hint -->
                    <div class="bg-gradient-to-br from-[#2C4251] to-[#3d5a6e] rounded-2xl p-5 sm:p-6 text-white">
                        <h3 class="font-semibold text-lg">Frequently Asked Questions</h3>
                        <p class="mt-2 text-white/70 text-sm">Before reaching out, you might find your answer in our FAQ section.</p>
                        <a href="{{ route('home') }}" class="mt-4 inline-flex items-center gap-2 text-[#B6C649] font-medium hover:underline">
                            Browse Marketplace
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
