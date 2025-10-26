<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseController;

// Home route - show welcome page
Route::get('/', function () {
    return view('welcome');
});

// Course management routes
Route::resource('courses', CourseController::class);

// API routes for AJAX operations
Route::prefix('api')->group(function () {
    // Course API routes
    Route::get('/', [CourseController::class, 'index'])->name('api.courses.index');
    Route::post('/courses', [CourseController::class, 'store'])->name('api.courses.store');
    Route::get('/courses/{course}', [CourseController::class, 'show'])->name('api.courses.show');
    Route::put('/courses/{course}', [CourseController::class, 'update'])->name('api.courses.update');
    Route::delete('/courses/{course}', [CourseController::class, 'destroy'])->name('api.courses.destroy');

    // File upload routes
    Route::post('/upload/content-file', [CourseController::class, 'uploadContentFile'])->name('api.upload.content-file');
});
