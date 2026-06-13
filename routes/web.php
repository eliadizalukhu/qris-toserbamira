<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AppController;
use App\Http\Controllers\UserController;

// 1. Halaman Beranda Utama (Bisa diakses tanpa login)
Route::get('/', [AppController::class, 'beranda'])->name('beranda'); 
Route::post('/cek-transaksi/proses', [AppController::class, 'prosesCek'])->name('pelanggan.proses');
Route::get('/invoice/{no_invoice}/pdf', [AppController::class, 'unduhPdf'])->name('pelanggan.pdf');
Route::get('/kontak-toko', [AppController::class, 'kontakPelanggan'])->name('kontak.pelanggan');

// 2. Jalur Autentikasi Login (PENTING: ->name('login') harus ada di sini)
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);


// 3. Jalur Aplikasi Kasir (Wajib Login)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [AppController::class, 'dashboard'])->name('dashboard');
    
    Route::get('/produk', [AppController::class, 'produk'])->name('produk');
    Route::post('/produk', [AppController::class, 'storeProduk'])->name('produk.store');
    Route::delete('/produk/{id}', [AppController::class, 'destroyProduk'])->name('produk.destroy');
    Route::get('/produk/{id}/edit', [AppController::class, 'edit'])->name('produk.edit');
    Route::put('/produk/{id}', [AppController::class, 'update']);
    
    Route::get('/transaksi', [AppController::class, 'transaksi'])->name('transaksi');
    Route::post('/transaksi/checkout', [AppController::class, 'checkout'])->name('transaksi.checkout');
    Route::get('/transaksi/bayar/{id}', [AppController::class, 'bayar'])->name('bayar');
    Route::post('/transaksi/konfirmasi/{id}', [AppController::class, 'konfirmasi'])->name('konfirmasi');
    Route::get('/transaksi/struk/{id}', [AppController::class, 'struk'])->name('struk');
    Route::get('/laporan', [AppController::class, 'laporan'])->name('laporan.penjualan');
    Route::get('/kontak', [AppController::class, 'kontak'])->name('kontak');
    
    // Rute untuk menampilkan halaman pembayaran berdasarkan ID Transaksi / Nomor Nota

    Route::get('/bayar/{id_transaksi}', [AppController::class, 'bayar'])->name('bayar');
    Route::get('/transaksi/gagal', [AppController::class, 'transaksiGagal'])->name('transaksi.gagal');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    // 👇 TAMBAHKAN KODE BARU KELOLA USER DI SINI 👇
    Route::get('/user', [UserController::class, 'index'])->name('index');
    Route::get('/user/create', [UserController::class, 'create'])->name('create');
    Route::post('/user/store', [UserController::class, 'store'])->name('user.store');
});