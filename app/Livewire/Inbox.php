<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Message;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class Inbox extends Component
{
    public function render()
    {
        $userId = Auth::id();

        // Get unique conversations (grouped by the other user and product)
        $conversations = Message::query()
            ->where('sender_id', $userId)
            ->orWhere('receiver_id', $userId)
            ->with(['sender', 'receiver', 'listing.images'])
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy(function ($message) use ($userId) {
                // Create a unique key for each conversation (other user + product)
                $otherUserId = $message->sender_id === $userId 
                    ? $message->receiver_id 
                    : $message->sender_id;
                return $otherUserId . '-' . $message->product_id;
            })
            ->map(function ($messages) use ($userId) {
                $latest = $messages->first();
                $otherUserId = $latest->sender_id === $userId 
                    ? $latest->receiver_id 
                    : $latest->sender_id;
                $otherUser = $latest->sender_id === $userId 
                    ? $latest->receiver 
                    : $latest->sender;
                
                $unreadCount = $messages->where('receiver_id', $userId)
                    ->whereNull('read_at')
                    ->count();

                return (object) [
                    'other_user' => $otherUser,
                    'other_user_id' => $otherUserId,
                    'listing' => $latest->listing,
                    'product_id' => $latest->product_id,
                    'latest_message' => $latest,
                    'unread_count' => $unreadCount,
                ];
            })
            ->sortByDesc(fn ($conv) => $conv->latest_message->created_at)
            ->values();

        return view('livewire.inbox', [
            'conversations' => $conversations,
        ])->layout('components.layouts.app', ['title' => 'Messages']);
    }
}
