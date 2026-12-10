@extends('layouts.admin')

@section('title', 'Daftar Pesanan')

@section('content')
    {{-- HEADER HALAMAN --}}
    <div class="page-header">
        <div>
            <h1 class="page-title">Daftar Pesanan Penyewaan</h1>
            <p class="page-subtitle">Diurutkan otomatis berdasarkan tanggal acara terdekat</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="status-pill" style="background-color: var(--bg-card); border: 1px solid var(--border-color); color: var(--text-dark); padding: 8px 16px;">
                Total: {{ $daftarPesanan->total() }} Pesanan
            </span>
            <a href="{{ url('/admin/pesanan/create') }}" class="btn-primary-custom">
                <i data-lucide="plus" size="15"></i>
                <span>Tambah Booking</span>
            </a>
        </div>
    </div>

    {{-- KOTAK PENCARIAN & FILTER --}}
    <form action="{{ url('/admin/pesanan') }}" method="GET" class="filter-card">
        <div class="d-flex flex-wrap align-items-center gap-2">
            <div class="search-input-wrap">
                <i data-lucide="search" size="16"></i>
                <input
                    type="text"
                    name="q"
                    value="{{ request('q') }}"
                    class="tw-input"
                    placeholder="Cari kode booking, nama, atau WhatsApp..."
                >
            </div>

            <select name="status" class="tw-select" onchange="this.form.submit()">
                <option value="">Status Pesanan: Semua</option>
                @foreach ([
                    'Menunggu Pembayaran DP',
                    'Menunggu Verifikasi',
                    'Disetujui',
                    'Menunggu Pengambilan',
                    'Sedang Disewa',
                    'Menunggu Pemeriksaan',
                    'Selesai',
                    'Ditolak',
                    'Kedaluwarsa',
                    'Dibatalkan'
                ] as $st)
                    <option value="{{ $st }}" {{ request('status') == $st ? 'selected' : '' }}>{{ $st }}</option>
                @endforeach
            </select>

            <select name="pembayaran" class="tw-select" onchange="this.form.submit()">
                <option value="">Pembayaran: Semua</option>
                <option value="belum_dibayar" {{ request('pembayaran') == 'belum_dibayar' ? 'selected' : '' }}>Belum Dibayar</option>
                <option value="menunggu_verifikasi" {{ request('pembayaran') == 'menunggu_verifikasi' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                <option value="dp_terverifikasi" {{ request('pembayaran') == 'dp_terverifikasi' ? 'selected' : '' }}>DP Terverifikasi</option>
                <option value="lunas" {{ request('pembayaran') == 'lunas' ? 'selected' : '' }}>Lunas</option>
            </select>

            <select name="bulan" class="tw-select" onchange="this.form.submit()">
                <option value="">Semua Bulan</option>
                @foreach ($daftarBulan as $key => $labelBulan)
                    <option value="{{ $key }}" {{ request('bulan') == $key ? 'selected' : '' }}>{{ $labelBulan }}</option>
                @endforeach
            </select>

            @if (request()->anyFilled(['q', 'status', 'pembayaran', 'bulan']))
                <a href="{{ url('/admin/pesanan') }}" class="btn-outline-custom" style="height: 40px; border-radius: 12px;">
                    Reset
                </a>
            @endif
        </div>
    </form>

    {{-- TABEL DAFTAR PESANAN --}}
    <div class="table-card">
        <div class="table-responsive">
            <table class="table tw-table">
                <thead>
                    <tr>
                        <th>Kode Booking</th>
                        <th>Pelanggan</th>
                        <th>Tanggal &amp; Periode</th>
                        <th>Produk</th>
                        <th>Total &amp; DP</th>
                        <th>Pembayaran</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($daftarPesanan as $pesanan)
                        <tr>
                            <td class="fw-semibold" style="color: var(--primary);">
                                {{ $pesanan->kode_booking }}
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $pesanan->nama_pelanggan }}</div>
                                <div style="font-size: 12px; color: var(--text-muted);">{{ $pesanan->nomor_whatsapp }}</div>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $pesanan->tanggal_acara_label }}</div>
                                <div style="font-size: 12px; color: {{ $pesanan->is_terlambat ? '#B91C1C' : 'var(--text-muted)' }}; font-weight: {{ $pesanan->is_terlambat ? '600' : '400' }};">
                                    {{ $pesanan->periode_label }}
                                </div>
                            </td>
                            <td>
                                <div class="fw-medium">{{ $pesanan->ringkasan_produk ?: '-' }}</div>
                            </td>
                            <td>
                                <div class="fw-bold">Rp {{ number_format($pesanan->total_biaya, 0, ',', '.') }}</div>
                                <div style="font-size: 12px; font-weight: 500; color: {{ $pesanan->dp_warning ? '#B45309' : ($pesanan->keterangan_dp === 'Lunas' ? '#15803D' : 'var(--text-muted)') }};">
                                    {{ $pesanan->keterangan_dp }}
                                </div>
                            </td>
                            <td>
                                <span class="status-pill" style="
                                    @if ($pesanan->pembayaran_label === 'DP Terverifikasi' || $pesanan->pembayaran_label === 'Lunas')
                                        background-color: #ECFDF5; color: #15803D; border: 1px solid #BBF7D0;
                                    @elseif ($pesanan->pembayaran_label === 'Menunggu Verifikasi')
                                        background-color: var(--primary-soft); color: var(--primary);
                                    @else
                                        background-color: #F5F5F4; color: #57534E; border: 1px solid #E7E5E4;
                                    @endif
                                ">
                                    {{ $pesanan->pembayaran_label }}
                                </span>
                            </td>
                            <td>
                                <span class="status-pill" style="background-color: var(--primary-soft); color: var(--primary);">
                                    {{ $pesanan->status_pesanan }}
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="{{ url('/admin/pesanan/' . $pesanan->id_pesanan) }}" class="text-decoration-none fw-semibold" style="color: var(--primary);">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5" style="color: var(--text-muted);">
                                Belum ada data pesanan yang sesuai dengan filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- FOOTER PAGINATION --}}
        <div class="table-card-footer">
            <div>
                Menampilkan {{ $daftarPesanan->firstItem() ?? 0 }}&ndash;{{ $daftarPesanan->lastItem() ?? 0 }} dari {{ $daftarPesanan->total() }} pesanan (20 data per halaman)
            </div>
            <div>
                {{ $daftarPesanan->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
@endsection