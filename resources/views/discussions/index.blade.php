<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Discussions') }}
            </h2>
            <a href="{{ route('discussions.create') }}" class="bg-purple-500 text-white px-4 py-2 rounded-lg hover:bg-purple-600">
                Start Discussion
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

            <div class="space-y-4">
                @forelse($discussions as $discussion)
                    <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-xl transition">
                        <div class="flex justify-between items-start mb-3">
                            <div class="flex-1">
                                <h3 class="text-xl font-bold mb-2">{{ $discussion->topic }}</h3>
                                @if($discussion->course)
                                    <span class="bg-purple-100 text-purple-800 text-xs px-2 py-1 rounded">
                                        {{ $discussion->course->title }}
                                    </span>
                                @endif
                            </div>
                            <div class="text-sm text-gray-500">
                                {{ $discussion->created_at->diffForHumans() }}
                            </div>
                        </div>
                        
                        <p class="text-gray-700 mb-4">{{ Str::limit($discussion->content, 200) }}</p>
                        
                        <div class="flex justify-between items-center">
                            <div class="text-sm text-gray-600">
                                <span class="font-semibold">{{ $discussion->user->name }}</span>
                                • {{ $discussion->comments->count() }} comments
                            </div>
                            <a href="{{ route('discussions.show', $discussion) }}" class="text-purple-500 hover:underline">
                                Join Discussion →
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-12">
                        <p class="text-gray-500 text-lg">No discussions yet. Start one!</p>
                    </div>
                @endforelse
            </div>

            <div class="mt-6">
                {{ $discussions->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
