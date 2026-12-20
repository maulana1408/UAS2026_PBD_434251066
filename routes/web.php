<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\KartuStokController;
use App\Http\Controllers\MarginPenjualanController;
use App\Http\Controllers\PenerimaanController;
use App\Http\Controllers\PengadaanController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SatuanController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');
Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('barang', [BarangController::class, 'index'])
    ->middleware('role:kasir,gudang')
    ->name('barang.index');

Route::get('margin_penjualan', [MarginPenjualanController::class, 'index'])
    ->middleware('role:kasir')
    ->name('margin_penjualan.index');

Route::middleware('role:admin')->group(function () {
    $cud = ['index', 'store', 'update', 'destroy'];

    Route::resource('role', RoleController::class)->only($cud);
    Route::resource('user', UserController::class)->only($cud);
    Route::resource('satuan', SatuanController::class)->only($cud);
    Route::resource('vendor', VendorController::class)->only($cud);

    Route::resource('barang', BarangController::class)->only(['store', 'update', 'destroy']);
    Route::resource('margin_penjualan', MarginPenjualanController::class)->only(['store', 'update', 'destroy']);

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

Route::middleware('role:kasir')->group(function () {
    Route::get('penjualan', [PenjualanController::class, 'index'])->name('penjualan.index');
    Route::post('penjualan', [PenjualanController::class, 'store'])->name('penjualan.store');
    Route::post('penjualan/item', [PenjualanController::class, 'item'])->name('penjualan.item');
});

Route::middleware('role:gudang')->group(function () {
    Route::get('pengadaan', [PengadaanController::class, 'index'])->name('pengadaan.index');
    Route::post('pengadaan', [PengadaanController::class, 'store'])->name('pengadaan.store');

    Route::get('penerimaan', [PenerimaanController::class, 'index'])->name('penerimaan.index');
    Route::post('penerimaan', [PenerimaanController::class, 'store'])->name('penerimaan.store');

    Route::get('kartu_stok', [KartuStokController::class, 'index'])->name('kartu_stok.index');
});
