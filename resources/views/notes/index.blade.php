<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Notes') }}
            </h2>
            <a href="{{ route('notes.create') }}" class="bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600">
                Add Note
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($notes as $note)
                    <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-xl transition">
                        <div class="flex items-center justify-between mb-3">
                            <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded">{{ $note->course->title }}</span>
                        </div>
                        <h3 class="text-lg font-bold mb-2">{{ $note->title }}</h3>
                        <p class="text-gray-600 text-sm mb-3">{{ Str::limit($note->content, 120) }}</p>
                        <div class="text-xs text-gray-500 mb-3">
                            By: {{ $note->user->name }} • {{ $note->created_at->diffForHumans() }}
                        </div>
                        <a href="{{ route('notes.show', $note) }}" class="text-blue-500 hover:underline">
                            Read More →
                        </a>
                    </div>
                @empty
                    <div class="col-span-3 text-center py-12">
                        <p class="text-gray-500 text-lg">No notes available yet.</p>
                    </div>
                @endforelse
            </div>

            <div class="mt-6">
                {{ $notes->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
