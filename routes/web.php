<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Must be registered before the courses resource route, otherwise
    // /courses/search would match /courses/{course}.
    Route::get('/courses/search', [CourseController::class, 'search'])->name('courses.search');

    // Same rule: /students/data must come before /students/{student}.
    Route::get('/students/data', [StudentController::class, 'data'])->name('students.data');

    Route::resource('students', StudentController::class);
    // here route:: resource is used to create all the CRUD routes for the StudentController, which includes index, create, store, show, edit, update, and destroy methods.
    Route::resource('courses', CourseController::class);
});
