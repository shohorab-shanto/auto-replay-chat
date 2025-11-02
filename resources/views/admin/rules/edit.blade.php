<x-admin-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Auto-Reply Rule</h2>
    </x-slot>
    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('admin.rules.update', $rule) }}" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block text-sm">Keyword</label>
                        <input type="text" name="keyword" class="border rounded w-full px-3 py-2" value="{{ $rule->keyword }}" required>
                    </div>
                    <div>
                        <label class="block text-sm">Reply</label>
                        <textarea name="reply" class="border rounded w-full px-3 py-2" rows="4" required>{{ $rule->reply }}</textarea>
                    </div>
                    <div>
                        <label class="inline-flex items-center">
                            <input type="checkbox" name="enabled" value="1" @checked($rule->enabled) class="mr-2"> Enabled
                        </label>
                    </div>
                    <button class="inline-flex items-center gap-2 px-3 py-2 bg-blue-600 text-white rounded hover:bg-blue-500">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-4 h-4"><path d="M4 12a8 8 0 1116 0 8 8 0 01-16 0zm9.293-3.707a1 1 0 00-1.414 0L9 11.172 8.121 10.293a1 1 0 10-1.414 1.414l1.586 1.586a1 1 0 001.414 0l3.586-3.586a1 1 0 000-1.414z"/></svg>
                        <span>Update</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-admin-layout>