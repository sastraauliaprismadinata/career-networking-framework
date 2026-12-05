<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LaporanController;


Route::get('/', function () {
    return view('welcome');
});

/*Route LaporanController
Akses:admin, hr SAJA*/
Route::middleware(['auth', 'role:admin,hr'])->group(function () {
    Route::get('/reports', [LaporanController::class, 'index'])->name('laporan.index');
});
