<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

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

    // Setelah login, arahkan user ke dashboard sesuai role-nya
    Route::get('/auth-home', function () {
        return match (Auth::user()->role?->nama_role) {
            'Admin'   => redirect()->route('admin.dashboard'),
            'HR'      => redirect()->route('hr.dashboard'),
            'Student' => redirect()->route('student.dashboard'),
            default   => abort(403),
        };
    })
        ->middleware('account.active')
        ->name('auth.home');
});

// Dashboard per role (akun harus aktif).
// Nama role harus persis sama dengan roles.nama_role: Admin, HR, Student
Route::middleware(['auth', 'account.active'])->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'admin'])
        ->middleware('role:Admin')
        ->name('admin.dashboard');

    Route::get('/hr/dashboard', [DashboardController::class, 'hr'])
        ->middleware('role:HR')
        ->name('hr.dashboard');

    Route::get('/mahasiswa/dashboard', [DashboardController::class, 'student'])
        ->middleware('role:Student')
        ->name('student.dashboard');
});
