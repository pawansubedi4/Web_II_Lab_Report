<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/', function () {
    return view('home');
});

Route::get('/about', function () {
    return view('about');
});

Route::get('/contact', function () {
    return view('contact');
});

Route::get('/student', function () {
    return view('student');
});

use App\Http\Controllers\StudentController;

Route::get('/register', [StudentController::class, 'register']);

Route::post('/register', [StudentController::class, 'store'])
    ->name('student.store');

Route::resource('students', StudentController::class); 

Route::post('/register', [StudentController::class, 'registerStore'])
    ->name('student.store');
