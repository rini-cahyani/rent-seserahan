@extends('booking.layouts.booking')

@section('title', 'Status Booking — TwinsArt Rent Seserahan')

@section('content')
@php
    // (data dummy - sementara) Fallback data bila halaman dibuka untuk pratinjau sebelum data backend tersedia.
    $data = $booking ?? [
        'kode_booking' => 'TWA-7K3M9QXP',
        'nama_pelanggan' => 'Nadia Kusuma Putri',
        'status_pesanan' => 'Menunggu Pembayaran DP',
        'penjelasan_status' => 'Booking Anda berhasil dicatat dan stok sedang ditahan sementara.',
        'langkah_selanjutnya' => 'Silakan transfer DP sebesar 20% dan unggah bukti pembayaran sebelum batas waktu berakhir.',
        'status_pembayaran' => 'Belum Dibayar',
        'alasan_penolakan_atau_pembatalan' => null,
        'tanggal_acara_format' => 'Sabtu, 5 Desember 2026',
        'tanggal_pengambilan_format' => 'Jumat, 4 Desember 2026',
        'tanggal_pengembalian_format' => 'Senin, 7 Desember 2026',
        'batas_pembayaran_format' => '7 Desember 2026, 20.00 WIB',
        'bisa_unggah_bukti_dp' => true,
        'total_unit' => 10,
        'total_biaya_format' => 'Rp 1.470.000',
        'persen_dp' => 20,
        'nominal_dp_format' => 'Rp 294.000',
        'sisa_pembayaran_format' => 'Rp 1.176.000',
        'info_rekening' => 'BCA 1234567890 a.n. TwinsArt Florist',
        'alamat_pengambilan' => 'Jl. Melati Indah No. 18, Bandung',
        'jam_operasional' => 'Senin — Minggu, 09.00 — 17.00 WIB',
        'link_wa_admin' => 'https://wa.me/6281234567890',
        'url_unggah_bukti' => url('/pembayaran'),
        'items' => [
            [
                'nama_produk' => 'Hidden Box',
                'jumlah' => 6,
                'subtotal_format' => 'Rp 810.000',
                'warna_bunga' => 'Dusty Pink',
                'warna_kain' => 'Putih',
                'catatan_dekorasi' => 'Tambahkan aksen pita emas lembut di sudut box.',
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

    $statusTeks = $data['status_pesanan'];
    $badgeModifier = match ($statusTeks) {
        'Disetujui', 'Menunggu Pengambilan', 'Sedang Disewa', 'Selesai' => 'ta-badge--success',
        'Ditolak', 'Kedaluwarsa', 'Dibatalkan' => 'ta-badge--danger',
        default => '',
    };
@endphp

<div class="ta-container ta-container--narrow">
    <header class="ta-hero">
        <p class="ta-eyebrow">STATUS PENGAJUAN BOOKING</p>
        <h1 class="ta-hero__title">Kode Booking {{ $data['kode_booking'] }}</h1>
        <p class="ta-hero__desc">Atas nama <strong>{{ $data['nama_pelanggan'] }}</strong></p>
    </header>

    <div class="ta-stack">
        <!-- Ringkasan Status -->
        <section class="ta-card">
            <header class="ta-card__header">
                <div>
                    <p class="ta-card__eyebrow">Status Pesanan Saat Ini</p>
                    <h2 class="ta-card__title">{{ $statusTeks }}</h2>
                </div>
                <span class="ta-badge {{ $badgeModifier }}">{{ $data['status_pembayaran'] }}</span>
            </header>

            <p class="ta-status-desc">{{ $data['penjelasan_status'] }}</p>
            <p class="ta-field__hint ta-status-next"><strong>Langkah selanjutnya:</strong> {{ $data['langkah_selanjutnya'] }}</p>

            @if (! empty($data['alasan_penolakan_atau_pembatalan']))
                <aside class="ta-alert ta-alert--danger ta-alert--inline" role="alert">
                    <p class="ta-alert__title">Catatan / Alasan dari Admin:</p>
                    <p>{{ $data['alasan_penolakan_atau_pembatalan'] }}</p>
                </aside>
            @endif

            <nav class="ta-actions" aria-label="Aksi Pesanan">
                @if (! empty($data['bisa_unggah_bukti_dp']))
                    {{-- [DISKUSI-TIM] Tautan menuju halaman Unggah Bukti Pembayaran milik modul Pembayaran. --}}
                    <a href="{{ $data['url_unggah_bukti'] }}" class="ta-btn ta-btn--primary">Unggah Bukti Pembayaran DP</a>
                @endif

                @if (! empty($data['link_wa_admin']))
                    <a href="{{ $data['link_wa_admin'] }}" target="_blank" rel="noopener" class="ta-btn ta-btn--outline">
                        Hubungi Admin via WhatsApp
                    </a>
                @endif

                <form action="{{ route('booking.status.clear') }}" method="POST" class="ta-form-inline">
                    @csrf
                    <button type="submit" class="ta-btn ta-btn--outline">Cek Booking Lain</button>
                </form>
            </nav>
        </section>

        <!-- Jadwal & Rincian -->
        <section class="ta-card">
            <header class="ta-card__header">
                <div>
                    <p class="ta-card__eyebrow">Detail Penyewaan</p>
                    <h2 class="ta-card__title">Jadwal <span class="ta-italic-amp">&amp;</span> Rincian Item</h2>
                </div>
            </header>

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
                            @if (! empty($item['catatan_dekorasi']))
                                &bull; Catatan: {{ $item['catatan_dekorasi'] }}
                            @endif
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

            @if (! empty($data['bisa_unggah_bukti_dp']))
                <section class="ta-info-box ta-info-box--flush">
                    <h3 class="ta-info-box__title">Batas Waktu &amp; Rekening DP</h3>
                    <ul class="ta-info-box__list">
                        <li><strong>Batas Pembayaran DP:</strong> {{ $data['batas_pembayaran_format'] }}</li>
                        <li><strong>Rekening Tujuan:</strong> {{ $data['info_rekening'] ?? 'Hubungi Admin TwinsArt' }}</li>
                    </ul>
                </section>
            @endif
        </section>
    </div>
</div>
@endsection
