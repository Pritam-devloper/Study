<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Quizzes') }}
            </h2>
            @if(Auth::user()->isAdmin())
                <a href="{{ route('quizzes.create') }}" class="bg-yellow-500 text-white px-4 py-2 rounded-lg hover:bg-yellow-600">
                    Create Quiz
                </a>
            @endif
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
                @forelse($quizzes as $quiz)
                    <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-xl transition">
                        <div class="mb-3">
                            <span class="bg-yellow-100 text-yellow-800 text-xs px-2 py-1 rounded">{{ $quiz->course->title }}</span>
                        </div>
                        <h3 class="text-lg font-bold mb-2">{{ $quiz->title }}</h3>
                        <p class="text-gray-600 text-sm mb-3">{{ Str::limit($quiz->description, 100) }}</p>
                        <div class="text-sm text-gray-700 mb-3">
                            <p>📝 Total Marks: {{ $quiz->total_marks }}</p>
                            <p>⏱️ Duration: {{ $quiz->duration_minutes }} minutes</p>
                        </div>
                        <a href="{{ route('quizzes.take', $quiz) }}" class="bg-yellow-500 text-white px-4 py-2 rounded-lg hover:bg-yellow-600 inline-block">
                            Take Quiz
                        </a>
                    </div>
                @empty
                    <div class="col-span-3 text-center py-12">
                        <p class="text-gray-500 text-lg">No quizzes available yet.</p>
                    </div>
                @endforelse
            </div>

            <div class="mt-6">
                {{ $quizzes->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
