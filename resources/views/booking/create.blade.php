@extends('booking.layouts.booking')

@section('title', 'Formulir Booking Seserahan — TwinsArt Rent Seserahan')

@section('content')
@php
    // (data dummy - sementara) Fallback data agar tampilan tetap valid sebelum tabel `produk` & `opsi_warna` terisi dari backend role lain.
    $daftarProdukTampil = ! empty($daftarProduk) ? $daftarProduk : [
        [
            'id_produk' => 1,
            'nama_produk' => 'Hidden Box',
            'jenis' => 'hidden_box',
            'memiliki_warna_kain' => true,
            'harga_sewa' => 135000,
            'stok_fisik' => 30,
        ],
        [
            'id_produk' => 2,
            'nama_produk' => 'Crystal Box',
            'jenis' => 'crystal_box',
            'memiliki_warna_kain' => false,
            'harga_sewa' => 165000,
            'stok_fisik' => 15,
        ],
    ];

    $warnaBungaTampil = ! empty($warnaBunga) ? $warnaBunga : ['Dusty Pink', 'Ivory', 'Peach', 'Putih', 'Sage Green'];
    $warnaKainTampil = ! empty($warnaKain) ? $warnaKain : ['Putih', 'Cream', 'Champagne', 'Dusty Pink'];

    $persenDp = (int) ($pengaturan['persen_dp'] ?? 20);
    $batasJam = (int) ($pengaturan['batas_pembayaran_jam'] ?? 48);
    $hariBatasKembali = (int) ($pengaturan['hari_batas_kembali'] ?? 2);
    $minHariTampil = $minHari ?? 3;
    $tanggalMinTampil = $tanggalMin ?? now()->addDays(3)->toDateString();
    $tanggalMaxTampil = $tanggalMax ?? now()->addDays(365)->toDateString();

    $oldItems = old('items');
    if (! is_array($oldItems) || count($oldItems) === 0) {
        $oldItems = [
            [
                'id_produk' => $daftarProdukTampil[0]['id_produk'] ?? 1,
                'jumlah' => 1,
                'warna_bunga' => $warnaBungaTampil[0] ?? 'Dusty Pink',
                'warna_kain' => $warnaKainTampil[0] ?? 'Putih',
                'catatan_dekorasi' => '',
            ],
        ];
    }

    $bookingConfig = [
        'daftarProduk' => $daftarProdukTampil,
        'persenDp' => $persenDp,
        'hariBatasKembali' => $hariBatasKembali,
        'cekStokUrl' => route('booking.cek-stok'),
    ];
@endphp

