<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Product;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class Checkout extends Component
{
    public Product $product;
    
    // Form fields
    public string $shipping_name = '';
    public string $shipping_email = '';
    public string $shipping_phone = '';
    public string $shipping_address = '';
    public string $shipping_city = '';
    public string $shipping_postal_code = '';
    public string $shipping_country = 'Belgium';
    public string $buyer_notes = '';
    public string $payment_method = 'cash_on_delivery';

    protected $rules = [
        'shipping_name' => 'required|string|max:255',
        'shipping_email' => 'required|email|max:255',
        'shipping_phone' => 'required|string|max:20',
        'shipping_address' => 'required|string|max:255',
        'shipping_city' => 'required|string|max:100',
        'shipping_postal_code' => 'required|string|max:20',
        'shipping_country' => 'required|string|max:100',
        'buyer_notes' => 'nullable|string|max:1000',
    ];

    public function mount(Product $product): void
    {
        $this->product = $product;
        
        // Pre-fill with user data
        $user = Auth::user();
        $this->shipping_name = $user->name;
        $this->shipping_email = $user->email;
    }

    public function placeOrder()
    {
        $this->validate();

        // Check if product is still available
        if ($this->product->status !== 'active') {
            session()->flash('error', 'This item is no longer available.');
            return;
        }

        // Check if user is not buying their own product
        if ($this->product->user_id === Auth::id()) {
            session()->flash('error', 'You cannot buy your own item.');
            return;
        }

        // Check if there's already a pending order for this product
        $existingOrder = Order::where('product_id', $this->product->id)
            ->whereIn('status', ['pending', 'approved', 'shipped'])
            ->first();

        if ($existingOrder) {
            session()->flash('error', 'This item already has a pending order.');
            return;
        }

        // Create the order
        $order = Order::create([
            'buyer_id' => Auth::id(),
            'seller_id' => $this->product->user_id,
            'product_id' => $this->product->id,
            'total_amount' => $this->product->price,
            'status' => 'pending',
            'shipping_name' => $this->shipping_name,
            'shipping_email' => $this->shipping_email,
            'shipping_phone' => $this->shipping_phone,
            'shipping_address' => $this->shipping_address,
            'shipping_city' => $this->shipping_city,
            'shipping_postal_code' => $this->shipping_postal_code,
            'shipping_country' => $this->shipping_country,
            'buyer_notes' => $this->buyer_notes,
            'payment_method' => $this->payment_method,
        ]);

        session()->flash('success', 'Order placed successfully! Waiting for seller approval.');
        
        return $this->redirect(route('orders.my'), navigate: true);
    }

    public function render()
    {
        return view('livewire.checkout')
            ->layout('components.layouts.app', ['title' => 'Checkout']);
    }
}
