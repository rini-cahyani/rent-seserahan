@extends('booking.layouts.booking')

@section('title', 'Booking Berhasil — TwinsArt Rent Seserahan')

@section('content')
@php
    // (data dummy - sementara) Fallback data bila halaman dibuka untuk pratinjau sebelum data backend tersedia.
    $data = $booking ?? [
        'kode_booking' => 'TWA-7K3M9QXP',
        'nama_pelanggan' => 'Nadia Kusuma Putri',
        'tanggal_acara_format' => 'Sabtu, 5 Desember 2026',
        'tanggal_pengambilan_format' => 'Jumat, 4 Desember 2026',
        'tanggal_pengembalian_format' => 'Senin, 7 Desember 2026',
        'batas_pembayaran_format' => '7 Desember 2026, 20.00 WIB',
        'total_unit' => 10,
        'total_biaya_format' => 'Rp 1.470.000',
        'persen_dp' => 20,
        'nominal_dp_format' => 'Rp 294.000',
        'sisa_pembayaran_format' => 'Rp 1.176.000',
        'info_rekening' => 'BCA 1234567890 a.n. TwinsArt Florist',
        'url_unggah_bukti' => url('/pembayaran'),
        'link_simpan_wa' => 'https://wa.me/',
        'items' => [
            [
                'nama_produk' => 'Hidden Box',
                'jumlah' => 6,
                'subtotal_format' => 'Rp 810.000',
                'warna_bunga' => 'Dusty Pink',
                'warna_kain' => 'Putih',
                'catatan_dekorasi' => null,
            ],
            [
                'nama_produk' => 'Crystal Box',
                'jumlah' => 4,
                'subtotal_format' => 'Rp 660.000',
                'warna_bunga' => 'Ivory',
                'warna_kain' => null,
                'catatan_dekorasi' => null,
            ],
        ],
    ];
@endphp

<div class="ta-container ta-container--narrow">
    <header class="ta-hero ta-hero--center">
        <p class="ta-eyebrow">PENGAJUAN BERHASIL DICATAT</p>
        <h1 class="ta-hero__title">Booking Sementara Berhasil Dibuat</h1>
        <p class="ta-hero__desc">
            Simpan Kode Booking di bawah ini untuk memantau status pesanan dan mengunggah bukti pembayaran DP.
        </p>
    </header>

    <article class="ta-card">
        <section class="ta-code-banner" aria-label="Kode Booking">
            <p class="ta-code-banner__label">KODE BOOKING ANDA</p>
            <p class="ta-code-banner__code">{{ $data['kode_booking'] }}</p>
        </section>

        <dl class="ta-meta-grid">
            <div class="ta-meta-item">
                <dt class="ta-meta-item__label">Tanggal Acara</dt>
                <dd class="ta-meta-item__value">{{ $data['tanggal_acara_format'] }}</dd>
            </div>
            <div class="ta-meta-item">
                <dt class="ta-meta-item__label">Pengambilan (Maks. H-1)</dt>
                <dd class="ta-meta-item__value">{{ $data['tanggal_pengambilan_format'] }}</dd>
            </div>
            <div class="ta-meta-item">
                <dt class="ta-meta-item__label">Pengembalian (Maks. H+2)</dt>
                <dd class="ta-meta-item__value">{{ $data['tanggal_pengembalian_format'] }}</dd>
            </div>
        </dl>

        <ul class="ta-summary-items">
            @foreach ($data['items'] as $item)
                <li class="ta-summary-item">
                    <div class="ta-summary-item__top">
                        <span class="ta-summary-item__name">{{ $item['jumlah'] }} &times; {{ $item['nama_produk'] }}</span>
                        <span class="ta-summary-item__price">{{ $item['subtotal_format'] }}</span>
                    </div>
                    <p class="ta-summary-item__meta">
                        Bunga: {{ $item['warna_bunga'] ?? '-' }} &bull;
                        {{ $item['warna_kain'] ? 'Kain: ' . $item['warna_kain'] : 'Tanpa Kain' }}
                    </p>
                </li>
            @endforeach
        </ul>

        <hr class="ta-divider">

        <dl class="ta-summary-totals">
            <div class="ta-summary-row ta-summary-row--main">
                <dt>Total Sewa ({{ $data['total_unit'] }} unit)</dt>
                <dd class="ta-summary-row__amount">{{ $data['total_biaya_format'] }}</dd>
            </div>
            <div class="ta-summary-row ta-summary-row--dp">
                <dt>DP Wajib ({{ $data['persen_dp'] }}%)</dt>
                <dd class="ta-summary-row__amount">{{ $data['nominal_dp_format'] }}</dd>
            </div>
            <div class="ta-summary-row ta-summary-row--rest">
                <dt>Sisa Pelunasan</dt>
                <dd class="ta-summary-row__amount">{{ $data['sisa_pembayaran_format'] }}</dd>
            </div>
        </dl>

        <section class="ta-info-box">
            <h2 class="ta-info-box__title">Informasi Transfer DP</h2>
            <ul class="ta-info-box__list">
                <li><strong>Rekening Tujuan:</strong> {{ $data['info_rekening'] ?? 'Hubungi Admin TwinsArt' }}</li>
                <li><strong>Batas Waktu DP:</strong> {{ $data['batas_pembayaran_format'] }}</li>
                <li>Pastikan nominal transfer sesuai dengan <strong>DP Wajib</strong> agar verifikasi berjalan lancar.</li>
            </ul>
        </section>

        <nav class="ta-actions" aria-label="Aksi Lanjutan">
            {{-- [DISKUSI-TIM] Tautan menuju halaman Unggah Bukti Pembayaran milik modul Pembayaran. --}}
            <a href="{{ $data['url_unggah_bukti'] }}" class="ta-btn ta-btn--primary">Unggah Bukti Pembayaran DP</a>
            <a href="{{ $data['link_simpan_wa'] }}" target="_blank" rel="noopener" class="ta-btn ta-btn--outline">
                Simpan lewat WhatsApp
            </a>
            <a href="{{ route('booking.status') }}" class="ta-btn ta-btn--outline">Lihat Status Booking</a>
        </nav>
    </article>
</div>
@endsection
