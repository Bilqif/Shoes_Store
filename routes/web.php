<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\DetailPenjualanController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\HomeController;

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/', [HomeController::class, 'index']);

    Route::resource('produk', ProdukController::class);
    Route::resource('users', UserController::class);
    Route::resource('penjualan', PenjualanController::class);
    Route::post('penjualan/{id}/selesai', [PenjualanController::class, 'selesai'])->name('penjualan.selesai');
    Route::resource('detailpenjualan', DetailPenjualanController::class);
    Route::get('detailpenjualan/{id}/struk', [DetailPenjualanController::class, 'struk'])->name('detailpenjualan.struk');
    Route::resource('pelanggan', PelangganController::class);
});
