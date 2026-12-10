@extends('layouts.pelanggan')

@section('title', 'Cek Status Booking - TwinsArt')

@section('content')
<link rel="stylesheet" href="{{ asset('css/booking.css') }}">

<section class="booking-page">
    <div class="container">
        <div class="cek-wrapper">
            <div class="cek-card">
                <div class="cek-icon-circle" aria-hidden="true">
                    <i class="bi bi-card-checklist"></i>
                </div>

                <span class="booking-eyebrow mb-2">Pelacakan Tanpa Akun</span>
                <h1 class="cek-title">Cek Status Booking</h1>
                <p class="cek-subtitle">
                    Masukkan Kode Booking dan nomor WhatsApp yang Anda gunakan saat pemesanan
                    untuk melihat rincian sewa, status pembayaran DP, dan jadwal pengambilan.
                </p>

                <hr class="cek-divider">

                @if ($errors->any())
                    <div class="alert alert-danger booking-alert text-start mb-4" role="alert">
                        <div class="fw-semibold mb-1">
                            <i class="bi bi-exclamation-circle me-1"></i>
                            Verifikasi gagal:
                        </div>
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('cek-pesanan.verify') }}" class="text-start" novalidate>
                    @csrf

                    <div class="mb-3">
                        <label for="kode_booking" class="form-label">
                            Kode Booking <span class="text-danger">*</span>
                        </label>
                        <input
                            type="text"
                            id="kode_booking"
                            name="kode_booking"
                            class="form-control text-uppercase"
                            value="{{ old('kode_booking') }}"
                            maxlength="12"
                            placeholder="TWA-7K3M9QXP"
                            required
                        >
                    </div>

                    <div class="mb-4">
                        <label for="nomor_whatsapp" class="form-label">
                            Nomor WhatsApp <span class="text-danger">*</span>
                        </label>
                        <input
                            type="tel"
                            id="nomor_whatsapp"
                            name="nomor_whatsapp"
                            class="form-control"
                            value="{{ old('nomor_whatsapp') }}"
                            placeholder="081298765432"
                            required
                        >
                    </div>

                    <button type="submit" class="btn-cek-submit">
                        <i class="bi bi-search"></i>
                        <span>Lihat Status Booking</span>
                    </button>
                </form>

                <div class="cek-info-box text-start">
                    <div class="cek-info-title">Informasi Verifikasi</div>
                    <p class="cek-info-desc mb-0">
                        Demi keamanan data pesanan, pastikan Kode Booking dan nomor WhatsApp sesuai dengan data saat pemesanan.
                        Jika lupa Kode Booking, silakan hubungi
                        <a href="{{ $linkWaAdmin }}" target="_blank" rel="noopener" class="cek-wa-link">
                            admin TwinsArt via WhatsApp
                        </a>.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
