<?php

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

Route::get('/booking', function () {
    return view('pelanggan.booking');
});

Route::get('/konfirmasi', function () {
    return view('pelanggan.konfirmasi');
});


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