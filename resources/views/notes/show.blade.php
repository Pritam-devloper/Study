<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ $note->title }}
            </h2>
            @if(Auth::user()->isAdmin() || Auth::id() === $note->user_id)
                <div class="flex gap-2">
                    <a href="{{ route('notes.edit', $note) }}" class="bg-yellow-500 text-white px-4 py-2 rounded-lg hover:bg-yellow-600">
                        Edit
                    </a>
                    <form action="{{ route('notes.destroy', $note) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600" onclick="return confirm('Are you sure?')">
                            Delete
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="mb-4">
                        <span class="bg-blue-100 text-blue-800 text-sm px-3 py-1 rounded">{{ $note->course->title }}</span>
                    </div>
                    
                    <h1 class="text-3xl font-bold mb-4">{{ $note->title }}</h1>
                    
                    <div class="text-sm text-gray-500 mb-6">
                        By: {{ $note->user->name }} • {{ $note->created_at->format('M d, Y') }}
                    </div>

                    <div class="prose max-w-none mb-6">
                        <p class="text-gray-700 leading-relaxed whitespace-pre-line">{{ $note->content }}</p>
                    </div>

                    @if($note->file_path)
                        <div class="border-t pt-4">
                            <h3 class="font-semibold mb-2">Attached File:</h3>
                            <a href="{{ Storage::url($note->file_path) }}" target="_blank" 
                               class="text-blue-500 hover:underline flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                Download File
                            </a>
                        </div>
                    @endif

                    <div class="mt-6">
                        <a href="{{ route('courses.show', $note->course) }}" class="text-blue-500 hover:underline">
                            ← Back to Course
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
