<div class="flex h-[calc(100vh-4rem)] flex-col p-4 sm:p-6" wire:poll.5s="markAsRead">
    <!-- Header -->
    <div class="mb-4 flex flex-col gap-3 border-b pb-4 dark:border-zinc-700 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex items-center gap-3 sm:gap-4">
            <a href="{{ route('inbox') }}" class="rounded-lg p-2 text-zinc-500 hover:bg-zinc-100 hover:text-zinc-700 dark:text-zinc-400 dark:hover:bg-zinc-800 dark:hover:text-zinc-300">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"></path>
                </svg>
            </a>
            <div class="flex items-center gap-3">
                <div class="flex h-9 w-9 sm:h-10 sm:w-10 items-center justify-center rounded-full bg-zinc-200 text-sm font-medium text-zinc-600 dark:bg-zinc-700 dark:text-zinc-300">
                    {{ strtoupper(substr($otherUser->name, 0, 1)) }}
                </div>
                <div class="min-w-0">
                    <h1 class="font-semibold dark:text-white truncate">{{ $otherUser->name }}</h1>
                    @if($listing)
                        <p class="text-xs text-zinc-500 dark:text-zinc-400 truncate">
                            Regarding: <a href="{{ route('listing.show', $listing->id) }}" class="underline hover:text-zinc-700 dark:hover:text-zinc-300">{{ Str::limit($listing->title, 20) }}</a>
                        </p>
                    @endif
                </div>
            </div>
        </div>

        @if($listing)
            <a href="{{ route('listing.show', $listing->id) }}" class="flex items-center gap-3 rounded-lg border p-2 transition hover:bg-zinc-50 dark:border-zinc-700 dark:hover:bg-zinc-800">
                @if($listing->images->count() > 0)
                    <div class="h-10 w-10 shrink-0 overflow-hidden rounded bg-zinc-100 dark:bg-zinc-700">
                        <img src="{{ asset('storage/' . $listing->images->first()->image_path) }}" alt="" class="h-full w-full object-cover">
                    </div>
                @endif
                <div class="min-w-0 text-left sm:text-right">
                    <p class="text-sm font-medium dark:text-white truncate">{{ Str::limit($listing->title, 20) }}</p>
                    <p class="text-xs font-semibold text-green-600 dark:text-green-400">${{ number_format($listing->price, 2) }}</p>
                </div>
            </a>
        @endif
    </div>

    <!-- Messages -->
    <div class="flex-1 space-y-4 overflow-y-auto pb-4" id="messages-container">
        @forelse($messages as $message)
            <div class="flex {{ $message->sender_id === auth()->id() ? 'justify-end' : 'justify-start' }}">
                <div class="max-w-[75%] {{ $message->sender_id === auth()->id() ? 'order-2' : '' }}">
                    <div class="rounded-2xl px-4 py-2 {{ $message->sender_id === auth()->id() ? 'bg-zinc-900 text-white dark:bg-zinc-100 dark:text-zinc-900' : 'bg-zinc-100 text-zinc-900 dark:bg-zinc-800 dark:text-white' }}">
                        <p class="whitespace-pre-wrap break-words text-sm">{{ $message->body }}</p>
                    </div>
                    <p class="mt-1 text-xs text-zinc-400 {{ $message->sender_id === auth()->id() ? 'text-right' : '' }}">
                        {{ $message->created_at->format('M j, g:i A') }}
                        @if($message->sender_id === auth()->id() && $message->read_at)
                            <span class="ml-1 text-green-500">✓</span>
                        @endif
                    </p>
                </div>
            </div>
        @empty
            <div class="flex h-full items-center justify-center">
                <div class="text-center">
                    <p class="text-zinc-500 dark:text-zinc-400">No messages yet. Start the conversation!</p>
                </div>
            </div>
        @endforelse
    </div>

    <!-- Message Input -->
    <div class="border-t pt-4 dark:border-zinc-700">
        <form wire:submit="sendMessage" class="flex gap-3">
            <div class="flex-1">
                <textarea
                    wire:model="newMessage"
                    rows="1"
                    placeholder="Type your message..."
                    class="w-full resize-none rounded-lg border border-zinc-300 px-4 py-3 text-sm focus:border-zinc-500 focus:outline-none focus:ring-1 focus:ring-zinc-500 dark:border-zinc-600 dark:bg-zinc-800 dark:text-white dark:placeholder-zinc-400"
                    onkeydown="if(event.key === 'Enter' && !event.shiftKey) { event.preventDefault(); this.form.requestSubmit(); }"
                ></textarea>
                @error('newMessage') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>
            <button
                type="submit"
                class="shrink-0 rounded-lg bg-zinc-900 px-6 py-3 text-sm font-semibold text-white hover:bg-zinc-800 disabled:opacity-50 dark:bg-zinc-100 dark:text-zinc-900 dark:hover:bg-zinc-200"
                wire:loading.attr="disabled"
            >
                <span wire:loading.remove>Send</span>
                <span wire:loading>...</span>
            </button>
        </form>
    </div>
</div>

<script>
    document.addEventListener('livewire:initialized', () => {
        // Scroll to bottom on load
        const container = document.getElementById('messages-container');
        if (container) {
            container.scrollTop = container.scrollHeight;
        }

        // Scroll to bottom when new message is sent
        Livewire.on('message-sent', () => {
            setTimeout(() => {
                const container = document.getElementById('messages-container');
                if (container) {
                    container.scrollTop = container.scrollHeight;
                }
            }, 100);
        });
    });
</script>
