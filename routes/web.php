<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// Halaman login
Route::get('/login', [AuthController::class, 'showLogin'])->name('login.form');

// Proses login
Route::post('/login', [AuthController::class, 'login'])->name('login');

// Dashboard
Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');
Route::get('/', function () {
    return view('welcome');
});
