<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\StudentController;

Route::get('/', function () {
    return view('welcome');
});

// Guest routes
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register']);

});

// Authenticated routes
Route::middleware('auth')->group(function () {

    // Course search route
    Route::get('courses/search', [CourseController::class, 'search'])
        ->name('courses.search');

    // Course resource routes
    Route::resource('courses', CourseController::class);

    // Student data route
    Route::get('students/data', [StudentController::class, 'data'])
        ->name('students.data');

    // Student resource routes
    Route::resource('students', StudentController::class);

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

});
