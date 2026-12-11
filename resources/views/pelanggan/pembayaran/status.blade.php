@extends('layouts.pelanggan')

@section('title', 'Status Pembayaran DP ' . $booking['kode_booking'] . ' - TwinsArt')

@section('content')
<link rel="stylesheet" href="{{ asset('css/booking.css') }}">

@php
    $persenDp = (int) ($booking['persen_dp'] ?? 20);
    $sisaPersen = max(0, 100 - $persenDp);
    $statusPembayaran = $booking['status_pembayaran'];
    $statusPesanan = $booking['status_pesanan'];

    $badgeClass = match ($statusPembayaran) {
        'DP Terverifikasi', 'Lunas' => 'is-success',
        'Ditolak' => 'is-danger',
        default => 'is-warning',
    };

    $iconClass = match ($statusPembayaran) {
        'DP Terverifikasi', 'Lunas' => 'bi-check-lg',
        'Ditolak' => 'bi-x-lg',
        'Menunggu Verifikasi' => 'bi-hourglass-split',
        default => 'bi-credit-card',
    };

    $judulStatus = match ($statusPembayaran) {
        'Menunggu Verifikasi' => 'Bukti Pembayaran DP Sedang Diverifikasi',
        'DP Terverifikasi' => 'Pembayaran DP Anda Telah Terverifikasi',
        'Lunas' => 'Pembayaran Pesanan Anda Sudah Lunas',
        'Ditolak' => 'Bukti Pembayaran DP Perlu Diperbaiki',
        default => 'Menunggu Pembayaran DP ' . $persenDp . '%',
    };
@endphp

<section class="booking-page">
    <div class="container">
        <div class="status-wrapper">

            <a href="{{ route('cek-pesanan.detail') }}" class="btn-back-link mb-3 text-decoration-none">
                <i class="bi bi-arrow-left"></i>
                <span>Lihat Status Pesanan Lengkap</span>
            </a>

            @if (session('success'))
                <div class="alert alert-success booking-alert" role="alert">
                    <i class="bi bi-check-circle me-1"></i>
                    {{ session('success') }}
                </div>
            @endif

            @if (session('info'))
                <div class="alert alert-info booking-alert" role="alert">
                    <i class="bi bi-info-circle me-1"></i>
                    {{ session('info') }}
                </div>
            @endif

            {{-- KARTU HERO STATUS PEMBAYARAN --}}
            <div class="success-hero-card mb-4">
                <div class="success-icon-circle payment-status-icon {{ $badgeClass }}" aria-hidden="true">
                    <i class="bi {{ $iconClass }}"></i>
                </div>

                <div class="status-pills-row justify-content-center mb-2">
                    <span class="status-code-pill">{{ $booking['kode_booking'] }}</span>
                    <span class="status-meta-pill {{ $badgeClass }}">
                        <span class="status-dot"></span>
                        Pembayaran: {{ $statusPembayaran }}
                    </span>
                </div>

                <h1 class="success-heading">{{ $judulStatus }}</h1>
                <p class="success-desc mb-3">
                    {{ $booking['penjelasan_status'] }} {{ $booking['langkah_selanjutnya'] }}
                </p>

                <div class="success-actions">
                    @if ($booking['bisa_unggah_bukti'])
                        <a href="{{ route('pembayaran.create') }}" class="btn-success-primary">
                            <i class="bi bi-cloud-arrow-up"></i>
                            {{ $dpTerbaru ? 'Unggah Ulang Bukti DP' : 'Unggah Bukti Pembayaran DP' }}
                        </a>
                    @endif

                    <a href="{{ route('cek-pesanan.detail') }}" class="btn-success-outline">
                        <i class="bi bi-clipboard-check"></i> Detail Pesanan
                    </a>

                    <a href="{{ $booking['link_wa_admin'] }}" target="_blank" rel="noopener" class="btn-success-outline">
                        <i class="bi bi-whatsapp"></i> Hubungi Admin
                    </a>
                </div>
            </div>

            {{-- 2 KOLOM RINCIAN --}}
            <div class="row g-4">
                <div class="col-lg-7">
                    <div class="booking-card mb-0">
                        <div class="booking-card-header">
                            <div>
                                <span class="booking-step-label">Riwayat Pembayaran DP</span>
                                <h2 class="booking-card-title">Detail Unggahan Terakhir</h2>
                            </div>
                            <span class="booking-card-icon" aria-hidden="true">
                                <i class="bi bi-receipt"></i>
                            </span>
                        </div>

                        @if ($dpTerbaru)
                            <div class="payment-summary-list mt-0 pt-0 border-top-0">
                                <div class="payment-summary-row">
                                    <span>Status Pembayaran</span>
                                    <span class="status-meta-pill {{ $badgeClass }}">{{ $dpTerbaru['status_pembayaran'] }}</span>
                                </div>
                                <div class="payment-summary-row">
                                    <span>Nominal DP ({{ $persenDp }}%)</span>
                                    <strong>{{ $dpTerbaru['jumlah_pembayaran_format'] }}</strong>
                                </div>
                                <div class="payment-summary-row">
                                    <span>Tanggal Transfer</span>
                                    <strong>{{ $dpTerbaru['tanggal_pembayaran_format'] }}</strong>
                                </div>
                                <div class="payment-summary-row">
                                    <span>Nama Pengirim</span>
                                    <strong>{{ $dpTerbaru['nama_pengirim'] ?: '-' }}</strong>
                                </div>
                            </div>

                            @if (! empty($dpTerbaru['catatan_verifikasi']))
                                <div class="alert alert-warning booking-alert mt-3 mb-0" role="alert">
                                    <div class="fw-semibold mb-1">
                                        <i class="bi bi-chat-left-text me-1"></i>
                                        Catatan Verifikasi Admin:
                                    </div>
                                    <div>{{ $dpTerbaru['catatan_verifikasi'] }}</div>
                                </div>
                            @endif
                        @else
                            <p class="payment-card-sub mb-0">
                                Belum ada bukti pembayaran DP yang diunggah untuk pesanan ini.
                            </p>
                        @endif
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="booking-card mb-0">
                        <div class="booking-card-header">
                            <div>
                                <span class="booking-step-label">Ringkasan Biaya</span>
                                <h2 class="booking-card-title">Informasi Tagihan</h2>
                            </div>
                            <span class="booking-card-icon" aria-hidden="true">
                                <i class="bi bi-wallet2"></i>
                            </span>
                        </div>

                        <div class="payment-summary-list mt-0 pt-0 border-top-0">
                            <div class="payment-summary-row">
                                <span>Status Pesanan</span>
                                <strong>{{ $statusPesanan }}</strong>
                            </div>
                            <div class="payment-summary-row">
                                <span>Total Biaya Sewa</span>
                                <strong>{{ $booking['total_biaya_format'] }}</strong>
                            </div>
                            <div class="payment-summary-row">
                                <span>DP Wajib ({{ $persenDp }}%)</span>
                                <strong style="color: var(--pink-dark);">{{ $booking['nominal_dp_format'] }}</strong>
                            </div>
                            <div class="payment-summary-row">
                                <span>Sisa Pelunasan ({{ $sisaPersen }}% H-1)</span>
                                <strong>{{ $booking['sisa_pembayaran_format'] }}</strong>
                            </div>
                            <div class="payment-summary-row">
                                <span>Tanggal Acara</span>
                                <strong>{{ $booking['tanggal_acara_format'] }}</strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
@endsection
