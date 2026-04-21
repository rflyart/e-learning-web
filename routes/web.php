<?php

use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\ClassroomController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\StudentClassroomController;
use App\Http\Controllers\StudentQuizController;
use App\Http\Controllers\SubmissionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'verified', 'role:lecturer'])->prefix('lecturer')->name('lecturer.')->group(function () {
    Route::get('/classrooms', [ClassroomController::class, 'index'])->name('classrooms.index');
    Route::post('/classrooms', [ClassroomController::class, 'store'])->name('classrooms.store');
    
    // Materials
    Route::get('/classrooms/{classroom}/materials', [MaterialController::class, 'index'])->name('classrooms.materials.index');
    Route::post('/classrooms/{classroom}/materials', [MaterialController::class, 'store'])->name('classrooms.materials.store');

    // Assignments
    Route::get('/classrooms/{classroom}/assignments', [AssignmentController::class, 'index'])->name('classrooms.assignments.index');
    Route::post('/classrooms/{classroom}/assignments', [AssignmentController::class, 'store'])->name('classrooms.assignments.store');
    Route::get('/assignments/{assignment}/submissions', [SubmissionController::class, 'index'])->name('assignments.submissions');
    Route::post('/submissions/{submission}/grade', [SubmissionController::class, 'grade'])->name('submissions.grade');

    // Quizzes
    Route::get('/classrooms/{classroom}/quizzes', [QuizController::class, 'index'])->name('classrooms.quizzes.index');
    Route::post('/classrooms/{classroom}/quizzes', [QuizController::class, 'store'])->name('classrooms.quizzes.store');
    Route::get('/quizzes/{quiz}/questions', [QuizController::class, 'questions'])->name('quizzes.questions');
    Route::post('/quizzes/{quiz}/questions', [QuizController::class, 'storeQuestion'])->name('quizzes.questions.store');
});

Route::middleware(['auth', 'verified', 'role:student'])->prefix('student')->name('student.')->group(function () {
    Route::get('/dashboard', [EnrollmentController::class, 'index'])->name('dashboard');
    Route::post('/join', [EnrollmentController::class, 'join'])->name('join');
    Route::get('/classrooms/{classroom}', [StudentClassroomController::class, 'show'])->name('classrooms.show');
    Route::post('/assignments/{assignment}/submit', [SubmissionController::class, 'store'])->name('assignments.submit');
    Route::get('/quizzes/{quiz}', [StudentQuizController::class, 'show'])->name('quizzes.show');
    Route::post('/quizzes/{quiz}/submit', [StudentQuizController::class, 'submit'])->name('quizzes.submit');
});

require __DIR__.'/auth.php';
