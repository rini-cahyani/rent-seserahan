@extends('layouts.admin')

@section('title', 'Verifikasi Pembayaran DP')

@section('content')
@php
    use Carbon\Carbon;
@endphp

{{-- HEADER HALAMAN --}}
<div class="page-header align-items-center flex-wrap gap-3">
    <div>
        <h1 class="page-title">Verifikasi Pembayaran DP</h1>
        <p class="page-subtitle">Antrean diurutkan dari bukti transfer yang paling lama menunggu</p>
    </div>
    <div>
        <span class="status-pill" style="background-color: var(--primary-soft); color: var(--primary); padding: 8px 18px; font-weight: 600;">
            {{ $antrean->count() }} Menunggu Verifikasi
        </span>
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

@if($errors->any())
    <div class="alert mb-4" style="background-color: var(--danger-bg); color: var(--danger-text); border-radius: 14px; border: 1px solid #F5C2C2;">
        {{ $errors->first() }}
    </div>
@endif

@if($antrean->isEmpty())
    {{-- TAMPILAN JIKA ANTREAN KOSONG --}}
    <div class="card text-center py-5">
        <div class="mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 56px; height: 56px; border-radius: 50%; background-color: var(--success-bg); color: var(--success-text);">
            <i data-lucide="check-circle-2" size="26"></i>
        </div>
        <h5 style="font-weight: 700; color: var(--text-dark);">Semua Pembayaran DP Sudah Diverifikasi</h5>
        <p class="mb-3" style="color: var(--text-muted); font-size: 13.5px;">
            Tidak ada bukti transfer DP yang sedang menunggu pengecekan saat ini.
        </p>
        <div>
            <a href="{{ url('/admin/pesanan') }}" class="btn-outline-custom">
                Lihat Daftar Pesanan
            </a>
        </div>
    </div>
