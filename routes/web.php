<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\Admin\ExperienceCategoryController;
use App\Http\Controllers\Mahasiswa\PortfolioController;

Route::get('/', function () {
    return view('welcome');
});

/*Route LaporanController
Akses:admin, hr SAJA*/
Route::middleware(['auth', 'role:admin,hr'])->group(function () {
    Route::get('/reports', [LaporanController::class, 'index'])->name('laporan.index');
});


//punyanaurayangexperiencecategory
Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('kategori-pengalaman', ExperienceCategoryController::class)
        ->except(['show'])
        ->parameters(['kategori-pengalaman' => 'kategori_pengalaman']);
});

//punyanauraportofolio

Route::prefix('mahasiswa')->name('mahasiswa.')->group(function () {
    Route::resource('portofolio', PortfolioController::class)
        ->except(['show']);
});

Route::get('/tes-layout', function () {
    return view('tes-layout');
});
