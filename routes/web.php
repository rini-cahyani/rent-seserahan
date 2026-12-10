<?php

use App\Http\Controllers\Pelanggan\BookingController;
use Illuminate\Support\Facades\Route;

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


// ========================
// HALAMAN ADMIN
// ========================

Route::get('/admin', function () {
    return view('admin.dashboard.index');
});

Route::get('/admin/produk', function () {
    return view('admin.produk');
});

Route::get('/admin/booking', function () {
    return view('admin.booking');
});
