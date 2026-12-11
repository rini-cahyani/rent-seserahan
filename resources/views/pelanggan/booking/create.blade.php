@extends('layouts.pelanggan')

@section('title', 'Formulir Booking Seserahan - TwinsArt')

@section('content')
<link rel="stylesheet" href="{{ asset('css/booking.css') }}">

@php
    $persenDp = (int) ($pengaturan['persen_dp'] ?? 20);
    $sisaPersen = max(0, 100 - $persenDp);
    $batasJam = (int) ($pengaturan['batas_pembayaran_jam'] ?? 48);
    $hariBatasKembali = (int) ($pengaturan['hari_batas_kembali'] ?? 2);

    $produkTerpilihQuery = request()->query('produk');
    $produkDefaultId = $daftarProduk[0]['id_produk'] ?? '';
    if ($produkTerpilihQuery) {
        foreach ($daftarProduk as $p) {
            if ((string) $p['id_produk'] === (string) $produkTerpilihQuery) {
                $produkDefaultId = $p['id_produk'];
                break;
            }
        }
    }

    $oldItems = old('items');
    if (! is_array($oldItems) || count($oldItems) === 0) {
        $oldItems = [
            [
                'id_produk' => $produkDefaultId,
                'jumlah' => 1,
                'warna_bunga' => $warnaBunga[0] ?? '',
                'warna_kain' => $warnaKain[0] ?? '',
                'catatan_dekorasi' => '',
            ],
        ];
    }

    $metodeTerpilih = old('metode_pengambilan', 'Ambil Sendiri');
    $tanggalTerpilih = old('tanggal_acara', $tanggalMin);
@endphp

