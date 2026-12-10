@extends('layouts.pelanggan')

@section('title', 'Status Pesanan ' . $booking['kode_booking'] . ' - TwinsArt')

@section('content')
<link rel="stylesheet" href="{{ asset('css/booking.css') }}">

@php
    $status = $booking['status_pesanan'];
    $statusBadgeClass = match ($status) {
        'Disetujui', 'Menunggu Pengambilan', 'Sedang Disewa', 'Selesai' => 'is-success',
        'Ditolak', 'Kedaluwarsa', 'Dibatalkan' => 'is-danger',
        default => 'is-warning',
    };

    $pembayaran = $booking['status_pembayaran'];
    $pembayaranBadgeClass = match ($pembayaran) {
        'DP Terverifikasi', 'Lunas' => 'is-success',
        'Ditolak' => 'is-danger',
        default => 'is-warning',
    };

    $persenDp = (int) ($booking['persen_dp'] ?? 20);
    $dpSudahBayar = in_array($pembayaran, ['DP Terverifikasi', 'Lunas'], true);
@endphp

<section class="booking-page">
    <div class="container">
        <div class="status-wrapper">

            {{-- TOMBOL KEMBALI CEK KODE LAIN --}}
            <form method="POST" action="{{ route('cek-pesanan.keluar') }}" class="mb-3">
                @csrf
                <button type="submit" class="btn-back-link">
                    <i class="bi bi-arrow-left"></i>
                    <span>Cek Kode Booking Lain</span>
                </button>
            </form>

            {{-- HEADER STATUS & BADGE --}}
            <header class="status-header">
                <div class="status-pills-row">
                    <span class="status-code-pill">{{ $booking['kode_booking'] }}</span>
                    <span class="status-meta-pill {{ $statusBadgeClass }}">
                        <span class="status-dot"></span>
                        Status Pesanan: {{ $booking['status_pesanan'] }}
                    </span>
                    <span class="status-meta-pill {{ $pembayaranBadgeClass }}">
                        Pembayaran: {{ $booking['status_pembayaran'] }}
                    </span>
                </div>

                <h1 class="booking-title mb-2">Status Pesanan Anda</h1>
                <p class="booking-subtitle">
                    {{ $booking['penjelasan_status'] }} {{ $booking['langkah_selanjutnya'] }}
                </p>
            </header>

            @if (! empty($booking['alasan_penolakan_atau_pembatalan']))
                <div class="alert alert-warning booking-alert mb-4" role="alert">
                    <div class="fw-semibold mb-1">
                        <i class="bi bi-exclamation-triangle me-1"></i>
                        Catatan / Alasan dari Admin:
                    </div>
                    <div>{{ $booking['alasan_penolakan_atau_pembatalan'] }}</div>
                </div>
            @endif

            {{-- LINIMASA STATUS PENYEWAAN --}}
            <div class="booking-card mb-4">
                <div class="timeline-eyebrow">Linimasa Status Penyewaan</div>

                <div class="timeline-grid">
                    @foreach ($booking['linimasa'] as $step)
                        <div class="timeline-step is-{{ $step['state'] }}">
                            <div class="timeline-step-top">
                                <span class="timeline-step-icon" aria-hidden="true">
                                    <i class="bi {{ $step['icon'] }}"></i>
                                </span>
                                <span class="timeline-step-badge">{{ $step['badge'] }}</span>
                            </div>
                            <div class="timeline-step-title">{{ $step['judul'] }}</div>
                            <div class="timeline-step-desc">{{ $step['keterangan'] }}</div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- 2 KOLOM BAWAH --}}
            <div class="row g-4 align-items-start">
                {{-- KOLOM KIRI: RINCIAN ITEM & JADWAL --}}
                <div class="col-lg-7">
                    <div class="booking-card mb-4">
                        <div class="d-flex justify-content-between align-items-baseline gap-2 flex-wrap pb-3 mb-3 border-bottom">
                            <h2 class="booking-card-title">Rincian Item &amp; Dekorasi</h2>
                            <span class="small text-muted">Pemesan: {{ $booking['nama_pelanggan'] }}</span>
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
                                            &middot;
                                            {{ ! empty($item['warna_kain']) ? 'Kain: '.$item['warna_kain'] : 'Tanpa Warna Kain' }}
                                        </div>
                                        @if (! empty($item['catatan_dekorasi']))
                                            <div class="summary-item-meta fst-italic">
                                                Catatan: {{ $item['catatan_dekorasi'] }}
                                            </div>
                                        @endif
                                    </div>
                                    <div class="summary-item-subtotal">{{ $item['subtotal_format'] }}</div>
                                </div>
                            @endforeach
                        </div>

                        @if (! empty($booking['catatan_pelanggan']))
                            <div class="pt-3 mt-3 border-top small text-muted">
                                <strong class="text-dark">Catatan Pesanan:</strong> {{ $booking['catatan_pelanggan'] }}
                            </div>
                        @endif
                    </div>

                    <div class="booking-card mb-0">
                        <div class="schedule-grid">
                            <div class="schedule-col">
                                <div class="schedule-label">Tanggal Acara</div>
                                <div class="schedule-date">{{ $booking['tanggal_acara_format'] }}</div>
                                <div class="schedule-sub">Metode: {{ $booking['metode_pengambilan'] }}</div>
                            </div>
                            <div class="schedule-col">
                                <div class="schedule-label">Pengambilan H-1</div>
                                <div class="schedule-date">{{ $booking['tanggal_pengambilan_format'] }}</div>
                                <div class="schedule-sub">{{ $booking['jam_operasional'] }}</div>
                            </div>
                            <div class="schedule-col">
                                <div class="schedule-label">Kembali Maks. H+2</div>
                                <div class="schedule-date">{{ $booking['tanggal_pengembalian_format'] }}</div>
                                <div class="schedule-sub">
                                    {{ $booking['metode_pengambilan'] === 'Jasa Kirim' && ! empty($booking['alamat']) ? $booking['alamat'] : 'Di Studio TwinsArt' }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- KOLOM KANAN: RINGKASAN PEMBAYARAN & BANTUAN --}}
                <div class="col-lg-5">
                    <div class="booking-card mb-4">
                        <div class="d-flex justify-content-between align-items-center gap-2 pb-3 mb-3 border-bottom">
                            <h2 class="booking-card-title">Ringkasan Pembayaran</h2>
                            <span class="status-meta-pill {{ $pembayaranBadgeClass }}">
                                {{ $booking['status_pembayaran'] }}
                            </span>
                        </div>

                        <div class="summary-totals mb-0">
                            <div class="summary-total-row is-main">
                                <span>Total Biaya Sewa</span>
                                <strong>{{ $booking['total_biaya_format'] }}</strong>
                            </div>
                            <div class="summary-total-row {{ $dpSudahBayar ? 'text-success' : 'is-dp' }}">
                                <span>DP {{ $persenDp }}% {{ $dpSudahBayar ? '(Sudah Dibayar)' : '' }}</span>
                                <strong>{{ $booking['nominal_dp_format'] }}</strong>
                            </div>
                            <div class="summary-total-row is-remaining">
                                <span>Sisa Pelunasan (H-1)</span>
                                <strong>{{ $booking['sisa_pembayaran_format'] }}</strong>
                            </div>
                        </div>

                        @if ($booking['bisa_unggah_bukti'])
                            <div class="cek-info-box mt-3">
                                <div class="cek-info-title">Informasi Transfer DP</div>
                                <p class="cek-info-desc mb-1">
                                    Rekening: <strong>{{ $booking['info_rekening'] }}</strong>
                                </p>
                                <p class="cek-info-desc mb-0">
                                    Batas waktu: <strong>{{ $booking['batas_pembayaran_format'] }}</strong>
                                </p>
                            </div>

                            @if (! empty($booking['url_unggah_bukti']))
                                <a href="{{ $booking['url_unggah_bukti'] }}" class="btn-cek-submit mt-3 text-decoration-none">
                                    <i class="bi bi-upload"></i>
                                    <span>Unggah Bukti Pembayaran DP</span>
                                </a>
                            @endif
                        @endif
                    </div>

                    <div class="booking-card mb-0">
                        <h2 class="booking-card-title mb-2">Perlu Perubahan atau Bantuan?</h2>
                        <p class="small text-muted mb-3">
                            Perubahan dekorasi, jadwal pengambilan, atau pembatalan pesanan hanya dapat diproses melalui admin TwinsArt.
                        </p>
                        <a
                            href="{{ $booking['link_wa_admin'] }}"
                            target="_blank"
                            rel="noopener"
                            class="btn-cek-submit text-decoration-none"
                        >
                            <i class="bi bi-whatsapp"></i>
                            <span>Hubungi Admin via WhatsApp</span>
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
@endsection
