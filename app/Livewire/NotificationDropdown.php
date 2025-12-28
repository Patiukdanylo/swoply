<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class NotificationDropdown extends Component
{
    public bool $isOpen = false;

    public function toggle(): void
    {
        $this->isOpen = !$this->isOpen;
    }

    public function markAsRead(string $notificationId): void
    {
        $notification = Auth::user()->notifications()->find($notificationId);
        if ($notification) {
            $notification->markAsRead();
        }
    }

    public function markAllAsRead(): void
    {
        Auth::user()->unreadNotifications->markAsRead();
    }

    public function getNotificationUrl(array $data): string
    {
        return match ($data['type'] ?? null) {
            'new_order' => route('orders.selling'),
            'new_message' => route('inbox') . (isset($data['sender_id']) ? '?user=' . $data['sender_id'] : ''),
            default => '#',
        };
    }

    public function render()
    {
        $user = Auth::user();
        
        return view('livewire.notification-dropdown', [
            'notifications' => $user->notifications()->latest()->take(10)->get(),
            'unreadCount' => $user->unreadNotifications()->count(),
        ]);
    }
}
