<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Note;
use App\Models\Quiz;
use App\Models\Discussion;

class DashboardController extends Controller
{
    public function index()
    {
        $courses = Course::latest()->take(6)->get();
        $recentNotes = Note::with('course', 'user')->latest()->take(5)->get();
        $recentQuizzes = Quiz::with('course')->latest()->take(5)->get();
        $recentDiscussions = Discussion::with('user', 'course')->latest()->take(5)->get();

        return view('dashboard', compact('courses', 'recentNotes', 'recentQuizzes', 'recentDiscussions'));
    }
}
