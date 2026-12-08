<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\StudentController;

// Home Route
Route::get('/', function () {
    return view('welcome');
});

// Guest Routes
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register']);

});

// Authenticated Routes
Route::middleware('auth')->group(function () {

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Course Search Route (must be before resource)
    Route::get('/courses/search', [CourseController::class, 'search'])
        ->name('courses.search');

    // Course Resource Routes
    Route::resource('courses', CourseController::class);

    // Student Data Route (must be before resource)
    Route::get('/students/data', [StudentController::class, 'data'])
        ->name('students.data');

    // Student Resource Routes
    Route::resource('students', StudentController::class);

});
