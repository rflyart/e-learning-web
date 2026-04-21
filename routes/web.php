<?php

use App\Http\Controllers\ClassroomController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\ProfileController;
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
});

Route::middleware(['auth', 'verified', 'role:student'])->prefix('student')->name('student.')->group(function () {
    Route::get('/dashboard', [EnrollmentController::class, 'index'])->name('dashboard');
    Route::post('/join', [EnrollmentController::class, 'join'])->name('join');
    Route::get('/classrooms/{classroom}', [StudentClassroomController::class, 'show'])->name('classrooms.show');
});

require __DIR__.'/auth.php';
