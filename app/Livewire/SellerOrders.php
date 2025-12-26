<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class SellerOrders extends Component
{
    use WithPagination;

    public string $filter = 'all';
    public string $rejectReason = '';
    public ?int $rejectingOrderId = null;

    public function setFilter(string $filter): void
    {
        $this->filter = $filter;
        $this->resetPage();
    }

    public function approveOrder(int $orderId): void
    {
        $order = Order::where('id', $orderId)
            ->where('seller_id', Auth::id())
            ->where('status', 'pending')
            ->first();

        if ($order) {
            $order->update([
                'status' => 'approved',
                'approved_at' => now(),
            ]);
            
            // Mark product as sold/reserved
            $order->product->update(['status' => 'sold']);
            
            session()->flash('success', 'Order approved! Please ship the item.');
        }
    }

    public function openRejectModal(int $orderId): void
    {
        $this->rejectingOrderId = $orderId;
        $this->rejectReason = '';
    }

    public function closeRejectModal(): void
    {
        $this->rejectingOrderId = null;
        $this->rejectReason = '';
    }

    public function rejectOrder(): void
    {
        if (!$this->rejectingOrderId) return;

        $order = Order::where('id', $this->rejectingOrderId)
            ->where('seller_id', Auth::id())
            ->where('status', 'pending')
            ->first();

        if ($order) {
            $order->update([
                'status' => 'rejected',
                'seller_notes' => $this->rejectReason,
            ]);
            session()->flash('success', 'Order rejected.');
        }

        $this->closeRejectModal();
    }

    public function markAsShipped(int $orderId): void
    {
        $order = Order::where('id', $orderId)
            ->where('seller_id', Auth::id())
            ->where('status', 'approved')
            ->first();

        if ($order) {
            $order->update([
                'status' => 'shipped',
                'shipped_at' => now(),
            ]);
            session()->flash('success', 'Order marked as shipped!');
        }
    }

    public function render()
    {
        $query = Order::where('seller_id', Auth::id())
            ->with(['product.images', 'buyer'])
            ->latest();

        if ($this->filter !== 'all') {
            $query->where('status', $this->filter);
        }

        $pendingCount = Order::where('seller_id', Auth::id())
            ->where('status', 'pending')
            ->count();

        return view('livewire.seller-orders', [
            'orders' => $query->paginate(10),
            'pendingCount' => $pendingCount,
        ])->layout('components.layouts.app', ['title' => 'Manage Orders']);
    }
}
