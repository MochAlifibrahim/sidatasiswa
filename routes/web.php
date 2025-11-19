<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MajorController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\SchoolClassController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('landing');
});

use App\Http\Controllers\DashboardController;

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Majors CRUD
    Route::resource('majors', MajorController::class)->except(['show'])->middleware('auth');

    // Students CRUD + trash routes
    Route::resource('students', StudentController::class)->except(['show'])->middleware('auth');
    Route::get('students-trash', [StudentController::class, 'trash'])->name('students.trash')->middleware('auth');
    Route::post('students-restore/{id}', [StudentController::class, 'restore'])->name('students.restore')->middleware('auth');
    Route::delete('students-force-delete/{id}', [StudentController::class, 'forceDelete'])->name('students.forceDelete')->middleware('auth');
    
    // Complete profile routes (for newly registered users)
    Route::get('/profile/complete', [ProfileController::class, 'completeForm'])->name('profile.complete');
    Route::post('/profile/complete', [ProfileController::class, 'complete'])->name('profile.complete.store');
    // Teachers CRUD
    Route::resource('teachers', TeacherController::class)->except(['show'])->middleware('auth');

    // Classes CRUD (SchoolClass model)
    Route::resource('classes', SchoolClassController::class)->except(['show'])->middleware('auth');
});

require __DIR__.'/auth.php';
