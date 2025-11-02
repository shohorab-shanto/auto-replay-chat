<x-admin-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Chats
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('status'))
                <div class="mb-4 p-3 bg-green-100 text-green-800">{{ session('status') }}</div>
            @endif
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">UUID</th>
                                <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider hidden sm:table-cell">Guest</th>
                                <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider hidden md:table-cell">Agent</th>
                                <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider hidden md:table-cell">Auto-Reply</th>
                                <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider hidden lg:table-cell">Last Activity</th>
                                <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($chats as $chat)
                            <tr>
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <a href="{{ route('admin.chats.show', $chat) }}" class="text-blue-600 flex items-center gap-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-4 h-4"><path d="M1.5 4.5A2.5 2.5 0 014 2h12a2.5 2.5 0 012.5 2.5v9A2.5 2.5 0 0116 16H8.586a2 2 0 00-1.414.586L4.293 19.464A.75.75 0 013 18.93V16A2.5 2.5 0 01.5 13.5v-9z"/></svg>
                                        <span class="text-sm font-medium">{{ $chat->uuid }}</span>
                                    </a>
                                    <!-- Mobile-only guest info -->
                                    <div class="sm:hidden mt-1 text-xs text-gray-500">
                                        <div>{{ $chat->guest_name }}</div>
                                        <div>{{ $chat->guest_email }}</div>
                                        <div>Agent: {{ $chat->agent?->name ?? '—' }}</div>
                                        <div>Auto-Reply: {{ $chat->auto_reply_enabled ? 'Enabled' : 'Disabled' }}</div>
                                        <div>{{ optional($chat->last_activity_at)->diffForHumans() }}</div>
                                    </div>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap hidden sm:table-cell">
                                    <div class="text-sm">{{ $chat->guest_name }}</div>
                                    <div class="text-sm text-gray-500">{{ $chat->guest_email }}</div>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap hidden md:table-cell">
                                    <div class="text-sm">{{ $chat->agent?->name ?? '—' }}</div>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap hidden md:table-cell">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $chat->auto_reply_enabled ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                        {{ $chat->auto_reply_enabled ? 'Enabled' : 'Disabled' }}
                                    </span>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500 hidden lg:table-cell">
                                    {{ optional($chat->last_activity_at)->diffForHumans() }}
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <div class="flex flex-col sm:flex-row gap-2">
                                        <form method="POST" action="{{ route('admin.chats.toggle', $chat) }}">
                                            @csrf
                                            <button class="w-full sm:w-auto inline-flex items-center justify-center gap-1 px-2 py-1 bg-gray-200 rounded hover:bg-gray-300">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-4 h-4"><path d="M12 3a9 9 0 100 18 9 9 0 000-18zm0 5a1 1 0 011 1v2h2a1 1 0 110 2h-2v2a1 1 0 11-2 0v-2H9a1 1 0 110-2h2V9a1 1 0 011-1z"/></svg>
                                                <span>Toggle Auto-Reply</span>
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.chats.unassign', $chat) }}">
                                            @csrf
                                            <button class="w-full sm:w-auto inline-flex items-center justify-center gap-1 px-2 py-1 bg-yellow-200 rounded hover:bg-yellow-300">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-4 h-4"><path d="M15.232 5.232a2.5 2.5 0 013.536 3.536L10.5 17.036a2 2 0 01-.94.52l-3.1.62a.5.5 0 01-.588-.588l.62-3.1a2 2 0 01.52-.94l8.22-8.316z"/></svg>
                                                <span>Unassign</span>
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.chats.assign', $chat) }}" class="flex flex-col sm:flex-row gap-2">
                                            @csrf
                                            <select name="agent_id" class="border rounded px-2 py-1 w-full sm:w-auto">
                                                @foreach($agents as $agent)
                                                    <option value="{{ $agent->id }}">{{ $agent->name }}</option>
                                                @endforeach
                                            </select>
                                            <button class="w-full sm:w-auto inline-flex items-center justify-center gap-1 px-2 py-1 bg-blue-200 rounded hover:bg-blue-300">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-4 h-4"><path d="M12 2a1 1 0 011 1v6h6a1 1 0 010 2h-6v6a1 1 0 01-2 0v-6H4a1 1 0 010-2h6V3a1 1 0 011-1z"/></svg>
                                                <span>Assign</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">{{ $chats->links() }}</div>
            </div>
        </div>
    </div>
</x-admin-layout>