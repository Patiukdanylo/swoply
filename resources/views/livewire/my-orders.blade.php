<div class="min-h-screen bg-gradient-to-b from-[#C1C1C1]/10 to-white">
    <div class="mx-auto max-w-6xl px-6 py-8">
        
        <!-- Header -->
        <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-3xl font-bold text-[#2C4251]">My Purchases</h1>
                <p class="mt-1 text-[#C1C1C1]">Track your orders and delivery status</p>
            </div>
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 rounded-full bg-[#B6C649] px-6 py-3 font-semibold text-white shadow-lg transition-all hover:scale-105">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                </svg>
                Shop More
            </a>
        </div>

        @if(session('success'))
            <div class="mb-6 rounded-xl bg-[#B6C649]/20 p-4 text-[#2C4251] ring-1 ring-[#B6C649]/30">
                <div class="flex items-center gap-2">
                    <svg class="h-5 w-5 text-[#B6C649]" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    {{ session('success') }}
                </div>
            </div>
        @endif

        <!-- Filter Tabs -->
        <div class="mb-8 flex flex-wrap gap-2">
            @foreach(['all' => 'All Orders', 'pending' => 'Pending', 'approved' => 'Approved', 'shipped' => 'Shipped', 'completed' => 'Completed', 'cancelled' => 'Cancelled'] as $key => $label)
                <button 
                    wire:click="setFilter('{{ $key }}')"
                    class="rounded-full px-5 py-2.5 text-sm font-semibold transition-all duration-200 {{ $filter === $key ? 'bg-[#2C4251] text-white shadow-lg' : 'bg-white text-[#2C4251] ring-1 ring-[#C1C1C1]/30 hover:bg-[#C1C1C1]/10' }}"
                >
                    {{ $label }}
                </button>
            @endforeach
        </div>

        <!-- Orders List -->
        @if($orders->count() > 0)
            <div class="space-y-4">
                @foreach($orders as $order)
                    <div class="rounded-2xl bg-white p-6 shadow-lg ring-1 ring-silver/30">
                        <div class="flex flex-wrap items-start justify-between gap-4">
                            <!-- Product Info -->
                            <div class="flex gap-4">
                                <div class="h-24 w-24 shrink-0 overflow-hidden rounded-xl bg-zinc-100">
                                    @if($order->product->images->count() > 0)
                                        <img src="{{ asset('storage/' . $order->product->images->first()->image_path) }}" class="h-full w-full object-cover">
                                    @endif
                                </div>
                                <div>
                                    <a href="{{ route('listing.show', $order->product_id) }}" class="font-semibold text-jet hover:text-coral">
                                        {{ $order->product->title }}
                                    </a>
                                    <p class="mt-1 text-lg font-bold text-coral">${{ number_format($order->total_amount, 2) }}</p>
                                    <p class="mt-1 text-sm text-slate">Seller: {{ $order->seller->name }}</p>
                                    <p class="text-xs text-silver">Order #{{ $order->id }} • {{ $order->created_at->format('M d, Y') }}</p>
                                </div>
                            </div>

                            <!-- Status & Actions -->
                            <div class="flex flex-col items-end gap-2">
                                <span class="rounded-full bg-{{ $order->status_color }}/10 px-4 py-1.5 text-sm font-medium text-{{ $order->status_color }}">
                                    {{ $order->status_label }}
                                </span>
                                
                                @if($order->status === 'pending')
                                    <button 
                                        wire:click="cancelOrder({{ $order->id }})"
                                        wire:confirm="Are you sure you want to cancel this order?"
                                        class="text-sm text-rose hover:underline"
                                    >
                                        Cancel Order
                                    </button>
                                @endif

                                @if($order->status === 'shipped')
                                    <button 
                                        wire:click="confirmReceived({{ $order->id }})"
                                        class="rounded-lg bg-mint px-4 py-2 text-sm font-medium text-white hover:bg-mint/90"
                                    >
                                        Confirm Received
                                    </button>
                                @endif
                            </div>
                        </div>

                        <!-- Shipping Address -->
                        <div class="mt-4 rounded-xl bg-zinc-50 p-4">
                            <p class="text-xs font-medium uppercase tracking-wide text-slate">Shipping To</p>
                            <p class="mt-1 text-sm text-jet">
                                {{ $order->shipping_name }}<br>
                                {{ $order->shipping_address }}<br>
                                {{ $order->shipping_postal_code }} {{ $order->shipping_city }}, {{ $order->shipping_country }}
                            </p>
                        </div>

                        <!-- Status Timeline -->
                        @if($order->status !== 'cancelled' && $order->status !== 'rejected')
                        <div class="mt-4 overflow-x-auto">
                            <div class="flex items-center gap-2 text-xs min-w-max">
                                <span class="flex items-center gap-1 {{ $order->created_at ? 'text-mint' : 'text-silver' }}">
                                    <svg class="h-3 w-3 sm:h-4 sm:w-4 shrink-0" fill="currentColor" viewBox="0 0 20 20"><circle cx="10" cy="10" r="4"/></svg>
                                    <span class="whitespace-nowrap">Ordered</span>
                                </span>
                                <div class="h-px w-4 sm:w-8 flex-shrink-0 bg-silver/50"></div>
                                <span class="flex items-center gap-1 {{ $order->approved_at ? 'text-mint' : 'text-silver' }}">
                                    <svg class="h-3 w-3 sm:h-4 sm:w-4 shrink-0" fill="currentColor" viewBox="0 0 20 20"><circle cx="10" cy="10" r="4"/></svg>
                                    <span class="whitespace-nowrap">Approved</span>
                                </span>
                                <div class="h-px w-4 sm:w-8 flex-shrink-0 bg-silver/50"></div>
                                <span class="flex items-center gap-1 {{ $order->shipped_at ? 'text-mint' : 'text-silver' }}">
                                    <svg class="h-3 w-3 sm:h-4 sm:w-4 shrink-0" fill="currentColor" viewBox="0 0 20 20"><circle cx="10" cy="10" r="4"/></svg>
                                    <span class="whitespace-nowrap">Shipped</span>
                                </span>
                                <div class="h-px w-4 sm:w-8 flex-shrink-0 bg-silver/50"></div>
                                <span class="flex items-center gap-1 {{ $order->completed_at ? 'text-mint' : 'text-silver' }}">
                                    <svg class="h-3 w-3 sm:h-4 sm:w-4 shrink-0" fill="currentColor" viewBox="0 0 20 20"><circle cx="10" cy="10" r="4"/></svg>
                                    <span class="whitespace-nowrap">Completed</span>
                                </span>
                            </div>
                        </div>
                        @endif

                        @if($order->seller_notes && $order->status === 'rejected')
                            <div class="mt-4 rounded-xl bg-rose/10 p-3">
                                <p class="text-xs font-medium text-rose">Seller's note: {{ $order->seller_notes }}</p>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>

            <div class="mt-6">
                {{ $orders->links() }}
            </div>
        @else
            <div class="rounded-2xl border-2 border-dashed border-[#C1C1C1]/30 p-16 text-center">
                <div class="mx-auto mb-4 flex h-20 w-20 items-center justify-center rounded-full bg-[#2C4251]/10">
                    <svg class="h-10 w-10 text-[#2C4251]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-[#2C4251]">No orders yet</h3>
                <p class="mt-2 text-[#C1C1C1]">When you purchase items, they'll appear here.</p>
                <a href="{{ route('home') }}" class="mt-6 inline-flex items-center gap-2 rounded-full bg-[#B6C649] px-6 py-3 font-semibold text-white shadow-lg transition-all hover:scale-105">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                    Browse Listings
                </a>
            </div>
        @endif
    </div>
</div>
