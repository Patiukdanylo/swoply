<div class="min-h-screen bg-gradient-to-b from-[#C1C1C1]/10 to-white">
    <div class="mx-auto max-w-6xl px-6 py-8">
        
        <!-- Header -->
        <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-3xl font-bold text-[#2C4251]">Selling Orders</h1>
                <p class="mt-1 text-[#C1C1C1]">Review and process incoming orders</p>
            </div>
            @if($pendingCount > 0)
                <div class="inline-flex items-center gap-2 rounded-full bg-[#D16666]/10 px-5 py-2.5 ring-1 ring-[#D16666]/30">
                    <span class="flex h-6 w-6 items-center justify-center rounded-full bg-[#D16666] text-xs font-bold text-white">{{ $pendingCount }}</span>
                    <span class="text-sm font-medium text-[#D16666]">pending {{ Str::plural('order', $pendingCount) }}</span>
                </div>
            @endif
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
            @foreach(['all' => 'All Orders', 'pending' => 'Pending', 'approved' => 'Approved', 'shipped' => 'Shipped', 'completed' => 'Completed', 'rejected' => 'Rejected'] as $key => $label)
                <button 
                    wire:click="setFilter('{{ $key }}')"
                    class="rounded-full px-5 py-2.5 text-sm font-semibold transition-all duration-200 {{ $filter === $key ? 'bg-[#2C4251] text-white shadow-lg' : 'bg-white text-[#2C4251] ring-1 ring-[#C1C1C1]/30 hover:bg-[#C1C1C1]/10' }}"
                >
                    {{ $label }}
                    @if($key === 'pending' && $pendingCount > 0)
                        <span class="ml-1 rounded-full {{ $filter === $key ? 'bg-[#D16666]' : 'bg-[#D16666]' }} px-2 py-0.5 text-xs text-white">{{ $pendingCount }}</span>
                    @endif
                </button>
            @endforeach
        </div>

        <!-- Orders List -->
        @if($orders->count() > 0)
            <div class="space-y-4">
                @foreach($orders as $order)
                    <div class="rounded-2xl bg-white p-6 shadow-lg ring-1 ring-silver/30 {{ $order->status === 'pending' ? 'ring-gold/50' : '' }}">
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
                                    <p class="mt-1 text-sm text-slate">Buyer: {{ $order->buyer->name }}</p>
                                    <p class="text-xs text-silver">Order #{{ $order->id }} • {{ $order->created_at->format('M d, Y H:i') }}</p>
                                </div>
                            </div>

                            <!-- Status & Actions -->
                            <div class="flex flex-col items-end gap-2">
                                <span class="rounded-full bg-{{ $order->status_color }}/10 px-4 py-1.5 text-sm font-medium text-{{ $order->status_color }}">
                                    {{ $order->status_label }}
                                </span>
                                
                                @if($order->status === 'pending')
                                    <div class="flex gap-2">
                                        <button 
                                            wire:click="approveOrder({{ $order->id }})"
                                            class="rounded-lg bg-mint px-4 py-2 text-sm font-medium text-white hover:bg-mint/90"
                                        >
                                            Approve
                                        </button>
                                        <button 
                                            wire:click="openRejectModal({{ $order->id }})"
                                            class="rounded-lg bg-rose/10 px-4 py-2 text-sm font-medium text-rose hover:bg-rose/20"
                                        >
                                            Reject
                                        </button>
                                    </div>
                                @endif

                                @if($order->status === 'approved')
                                    <button 
                                        wire:click="markAsShipped({{ $order->id }})"
                                        class="rounded-lg bg-lavender px-4 py-2 text-sm font-medium text-white hover:bg-lavender/90"
                                    >
                                        Mark as Shipped
                                    </button>
                                @endif
                            </div>
                        </div>

                        <!-- Shipping Address -->
                        <div class="mt-4 grid gap-4 sm:grid-cols-2">
                            <div class="rounded-xl bg-zinc-50 p-4">
                                <p class="text-xs font-medium uppercase tracking-wide text-slate">Ship To</p>
                                <p class="mt-1 text-sm text-jet">
                                    {{ $order->shipping_name }}<br>
                                    {{ $order->shipping_address }}<br>
                                    {{ $order->shipping_postal_code }} {{ $order->shipping_city }}<br>
                                    {{ $order->shipping_country }}
                                </p>
                            </div>
                            <div class="rounded-xl bg-zinc-50 p-4">
                                <p class="text-xs font-medium uppercase tracking-wide text-slate">Contact</p>
                                <p class="mt-1 text-sm text-jet">
                                    {{ $order->shipping_email }}<br>
                                    {{ $order->shipping_phone }}
                                </p>
                                <a href="{{ route('conversation', $order->buyer_id) }}" class="mt-2 inline-flex items-center gap-1 text-sm text-coral hover:underline">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                                    </svg>
                                    Message Buyer
                                </a>
                            </div>
                        </div>

                        @if($order->buyer_notes)
                            <div class="mt-4 rounded-xl bg-lavender/10 p-3">
                                <p class="text-xs font-medium text-lavender">Buyer's note:</p>
                                <p class="mt-1 text-sm text-jet">{{ $order->buyer_notes }}</p>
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
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-[#2C4251]">No orders yet</h3>
                <p class="mt-2 text-[#C1C1C1]">When buyers order your items, they'll appear here.</p>
                <a href="{{ route('listing.create') }}" class="mt-6 inline-flex items-center gap-2 rounded-full bg-[#B6C649] px-6 py-3 font-semibold text-white shadow-lg transition-all hover:scale-105">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                    </svg>
                    Create a Listing
                </a>
            </div>
        @endif
    </div>

    <!-- Reject Modal -->
    @if($rejectingOrderId)
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-jet/50 backdrop-blur-sm p-4">
        <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl">
            <h3 class="text-lg font-semibold text-jet">Reject Order</h3>
            <p class="mt-1 text-sm text-slate">Please provide a reason for rejecting this order.</p>
            
            <textarea 
                wire:model="rejectReason"
                rows="3"
                class="mt-4 w-full rounded-xl border-0 bg-zinc-50 px-4 py-3 text-jet ring-1 ring-silver/50 focus:bg-white focus:ring-2 focus:ring-rose"
                placeholder="Reason for rejection (optional)..."
            ></textarea>

            <div class="mt-4 flex gap-2">
                <button 
                    wire:click="rejectOrder"
                    class="flex-1 rounded-xl bg-rose py-3 text-sm font-medium text-white hover:bg-rose/90"
                >
                    Confirm Reject
                </button>
                <button 
                    wire:click="closeRejectModal"
                    class="flex-1 rounded-xl bg-zinc-100 py-3 text-sm font-medium text-jet hover:bg-zinc-200"
                >
                    Cancel
                </button>
            </div>
        </div>
    </div>
    @endif
</div>
