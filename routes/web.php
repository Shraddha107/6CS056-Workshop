<?php

use App\Http\Controllers\StudentController;
use App\Http\Controllers\CourseController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// --- Student Resource Routes ---
Route::resource('students', StudentController::class);

// --- Course Routes ---

Route::resource('courses', CourseController::class);