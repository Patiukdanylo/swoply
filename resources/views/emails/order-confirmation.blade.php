<x-mail::message>
# Order Confirmation

Thank you for your order! Here are your order details:

---

## Order #{{ $order->id }}

**Date:** {{ $order->created_at->format('F j, Y \a\t g:i A') }}

---

## Product Details

<x-mail::table>
| Item | Price |
|:-----|------:|
| {{ $product->title }} | €{{ number_format($order->total_amount, 2) }} |
| **Total** | **€{{ number_format($order->total_amount, 2) }}** |
</x-mail::table>

---

## Payment Information

**Payment Method:** {{ $order->payment_method === 'card' ? 'Credit/Debit Card' : 'Cash on Delivery' }}

@if($order->payment_method === 'card' && $order->paid_at)
**Payment Status:** ✅ Paid on {{ $order->paid_at->format('F j, Y \a\t g:i A') }}
@else
**Payment Status:** Pending
@endif

---

## Shipping Details

**Name:** {{ $order->shipping_name }}<br>
**Email:** {{ $order->shipping_email }}<br>
**Phone:** {{ $order->shipping_phone }}<br>
**Address:** {{ $order->shipping_address }}<br>
**City:** {{ $order->shipping_city }}, {{ $order->shipping_postal_code }}<br>
**Country:** {{ $order->shipping_country }}

---

## Seller Information

**Seller:** {{ $seller->name }}<br>
**Contact:** {{ $seller->email }}

---

<x-mail::button :url="route('orders.my')">
View Your Orders
</x-mail::button>

If you have any questions about your order, please contact the seller directly through the messaging system.

Thanks for shopping with us!<br>
**{{ config('app.name') }}**
</x-mail::message>