<div class="ta-container">
    <!-- Hero -->
    <header class="ta-hero">
        <p class="ta-eyebrow">PEMESANAN TANPA AKUN</p>
        <h1 class="ta-hero__title">Formulir Booking Seserahan</h1>
        <p class="ta-hero__desc">
            Lengkapi tanggal acara, pilihan box dan warna dekorasi, serta identitas WhatsApp Anda.<br>
            Setelah dikirim, Anda akan langsung mendapatkan Kode Booking dan nominal DP {{ $persenDp }}%.
        </p>
    </header>

    @if ($errors->any())
        <aside class="ta-alert ta-alert--danger" role="alert">
            <p class="ta-alert__title">Mohon periksa kembali isian formulir Anda:</p>
            <ul class="ta-alert__list">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </aside>
    @endif

    <form id="booking-form" class="ta-booking-grid" action="{{ route('booking.store') }}" method="POST">
        @csrf

        <!-- Left Column -->
        <div class="ta-stack">
            <!-- Bagian 01: Tanggal Acara & Stok Periode -->
            <section class="ta-card">
                <header class="ta-card__header">
                    <div>
                        <p class="ta-card__eyebrow">Bagian 01</p>
                        <h2 class="ta-card__title">Tanggal Acara <span class="ta-italic-amp">&amp;</span> Stok Periode</h2>
                    </div>
                    <span class="ta-card__icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="4" width="18" height="18" rx="2" />
                            <line x1="16" y1="2" x2="16" y2="6" />
                            <line x1="8" y1="2" x2="8" y2="6" />
                            <line x1="3" y1="10" x2="21" y2="10" />
                            <rect x="7" y="14" width="3" height="3" rx="0.5" />
                        </svg>
                    </span>
                </header>

                <div class="ta-date-stock-grid">
                    <div class="ta-field">
                        <label class="ta-field__label" for="tanggal_acara">Tanggal Acara <span class="ta-req">*</span></label>
                        <input
                            type="date"
                            id="tanggal_acara"
                            name="tanggal_acara"
                            class="ta-input ta-input--filled"
                            min="{{ $tanggalMinTampil }}"
                            max="{{ $tanggalMaxTampil }}"
                            value="{{ old('tanggal_acara', $tanggalMinTampil) }}"
                            required
                        >
                        <p class="ta-field__hint">Minimal {{ $minHariTampil }} hari dari tanggal pemesanan hari ini.</p>
                        @error('tanggal_acara')
                            <p class="ta-field__error">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- [DISKUSI-RINI] Kotak stok ini otomatis diperbarui dari endpoint GET /booking/cek-stok saat tanggal berubah. --}}
                    <aside class="ta-stock-box" aria-label="Stok Tersedia">
                        <h3 class="ta-stock-box__title" id="stock-period-title">STOK TERSEDIA</h3>
                        <dl id="stock-list" class="ta-stock-list">
                            @foreach ($daftarProdukTampil as $produk)
                                <div class="ta-stock-box__row">
                                    <dt class="ta-stock-box__name">{{ $produk['nama_produk'] }}</dt>
                                    <dd class="ta-stock-box__qty">{{ $produk['stok_fisik'] }} / {{ $produk['stok_fisik'] }} unit tersedia</dd>
                                </div>
                            @endforeach
                        </dl>
                    </aside>
                </div>
            </section>

            <!-- Bagian 02: Pilihan Produk & Dekorasi -->
            <section class="ta-card">
                <header class="ta-card__header">
                    <div>
                        <p class="ta-card__eyebrow">Bagian 02</p>
                        <h2 class="ta-card__title">Pilihan Produk <span class="ta-italic-amp">&amp;</span> Dekorasi</h2>
                    </div>
                    <span class="ta-card__icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 8H3V5a1 1 0 0 1 1-1h16a1 1 0 0 1 1 1v3Z" />
                            <path d="M19 8v11a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V8" />
                            <line x1="10" y1="12" x2="14" y2="12" />
                        </svg>
                    </span>
                </header>

                <aside id="client-stock-warning" class="ta-alert ta-alert--warn" role="alert" hidden></aside>

                <div id="items-container">
                    @foreach ($oldItems as $idx => $item)
                        <article class="ta-item-card" data-row-number="{{ $idx + 1 }}">
                            <header class="ta-item-card__head">
                                <h3 class="ta-item-card__title" data-item-title>Baris Item #{{ $idx + 1 }}</h3>
                                <div class="ta-item-card__right">
                                    <span class="ta-item-card__price" data-item-price>Rp 0 / unit</span>
                                    <button type="button" class="ta-btn ta-btn--ghost-danger" data-remove-row {{ count($oldItems) <= 1 ? 'hidden' : '' }}>
                                        Hapus
                                    </button>
                                </div>
                            </header>

                            <div class="ta-form-row ta-form-row--product">
                                <div class="ta-field">
                                    <label class="ta-field__label">Produk <span class="ta-req">*</span></label>
                                    <select name="items[{{ $idx }}][id_produk]" class="ta-select" data-field="id_produk" required>
                                        @foreach ($daftarProdukTampil as $produk)
                                            <option value="{{ $produk['id_produk'] }}" {{ (string) ($item['id_produk'] ?? '') === (string) $produk['id_produk'] ? 'selected' : '' }}>
                                                {{ $produk['nama_produk'] }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error("items.{$idx}.id_produk")
                                        <p class="ta-field__error">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="ta-field">
                                    <label class="ta-field__label">Jumlah <span class="ta-req">*</span></label>
                                    <input
                                        type="number"
                                        name="items[{{ $idx }}][jumlah]"
                                        class="ta-input"
                                        data-field="jumlah"
                                        value="{{ $item['jumlah'] ?? 1 }}"
                                        min="1"
                                        required
                                    >
                                    @error("items.{$idx}.jumlah")
                                        <p class="ta-field__error">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div class="ta-form-row ta-form-row--two">
                                <div class="ta-field">
                                    <label class="ta-field__label">Warna Bunga <span class="ta-req">*</span></label>
                                    <select name="items[{{ $idx }}][warna_bunga]" class="ta-select" data-field="warna_bunga" required>
                                        @foreach ($warnaBungaTampil as $warna)
                                            <option value="{{ $warna }}" {{ ($item['warna_bunga'] ?? '') === $warna ? 'selected' : '' }}>
                                                {{ $warna }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error("items.{$idx}.warna_bunga")
                                        <p class="ta-field__error">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="ta-field">
                                    <label class="ta-field__label">Warna Kain <span class="ta-req" data-fabric-req>*</span></label>
                                    <select name="items[{{ $idx }}][warna_kain]" class="ta-select" data-field="warna_kain">
                                        @foreach ($warnaKainTampil as $warna)
                                            <option value="{{ $warna }}" {{ ($item['warna_kain'] ?? '') === $warna ? 'selected' : '' }}>
                                                {{ $warna }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <input
                                        type="text"
                                        class="ta-input ta-input--disabled"
                                        data-field="warna_kain_disabled"
                                        value="Tidak tersedia (Crystal Box)"
                                        disabled
                                        hidden
                                    >
                                    @error("items.{$idx}.warna_kain")
                                        <p class="ta-field__error">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div class="ta-field">
                                <label class="ta-field__label">Catatan Dekorasi Baris (Opsional)</label>
                                <input
                                    type="text"
                                    name="items[{{ $idx }}][catatan_dekorasi]"
                                    class="ta-input"
                                    maxlength="500"
                                    placeholder="Contoh: Tambahkan aksen pita emas lembut di sudut box."
                                    value="{{ $item['catatan_dekorasi'] ?? '' }}"
                                >
                                @error("items.{$idx}.catatan_dekorasi")
                                    <p class="ta-field__error">{{ $message }}</p>
                                @enderror
                            </div>
                        </article>
                    @endforeach
                </div>

                <button type="button" id="btn-add-item" class="ta-btn ta-btn--outline">
                    <span aria-hidden="true">+</span> Tambah Baris Produk / Warna Lain
                </button>
            </section>

            <!-- Bagian 03: Identitas Pelanggan -->
            <section class="ta-card">
                <header class="ta-card__header">
                    <div>
                        <p class="ta-card__eyebrow">Bagian 03</p>
                        <h2 class="ta-card__title">Identitas Pelanggan</h2>
                    </div>
                    <span class="ta-card__icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="8" r="4" />
                            <path d="M5 20a7 7 0 0 1 14 0" />
                        </svg>
                    </span>
                </header>

                <div class="ta-form-row ta-form-row--two">
                    <div class="ta-field">
                        <label class="ta-field__label" for="nama_pelanggan">Nama Lengkap <span class="ta-req">*</span></label>
                        <input
                            type="text"
                            id="nama_pelanggan"
                            name="nama_pelanggan"
                            class="ta-input ta-input--filled"
                            minlength="3"
                            maxlength="100"
                            placeholder="Masukkan nama lengkap Anda"
                            value="{{ old('nama_pelanggan') }}"
                            required
                        >
                        @error('nama_pelanggan')
                            <p class="ta-field__error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="ta-field">
                        <label class="ta-field__label" for="nomor_whatsapp">Nomor WhatsApp Aktif <span class="ta-req">*</span></label>
                        <input
                            type="tel"
                            id="nomor_whatsapp"
                            name="nomor_whatsapp"
                            class="ta-input ta-input--filled"
                            placeholder="Contoh: 081298765432"
                            value="{{ old('nomor_whatsapp') }}"
                            required
                        >
                        <p class="ta-field__hint">Dipakai bersama Kode Booking untuk cek status &amp; unggah bukti DP.</p>
                        @error('nomor_whatsapp')
                            <p class="ta-field__error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="ta-field">
                    <label class="ta-field__label" for="catatan_pelanggan">Catatan Tambahan Pesanan (Opsional)</label>
                    <input
                        type="text"
                        id="catatan_pelanggan"
                        name="catatan_pelanggan"
                        class="ta-input ta-input--filled"
                        maxlength="1000"
                        placeholder="Contoh: Rencana pengambilan hari Jumat pukul 14.00 WIB."
                        value="{{ old('catatan_pelanggan') }}"
                    >
                    @error('catatan_pelanggan')
                        <p class="ta-field__error">{{ $message }}</p>
                    @enderror
                </div>
            </section>
        </div>

        <!-- Right Column: Sticky Summary -->
        <aside class="ta-summary-col" aria-label="Ringkasan Booking">
            <section class="ta-card ta-summary-card">
                <header>
                    <p class="ta-eyebrow ta-eyebrow--sm">RINGKASAN PESANAN</p>
                    <h2 class="ta-summary-card__title">Ringkasan Booking</h2>
                    <p class="ta-summary-card__date" id="summary-event-date">Acara: —</p>
                </header>

                <hr class="ta-divider">

                <ul class="ta-summary-items" id="summary-items"></ul>

                <hr class="ta-divider">

                <dl class="ta-summary-totals">
                    <div class="ta-summary-row ta-summary-row--main">
                        <dt id="summary-total-unit">Total Sewa (0 unit)</dt>
                        <dd class="ta-summary-row__amount" id="summary-total-biaya">Rp 0</dd>
                    </div>
                    <div class="ta-summary-row ta-summary-row--dp">
                        <dt>DP Wajib ({{ $persenDp }}%)</dt>
                        <dd class="ta-summary-row__amount" id="summary-nominal-dp">Rp 0</dd>
                    </div>
                    <div class="ta-summary-row ta-summary-row--rest">
                        <dt>Sisa Pelunasan ({{ 100 - $persenDp }}% H-1)</dt>
                        <dd class="ta-summary-row__amount" id="summary-sisa-bayar">Rp 0</dd>
                    </div>
                </dl>

                <section class="ta-info-box">
                    <h3 class="ta-info-box__title">Ketentuan Jadwal &amp; DP</h3>
                    <ul class="ta-info-box__list">
                        <li>Batas DP: {{ $batasJam }} jam WIB setelah booking.</li>
                        <li id="schedule-pickup">Pengambilan H-1: —</li>
                        <li id="schedule-return">Pengembalian maks. H+{{ $hariBatasKembali }}: —</li>
                    </ul>
                </section>

                <button type="submit" class="ta-btn ta-btn--primary ta-btn--full">Kirim Pengajuan Booking</button>
            </section>
        </aside>
    </form>
</div>

<!-- Template untuk baris item dinamis baru -->
<template id="item-row-template">
    <article class="ta-item-card" data-row-number="1">
        <header class="ta-item-card__head">
            <h3 class="ta-item-card__title" data-item-title>Baris Item</h3>
            <div class="ta-item-card__right">
                <span class="ta-item-card__price" data-item-price>Rp 0 / unit</span>
                <button type="button" class="ta-btn ta-btn--ghost-danger" data-remove-row>Hapus</button>
            </div>
        </header>

        <div class="ta-form-row ta-form-row--product">
            <div class="ta-field">
                <label class="ta-field__label">Produk <span class="ta-req">*</span></label>
                <select name="items[0][id_produk]" class="ta-select" data-field="id_produk" required>
                    @foreach ($daftarProdukTampil as $produk)
                        <option value="{{ $produk['id_produk'] }}">{{ $produk['nama_produk'] }}</option>
                    @endforeach
                </select>
            </div>

            <div class="ta-field">
                <label class="ta-field__label">Jumlah <span class="ta-req">*</span></label>
                <input type="number" name="items[0][jumlah]" class="ta-input" data-field="jumlah" value="1" min="1" required>
            </div>
        </div>

        <div class="ta-form-row ta-form-row--two">
            <div class="ta-field">
                <label class="ta-field__label">Warna Bunga <span class="ta-req">*</span></label>
                <select name="items[0][warna_bunga]" class="ta-select" data-field="warna_bunga" required>
                    @foreach ($warnaBungaTampil as $warna)
                        <option value="{{ $warna }}">{{ $warna }}</option>
                    @endforeach
                </select>
            </div>

            <div class="ta-field">
                <label class="ta-field__label">Warna Kain <span class="ta-req" data-fabric-req>*</span></label>
                <select name="items[0][warna_kain]" class="ta-select" data-field="warna_kain">
                    @foreach ($warnaKainTampil as $warna)
                        <option value="{{ $warna }}">{{ $warna }}</option>
                    @endforeach
                </select>
                <input
                    type="text"
                    class="ta-input ta-input--disabled"
                    data-field="warna_kain_disabled"
                    value="Tidak tersedia (Crystal Box)"
                    disabled
                    hidden
                >
            </div>
        </div>

        <div class="ta-field">
            <label class="ta-field__label">Catatan Dekorasi Baris (Opsional)</label>
            <input
                type="text"
                name="items[0][catatan_dekorasi]"
                class="ta-input"
                maxlength="500"
                placeholder="Contoh: Tambahkan aksen pita emas lembut di sudut box."
            >
        </div>
    </article>
</template>

<script id="booking-config" type="application/json">@json($bookingConfig)</script>
@endsection
