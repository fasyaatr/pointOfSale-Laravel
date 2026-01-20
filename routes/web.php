<?php

use App\Http\Controllers\Auth\Logincontroller;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.login');
});

Route::post('/login', [Logincontroller::class, 'handleLogin'])->name('login');
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
