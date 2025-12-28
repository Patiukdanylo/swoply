<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Message;
use App\Models\User;
use App\Models\Product;
use App\Notifications\NewMessageNotification;
use Illuminate\Support\Facades\Auth;

class Conversation extends Component
{
    public User $otherUser;
    public ?Product $listing = null;
    public string $newMessage = '';

    public function mount(User $user, ?Product $listing = null): void
    {
        $this->otherUser = $user;
        $this->listing = $listing;

        // Mark messages as read
        $this->markAsRead();
    }

    public function markAsRead(): void
    {
        Message::where('sender_id', $this->otherUser->id)
            ->where('receiver_id', Auth::id())
            ->when($this->listing, fn ($q) => $q->where('product_id', $this->listing->id))
            ->whereNull('read_at')
            ->update(['read_at' => now()]);
    }

    public function sendMessage(): void
    {
        $this->validate([
            'newMessage' => 'required|string|max:2000',
        ]);

        $message = Message::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $this->otherUser->id,
            'product_id' => $this->listing?->id,
            'body' => $this->newMessage,
        ]);

        // Notify the receiver about the new message
        $message->load(['sender', 'listing']);
        $this->otherUser->notify(new NewMessageNotification($message));

        $this->newMessage = '';
        
        // Dispatch event for potential real-time updates
        $this->dispatch('message-sent');
    }

    public function render()
    {
        $messages = Message::query()
            ->where(function ($query) {
                $query->where('sender_id', Auth::id())
                    ->where('receiver_id', $this->otherUser->id);
            })
            ->orWhere(function ($query) {
                $query->where('sender_id', $this->otherUser->id)
                    ->where('receiver_id', Auth::id());
            })
            ->when($this->listing, fn ($q) => $q->where('product_id', $this->listing->id))
            ->with(['sender'])
            ->orderBy('created_at', 'asc')
            ->get();

        return view('livewire.conversation', [
            'messages' => $messages,
        ])->layout('components.layouts.app', ['title' => 'Conversation with ' . $this->otherUser->name]);
    }
}
