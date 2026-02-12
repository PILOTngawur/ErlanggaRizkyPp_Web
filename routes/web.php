<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PenjualanController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AuthController::class, 'login'])->name('home');
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate'])->name('authenticate');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    });

    //Barang
    Route::get('/barang', [BarangController::class, 'index'])->name('barang.index');
    Route::get('barang/create', [BarangController::class, 'create'])->name('barang.create');
    Route::post('barang/store', [BarangController::class, 'store'])->name('barang.store');
    Route::get('barang/edit/{kode_barang}', [BarangController::class, 'edit'])->name('barang.store');
    Route::put('barang/update/{kode_barang}',[BarangController::class,'update'])->name('barang.update');
    Route::delete('barang/delete/{kode_barang}',[BarangController::class, 'destroy'])->name('barang.destroy');

    //pelanggan
    Route::get('/pelanggan', [PelangganController::class, 'index'])->name('pelanggan.index');
    Route::get('pelanggan/create', [PelangganController::class, 'create'])->name('pelanggan.create');
    Route::post('pelanggan/store', [PelangganController::class, 'store'])->name('pelanggan.store');
    Route::get('pelanggan/edit/{no_pelanggan}', [PelangganController::class, 'edit'])->name('pelanggan.store');
    Route::put('pelanggan/update/{no_pelanggan}',[PelangganController::class,'update'])->name('pelanggan.update');
    Route::delete('pelanggan/delete/{no_pelanggan}',[PelangganController::class, 'destroy'])->name('pelanggan.destroy');

    //penjualan
    Route::get('/penjualan', [PenjualanController::class, 'index'])->name('penjualan.index');
    Route::get('penjualan/create', [PenjualanController::class, 'create'])->name('penjualan.create');
    Route::post('penjualan/store', [PenjualanController::class, 'store'])->name('penjualan.store');
    Route::delete('penjualan/delete/{faktur}',[PenjualanController::class, 'destroy'])->name('pelanggan.destroy');
});
