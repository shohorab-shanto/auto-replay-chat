<x-guest-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="mb-4 flex items-center justify-between">
                    <h2 class="text-xl font-semibold text-gray-800">Chat #{{ substr($chat->uuid, 0, 8) }}</h2>
                    <span class="text-sm text-gray-500">{{ $chat->guest_name }} ({{ $chat->guest_email }})</span>
                </div>

                <div id="chat-messages" class="mb-6 h-96 overflow-y-auto border border-gray-200 rounded-lg p-4 bg-gray-50">
                    @foreach($messages as $message)
                        <div class="mb-3 {{ $message->sender_type === 'guest' ? 'text-right' : 'text-left' }}">
                            <div class="inline-block rounded-lg px-4 py-2 {{ $message->sender_type === 'guest' ? 'bg-blue-500 text-white' : 'bg-gray-200 text-gray-800' }}">
                                <p>{{ $message->content }}</p>
                                <span class="block mt-1 text-xs {{ $message->sender_type === 'guest' ? 'text-blue-100' : 'text-gray-500' }}">
                                    {{ $message->created_at->format('M j, g:i a') }}
                                    @if($message->is_auto_reply)
                                        · Auto-reply
                                    @endif
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>

                <form id="message-form" method="POST" action="{{ route('guest.chats.message', $chat->uuid) }}" class="flex gap-2">
                    @csrf
                    <input type="text" name="content" required placeholder="Type your message..." 
                           class="flex-1 rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-blue-300 focus:outline-none focus:ring" />
                    <button type="submit" 
                            class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                        Send
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const chatMessages = document.getElementById('chat-messages');
            chatMessages.scrollTop = chatMessages.scrollHeight;
            
            const form = document.getElementById('message-form');
            const input = form.querySelector('input[name="content"]');
            
            form.addEventListener('submit', async function(e) {
                e.preventDefault();
                
                if (!input.value.trim()) return;
                
                try {
                    const response = await fetch(form.action, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                        },
                        body: JSON.stringify({ content: input.value })
                    });
                    
                    if (response.ok) {
                        input.value = '';
                        // Reload the page to show the new message
                        window.location.reload();
                    } else {
                        console.error('Error sending message');
                    }
                } catch (error) {
                    console.error('Error:', error);
                }
            });
        });
    </script>
</x-guest-layout>