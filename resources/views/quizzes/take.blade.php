<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Take Quiz: {{ $quiz->title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="mb-6">
                        <h3 class="text-2xl font-bold mb-2">{{ $quiz->title }}</h3>
                        <p class="text-gray-600 mb-3">{{ $quiz->description }}</p>
                        <div class="bg-blue-50 p-4 rounded">
                            <p class="text-sm"><strong>Course:</strong> {{ $quiz->course->title }}</p>
                            <p class="text-sm"><strong>Total Marks:</strong> {{ $quiz->total_marks }}</p>
                            <p class="text-sm"><strong>Duration:</strong> {{ $quiz->duration_minutes }} minutes</p>
                        </div>
                    </div>

                    <form action="{{ route('quizzes.submit', $quiz) }}" method="POST">
                        @csrf

                        @foreach($quiz->questions as $index => $question)
                            <div class="mb-6 border-b pb-4">
                                <h4 class="font-semibold mb-3">{{ $index + 1 }}. {{ $question->question_text }}</h4>
                                
                                <div class="space-y-2 ml-4">
                                    @if($question->option_a)
                                        <label class="flex items-center">
                                            <input type="radio" name="answers[{{ $question->id }}]" value="a" class="mr-2" required>
                                            <span>A) {{ $question->option_a }}</span>
                                        </label>
                                    @endif
                                    @if($question->option_b)
                                        <label class="flex items-center">
                                            <input type="radio" name="answers[{{ $question->id }}]" value="b" class="mr-2">
                                            <span>B) {{ $question->option_b }}</span>
                                        </label>
                                    @endif
                                    @if($question->option_c)
                                        <label class="flex items-center">
                                            <input type="radio" name="answers[{{ $question->id }}]" value="c" class="mr-2">
                                            <span>C) {{ $question->option_c }}</span>
                                        </label>
                                    @endif
                                    @if($question->option_d)
                                        <label class="flex items-center">
                                            <input type="radio" name="answers[{{ $question->id }}]" value="d" class="mr-2">
                                            <span>D) {{ $question->option_d }}</span>
                                        </label>
                                    @endif
                                </div>
                            </div>
                        @endforeach

                        <div class="flex gap-3 mt-6">
                            <button type="submit" class="bg-green-500 text-white px-6 py-3 rounded-lg hover:bg-green-600">
                                Submit Quiz
                            </button>
                            <a href="{{ route('quizzes.index') }}" class="bg-gray-300 text-gray-700 px-6 py-3 rounded-lg hover:bg-gray-400">
                                Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
