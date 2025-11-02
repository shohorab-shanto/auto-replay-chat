<x-admin-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Create Auto-Reply Rule</h2>
    </x-slot>
    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('admin.rules.store') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm">Keyword</label>
                        <input type="text" name="keyword" class="border rounded w-full px-3 py-2" required>
                    </div>
                    <div>
                        <label class="block text-sm">Reply</label>
                        <textarea name="reply" class="border rounded w-full px-3 py-2" rows="4" required></textarea>
                    </div>
                    <div>
                        <label class="inline-flex items-center">
                            <input type="checkbox" name="enabled" value="1" checked class="mr-2"> Enabled
                        </label>
                    </div>
                    <button class="inline-flex items-center gap-2 px-3 py-2 bg-blue-600 text-white rounded hover:bg-blue-500">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-4 h-4"><path d="M11 2a1 1 0 011 1v6h6a1 1 0 010 2h-6v6a1 1 0 01-2 0v-6H4a1 1 0 010-2h6V3a1 1 0 011-1z"/></svg>
                        <span>Save</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-admin-layout>