<section class="booking-page">
    <div class="container">
        {{-- Header --}}
        <header class="booking-header">
            <span class="booking-eyebrow">Pemesanan Tanpa Akun</span>
            <h1 class="booking-title">Formulir Booking Seserahan</h1>
            <p class="booking-subtitle">
                Lengkapi tanggal acara, pilihan box dan warna dekorasi, serta identitas WhatsApp Anda.
                Setelah dikirim, Anda akan langsung mendapatkan Kode Booking dan nominal DP {{ $persenDp }}%.
            </p>
        </header>

        {{-- Alert Error Validasi --}}
        @if ($errors->any())
            <div class="alert alert-danger booking-alert" role="alert">
                <div class="fw-semibold mb-1">
                    <i class="bi bi-exclamation-circle me-1"></i>
                    Mohon periksa kembali data pengajuan booking Anda:
                </div>
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (empty($daftarProduk))
            <div class="alert alert-warning booking-alert" role="alert">
                <i class="bi bi-info-circle me-1"></i>
                Belum ada produk seserahan aktif yang tersedia saat ini. Silakan hubungi admin TwinsArt.
            </div>
        @endif

        <form id="bookingForm" action="{{ route('booking.store') }}" method="POST" novalidate>
            @csrf

            <div class="row g-4">
                {{-- KOLOM KIRI: FORM 3 BAGIAN --}}
                <div class="col-lg-8">

                    {{-- BAGIAN 01: TANGGAL ACARA & STOK PERIODE --}}
                    <div class="booking-card">
                        <div class="booking-card-header">
                            <div>
                                <span class="booking-step-label">Bagian 01</span>
                                <h2 class="booking-card-title">Tanggal Acara &amp; Stok Periode</h2>
                            </div>
                            <span class="booking-card-icon" aria-hidden="true">
                                <i class="bi bi-calendar-event"></i>
                            </span>
                        </div>

                        <div class="row g-3 align-items-stretch">
                            <div class="col-md-6">
                                <label for="tanggal_acara" class="form-label">
                                    Tanggal Acara <span class="text-danger">*</span>
                                </label>
                                <input
                                    type="date"
                                    id="tanggal_acara"
                                    name="tanggal_acara"
                                    class="form-control @error('tanggal_acara') is-invalid @enderror"
                                    value="{{ $tanggalTerpilih }}"
                                    min="{{ $tanggalMin }}"
                                    max="{{ $tanggalMax }}"
                                    required
                                >
                                @error('tanggal_acara')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <p class="booking-helper mb-0">
                                    Minimal {{ $minHari }} hari dari tanggal pemesanan hari ini.
                                </p>
                            </div>

                            <div class="col-md-6">
                                <div class="stock-box">
                                    <div class="stock-box-title" id="stockPeriodLabel">
                                        STOK TERSEDIA
                                    </div>
                                        <ul class="stock-list" id="stockList">
                                            <li class="text-muted small">Memuat informasi stok...</li>
                                        </ul>
                                    <!-- <ul class="stock-list" id="stockList">
                                        @forelse ($daftarProduk as $produk)
                                            <li class="stock-list-item">
                                                <span class="stock-product-name">{{ $produk['nama_produk'] }}</span>
                                                <span class="stock-product-count">
                                                    <strong>{{ $produk['stok_fisik'] }}</strong> / {{ $produk['stok_fisik'] }} unit
                                                </span>
                                            </li>
                                        @empty
                                            <li class="text-muted small">Belum ada data stok produk.</li>
                                        @endforelse
                                    </ul> -->
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- BAGIAN 02: PILIHAN PRODUK & DEKORASI --}}
                    <div class="booking-card">
                        <div class="booking-card-header">
                            <div>
                                <span class="booking-step-label">Bagian 02</span>
                                <h2 class="booking-card-title">Pilihan Produk &amp; Dekorasi</h2>
                            </div>
                            <span class="booking-card-icon" aria-hidden="true">
                                <i class="bi bi-box-seam"></i>
                            </span>
                        </div>

                        <div id="bookingItemsContainer">
                            @foreach ($oldItems as $idx => $item)
                                @php
                                    $itemProdukId = $item['id_produk'] ?? '';
                                    $itemJumlah = $item['jumlah'] ?? 1;
                                    $itemWarnaBunga = $item['warna_bunga'] ?? '';
                                    $itemWarnaKain = $item['warna_kain'] ?? '';
                                    $itemCatatan = $item['catatan_dekorasi'] ?? '';
                                @endphp
                                <div class="booking-item-row">
                                    <div class="booking-item-header">
                                        <h3 class="booking-item-heading" data-role="row-heading">
                                            Baris Item #{{ $loop->iteration }}
                                        </h3>
                                        <div class="booking-item-meta">
                                            <span class="booking-item-price" data-role="row-price">Rp 0 / unit</span>
                                            <button type="button" class="btn-remove-item d-none" data-role="remove-row">
                                                <i class="bi bi-trash3"></i> Hapus
                                            </button>
                                        </div>
                                    </div>

                                    <div class="row g-3">
                                        <div class="col-md-8">
                                            <label class="form-label">
                                                Produk <span class="text-danger">*</span>
                                            </label>
                                            <select
                                                name="items[{{ $idx }}][id_produk]"
                                                data-field="id_produk"
                                                class="form-select @error("items.{$idx}.id_produk") is-invalid @enderror"
                                                required
                                            >
                                                <option value="">-- Pilih Produk --</option>
                                                @foreach ($daftarProduk as $produk)
                                                    <option
                                                        value="{{ $produk['id_produk'] }}"
                                                        @selected((string) $itemProdukId === (string) $produk['id_produk'])
                                                    >
                                                        {{ $produk['nama_produk'] }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error("items.{$idx}.id_produk")
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-4">
                                            <label class="form-label">
                                                Jumlah <span class="text-danger">*</span>
                                            </label>
                                            <input
                                                type="number"
                                                name="items[{{ $idx }}][jumlah]"
                                                data-field="jumlah"
                                                class="form-control @error("items.{$idx}.jumlah") is-invalid @enderror"
                                                value="{{ $itemJumlah }}"
                                                min="1"
                                                step="1"
                                                required
                                            >
                                            @error("items.{$idx}.jumlah")
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label">
                                                Warna Bunga <span class="text-danger">*</span>
                                            </label>
                                            <select
                                                name="items[{{ $idx }}][warna_bunga]"
                                                data-field="warna_bunga"
                                                class="form-select @error("items.{$idx}.warna_bunga") is-invalid @enderror"
                                                required
                                            >
                                                <option value="">-- Pilih Warna Bunga --</option>
                                                @foreach ($warnaBunga as $bunga)
                                                    <option value="{{ $bunga }}" @selected($itemWarnaBunga === $bunga)>
                                                        {{ $bunga }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error("items.{$idx}.warna_bunga")
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label" data-role="fabric-label">
                                                Warna Kain <span class="text-danger">*</span>
                                            </label>
                                            <select
                                                name="items[{{ $idx }}][warna_kain]"
                                                data-field="warna_kain"
                                                class="form-select @error("items.{$idx}.warna_kain") is-invalid @enderror"
                                            >
                                                <option value="">-- Pilih Warna Kain --</option>
                                                @foreach ($warnaKain as $kain)
                                                    <option value="{{ $kain }}" @selected($itemWarnaKain === $kain)>
                                                        {{ $kain }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <input
                                                type="text"
                                                class="form-control d-none"
                                                data-role="fabric-disabled-box"
                                                value="Tidak tersedia (Crystal Box)"
                                                disabled
                                                readonly
                                            >
                                            @error("items.{$idx}.warna_kain")
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-12">
                                            <label class="form-label">
                                                Catatan Dekorasi Baris (Opsional)
                                            </label>
                                            <input
                                                type="text"
                                                name="items[{{ $idx }}][catatan_dekorasi]"
                                                data-field="catatan_dekorasi"
                                                class="form-control @error("items.{$idx}.catatan_dekorasi") is-invalid @enderror"
                                                value="{{ $itemCatatan }}"
                                                maxlength="500"
                                                placeholder="Contoh: Tambahkan aksen pita emas lembut di sudut box."
                                            >
                                            @error("items.{$idx}.catatan_dekorasi")
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <button type="button" id="btnAddItem" class="btn-add-item mt-1">
                            <i class="bi bi-plus-lg"></i> Tambah Baris Produk / Warna Lain
                        </button>
                    </div>

                    {{-- BAGIAN 03: IDENTITAS PELANGGAN --}}
                    <div class="booking-card mb-0">
                        <div class="booking-card-header">
                            <div>
                                <span class="booking-step-label">Bagian 03</span>
                                <h2 class="booking-card-title">Identitas Pelanggan</h2>
                            </div>
                            <span class="booking-card-icon" aria-hidden="true">
                                <i class="bi bi-person"></i>
                            </span>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="nama_pelanggan" class="form-label">
                                    Nama Lengkap <span class="text-danger">*</span>
                                </label>
                                <input
                                    type="text"
                                    id="nama_pelanggan"
                                    name="nama_pelanggan"
                                    class="form-control @error('nama_pelanggan') is-invalid @enderror"
                                    value="{{ old('nama_pelanggan') }}"
                                    placeholder="Contoh: Nadila Kusuma Putri"
                                    maxlength="100"
                                    required
                                >
                                @error('nama_pelanggan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="nomor_whatsapp" class="form-label">
                                    Nomor WhatsApp Aktif <span class="text-danger">*</span>
                                </label>
                                <input
                                    type="tel"
                                    id="nomor_whatsapp"
                                    name="nomor_whatsapp"
                                    class="form-control @error('nomor_whatsapp') is-invalid @enderror"
                                    value="{{ old('nomor_whatsapp') }}"
                                    placeholder="081234567890"
                                    required
                                >
                                @error('nomor_whatsapp')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <p class="booking-helper mb-0">
                                    Dipakai bersama Kode Booking untuk cek status &amp; unggah bukti DP.
                                </p>
                            </div>

                            <div class="col-12">
                                <label class="form-label">
                                    Metode Pengambilan <span class="text-danger">*</span>
                                </label>
                                <div class="row g-2">
                                    <div class="col-md-6">
                                        <div class="method-option">
                                            <input
                                                type="radio"
                                                name="metode_pengambilan"
                                                id="metodeAmbilSendiri"
                                                value="Ambil Sendiri"
                                                @checked($metodeTerpilih === 'Ambil Sendiri')
                                            >
                                            <label for="metodeAmbilSendiri" class="method-card">
                                                <i class="bi bi-shop"></i>
                                                <span>
                                                    <span class="method-card-title">Ambil Sendiri</span>
                                                    <span class="method-card-desc">Ambil langsung di studio TwinsArt pada H-1.</span>
                                                </span>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="method-option">
                                            <input
                                                type="radio"
                                                name="metode_pengambilan"
                                                id="metodeJasaKirim"
                                                value="Jasa Kirim"
                                                @checked($metodeTerpilih === 'Jasa Kirim')
                                            >
                                            <label for="metodeJasaKirim" class="method-card">
                                                <i class="bi bi-truck"></i>
                                                <span>
                                                    <span class="method-card-title">Jasa Kirim</span>
                                                    <span class="method-card-desc">Dikirim ke alamat Anda (ongkir koordinasi dengan admin).</span>
                                                </span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                @error('metode_pengambilan')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 {{ $metodeTerpilih === 'Jasa Kirim' ? '' : 'd-none' }}" id="alamatPengirimanWrapper">
                                <label for="alamat" class="form-label">
                                    Alamat Lengkap Pengiriman <span class="text-danger">*</span>
                                </label>
                                <textarea
                                    id="alamat"
                                    name="alamat"
                                    rows="2"
                                    class="form-control @error('alamat') is-invalid @enderror"
                                    maxlength="1000"
                                    placeholder="Tuliskan alamat lengkap, patokan lokasi, dan nama penerima..."
                                >{{ old('alamat') }}</textarea>
                                @error('alamat')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label for="catatan_pelanggan" class="form-label">
                                    Catatan Tambahan Pesanan (Opsional)
                                </label>
                                <textarea
                                    id="catatan_pelanggan"
                                    name="catatan_pelanggan"
                                    rows="3"
                                    class="form-control @error('catatan_pelanggan') is-invalid @enderror"
                                    maxlength="1000"
                                    placeholder="Contoh: Rencana pengambilan hari Jumat pukul 14.00 WIB."
                                >{{ old('catatan_pelanggan') }}</textarea>
                                @error('catatan_pelanggan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                {{-- KOLOM KANAN: RINGKASAN BOOKING STICKY --}}
                <div class="col-lg-4">
                    <aside class="summary-sticky">
                        <div class="summary-card">
                            <span class="summary-eyebrow">Ringkasan Pesanan</span>
                            <h2 class="summary-title">Ringkasan Booking</h2>
                            <p class="summary-date" id="summaryDate">Pilih tanggal acara terlebih dahulu</p>

                            <div class="summary-items" id="summaryItems">
                                <p class="text-muted small mb-0">Memuat rincian item...</p>
                            </div>

                            <div class="summary-totals">
                                <div class="summary-total-row is-main">
                                    <span id="summaryTotalLabel">Total Sewa (0 unit)</span>
                                    <span id="summaryTotalPrice">Rp 0</span>
                                </div>
                                <div class="summary-total-row is-dp">
                                    <span>DP Wajib ({{ $persenDp }}%)</span>
                                    <span id="summaryDpPrice">Rp 0</span>
                                </div>
                                <div class="summary-total-row">
                                    <span>Sisa Pelunasan ({{ $sisaPersen }}% H-1)</span>
                                    <span id="summarySisaPrice">Rp 0</span>
                                </div>
                            </div>

                            <div class="summary-terms">
                                <div class="summary-terms-title">Ketentuan Jadwal &amp; DP</div>
                                <ul>
                                    <li>Batas DP: {{ $batasJam }} jam WIB setelah booking.</li>
                                    <li>Pengambilan H-1: <strong id="summaryPickupDate">-</strong></li>
                                    <li>Pengembalian maks. H+{{ $hariBatasKembali }}: <strong id="summaryReturnDate">-</strong></li>
                                </ul>
                            </div>

                            <div class="stock-warning-banner" id="stockWarningBanner" role="alert"></div>

                            <button
                                type="submit"
                                id="btnSubmitBooking"
                                class="btn-submit-booking"
                                @disabled(empty($daftarProduk))
                            >
                                Kirim Pengajuan Booking
                            </button>
                        </div>
                    </aside>
                </div>
            </div>
        </form>
    </div>
</section>

{{-- POPUP KONFIRMASI BOOKING --}}
@include('pelanggan.booking.konfirmasi')

{{-- TEMPLATE UNTUK TAMBAH BARIS ITEM DINAMIS --}}
<template id="bookingItemTemplate">
    <div class="booking-item-row">
        <div class="booking-item-header">
            <h3 class="booking-item-heading" data-role="row-heading">Baris Item</h3>
            <div class="booking-item-meta">
                <span class="booking-item-price" data-role="row-price">Rp 0 / unit</span>
                <button type="button" class="btn-remove-item" data-role="remove-row">
                    <i class="bi bi-trash3"></i> Hapus
                </button>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-md-8">
                <label class="form-label">
                    Produk <span class="text-danger">*</span>
                </label>
                <select data-field="id_produk" class="form-select" required>
                    <option value="">-- Pilih Produk --</option>
                    @foreach ($daftarProduk as $produk)
                        <option value="{{ $produk['id_produk'] }}">{{ $produk['nama_produk'] }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label">
                    Jumlah <span class="text-danger">*</span>
                </label>
                <input type="number" data-field="jumlah" class="form-control" value="1" min="1" step="1" required>
            </div>

            <div class="col-md-6">
                <label class="form-label">
                    Warna Bunga <span class="text-danger">*</span>
                </label>
                <select data-field="warna_bunga" class="form-select" required>
                    <option value="">-- Pilih Warna Bunga --</option>
                    @foreach ($warnaBunga as $bunga)
                        <option value="{{ $bunga }}">{{ $bunga }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label" data-role="fabric-label">
                    Warna Kain <span class="text-danger">*</span>
                </label>
                <select data-field="warna_kain" class="form-select">
                    <option value="">-- Pilih Warna Kain --</option>
                    @foreach ($warnaKain as $kain)
                        <option value="{{ $kain }}">{{ $kain }}</option>
                    @endforeach
                </select>
                <input
                    type="text"
                    class="form-control d-none"
                    data-role="fabric-disabled-box"
                    value="Tidak tersedia (Crystal Box)"
                    disabled
                    readonly
                >
            </div>

            <div class="col-12">
                <label class="form-label">Catatan Dekorasi Baris (Opsional)</label>
                <input
                    type="text"
                    data-field="catatan_dekorasi"
                    class="form-control"
                    maxlength="500"
                    placeholder="Contoh: Rangkaian bunga di sisi kanan atas tutup akrilik."
                >
            </div>
        </div>
    </div>
</template>

{{-- KONFIGURASI JSON UNTUK JS --}}
@php
    $bookingConfig = [
        'products' => $daftarProduk,
        'persenDp' => $persenDp,
        'hariBatasKembali' => $hariBatasKembali,
        'stokUrl' => route('booking.cek-stok'),
    ];
@endphp
<script id="bookingConfig" type="application/json">@json($bookingConfig)</script>
<script src="{{ asset('js/booking.js') }}" defer></script>
@endsection
