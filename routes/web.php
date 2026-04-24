<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ChirpController;
use App\Http\Controllers\Auth\Register;
use App\Http\Controllers\Auth\Login;
use App\Http\Controllers\Auth\Logout;

// Home
Route::get('/', [ChirpController::class, 'index']);

// Chirps (protected)
Route::post('/chirps', [ChirpController::class, 'store'])->middleware('auth');
Route::get('/chirps/{chirp}/edit', [ChirpController::class, 'edit'])->middleware('auth');
Route::put('/chirps/{chirp}', [ChirpController::class, 'update'])->middleware('auth');
Route::delete('/chirps/{chirp}', [ChirpController::class, 'destroy'])->middleware('auth');

// Registration
Route::view('/register', 'auth.register')
    ->middleware('guest')
    ->name('register');

Route::post('/register', Register::class)
    ->middleware('guest');

// Login
Route::view('/login', 'auth.login')
    ->middleware('guest')
    ->name('login');

Route::post('/login', Login::class)
    ->middleware('guest');

// Logout (FINAL - pakai controller, bukan function)
Route::post('/logout', Logout::class)
    ->middleware('auth')
    ->name('logout');