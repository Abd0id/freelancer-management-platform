<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\FreelancerController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\ProjectController;
// use App\Http\Controllers\;


Route::get('/', function () {
    return view('welcome');
});


Route::get('/login', [LoginController::class, 'index'])->name('login.index');
Route::get('/register', [RegisterController::class, 'index'])->name('register.index');

Route::post('/login', [LoginController::class, 'login'])->name('login');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::post('/register', [RegisterController::class, 'register'])->name('register');


Route::middleware(['auth', 'role:freelancer,manager'])->group(function () {

    Route::get('/projects', [ProjectController::class, 'index'])->name('project.index');
    Route::post('/projects/create', [ProjectController::class, 'create'])->name('project.create');
    Route::post('/projects/store', [ProjectController::class, 'store'])->name('project.store');
    Route::patch('/projects/update', [ProjectController::class, 'update'])->name('project.update');
    Route::delete('/projects/destroy', [ProjectController::class, 'destroy'])->name('project.destroy');
    Route::patch('/projects/assignFreelancer', [ProjectController::class, 'assignFreelancer'])->name('project.assignFreelancer');

    Route::get('/payment', [PaymentController::class, 'index'])->name('payment.index');

    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    Route::get('/users/edit', [UserController::class, 'edit'])->name('users.edit');
    
    Route::post('/users/store', [UserController::class, 'store'])->name('users.store');
    Route::patch('/users/update', [UserController::class, 'update'])->name('users.update');
    Route::patch('/users/destroy', [UserController::class, 'destroy'])->name('users.destroy');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('admin/dashboard', [AdminController::class, 'index'])->name('admin.index');
});

Route::middleware(['auth', 'role:freelancer'])->group(function () {

    Route::get('freelancer/dashboard', [FreelancerController::class, 'index'])->name('freelancer.index');


});
