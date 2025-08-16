<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TodoController;
use App\Http\Controllers\DepartmentController;
use App\Http\Middleware\CheckUserSession;
use App\Http\Middleware\CheckUserLevel;

Route::get('/login', [UserController::class, 'login'])->name('login');

Route::post('/verify', [UserController::class, 'verify'])->name('verify');

Route::get('/register', [UserController::class, 'register'])->name('register');

Route::post('/store', [UserController::class, 'store'])->name('store');

Route::middleware(CheckUserSession::class)->group(function() {
    Route::get('/', [UserController::class, 'index'])->name('index');
});

Route::middleware([CheckUserSession::class, CheckUserLevel::class])->group(function() {
    Route::get('/add_todo', [TodoController::class, 'add_todo'])->name('add_todo');

    Route::get('/departments', [UserController::class, 'departments'])->name('departments');

    Route::get('/add_department', [UserController::class, 'add_department'])->name('add_department');

    Route::get('/edit_department', [UserController::class, 'edit_department'])->name('edit_department');

    Route::get('/users', [UserController::class, 'users'])->name('users');

    Route::get('/add_user', [UserController::class, 'add_user'])->name('add_user');
    
    Route::get('/edit_user', [UserController::class, 'edit_user'])->name('edit_user');
});