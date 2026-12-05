<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\LaporanController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('welcome');
});

/*Route LaporanController
Akses:admin, hr SAJA*/
Route::middleware(['auth', 'role:admin,hr'])->group(function () {
    Route::get('/reports', [LaporanController::class, 'index'])->name('laporan.index');
});


Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.submit');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.submit');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Halaman sementara untuk menguji login
    Route::get('/auth-home', function () {
        return view('auth.home');
    })
        ->middleware(['auth', 'account.active'])
        ->name('auth.home');
});
