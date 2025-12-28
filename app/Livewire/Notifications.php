<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;

class Notifications extends Component
{
    use WithPagination;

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

    public function deleteNotification(string $notificationId): void
    {
        Auth::user()->notifications()->where('id', $notificationId)->delete();
    }

    public function clearAll(): void
    {
        Auth::user()->notifications()->delete();
    }

    public function getNotificationUrl(array $data): string
    {
        return match ($data['type'] ?? null) {
            'new_order' => route('orders.selling'),
            'new_message' => route('inbox'),
            default => '#',
        };
    }

    public function render()
    {
        return view('livewire.notifications', [
            'notifications' => Auth::user()->notifications()->latest()->paginate(20),
            'unreadCount' => Auth::user()->unreadNotifications()->count(),
        ])->layout('components.layouts.app', ['title' => 'Notifications']);
    }
}
