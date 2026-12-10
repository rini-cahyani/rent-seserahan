@extends('layouts.pelanggan')

@section('title', 'Booking Berhasil - TwinsArt')

@section('content')
<link rel="stylesheet" href="{{ asset('css/booking.css') }}">

@php
    $persenDp = (int) ($booking['persen_dp'] ?? 20);
    $sisaPersen = max(0, 100 - $persenDp);

    // Parsing info rekening (format umum: "BCA 1234567890 a.n. TwinsArt Florist")
    $infoRekening = trim((string) ($booking['info_rekening'] ?? ''));
    $bankNama = 'Transfer Bank';
    $bankNomor = $infoRekening;
    $bankPemilik = '';

    if (preg_match('/^([A-Za-z\s]+?)\s+([0-9\-]+)\s*(.*)$/', $infoRekening, $m)) {
        $bankNama = str_starts_with(strtoupper(trim($m[1])), 'BANK') ? trim($m[1]) : 'Bank '.trim($m[1]);
        $bankNomor = trim($m[2]);
        $bankPemilik = trim($m[3]);
    }

    $urlPembayaran = $booking['url_unggah_bukti'] ?? null;
@endphp

<section class="booking-page">
    <div class="container">
        <div class="success-wrapper">

            {{-- KARTU UTAMA: BOOKING BERHASIL --}}
            <div class="success-hero-card">
                <div class="success-icon-circle" aria-hidden="true">
                    <i class="bi bi-check-lg"></i>
                </div>

                <div>
                    <span class="success-status-pill">
                        <span class="success-status-dot"></span>
                        Status: {{ $booking['status_pesanan'] }}
                    </span>
                </div>

                <h1 class="success-heading">Booking Berhasil Dibuat</h1>
                <p class="success-desc">
                    Stok seserahan Anda telah ditahan sementara. Simpan Kode Booking di bawah ini untuk
                    melakukan pembayaran DP {{ $persenDp }}% dan memantau status pesanan.
                </p>

                <div class="booking-code-box">
                    <div class="booking-code-label">Kode Booking Anda</div>
                    <div class="booking-code-value-row">
                        <span class="booking-code-value">{{ $booking['kode_booking'] }}</span>
                        <button
                            type="button"
                            class="btn-copy-code"
                            data-copy-text="{{ $booking['kode_booking'] }}"
                        >
                            <i class="bi bi-copy"></i> Salin
                        </button>
                    </div>
                    <p class="booking-deadline">
                        Batas pembayaran DP (48 jam):
                        <strong>{{ $booking['batas_pembayaran_format'] }}</strong>
                    </p>
                </div>

                <div class="success-actions">
                    @if ($urlPembayaran)
                        <a href="{{ $urlPembayaran }}" class="btn-success-primary">
                            Lanjut ke Pembayaran DP <i class="bi bi-arrow-right"></i>
                        </a>
                    @else
                        <a href="{{ $booking['link_wa_admin'] }}" target="_blank" rel="noopener" class="btn-success-primary">
                            Lanjut ke Pembayaran DP <i class="bi bi-arrow-right"></i>
                        </a>
                    @endif

                    <a href="{{ $booking['link_simpan_wa'] }}" target="_blank" rel="noopener" class="btn-success-outline">
                        <i class="bi bi-whatsapp"></i> Simpan lewat WhatsApp
                    </a>
                </div>
            </div>

            {{-- DETAIL BAWAH: 2 KOLOM --}}
            <div class="row g-4">
                {{-- KIRI: RINGKASAN ITEM & BIAYA --}}
                <div class="col-md-7">
                    <div class="success-detail-card">
                        <div class="d-flex justify-content-between align-items-baseline gap-2 flex-wrap mb-3">
                            <h2 class="booking-card-title">Ringkasan Item &amp; Biaya</h2>
                            <span class="small text-muted">Acara: {{ $booking['tanggal_acara_format'] }}</span>
                        </div>

                        <div class="summary-items">
                            @foreach ($booking['items'] as $item)
                                <div class="summary-item-row">
                                    <div>
                                        <div class="summary-item-name">
                                            {{ $item['jumlah'] }} × {{ $item['nama_produk'] }}
                                        </div>
                                        <div class="summary-item-meta">
                                            Bunga: {{ $item['warna_bunga'] ?? '-' }}
                                            ·
                                            {{ !empty($item['warna_kain']) ? 'Kain: '.$item['warna_kain'] : 'Tanpa Kain' }}
                                        </div>
                                        @if (!empty($item['catatan_dekorasi']))
                                            <div class="summary-item-meta fst-italic">
                                                Catatan: {{ $item['catatan_dekorasi'] }}
                                            </div>
                                        @endif
                                    </div>
                                    <div class="summary-item-subtotal">{{ $item['subtotal_format'] }}</div>
                                </div>
                            @endforeach
                        </div>

                        <div class="summary-totals mb-0">
                            <div class="summary-total-row is-main">
                                <span>Total Biaya Sewa ({{ $booking['total_unit'] }} unit)</span>
                                <span>{{ $booking['total_biaya_format'] }}</span>
                            </div>
                            <div class="summary-total-row is-dp">
                                <span>Nominal DP ({{ $persenDp }}%)</span>
                                <span>{{ $booking['nominal_dp_format'] }}</span>
                            </div>
                            <div class="summary-total-row">
                                <span>Sisa Pelunasan ({{ $sisaPersen }}% saat H-1)</span>
                                <span>{{ $booking['sisa_pembayaran_format'] }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- KANAN: REKENING TUJUAN & JADWAL --}}
                <div class="col-md-5">
                    <div class="success-detail-card is-tinted">
                        <div class="bank-eyebrow">Rekening Tujuan Transfer</div>
                        <div class="bank-name">{{ $bankNama }}</div>
                        <div class="bank-number-row">
                            <span class="bank-number">{{ $bankNomor }}</span>
                            @if ($bankNomor !== '')
                                <button
                                    type="button"
                                    class="btn-copy-code"
                                    data-copy-text="{{ $bankNomor }}"
                                >
                                    <i class="bi bi-copy"></i> Salin
                                </button>
                            @endif
                        </div>
                        @if ($bankPemilik !== '')
                            <p class="bank-holder">{{ $bankPemilik }}</p>
                        @endif

                        <div class="success-divider"></div>

                        <div class="schedule-title">Jadwal Pengambilan &amp; Kembali</div>
                        <ul class="schedule-list">
                            <li>Metode: <strong>{{ $booking['metode_pengambilan'] }}</strong></li>
                            <li>Pengambilan H-1: {{ $booking['tanggal_pengambilan_format'] }}</li>
                            <li>Pengembalian maks. H+2: {{ $booking['tanggal_pengembalian_format'] }}</li>
                            @if ($booking['metode_pengambilan'] === 'Jasa Kirim' && !empty($booking['alamat']))
                                <li>Alamat Kirim: {{ $booking['alamat'] }}</li>
                            @else
                                <li>Lokasi: {{ $booking['alamat_pengambilan'] }}</li>
                            @endif
                        </ul>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<script src="{{ asset('js/booking.js') }}" defer></script>
@endsection
