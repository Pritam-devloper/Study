<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ $discussion->topic }}
            </h2>
            @if(Auth::user()->isAdmin() || Auth::id() === $discussion->user_id)
                <div class="flex gap-2">
                    <a href="{{ route('discussions.edit', $discussion) }}" class="bg-yellow-500 text-white px-4 py-2 rounded-lg hover:bg-yellow-600">
                        Edit
                    </a>
                    <form action="{{ route('discussions.destroy', $discussion) }}" method="POST" class="inline">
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
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Main Discussion -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    @if($discussion->course)
                        <div class="mb-3">
                            <span class="bg-purple-100 text-purple-800 text-sm px-3 py-1 rounded">
                                {{ $discussion->course->title }}
                            </span>
                        </div>
                    @endif
                    
                    <h1 class="text-3xl font-bold mb-4">{{ $discussion->topic }}</h1>
                    
                    <div class="text-sm text-gray-500 mb-6">
                        Started by: {{ $discussion->user->name }} • {{ $discussion->created_at->diffForHumans() }}
                    </div>

                    <div class="prose max-w-none">
                        <p class="text-gray-700 leading-relaxed whitespace-pre-line">{{ $discussion->content }}</p>
                    </div>
                </div>
            </div>

            <!-- Comments Section -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-4">Comments ({{ $discussion->comments->count() }})</h3>

                    <!-- Comment Form -->
                    <form action="{{ route('discussions.comments.store', $discussion) }}" method="POST" class="mb-6">
                        @csrf
                        <div class="mb-3">
                            <textarea name="comment" rows="3" 
                                      class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200"
                                      placeholder="Add your comment..." required></textarea>
                            @error('comment')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <button type="submit" class="bg-purple-500 text-white px-4 py-2 rounded-lg hover:bg-purple-600">
                            Post Comment
                        </button>
                    </form>

                    <!-- Comments List -->
                    <div class="space-y-4">
                        @forelse($discussion->comments as $comment)
                            <div class="border-l-4 border-purple-300 pl-4 py-2">
                                <div class="flex justify-between items-start mb-2">
                                    <div class="font-semibold">{{ $comment->user->name }}</div>
                                    <div class="text-sm text-gray-500">{{ $comment->created_at->diffForHumans() }}</div>
                                </div>
                                <p class="text-gray-700">{{ $comment->comment }}</p>
                            </div>
                        @empty
                            <p class="text-gray-500">No comments yet. Be the first to comment!</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
