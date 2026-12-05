<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\LaporanController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\HrApprovalController;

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

Route::middleware(['auth', 'account.active', 'role:Admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/hr-approvals', [HrApprovalController::class, 'index'])
            ->name('hr-approvals.index');
        Route::get('/hr-approvals/{id}', [HrApprovalController::class, 'show'])
            ->whereNumber('id')
            ->name('hr-approvals.show');
        Route::post('/hr-approvals/{id}/approve', [HrApprovalController::class, 'approve'])
            ->whereNumber('id')
            ->name('hr-approvals.approve');
        Route::post('/hr-approvals/{id}/reject', [HrApprovalController::class, 'reject'])
            ->whereNumber('id')
            ->name('hr-approvals.reject');
    });
