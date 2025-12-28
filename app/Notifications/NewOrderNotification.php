<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewOrderNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Order $order
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'new_order',
            'order_id' => $this->order->id,
            'product_id' => $this->order->product_id,
            'product_name' => $this->order->product->title,
            'product_image' => $this->order->product->images->first()?->image_path,
            'buyer_id' => $this->order->buyer_id,
            'buyer_name' => $this->order->buyer->name,
            'amount' => $this->order->total_amount,
            'message' => $this->order->buyer->name . ' ordered your "' . $this->order->product->title . '"',
        ];
    }
}
