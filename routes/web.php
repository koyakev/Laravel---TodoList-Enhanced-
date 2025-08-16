<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DepartmentController;
use App\Http\Middleware\CheckUserSession;

Route::get('/login', [UserController::class, 'login'])->name('login');

Route::post('/verify', [UserController::class, 'verify'])->name('verify');

Route::get('/register', [UserController::class, 'register'])->name('register');

Route::post('/store', [UserController::class, 'store'])->name('store');

Route::middleware(CheckUserSession::class)->group(function() {
    Route::get('/', [UserController::class, 'index'])->name('index');
});