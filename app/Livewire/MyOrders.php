<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class MyOrders extends Component
{
    use WithPagination;

    public string $filter = 'all';

    public function setFilter(string $filter): void
    {
        $this->filter = $filter;
        $this->resetPage();
    }

    public function cancelOrder(int $orderId): void
    {
        $order = Order::where('id', $orderId)
            ->where('buyer_id', Auth::id())
            ->whereIn('status', ['pending'])
            ->first();

        if ($order) {
            $order->update(['status' => 'cancelled']);
            session()->flash('success', 'Order cancelled successfully.');
        }
    }

    public function confirmReceived(int $orderId): void
    {
        $order = Order::where('id', $orderId)
            ->where('buyer_id', Auth::id())
            ->where('status', 'shipped')
            ->first();

        if ($order) {
            $order->update([
                'status' => 'completed',
                'completed_at' => now(),
            ]);
            session()->flash('success', 'Order marked as completed!');
        }
    }

    public function render()
    {
        $query = Order::where('buyer_id', Auth::id())
            ->with(['product.images', 'seller'])
            ->latest();

        if ($this->filter !== 'all') {
            $query->where('status', $this->filter);
        }

        return view('livewire.my-orders', [
            'orders' => $query->paginate(10),
        ])->layout('components.layouts.app', ['title' => 'My Orders']);
    }
}