@else
    {{-- BARIS TAB ANTREAN --}}
    <div class="dp-queue-list mb-4">
        @foreach($antrean as $item)
            @php
                $isActive = $selected && $selected->id_pembayaran === $item->id_pembayaran;
            @endphp
            <a href="{{ route('admin.pembayaran.index', ['id' => $item->id_pembayaran]) }}"
               class="dp-queue-pill {{ $isActive ? 'active' : '' }}">
                <div class="dp-queue-code">{{ $item->kode_booking }}</div>
                <div class="dp-queue-meta">{{ $item->nama_singkat }} &bull; {{ $item->waktu_tunggu_label }}</div>
            </a>
        @endforeach
    </div>

    {{-- KONTEN UTAMA 2 KOLOM --}}
    @php
        $tglAcara = Carbon::parse($selected->tanggal_acara);
        $tglUpload = Carbon::parse($selected->created_at);
        $tglTransfer = Carbon::parse($selected->tanggal_pembayaran);
        $waNumber = preg_replace('/[^0-9]/', '', $selected->nomor_whatsapp);
        if (str_starts_with($waNumber, '0')) {
            $waNumber = '62' . substr($waNumber, 1);
        }
    @endphp

    <div class="row g-4">
        {{-- KOLOM KIRI: PRATINJAU BUKTI TRANSFER --}}
        <div class="col-lg-6">
            <div class="card h-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                        <div>
                            <h5 class="mb-1" style="font-size: 18px; font-weight: 700;">Pratinjau Bukti Transfer DP</h5>
                            <div style="font-size: 12.5px; color: var(--text-muted);">
                                Diunggah {{ $tglUpload->locale('id')->translatedFormat('j M Y, H.i') }} WIB
                            </div>
                        </div>
                        <span class="status-pill" style="background-color: var(--primary-soft); color: var(--primary);">
                            Menunggu Verifikasi
                        </span>
                    </div>

                    {{-- KOTAK FOTO BUKTI TRANSFER --}}
                    <div class="dp-proof-box mb-3">
                        @if($buktiUrl)
                            <a href="{{ $buktiUrl }}" target="_blank" title="Klik untuk memperbesar gambar bukti transfer">
                                <img src="{{ $buktiUrl }}" alt="Bukti Transfer {{ $selected->kode_booking }}" class="dp-proof-img">
                            </a>
                            <div class="text-center mt-2">
                                <a href="{{ $buktiUrl }}" target="_blank" style="font-size: 12px; color: var(--primary); font-weight: 600; text-decoration: none;">
                                    Buka Gambar Ukuran Penuh &nearr;
                                </a>
                            </div>
                        @else
                            <div class="text-center py-5 px-3">
                                <div class="mb-2" style="color: var(--primary);">
                                    <i data-lucide="image" size="32"></i>
                                </div>
                                <div style="font-weight: 700; font-size: 14px; color: var(--text-dark);">
                                    Lampiran Foto Bukti Belum Tersedia
                                </div>
                                <p class="mb-0 mt-1" style="font-size: 12.5px; color: var(--text-muted);">
                                    Nominal tercatat: <strong>Rp {{ number_format($selected->jumlah_pembayaran, 0, ',', '.') }}</strong>
                                </p>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- INFO PENGIRIM & TANGGAL TRANSFER --}}
                <div class="dp-sender-box">
                    <div>
                        <div style="font-size: 11.5px; color: var(--text-muted); margin-bottom: 2px;">Nama Pengirim (Input)</div>
                        <div style="font-weight: 700; font-size: 14px; color: var(--text-dark);">
                            {{ $selected->nama_pengirim ?: $selected->nama_pelanggan }}
                        </div>
                    </div>
                    <div>
                        <div style="font-size: 11.5px; color: var(--text-muted); margin-bottom: 2px;">Tanggal Transfer</div>
                        <div style="font-weight: 700; font-size: 14px; color: var(--text-dark);">
                            {{ $tglTransfer->locale('id')->translatedFormat('j F Y') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- KOLOM KANAN: RINGKASAN PESANAN & FORM AKSI --}}
        <div class="col-lg-6">
            <div class="card h-100">
                {{-- Header Identitas Pelanggan --}}
                <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                    <div>
                        <div style="font-size: 12.5px; font-weight: 700; color: var(--primary); letter-spacing: 0.4px;">
                            {{ $selected->kode_booking }}
                        </div>
                        <h4 class="mb-0" style="font-size: 21px; font-weight: 700; color: var(--text-dark);">
                            {{ $selected->nama_pelanggan }}
                        </h4>
                    </div>
                    <a href="https://wa.me/{{ $waNumber }}" target="_blank" class="text-decoration-none d-inline-flex align-items-center gap-1" style="color: var(--text-muted); font-size: 13px; font-weight: 600;">
                        <i data-lucide="message-square" size="15"></i>
                        <span>{{ $selected->nomor_whatsapp }}</span>
                    </a>
                </div>

                {{-- Ringkasan Nominal & Produk --}}
                <div class="dp-summary-box mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-2" style="font-size: 13px;">
                        <span style="color: var(--text-muted);">Tanggal Acara</span>
                        <span style="font-weight: 700; color: var(--text-dark);">
                            {{ $tglAcara->locale('id')->translatedFormat('l, j F Y') }}
                        </span>
                    </div>
                    <div class="d-flex justify-content-between align-items-start gap-3 pb-3 mb-3" style="font-size: 13px; border-bottom: 1px solid var(--border-color);">
                        <span style="color: var(--text-muted); white-space: nowrap;">Produk Dipesan</span>
                        <span style="font-weight: 700; color: var(--text-dark); text-align: right;">
                            {{ $ringkasanProduk }}
                        </span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-2" style="font-size: 13px;">
                        <span style="color: var(--text-muted);">Total Biaya Sewa</span>
                        <span style="font-weight: 700; color: var(--text-dark);">
                            Rp {{ number_format($selected->total_biaya, 0, ',', '.') }}
                        </span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span style="color: var(--primary); font-weight: 600; font-size: 13.5px;">
                            Nominal DP Wajib ({{ $selected->persen_dp }}%)
                        </span>
                        <span style="color: var(--primary); font-weight: 700; font-size: 19px;">
                            Rp {{ number_format($selected->nominal_dp, 0, ',', '.') }}
                        </span>
                    </div>
                </div>

                {{-- FORM VERIFIKASI --}}
                <form action="{{ route('admin.pembayaran.verifikasi', $selected->id_pembayaran) }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="catatan_verifikasi" class="form-label" style="font-weight: 700; font-size: 13.5px; color: var(--text-dark);">
                            Catatan / Alasan Verifikasi
                        </label>
                        <textarea
                            id="catatan_verifikasi"
                            name="catatan_verifikasi"
                            rows="4"
                            class="form-control dp-textarea"
                            placeholder="Wajib diisi jika meminta kirim ulang bukti atau menolak booking..."
                        >{{ old('catatan_verifikasi') }}</textarea>
                    </div>

                    <button type="submit" name="aksi" value="setujui" class="btn-dp-approve mb-2" onclick="return confirm('Setujui pembayaran DP dan konfirmasi pesanan {{ $selected->kode_booking }}?')">
                        <i data-lucide="check-circle" size="16"></i>
                        <span>Setujui DP &amp; Pesanan</span>
                    </button>

                    <div class="row g-2">
                        <div class="col-6">
                            <button type="submit" name="aksi" value="kirim_ulang" class="btn-dp-resend">
                                <i data-lucide="rotate-ccw" size="15"></i>
                                <span>Minta Kirim Ulang</span>
                            </button>
                        </div>
                        <div class="col-6">
                            <button type="submit" name="aksi" value="tolak" class="btn-dp-reject" onclick="return confirm('Yakin menolak booking {{ $selected->kode_booking }}? Pesanan akan dibatalkan/ditolak.')">
                                <i data-lucide="x-circle" size="15"></i>
                                <span>Tolak Booking</span>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endif
@endsection