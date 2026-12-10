@extends('layouts.admin')

@section('title', 'Detail Pesanan ' . $pesanan->kode_booking)

@section('content')
@php
    use Carbon\Carbon;
    $tglAcara = Carbon::parse($pesanan->tanggal_acara);
    $tglAmbil = $tglAcara->copy()->subDay();
    $tglKembali = $tglAcara->copy()->addDays(2);
    $waNumber = preg_replace('/[^0-9]/', '', $pesanan->nomor_whatsapp);
    if (str_starts_with($waNumber, '0')) {
        $waNumber = '62' . substr($waNumber, 1);
    }
    $totalUnit = $items->sum('jumlah');
@endphp

{{-- HEADER HALAMAN --}}
<div class="page-header align-items-center flex-wrap gap-3">
    <div class="d-flex align-items-center gap-3">
        <a href="{{ url('/admin/pesanan') }}" class="btn-back-circle" title="Kembali ke Daftar Pesanan">
            &larr;
        </a>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <h1 class="page-title" style="font-size: 24px;">Detail Pesanan</h1>
            <span class="kode-pill">{{ $pesanan->kode_booking }}</span>
        </div>
    </div>

    <div class="d-flex align-items-center gap-2 flex-wrap">
        <span class="status-pill" style="background-color: var(--success-bg); color: var(--success-text); border: 1px solid #C6E2CE;">
            Status: {{ $pesanan->status_pesanan }}
        </span>
        <span class="status-pill" style="background-color: var(--bg-card); color: var(--text-dark); border: 1px solid var(--border-color);">
            {{ $statusPembayaranLabel }}
        </span>
        <a href="https://wa.me/{{ $waNumber }}" target="_blank" class="btn-primary-custom">
            Hubungi via WhatsApp
        </a>
    </div>
</div>

{{-- NOTIFIKASI SUKSES / ERROR --}}
@if(session('success'))
    <div class="alert mb-4" style="background-color: var(--success-bg); color: var(--success-text); border-radius: 14px; border: 1px solid #C6E2CE;">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert mb-4" style="background-color: var(--danger-bg); color: var(--danger-text); border-radius: 14px; border: 1px solid #F5C2C2;">
        {{ session('error') }}
    </div>
@endif

