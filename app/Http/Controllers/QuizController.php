<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Quiz;
use App\Models\Course;
use App\Models\Question;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class QuizController extends Controller
{
    use AuthorizesRequests;

    public function index()
    {
        $quizzes = Quiz::with('course')->latest()->paginate(12);
        return view('quizzes.index', compact('quizzes'));
    }

    public function create()
    {
        $courses = Course::all();
        return view('quizzes.create', compact('courses'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'course_id' => 'required|exists:courses,id',
            'total_marks' => 'required|integer|min:0',
            'duration_minutes' => 'nullable|integer|min:1',
        ]);

        Quiz::create($validated);

        return redirect()->route('quizzes.index')->with('success', 'Quiz created successfully!');
    }

    public function show(Quiz $quiz)
    {
        $quiz->load('course', 'questions');
        return view('quizzes.show', compact('quiz'));
    }

    public function take(Quiz $quiz)
    {
        $quiz->load('questions');
        return view('quizzes.take', compact('quiz'));
    }

    public function submit(Request $request, Quiz $quiz)
    {
        $answers = $request->input('answers', []);
        $score = 0;
        $totalMarks = 0;

        foreach ($quiz->questions as $question) {
            $totalMarks += $question->marks;
            if (isset($answers[$question->id]) && $answers[$question->id] === $question->correct_answer) {
                $score += $question->marks;
            }
        }

        return view('quizzes.result', compact('quiz', 'score', 'totalMarks'));
    }

    public function edit(Quiz $quiz)
    {
        $courses = Course::all();
        return view('quizzes.edit', compact('quiz', 'courses'));
    }

    public function update(Request $request, Quiz $quiz)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'course_id' => 'required|exists:courses,id',
            'total_marks' => 'required|integer|min:0',
            'duration_minutes' => 'nullable|integer|min:1',
        ]);

        $quiz->update($validated);

        return redirect()->route('quizzes.show', $quiz)->with('success', 'Quiz updated successfully!');
    }

    public function destroy(Quiz $quiz)
    {
        $quiz->delete();

        return redirect()->route('quizzes.index')->with('success', 'Quiz deleted successfully!');
    }
}
