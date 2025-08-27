<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    // return view('welcome');
    return redirect('login');
});

Route::get('/', [App\Http\Controllers\AuthController::class, 'index'])->name('login');
Route::post('/login_process', [App\Http\Controllers\AuthController::class, 'login_process'])->name('login_process');

Route::get('/register', [App\Http\Controllers\AuthController::class, 'create'])->name('register');
Route::post('/register', [App\Http\Controllers\AuthController::class, 'store']);



// dashboard route
Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');
Route::middleware(['auth'])->group(function () {
    Route::post('/logout', [App\Http\Controllers\AuthController::class, 'logout'])->name('logout');
});
// Route::post('/logout', [App\Http\Controllers\AuthController::class, 'logout'])->name('logout');
