<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\BarangMasukController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DivisiController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\ValidasiPeminjamanController;
use App\Models\Pegawai;
use Illuminate\Support\Facades\Route;

Route::get('/', [AuthController::class, 'showLoginForm'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard',[DashboardController::class,'index']);
    
    Route::resource('divisi', DivisiController::class);
    Route::resource('pegawai', PegawaiController::class);
    Route::resource('barang', BarangController::class);
    Route::resource('barang-masuk', BarangMasukController::class);
    Route::resource('peminjaman', PeminjamanController::class);

    Route::prefix('validasi-peminjaman')->group(function () {
        Route::get('/', [ValidasiPeminjamanController::class, 'index'])->name('validasi-peminjaman.index');
        Route::post('/acc/{id}', [ValidasiPeminjamanController::class, 'acc'])->name('validasi-peminjaman.acc');
        Route::post('/tolak/{id}', [ValidasiPeminjamanController::class, 'tolak'])->name('validasi-peminjaman.tolak');
    });
    Route::get('/peminjaman/export/excel', [PeminjamanController::class, 'exportExcel'])->name('peminjaman.export.excel');
    Route::get('/peminjaman/export/pdf', [PeminjamanController::class, 'exportPdf'])->name('peminjaman.export.pdf');

});
