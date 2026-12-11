<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\BunnyController;
use App\Http\Controllers\NoSshController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/bunnies')->name('home');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])
        ->middleware('throttle:20,1')
        ->name('login.store');
});

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');

    Route::get('/bunnies', [BunnyController::class, 'index'])->name('bunnies.index');
    Route::get('/bunnies/{bunny}', [BunnyController::class, 'show'])->name('bunnies.show');
});

// Endpoint API untuk praktikum deployment
Route::get('/api/bunnies', function () {
    return \App\Models\Bunny::all();
});

// Panduan asprak (tersembunyi, dikunci PIN dari ASPRAK_PIN di .env)
Route::get('/no-ssh', [NoSshController::class, 'show'])->name('no-ssh');
Route::post('/no-ssh', [NoSshController::class, 'unlock'])->middleware('throttle:5,1')->name('no-ssh.unlock');
Route::post('/no-ssh/lock', [NoSshController::class, 'lock'])->name('no-ssh.lock');
