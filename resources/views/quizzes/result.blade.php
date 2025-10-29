<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Quiz Result
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-center">
                    <h3 class="text-3xl font-bold mb-4">{{ $quiz->title }}</h3>
                    
                    @php
                        $percentage = ($totalMarks > 0) ? ($score / $totalMarks) * 100 : 0;
                        $isPassed = $percentage >= 50;
                    @endphp

                    <div class="mb-6">
                        @if($isPassed)
                            <div class="text-green-600 text-6xl mb-4">🎉</div>
                            <h2 class="text-2xl font-bold text-green-600">Congratulations!</h2>
                        @else
                            <div class="text-orange-600 text-6xl mb-4">📚</div>
                            <h2 class="text-2xl font-bold text-orange-600">Keep Learning!</h2>
                        @endif
                    </div>

                    <div class="bg-gray-100 rounded-lg p-6 mb-6">
                        <p class="text-lg mb-2">Your Score:</p>
                        <p class="text-5xl font-bold {{ $isPassed ? 'text-green-600' : 'text-orange-600' }}">
                            {{ $score }} / {{ $totalMarks }}
                        </p>
                        <p class="text-xl mt-2">{{ number_format($percentage, 2) }}%</p>
                    </div>

                    <div class="flex justify-center gap-3">
                        <a href="{{ route('courses.show', $quiz->course) }}" class="bg-blue-500 text-white px-6 py-3 rounded-lg hover:bg-blue-600">
                            Back to Course
                        </a>
                        <a href="{{ route('quizzes.index') }}" class="bg-gray-300 text-gray-700 px-6 py-3 rounded-lg hover:bg-gray-400">
                            All Quizzes
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
