<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ $course->title }}
            </h2>
            @if(Auth::user()->isAdmin() || Auth::id() === $course->created_by)
                <a href="{{ route('courses.edit', $course) }}" class="bg-yellow-500 text-white px-4 py-2 rounded-lg hover:bg-yellow-600">
                    Edit Course
                </a>
            @endif
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Course Details -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-2xl font-bold mb-4">{{ $course->title }}</h3>
                    <p class="text-gray-700 mb-4">{{ $course->description }}</p>
                    <p class="text-sm text-gray-500">Created by: {{ $course->creator->name }}</p>
                </div>
            </div>

            <!-- Notes -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-xl font-bold">Notes</h3>
                        <a href="{{ route('notes.create', ['course_id' => $course->id]) }}" class="bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600">
                            Add Note
                        </a>
                    </div>
                    <div class="space-y-3">
                        @forelse($course->notes as $note)
                            <div class="border-b pb-3">
                                <h4 class="font-semibold">{{ $note->title }}</h4>
                                <p class="text-sm text-gray-600">{{ Str::limit($note->content, 150) }}</p>
                                <a href="{{ route('notes.show', $note) }}" class="text-blue-500 hover:underline text-sm">Read More →</a>
                            </div>
                        @empty
                            <p class="text-gray-500">No notes available for this course.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Quizzes -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-4">Quizzes</h3>
                    <div class="space-y-3">
                        @forelse($course->quizzes as $quiz)
                            <div class="border-b pb-3 flex justify-between items-center">
                                <div>
                                    <h4 class="font-semibold">{{ $quiz->title }}</h4>
                                    <p class="text-sm text-gray-600">Total Marks: {{ $quiz->total_marks }} | Duration: {{ $quiz->duration_minutes }} mins</p>
                                </div>
                                <a href="{{ route('quizzes.take', $quiz) }}" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                                    Take Quiz
                                </a>
                            </div>
                        @empty
                            <p class="text-gray-500">No quizzes available for this course.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Discussions -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-4">Discussions</h3>
                    <div class="space-y-3">
                        @forelse($course->discussions as $discussion)
                            <div class="border-b pb-3">
                                <h4 class="font-semibold">{{ $discussion->topic }}</h4>
                                <p class="text-sm text-gray-600">by {{ $discussion->user->name }} • {{ $discussion->created_at->diffForHumans() }}</p>
                                <a href="{{ route('discussions.show', $discussion) }}" class="text-purple-500 hover:underline text-sm">Join Discussion →</a>
                            </div>
                        @empty
                            <p class="text-gray-500">No discussions for this course.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
