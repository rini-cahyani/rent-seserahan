<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\BookingStatusController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('welcome');
});

//============================================================================================
// routes untuk form booking, cek stok, dan status booking
Route::get('/booking', [BookingController::class, 'create'])->name('booking.create');
Route::get('/booking/cek-stok', [BookingController::class, 'cekStok'])->name('booking.cek-stok');
Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');
Route::get('/booking/berhasil', [BookingController::class, 'success'])->name('booking.success');

Route::get('/cek-booking', [BookingStatusController::class, 'showCheckForm'])->name('booking.check');
Route::post('/cek-booking', [BookingStatusController::class, 'verify'])
    ->middleware('throttle:cek-booking')
    ->name('booking.verify');
Route::get('/status-booking', [BookingStatusController::class, 'showStatus'])->name('booking.status');
Route::post('/status-booking/keluar', [BookingStatusController::class, 'clearSession'])->name('booking.status.clear');
//============================================================================================

// perlu disepakati nama route untuk halaman Unggah Bukti Pembayaran (saat ini `pembayaran.create`).
