<?php

use App\Http\Controllers\Pelanggan\BookingController;
use App\Http\Controllers\Pelanggan\CekPesananController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PesananController;
use App\Http\Controllers\Admin\PembayaranController;

// ========================
// HALAMAN PELANGGAN
// ========================

Route::get('/', function () {
    return view('pelanggan.beranda');
});

Route::get('/katalog', function () {
    return view('pelanggan.katalog');
});

Route::get('/booking', [BookingController::class, 'create'])->name('booking.create');
Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');
Route::get('/booking/sukses', [BookingController::class, 'sukses'])->name('booking.sukses');

Route::get('/cek-pesanan', [CekPesananController::class, 'index'])->name('cek-pesanan.index');
Route::post('/cek-pesanan', [CekPesananController::class, 'verify'])->name('cek-pesanan.verify');
Route::get('/cek-pesanan/detail', [CekPesananController::class, 'detail'])->name('cek-pesanan.detail');
Route::post('/cek-pesanan/keluar', [CekPesananController::class, 'keluar'])->name('cek-pesanan.keluar');


// ========================
// HALAMAN ADMIN
// ========================

Route::get('/admin', [DashboardController::class, 'index']);
Route::get('/admin/pesanan', [PesananController::class, 'index']);
Route::get('/admin/pesanan/{id}', [PesananController::class, 'show'])->name('admin.pesanan.show');
Route::post('/admin/pesanan/{id}/pelunasan', [PesananController::class, 'catatPelunasan'])->name('admin.pesanan.pelunasan');
Route::post('/admin/pesanan/{id}/status', [PesananController::class, 'ubahStatus'])->name('admin.pesanan.status');
Route::get('/admin/pembayaran', [PembayaranController::class, 'index'])->name('admin.pembayaran.index');
Route::post('/admin/pembayaran/{id}/verifikasi', [PembayaranController::class, 'verifikasi'])->name('admin.pembayaran.verifikasi');


