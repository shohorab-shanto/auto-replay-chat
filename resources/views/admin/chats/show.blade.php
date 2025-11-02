<x-admin-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Chat Transcript
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <div class="mb-4">
                    <div class="text-sm text-gray-600">UUID: {{ $chat->uuid }}</div>
                    <div class="text-sm text-gray-600">Guest: {{ $chat->guest_name }} ({{ $chat->guest_email }})</div>
                    <div class="text-sm text-gray-600">Agent: {{ $chat->agent?->name ?? '—' }}</div>
                    <div class="text-sm text-gray-600">Auto-Reply: {{ $chat->auto_reply_enabled ? 'Enabled' : 'Disabled' }}</div>
                </div>

                <div class="space-y-3">
                    @foreach($messages as $message)
                        <div class="p-3 rounded {{ $message->sender_type === 'guest' ? 'bg-gray-100' : ($message->sender_type === 'agent' ? 'bg-blue-100' : 'bg-green-100') }}">
                            <div class="text-xs text-gray-500">{{ ucfirst($message->sender_type) }} • {{ $message->created_at->toDateTimeString() }} @if($message->is_auto_reply) (auto) @endif</div>
                            <div>{{ $message->content }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>