<div class="row g-4">
    {{-- KOLOM KIRI (8 Kolom) --}}
    <div class="col-lg-8">
        {{-- 1. Informasi Pelanggan & Jadwal --}}
        <div class="card">
            <h5 class="detail-section-title">Informasi Pelanggan &amp; Jadwal</h5>

            <div class="detail-info-grid">
                <div>
                    <div class="detail-label">NAMA PELANGGAN</div>
                    <div class="detail-value">{{ $pesanan->nama_pelanggan }}</div>
                </div>
                <div>
                    <div class="detail-label">NOMOR WHATSAPP</div>
                    <div class="detail-value">{{ $pesanan->nomor_whatsapp }}</div>
                </div>
                <div>
                    <div class="detail-label">TANGGAL ACARA</div>
                    <div class="detail-value">
                        {{ $tglAcara->locale('id')->translatedFormat('l, d F Y') }}
                        <span class="text-muted fw-normal" style="font-size: 12.5px;">
                            (Periode {{ $tglAmbil->format('d') }}&ndash;{{ $tglAcara->locale('id')->translatedFormat('d M') }})
                        </span>
                    </div>
                </div>
                <div>
                    <div class="detail-label">JADWAL PENGAMBILAN &amp; KEMBALI</div>
                    <div class="detail-value">
                        H-1: {{ $tglAmbil->locale('id')->translatedFormat('d M Y') }} &bull; Maks. H+2: {{ $tglKembali->locale('id')->translatedFormat('d M Y') }}
                    </div>
                </div>
                <div>
                    <div class="detail-label">METODE PENGAMBILAN</div>
                    <div class="detail-value">{{ $pesanan->metode_pengambilan ?? 'Ambil Sendiri' }}</div>
                </div>
                @if(!empty($pesanan->alamat))
                <div>
                    <div class="detail-label">ALAMAT PENGIRIMAN</div>
                    <div class="detail-value">{{ $pesanan->alamat }}</div>
                </div>
                @endif
            </div>

            <div class="detail-note-box mt-3">
                <div style="font-size: 12px; color: var(--text-muted); margin-bottom: 2px;">Catatan Tambahan Pelanggan:</div>
                <div style="font-weight: 600; font-size: 13px; color: var(--text-dark);">
                    {{ $pesanan->catatan_pelanggan ?: 'Tidak ada catatan tambahan dari pelanggan.' }}
                </div>
            </div>
        </div>

        {{-- 2. Rincian Produk & Dekorasi --}}
        <div class="card">
            <div class="d-flex justify-content-between align-items-center mb-3 pb-2" style="border-bottom: 1px solid var(--border-color);">
                <h5 class="mb-0" style="font-size: 17px; font-weight: 700;">
                    Rincian Produk &amp; Dekorasi ({{ $totalUnit }} Unit)
                </h5>
                <span class="status-pill" style="background-color: var(--bg-main); border: 1px solid var(--border-color); color: var(--text-dark); font-size: 11.5px;">
                    Warna Dikonfirmasi
                </span>
            </div>

            <div class="d-flex flex-column gap-3">
                @forelse($items as $item)
                    <div class="detail-item-box">
                        <div class="d-flex justify-content-between align-items-start gap-2">
                            <div style="font-weight: 700; font-size: 14.5px; color: var(--text-dark);">
                                {{ $item->jumlah }} &times; {{ $item->nama_produk }}
                                @if(!empty($item->warna_bunga))
                                    &mdash; Seri {{ $item->warna_bunga }}
                                @endif
                            </div>
                            <div style="font-weight: 700; font-size: 14.5px; color: var(--text-dark); white-space: nowrap;">
                                Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-1" style="font-size: 12.5px; color: var(--text-muted);">
                            <div>
                                Bunga: <strong style="color: var(--text-dark);">{{ $item->warna_bunga ?? '-' }}</strong>
                                &bull;
                                Kain: <strong style="color: var(--text-dark);">{{ $item->warna_kain ?: 'Tidak tersedia' }}</strong>
                            </div>
                            <div>@ Rp {{ number_format($item->harga_sewa, 0, ',', '.') }}</div>
                        </div>

                        @if(!empty($item->catatan_dekorasi))
                            <div class="mt-1" style="font-size: 12.5px; color: var(--text-muted);">
                                Catatan: {{ $item->catatan_dekorasi }}
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="text-muted text-center py-3">Belum ada item produk pada pesanan ini.</div>
                @endforelse
            </div>
        </div>

        {{-- 3. Riwayat Perubahan Status --}}
        <div class="card">
            <h5 class="detail-section-title">Riwayat Perubahan Status</h5>

            @forelse($riwayat as $log)
                <div class="history-row">
                    <div>
                        <span style="font-weight: 600;">{{ $log->status_sebelumnya ?? '(Baru)' }}</span>
                        &rarr;
                        <span style="font-weight: 700; color: var(--success-text);">{{ $log->status_baru }}</span>
                        <span class="text-muted">(oleh {{ $log->nama_pengguna ?? ucfirst($log->pelaku) }})</span>
                        @if(!empty($log->keterangan))
                            <div style="font-size: 12px; color: var(--text-muted); margin-top: 2px;">{{ $log->keterangan }}</div>
                        @endif
                    </div>
                    <div style="font-size: 12px; color: var(--text-muted); white-space: nowrap;">
                        {{ Carbon::parse($log->waktu_perubahan)->locale('id')->translatedFormat('d M Y, H.i') }} WIB
                    </div>
                </div>
            @empty
                <div class="text-muted" style="font-size: 13px;">
                    Pesanan dibuat pada {{ Carbon::parse($pesanan->tanggal_booking)->locale('id')->translatedFormat('d M Y, H.i') }} WIB.
                </div>
            @endforelse
        </div>
    </div>

    {{-- KOLOM KANAN (4 Kolom) --}}
    <div class="col-lg-4">
        {{-- 1. Ringkasan Pembayaran --}}
        <div class="card">
            <h5 class="detail-section-title">Ringkasan Pembayaran</h5>

            <div class="d-flex justify-content-between align-items-center mb-2">
                <span style="color: var(--text-muted); font-size: 13px;">Total Biaya Sewa</span>
                <span style="font-weight: 700; font-size: 16px;">Rp {{ number_format($pesanan->total_biaya, 0, ',', '.') }}</span>
            </div>

            <div class="d-flex justify-content-between align-items-center pb-3 mb-3" style="border-bottom: 1px solid var(--border-color);">
                <span style="color: var(--success-text); font-size: 13px; font-weight: 500;">
                    DP {{ $pesanan->persen_dp }}% ({{ $statusPembayaranLabel === 'Belum Dibayar' || $statusPembayaranLabel === 'Ditolak' ? 'Belum Lunas' : 'Terverifikasi' }})
                </span>
                <span style="color: var(--success-text); font-weight: 600;">
                    Rp {{ number_format($pesanan->nominal_dp, 0, ',', '.') }}
                </span>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-3">
                <span style="color: var(--primary); font-weight: 600; font-size: 13.5px;">
                    Sisa Pelunasan ({{ 100 - $pesanan->persen_dp }}% H-1)
                </span>
                <span style="color: var(--primary); font-weight: 700; font-size: 16px;">
                    Rp {{ number_format($pesanan->sisa_pembayaran, 0, ',', '.') }}
                </span>
            </div>

            @if($pesanan->sisa_pembayaran > 0)
                <div class="pelunasan-box">
                    <div style="font-weight: 700; font-size: 13px; margin-bottom: 4px;">Catat Pelunasan Saat Pengambilan (H-1)</div>
                    <p style="font-size: 12px; color: var(--text-muted); margin-bottom: 14px;">
                        Pesanan tidak dapat diubah ke status Sedang Disewa sebelum pelunasan Rp {{ number_format($pesanan->sisa_pembayaran, 0, ',', '.') }} tercatat.
                    </p>
                    <form action="{{ route('admin.pesanan.pelunasan', $pesanan->id_pesanan) }}" method="POST" onsubmit="return confirm('Catat pelunasan sebesar Rp {{ number_format($pesanan->sisa_pembayaran, 0, ',', '.') }} sekarang?')">
                        @csrf
                        <button type="submit" class="btn-primary-custom w-100 justify-content-center">
                            Catat Pelunasan (Lunas)
                        </button>
                    </form>
                </div>
            @else
                <div class="p-3 text-center" style="background-color: var(--success-bg); color: var(--success-text); border-radius: 14px; font-weight: 600; font-size: 13px;">
                    Seluruh Pembayaran Sudah Lunas
                </div>
            @endif
        </div>

        {{-- 2. Kelola Status Pesanan --}}
        <div class="card">
            <h5 class="detail-section-title">Kelola Status Pesanan</h5>

            <div class="d-flex flex-column gap-2">
                @if($pesanan->status_pesanan === 'Disetujui')
                    <form action="{{ route('admin.pesanan.status', $pesanan->id_pesanan) }}" method="POST">
                        @csrf
                        <input type="hidden" name="status_baru" value="Menunggu Pengambilan">
                        <button type="submit" class="btn-status-next">
                            Tandai Siap Diambil (Menunggu Pengambilan)
                        </button>
                    </form>
                @elseif($pesanan->status_pesanan === 'Menunggu Pengambilan')
                    <form action="{{ route('admin.pesanan.status', $pesanan->id_pesanan) }}" method="POST">
                        @csrf
                        <input type="hidden" name="status_baru" value="Sedang Disewa">
                        <button type="submit" class="btn-status-next" {{ $pesanan->sisa_pembayaran > 0 ? 'disabled' : '' }}>
                            Tandai Sedang Disewa
                        </button>
                    </form>
                @elseif($pesanan->status_pesanan === 'Sedang Disewa')
                    <form action="{{ route('admin.pesanan.status', $pesanan->id_pesanan) }}" method="POST">
                        @csrf
                        <input type="hidden" name="status_baru" value="Menunggu Pemeriksaan">
                        <button type="submit" class="btn-status-next">
                            Tandai Dikembalikan (Menunggu Pemeriksaan)
                        </button>
                    </form>
                @elseif(in_array($pesanan->status_pesanan, ['Menunggu Pembayaran DP', 'Menunggu Verifikasi']))
                    <a href="{{ url('/admin/pembayaran') }}" class="btn-status-next text-decoration-none">
                        Buka Halaman Verifikasi DP
                    </a>
                @endif

                @if(!in_array($pesanan->status_pesanan, ['Selesai', 'Dibatalkan']))
                    <form action="{{ route('admin.pesanan.status', $pesanan->id_pesanan) }}" method="POST" onsubmit="return confirm('Yakin ingin membatalkan pesanan ini? Stok akan dilepas kembali.')">
                        @csrf
                        <input type="hidden" name="status_baru" value="Dibatalkan">
                        <button type="submit" class="btn-danger-outline mt-1">
                            Batalkan Pesanan (Lepas Stok)
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection