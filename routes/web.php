<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\DiscussionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Course routes
    Route::resource('courses', CourseController::class);
    
    // Note routes
    Route::resource('notes', NoteController::class);
    
    // Quiz routes
    Route::resource('quizzes', QuizController::class);
    Route::get('quizzes/{quiz}/take', [QuizController::class, 'take'])->name('quizzes.take');
    Route::post('quizzes/{quiz}/submit', [QuizController::class, 'submit'])->name('quizzes.submit');
    
    // Discussion routes
    Route::resource('discussions', DiscussionController::class);
    Route::post('discussions/{discussion}/comments', [DiscussionController::class, 'storeComment'])->name('discussions.comments.store');
});

require __DIR__.'/auth.php';
