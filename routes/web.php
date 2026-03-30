<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
// use App\Http\Controllers\;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', function () {
    return view('login');
});

Route::post('/login', [LoginController::class,'login']);

Route::get('/register', function () {
    return view('register');
});

Route::post('/register', [RegisterController::class,'register']);

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    });

    Route::get('/projects', function () {
        return view('projects.index');
    });

    Route::get('/projects/create', function () {
        return view('projects.create');
    });

    Route::get('/users', function () {
        return view('users.index');
    });
});