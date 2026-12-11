<?php

use App\Http\Controllers\Pelanggan\BerandaController;
use App\Http\Controllers\Pelanggan\BookingController;
use App\Http\Controllers\Pelanggan\CekPesananController;
use App\Http\Controllers\Pelanggan\PembayaranController as PelangganPembayaranController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PesananController;
use App\Http\Controllers\Admin\PembayaranController;
use App\Http\Controllers\Admin\ProdukController;
use App\Http\Controllers\Admin\WarnaController;
use App\Http\Controllers\Admin\PengembalianController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\PengaturanController;

// ========================
// HALAMAN PELANGGAN
// ========================

Route::get('/', [BerandaController::class, 'index'])->name('beranda');

Route::get('/katalog', function () {
    return view('pelanggan.katalog');
});

Route::get('/booking', [BookingController::class, 'create'])->name('booking.create');
Route::get('/booking/cek-stok', [BookingController::class, 'cekStok'])->name('booking.cek-stok');
Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');
Route::get('/booking/sukses', [BookingController::class, 'sukses'])->name('booking.sukses');

Route::get('/cek-pesanan', [CekPesananController::class, 'index'])->name('cek-pesanan.index');
Route::post('/cek-pesanan', [CekPesananController::class, 'verify'])->name('cek-pesanan.verify');
Route::get('/cek-pesanan/detail', [CekPesananController::class, 'detail'])->name('cek-pesanan.detail');
Route::post('/cek-pesanan/keluar', [CekPesananController::class, 'keluar'])->name('cek-pesanan.keluar');

Route::get('/pembayaran', [PelangganPembayaranController::class, 'create'])->name('pembayaran.create');
Route::post('/pembayaran', [PelangganPembayaranController::class, 'store'])->name('pembayaran.store');
Route::get('/pembayaran/status', [PelangganPembayaranController::class, 'status'])->name('pembayaran.status');



// ========================================
// AUTENTIKASI ADMIN
// ========================================

Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.process');
Route::post('/admin/logout', [AuthController::class, 'logout'])->middleware('auth')->name('admin.logout');


// ========================================
// HALAMAN ADMIN (WAJIB LOGIN)
// ========================================

Route::middleware('auth')->prefix('admin')->group(function () {

    Route::get('/', [DashboardController::class, 'index'])->name('admin.dashboard');

    // Pesanan
    Route::get('/pesanan', [PesananController::class, 'index']);
    Route::get('/pesanan/{id}', [PesananController::class, 'show'])->name('admin.pesanan.show');
    Route::post('/pesanan/{id}/pelunasan', [PesananController::class, 'catatPelunasan'])->name('admin.pesanan.pelunasan');
    Route::post('/pesanan/{id}/status', [PesananController::class, 'ubahStatus'])->name('admin.pesanan.status');

    // Pembayaran
    Route::get('/pembayaran', [PembayaranController::class, 'index'])->name('admin.pembayaran.index');
    Route::post('/pembayaran/{id}/verifikasi', [PembayaranController::class, 'verifikasi'])->name('admin.pembayaran.verifikasi');

    // Produk dan Stok
    Route::get('/produk', [ProdukController::class, 'index'])->name('admin.produk.index');
    Route::get('/produk/tambah', [ProdukController::class, 'create'])->name('admin.produk.create');
    Route::post('/produk', [ProdukController::class, 'store'])->name('admin.produk.store');
    Route::get('/produk/{id}/ubah', [ProdukController::class, 'edit'])->name('admin.produk.edit');
    Route::put('/produk/{id}', [ProdukController::class, 'update'])->name('admin.produk.update');
    Route::delete('/produk/{id}', [ProdukController::class, 'destroy'])->name('admin.produk.destroy');

    // Pilihan Warna
    Route::get('/warna', [WarnaController::class, 'index'])->name('admin.warna.index');
    Route::post('/warna', [WarnaController::class, 'store'])->name('admin.warna.store');
    Route::put('/warna/{id}', [WarnaController::class, 'update'])->name('admin.warna.update');
    Route::delete('/warna/{id}', [WarnaController::class, 'destroy'])->name('admin.warna.destroy');

    // Pengembalian
    Route::get('/pengembalian', [PengembalianController::class, 'index'])->name('admin.pengembalian.index');
    Route::patch('/pengembalian/{id}', [PengembalianController::class, 'update'])->name('admin.pengembalian.update');

    // Laporan
    Route::get('/laporan', [LaporanController::class, 'index'])->name('admin.laporan.index');

    // Pengaturan
    Route::get('/pengaturan', [PengaturanController::class, 'index'])->name('admin.pengaturan.index');

});


// // ========================
// // HALAMAN ADMIN
// // ========================

// Route::get('/admin', [DashboardController::class, 'index']);

// Route::get('/admin/pesanan', [PesananController::class, 'index']);
// Route::get('/admin/pesanan/{id}', [PesananController::class, 'show'])->name('admin.pesanan.show');
// Route::post('/admin/pesanan/{id}/pelunasan', [PesananController::class, 'catatPelunasan'])->name('admin.pesanan.pelunasan');
// Route::post('/admin/pesanan/{id}/status', [PesananController::class, 'ubahStatus'])->name('admin.pesanan.status');

// Route::get('/admin/pembayaran', [PembayaranController::class, 'index'])->name('admin.pembayaran.index');
// Route::post('/admin/pembayaran/{id}/verifikasi', [PembayaranController::class, 'verifikasi'])->name('admin.pembayaran.verifikasi');

// Route::get('/admin/produk', [ProdukController::class, 'index'])->name('admin.produk.index');
// Route::get('/admin/produk/tambah', [ProdukController::class, 'create'])->name('admin.produk.create');
// Route::post('/admin/produk', [ProdukController::class, 'store'])->name('admin.produk.store');
// Route::get('/admin/produk/{id}/ubah', [ProdukController::class, 'edit'])->name('admin.produk.edit');
// Route::put('/admin/produk/{id}', [ProdukController::class, 'update'])->name('admin.produk.update');
// Route::delete('/admin/produk/{id}', [ProdukController::class, 'destroy'])->name('admin.produk.destroy');

// Route::get('/admin/warna', [WarnaController::class, 'index'])->name('admin.warna.index');
// Route::post('/admin/warna', [WarnaController::class, 'store'])->name('admin.warna.store');
// Route::put('/admin/warna/{id}', [WarnaController::class, 'update'])->name('admin.warna.update');
// Route::delete('/admin/warna/{id}', [WarnaController::class, 'destroy'])->name('admin.warna.destroy');

// Route::get('/admin/pengembalian', [PengembalianController::class, 'index'])->name('admin.pengembalian.index');
// Route::patch('/admin/pengembalian/{id}', [PengembalianController::class, 'update'])->name('admin.pengembalian.update');

// Route::get('/admin/laporan', [LaporanController::class, 'index'])->name('admin.laporan.index');