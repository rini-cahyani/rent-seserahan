@extends('layouts.pelanggan')

@section('title', 'Unggah Bukti Pembayaran DP - TwinsArt')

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
@endphp

<section class="booking-page">
    <div class="container">
        <div class="status-wrapper">

            {{-- TOMBOL KEMBALI --}}
            <a href="{{ route('cek-pesanan.detail') }}" class="btn-back-link mb-3 text-decoration-none">
                <i class="bi bi-arrow-left"></i>
                <span>Kembali ke Status Pesanan</span>
            </a>

            {{-- HEADER HALAMAN --}}
            <header class="status-header">
                <div class="status-pills-row">
                    <span class="status-code-pill">{{ $booking['kode_booking'] }}</span>
                    <span class="status-meta-pill is-warning">
                        <span class="status-dot"></span>
                        {{ $booking['status_pesanan'] }}
                    </span>
                    <span class="status-meta-pill">
                        Pembayaran: {{ $booking['status_pembayaran'] }}
                    </span>
                </div>

                <h1 class="booking-title mb-2">Unggah Bukti Pembayaran</h1>
                <p class="booking-subtitle">
                    Kirimkan bukti transfer DP {{ $persenDp }}% Anda sebelum batas waktu berakhir agar admin TwinsArt dapat segera memverifikasi pesanan.
                </p>
            </header>

            {{-- ALERT VALIDASI / FLASH --}}
            @if ($errors->any())
                <div class="alert alert-danger booking-alert" role="alert">
                    <div class="fw-semibold mb-1">
                        <i class="bi bi-exclamation-circle me-1"></i>
                        Mohon periksa kembali data unggahan Anda:
                    </div>
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (! empty($booking['alasan_penolakan_atau_pembatalan']))
                <div class="alert alert-warning booking-alert" role="alert">
                    <div class="fw-semibold mb-1">
                        <i class="bi bi-exclamation-triangle me-1"></i>
                        Catatan Verifikasi Sebelumnya:
                    </div>
                    <div>{{ $booking['alasan_penolakan_atau_pembatalan'] }}</div>
                </div>
            @endif

            <div class="row g-4">
                {{-- KOLOM KIRI: FORMULIR BUKTI TRANSFER DP --}}
                <div class="col-lg-7">
                    <div class="booking-card mb-0">
                        <div class="booking-card-header">
                            <div>
                                <h2 class="booking-card-title mb-1">Formulir Bukti Transfer DP</h2>
                                <p class="payment-card-sub mb-0">
                                    Format berkas yang diterima: JPG, PNG, atau PDF dengan ukuran maksimal 2 MB.
                                </p>
                            </div>
                            <span class="booking-card-icon" aria-hidden="true">
                                <i class="bi bi-cloud-arrow-up"></i>
                            </span>
                        </div>

                        <form
                            id="paymentUploadForm"
                            action="{{ route('pembayaran.store') }}"
                            method="POST"
                            enctype="multipart/form-data"
                        >
                            @csrf

                            {{-- DROPZONE BERKAS BUKTI TRANSFER --}}
                            <div class="mb-3">
                                <label for="bukti_pembayaran" class="form-label">
                                    Berkas Bukti Transfer <span class="text-danger">*</span>
                                </label>

                                <div
                                    class="upload-dropzone @error('bukti_pembayaran') is-invalid @enderror"
                                    id="uploadDropzone"
                                    tabindex="0"
                                    role="button"
                                    aria-label="Pilih atau letakkan berkas bukti transfer"
                                >
                                    <input
                                        type="file"
                                        id="bukti_pembayaran"
                                        name="bukti_pembayaran"
                                        class="upload-file-input"
                                        accept=".jpg,.jpeg,.png,.pdf,image/jpeg,image/png,application/pdf"
                                        required
                                    >
                                    <div class="upload-dropzone-icon" aria-hidden="true">
                                        <i class="bi bi-cloud-arrow-up"></i>
                                    </div>
                                    <div class="upload-dropzone-title">
                                        Pilih atau letakkan file bukti transfer di sini
                                    </div>
                                    <div class="upload-dropzone-hint">
                                        JPG, PNG, atau PDF &middot; Maksimal 2 MB
                                    </div>
                                    <span class="btn-choose-file">Pilih Berkas</span>
                                </div>

                                <div class="upload-file-preview d-none" id="uploadFilePreview">
                                    <div class="upload-file-info">
                                        <span class="upload-file-badge" aria-hidden="true">
                                            <i class="bi bi-file-earmark-check"></i>
                                        </span>
                                        <div class="upload-file-meta">
                                            <div class="upload-file-name" id="uploadFileName">-</div>
                                            <div class="upload-file-size" id="uploadFileSize">Siap diunggah</div>
                                        </div>
                                    </div>
                                    <button
                                        type="button"
                                        class="btn-remove-file"
                                        id="btnRemoveFile"
                                        aria-label="Hapus file terpilih"
                                    >
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </div>

                                <div class="upload-client-error d-none" id="uploadClientError" role="alert"></div>

                                @error('bukti_pembayaran')
                                    <div class="invalid-feedback d-block mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- NAMA PENGIRIM & TANGGAL TRANSFER --}}
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label for="nama_pengirim" class="form-label">
                                        Nama Pengirim (Opsional)
                                    </label>
                                    <input
                                        type="text"
                                        id="nama_pengirim"
                                        name="nama_pengirim"
                                        class="form-control @error('nama_pengirim') is-invalid @enderror"
                                        value="{{ old('nama_pengirim', $booking['nama_pelanggan']) }}"
                                        maxlength="100"
                                        placeholder="Sesuai nama rekening pengirim"
                                    >
                                    @error('nama_pengirim')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="tanggal_pembayaran" class="form-label">
                                        Tanggal Transfer <span class="text-danger">*</span>
                                    </label>
                                    <input
                                        type="date"
                                        id="tanggal_pembayaran"
                                        name="tanggal_pembayaran"
                                        class="form-control @error('tanggal_pembayaran') is-invalid @enderror"
                                        value="{{ old('tanggal_pembayaran', $tanggalHariIni) }}"
                                        max="{{ $tanggalHariIni }}"
                                        required
                                    >
                                    @error('tanggal_pembayaran')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- INFO BANNER --}}
                            <div class="payment-info-banner">
                                <i class="bi bi-info-circle" aria-hidden="true"></i>
                                <span>
                                    Setelah bukti diunggah, status pesanan otomatis berubah menjadi
                                    <strong>Menunggu Verifikasi</strong> dan stok tetap ditahan hingga admin selesai memeriksa.
                                </span>
                            </div>

                            <button type="submit" id="btnSubmitPayment" class="btn-submit-booking">
                                <i class="bi bi-send me-2"></i>Kirim Bukti Pembayaran
                            </button>
                        </form>
                    </div>
                </div>

                {{-- KOLOM KANAN: TAGIHAN DP, REKENING & BANTUAN --}}
                <div class="col-lg-5">
                    <aside class="summary-sticky">
                        <div class="booking-card mb-4">
                            <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                                <span class="summary-eyebrow mb-0">Tagihan DP {{ $persenDp }}%</span>
                                <button
                                    type="button"
                                    class="btn-copy-mini"
                                    data-copy-text="{{ $booking['nominal_dp'] }}"
                                >
                                    <i class="bi bi-copy"></i> Salin Nominal
                                </button>
                            </div>
                            <div class="payment-dp-amount">{{ $booking['nominal_dp_format'] }}</div>

                            <div class="payment-summary-list">
                                <div class="payment-summary-row">
                                    <span>Total Biaya Sewa</span>
                                    <strong>{{ $booking['total_biaya_format'] }}</strong>
                                </div>
                                <div class="payment-summary-row">
                                    <span>Sisa Pelunasan ({{ $sisaPersen }}% H-1)</span>
                                    <strong>{{ $booking['sisa_pembayaran_format'] }}</strong>
                                </div>
                                <div class="payment-summary-row">
                                    <span>Batas Pembayaran</span>
                                    <strong>{{ $booking['batas_pembayaran_format'] }}</strong>
                                </div>
                            </div>

                            <div class="payment-bank-box">
                                <div class="d-flex justify-content-between align-items-center gap-2 mb-1">
                                    <span class="payment-bank-label">Rekening Tujuan</span>
                                    @if ($bankNomor !== '')
                                        <button
                                            type="button"
                                            class="btn-copy-mini"
                                            data-copy-text="{{ $bankNomor }}"
                                        >
                                            <i class="bi bi-copy"></i> Salin No. Rekening
                                        </button>
                                    @endif
                                </div>
                                <div class="payment-bank-number">
                                    {{ $bankNama }} &middot; {{ $bankNomor }}
                                </div>
                                @if ($bankPemilik !== '')
                                    <div class="payment-bank-owner">{{ $bankPemilik }}</div>
                                @endif
                            </div>
                        </div>

                        <div class="booking-card mb-0">
                            <h2 class="booking-card-title mb-2">Butuh Bantuan Admin?</h2>
                            <p class="payment-card-sub mb-3">
                                Jika mengalami kendala saat mengunggah bukti transfer, silakan hubungi admin TwinsArt via WhatsApp.
                            </p>
                            <a
                                href="{{ $booking['link_wa_admin'] }}"
                                target="_blank"
                                rel="noopener"
                                class="btn-success-outline w-100 justify-content-center"
                            >
                                <i class="bi bi-whatsapp"></i> Hubungi Admin via WhatsApp
                            </a>
                        </div>
                    </aside>
                </div>
            </div>
        </div>
    </div>
</section>

<script src="{{ asset('js/booking.js') }}" defer></script>
@endsection
