<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\FreelancerController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ManagerController;
use App\Http\Controllers\DeliverableController;
// use App\Http\Controllers\;


Route::get('/', function () {
    return view('welcome');
})->name('welcome');


Route::get('/login', [LoginController::class, 'index'])->name('login.index');
Route::get('/register', [RegisterController::class, 'index'])->name('register.index');

Route::post('/login', [LoginController::class, 'login'])->name('login');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::post('/register', [RegisterController::class, 'register'])->name('register');

Route::middleware(['auth', 'role:manager,freelancer'])->group(function () {

    Route::get('/projects', [ProjectController::class, 'index'])->name('project.index');
    Route::get('/projects/{id}', [ProjectController::class, 'show'])->name('project.show');
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/payment', [PaymentController::class, 'index'])->name('payment.index');
    Route::get('delivrables/{id}', [DeliverableController::class, 'index'])->name('delivrables.index');
    Route::post('delivrables/store/{id}', [DeliverableController::class, 'store'])->name('delivrables.store');
    Route::get('/my_projects', [ProjectController::class, 'mine'])->name('project.mine');

});




Route::middleware(['auth', 'role:manager'])->group(function () {

    Route::get('delivrables/create/{id}', [DeliverableController::class, 'create'])->name('delivrables.create');


    Route::get('/projects/create', [ProjectController::class, 'create'])->name('project.create');
    Route::get('/projects/edit/{id}', [ProjectController::class, 'edit'])->name('project.edit');

    Route::post('/projects/store', [ProjectController::class, 'store'])->name('project.store');

    Route::put('/projects/update/{id}', [ProjectController::class, 'update'])->name('project.update');
    Route::put('/projects/assignFreelancer', [ProjectController::class, 'assignFreelancer'])->name('project.assignFreelancer');

    Route::delete('/projects/destroy/{id}', [ProjectController::class, 'destroy'])->name('project.destroy');


    Route::get('/users/edit', [UserController::class, 'edit'])->name('users.edit');

});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::put('/users/update', [UserController::class, 'update'])->name('users.update');
    Route::put('/users/destroy', [UserController::class, 'destroy'])->name('users.destroy');
    Route::get('admin/dashboard', [AdminController::class, 'index'])->name('admin.index');
});

Route::middleware(['auth', 'role:freelancer'])->group(function () {

    Route::get('freelancer/dashboard', [FreelancerController::class, 'index'])->name('freelancer.index');


});
Route::middleware(['auth', 'role:manager'])->group(function () {

    Route::get('manager/dashboard', [ManagerController::class, 'index'])->name('manager.index');


});
