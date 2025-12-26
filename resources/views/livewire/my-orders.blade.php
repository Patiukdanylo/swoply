<div class="min-h-screen bg-gradient-to-br from-zinc-50 via-white to-sky/5 py-8">
    <div class="mx-auto max-w-6xl px-4">
        
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-jet">My Orders</h1>
            <p class="mt-1 text-slate">Track your purchases and order status</p>
        </div>

        @if(session('success'))
            <div class="mb-6 rounded-xl bg-mint/10 p-4 text-sm text-mint">
                {{ session('success') }}
            </div>
        @endif

        <!-- Filter Tabs -->
        <div class="mb-6 flex flex-wrap gap-2">
            @foreach(['all' => 'All Orders', 'pending' => 'Pending', 'approved' => 'Approved', 'shipped' => 'Shipped', 'completed' => 'Completed', 'cancelled' => 'Cancelled'] as $key => $label)
                <button 
                    wire:click="setFilter('{{ $key }}')"
                    class="rounded-full px-4 py-2 text-sm font-medium transition-all {{ $filter === $key ? 'bg-gradient-to-r from-sky to-lavender text-white shadow-md' : 'bg-white text-slate ring-1 ring-silver/30 hover:bg-zinc-50' }}"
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
                        <div class="mt-4 flex items-center gap-2 text-xs">
                            <span class="flex items-center gap-1 {{ $order->created_at ? 'text-mint' : 'text-silver' }}">
                                <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20"><circle cx="10" cy="10" r="4"/></svg>
                                Ordered
                            </span>
                            <div class="h-px flex-1 bg-silver/50"></div>
                            <span class="flex items-center gap-1 {{ $order->approved_at ? 'text-mint' : 'text-silver' }}">
                                <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20"><circle cx="10" cy="10" r="4"/></svg>
                                Approved
                            </span>
                            <div class="h-px flex-1 bg-silver/50"></div>
                            <span class="flex items-center gap-1 {{ $order->shipped_at ? 'text-mint' : 'text-silver' }}">
                                <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20"><circle cx="10" cy="10" r="4"/></svg>
                                Shipped
                            </span>
                            <div class="h-px flex-1 bg-silver/50"></div>
                            <span class="flex items-center gap-1 {{ $order->completed_at ? 'text-mint' : 'text-silver' }}">
                                <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20"><circle cx="10" cy="10" r="4"/></svg>
                                Completed
                            </span>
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
            <div class="rounded-2xl bg-white p-12 text-center shadow-lg ring-1 ring-silver/30">
                <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-sky/10">
                    <svg class="h-8 w-8 text-sky" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-jet">No orders yet</h3>
                <p class="mt-1 text-slate">When you purchase items, they'll appear here.</p>
                <a href="{{ route('home') }}" class="mt-4 inline-block rounded-full bg-gradient-to-r from-coral to-rose px-6 py-2 text-sm font-medium text-white">
                    Browse Listings
                </a>
            </div>
        @endif
    </div>
</div>
