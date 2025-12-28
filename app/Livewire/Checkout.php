<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Product;
use App\Models\Order;
use App\Mail\OrderConfirmation;
use App\Notifications\NewOrderNotification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Stripe\Stripe;
use Stripe\PaymentIntent;

class Checkout extends Component
{
    public Product $product;
    
    // Step management (1 = details, 2 = payment, 3 = confirm)
    public int $step = 1;
    
    // Form fields
    public string $shipping_name = '';
    public string $shipping_email = '';
    public string $shipping_phone = '';
    public string $shipping_address = '';
    public string $shipping_city = '';
    public string $shipping_postal_code = '';
    public string $shipping_country = 'Belgium';
    public string $buyer_notes = '';
    public string $payment_method = 'card';
    
    // Stripe
    public ?string $clientSecret = null;
    public ?string $paymentIntentId = null;
    public bool $cardComplete = false;

    protected $rules = [
        'shipping_name' => 'required|string|min:2|max:255',
        'shipping_email' => 'required|email|max:255',
        'shipping_phone' => 'required|string|min:8|max:20|regex:/^[+]?[0-9\s\-]+$/',
        'shipping_address' => 'required|string|min:5|max:255',
        'shipping_city' => 'required|string|min:2|max:100',
        'shipping_postal_code' => 'required|string|min:3|max:20|regex:/^[A-Za-z0-9\s\-]+$/',
        'shipping_country' => 'required|string|min:2|max:100',
        'buyer_notes' => 'nullable|string|max:1000',
    ];

    protected $messages = [
        'shipping_name.required' => 'Please enter your full name.',
        'shipping_name.min' => 'Name must be at least 2 characters.',
        'shipping_email.required' => 'Please enter your email address.',
        'shipping_email.email' => 'Please enter a valid email address.',
        'shipping_phone.required' => 'Please enter your phone number.',
        'shipping_phone.min' => 'Phone number must be at least 8 digits.',
        'shipping_phone.regex' => 'Please enter a valid phone number (digits, spaces, and dashes only).',
        'shipping_address.required' => 'Please enter your street address.',
        'shipping_address.min' => 'Address must be at least 5 characters.',
        'shipping_city.required' => 'Please enter your city.',
        'shipping_city.min' => 'City name must be at least 2 characters.',
        'shipping_postal_code.required' => 'Please enter your postal code.',
        'shipping_postal_code.min' => 'Postal code must be at least 3 characters.',
        'shipping_postal_code.regex' => 'Please enter a valid postal code.',
        'shipping_country.required' => 'Please enter your country.',
        'shipping_country.min' => 'Country name must be at least 2 characters.',
        'buyer_notes.max' => 'Notes cannot exceed 1000 characters.',
    ];

    public function mount(Product $product): void
    {
        $this->product = $product;
        
        // Pre-fill with user data
        $user = Auth::user();
        $this->shipping_name = $user->name;
        $this->shipping_email = $user->email;
        $this->shipping_phone = $user->phone ?? '';
        $this->shipping_address = $user->address ?? '';
        $this->shipping_city = $user->city ?? '';
        $this->shipping_postal_code = $user->postal_code ?? '';
        
        // Create Stripe PaymentIntent
        $this->createPaymentIntent();
    }

    public function createPaymentIntent(): void
    {
        if (!config('services.stripe.secret')) {
            return;
        }

        Stripe::setApiKey(config('services.stripe.secret'));
        
        $paymentIntent = PaymentIntent::create([
            'amount' => (int) ($this->product->price * 100), // Amount in cents
            'currency' => 'eur',
            'metadata' => [
                'product_id' => $this->product->id,
                'buyer_id' => Auth::id(),
            ],
        ]);

        $this->clientSecret = $paymentIntent->client_secret;
        $this->paymentIntentId = $paymentIntent->id;
    }

    public function goToStep(int $step): void
    {
        if ($step === 2) {
            $this->validate();
        }
        $this->step = $step;
    }

    public function nextStep(): void
    {
        if ($this->step === 1) {
            $this->validate();
        }
        $this->step = min($this->step + 1, 3);
    }

    public function previousStep(): void
    {
        $this->step = max($this->step - 1, 1);
    }

    public function setCardComplete(bool $complete): void
    {
        $this->cardComplete = $complete;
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
            'stripe_payment_intent_id' => $this->paymentIntentId,
            'stripe_payment_status' => 'pending',
        ]);

        // Notify the seller about the new order
        $order->load(['product.images', 'buyer', 'seller']);
        $this->product->user->notify(new NewOrderNotification($order));

        // Send order confirmation email to buyer
        Mail::to($this->shipping_email)->send(new OrderConfirmation($order));

        session()->flash('success', 'Order placed successfully! Confirmation email sent.');
        
        return $this->redirect(route('orders.my'), navigate: true);
    }

    public function confirmPayment(string $paymentIntentId)
    {
        $this->validate();

        // Check if product is still available
        if ($this->product->status !== 'active') {
            $this->dispatch('payment-error', message: 'This item is no longer available.');
            return;
        }

        // Check if user is not buying their own product
        if ($this->product->user_id === Auth::id()) {
            $this->dispatch('payment-error', message: 'You cannot buy your own item.');
            return;
        }

        // Check if there's already a pending order for this product
        $existingOrder = Order::where('product_id', $this->product->id)
            ->whereIn('status', ['pending', 'approved', 'shipped'])
            ->first();

        if ($existingOrder) {
            $this->dispatch('payment-error', message: 'This item already has a pending order.');
            return;
        }

        // Verify payment with Stripe
        Stripe::setApiKey(config('services.stripe.secret'));
        $paymentIntent = PaymentIntent::retrieve($paymentIntentId);

        if ($paymentIntent->status !== 'succeeded') {
            $this->dispatch('payment-error', message: 'Payment was not successful.');
            return;
        }

        // Create the order with successful payment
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
            'payment_method' => 'card',
            'stripe_payment_intent_id' => $paymentIntentId,
            'stripe_payment_status' => 'succeeded',
            'paid_at' => now(),
        ]);

        // Notify the seller about the new order
        $order->load(['product.images', 'buyer', 'seller']);
        $this->product->user->notify(new NewOrderNotification($order));

        // Send order confirmation email to buyer
        Mail::to($this->shipping_email)->send(new OrderConfirmation($order));

        session()->flash('success', 'Payment successful! Confirmation email sent.');
        
        return $this->redirect(route('orders.my'), navigate: true);
    }

    public function render()
    {
        return view('livewire.checkout', [
            'stripeKey' => config('services.stripe.key'),
        ])->layout('components.layouts.app', ['title' => 'Checkout']);
    }
}
