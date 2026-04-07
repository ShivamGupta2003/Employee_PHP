<?php

use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\IsAdmin;

// use App\Http\Controllers\ProfileController;
// use App\Http\Controllers\AdminController;

Route::get('/', function () {
    return view('welcome');
});

Route::get("/register", [AuthController::class, 'showRegisterForm'])->name('register');
Route::post("/register", [AuthController::class, 'register'])->name('register.post');


Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');



Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth', IsAdmin::class])->group(function () {
    Route::get('profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
});

// Route::get('/profile/up', [ProfileController::class, 'updates'])->name('profile.up');



Route::get('/admin/login', [AdminController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'login'])->name('admin.login.post');

Route::middleware(['auth', AdminMiddleware::class])->group(function () {
    Route::get('/admin/employees', [AdminController::class, 'employees'])->name('admin.employees');
    Route::get('/admin/profile/{id}', [ProfileController::class, 'show'])->name('admin.profile.show');
});
