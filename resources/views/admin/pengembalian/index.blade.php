@extends('layouts.admin')

@section('title', 'Manajemen Pengembalian')

@section('content')
<div class="page-header align-items-center flex-wrap gap-3">
    <div>
        <h1 class="page-title">Manajemen Pengembalian</h1>
        <p class="page-subtitle">
            Kelola pengembalian Hidden Box dan Crystal Box serta pemeriksaan kondisi barang.
        </p>
    </div>
</div>

@if(session('success'))
    <div class="tw-alert tw-alert-success">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="tw-alert tw-alert-danger">
        <ul class="mb-0 ps-3">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- Ringkasan pengembalian --}}
<div class="row g-3 mb-4">
    <div class="col-md-3 col-6">
        <div class="kpi-card">
            <div class="kpi-header">
                <span class="kpi-label">Total Pengembalian</span>
                <span class="kpi-icon" style="background-color: var(--primary-soft); color: var(--primary);">
                    <i data-lucide="package" size="17"></i>
                </span>
            </div>
            <div class="kpi-value" style="color: var(--text-dark);">{{ $totalSemua }}</div>
        </div>
    </div>

    <div class="col-md-3 col-6">
        <div class="kpi-card">
            <div class="kpi-header">
                <span class="kpi-label">Belum Dikembalikan</span>
                <span class="kpi-icon" style="background-color: var(--bg-accent-soft); color: var(--text-muted);">
                    <i data-lucide="clock" size="17"></i>
                </span>
            </div>
            <div class="kpi-value" style="color: var(--text-dark);">{{ $totalBelum }}</div>
        </div>
    </div>

    <div class="col-md-3 col-6">
        <div class="kpi-card">
            <div class="kpi-header">
                <span class="kpi-label">Menunggu Pemeriksaan</span>
                <span class="kpi-icon" style="background-color: var(--warning-bg); color: var(--warning-text);">
                    <i data-lucide="search-check" size="17"></i>
                </span>
            </div>
            <div class="kpi-value" style="color: var(--warning-text);">{{ $totalMenunggu }}</div>
        </div>
    </div>

    <div class="col-md-3 col-6">
        <div class="kpi-card">
            <div class="kpi-header">
                <span class="kpi-label">Sudah Diperiksa</span>
                <span class="kpi-icon" style="background-color: var(--success-bg); color: var(--success-text);">
                    <i data-lucide="check-circle-2" size="17"></i>
                </span>
            </div>
            <div class="kpi-value" style="color: var(--success-text);">{{ $totalSelesai }}</div>
        </div>
    </div>
</div>

{{-- Pencarian dan filter --}}
<div class="filter-card">
    <form action="{{ route('admin.pengembalian.index') }}"
          method="GET"
          class="justify-content-between">

        <div class="search-input-wrap" style="max-width: 340px;">
            <i data-lucide="search"></i>
            <input
                type="text"
                name="q"
                value="{{ $search }}"
                class="tw-input"
                placeholder="Cari kode booking atau pelanggan..."
            >
        </div>

        <div class="d-flex align-items-center gap-2">
            <select name="status"
                    onchange="this.form.submit()"
                    class="tw-select"
                    style="border-radius: 999px; font-weight: 600;">
                <option value="semua" {{ $status === 'semua' ? 'selected' : '' }}>
                    Semua Status
                </option>
                <option value="Belum Dikembalikan" {{ $status === 'Belum Dikembalikan' ? 'selected' : '' }}>
                    Belum Dikembalikan
                </option>
                <option value="Menunggu Pemeriksaan" {{ $status === 'Menunggu Pemeriksaan' ? 'selected' : '' }}>
                    Menunggu Pemeriksaan
                </option>
                <option value="Sudah Diperiksa" {{ $status === 'Sudah Diperiksa' ? 'selected' : '' }}>
                    Sudah Diperiksa
                </option>
            </select>

            <button type="submit" class="btn-primary-custom">
                Cari
            </button>
        </div>
    </form>
</div>

{{-- Tabel pengembalian --}}
<div class="table-card">
    <div class="table-responsive">
        <table class="tw-table">
            <thead>
                <tr>
                    <th>Kode Booking</th>
                    <th>Pelanggan</th>
                    <th>Produk</th>
                    <th>Rencana Kembali</th>
                    <th>Aktual Kembali</th>
                    <th>Status</th>
                    <th style="text-align: right;">Pemeriksaan</th>
                </tr>
            </thead>

            <tbody>
                @forelse($pengembalian as $item)
                    <tr>
                        <td>
                            <div style="font-weight: 700; color: var(--primary);">
                                {{ $item->pesanan->kode_booking ?? '-' }}
                            </div>
                        </td>

                        <td>
                            <div style="font-weight: 700; color: var(--text-dark);">
                                {{ $item->pesanan->nama_pelanggan ?? '-' }}
                            </div>
                            <div style="font-size: 12px; color: var(--text-muted);">
                                {{ $item->pesanan->nomor_whatsapp ?? '-' }}
                            </div>
                        </td>

                        <td>
                            @forelse($item->pesanan->detailPesanan ?? [] as $detail)
                                <div style="font-size: 13px; margin-bottom: 4px;">
                                    {{ $detail->produk->nama_produk ?? 'Produk tidak ditemukan' }}
                                    <span style="color: var(--text-muted);">
                                        ({{ $detail->jumlah }} unit)
                                    </span>
                                </div>
                            @empty
                                <span style="color: var(--text-muted);">-</span>
                            @endforelse
                        </td>

                        <td>
                            {{ $item->tanggal_pengembalian_rencana
                                ? \Carbon\Carbon::parse($item->tanggal_pengembalian_rencana)->format('d/m/Y')
                                : '-' }}
                        </td>

                        <td>
                            {{ $item->tanggal_pengembalian_aktual
                                ? \Carbon\Carbon::parse($item->tanggal_pengembalian_aktual)->format('d/m/Y')
                                : '-' }}
                        </td>

                        <td>
                            @if($item->status_pengembalian === 'Sudah Diperiksa')
                                <span class="status-pill status-success">
                                    Sudah Diperiksa
                                </span>
                            @elseif($item->status_pengembalian === 'Menunggu Pemeriksaan')
                                <span class="status-pill status-warning">
                                    Menunggu Pemeriksaan
                                </span>
                            @else
                                <span class="status-pill status-neutral">
                                    Belum Dikembalikan
                                </span>
                            @endif
                        </td>

                        <td style="text-align: right;">
                            @if($item->status_pengembalian !== 'Sudah Diperiksa')
                                <button
                                    type="button"
                                    class="btn-primary-custom"
                                    onclick="document.getElementById('form-pemeriksaan-{{ $item->id_pengembalian }}').classList.toggle('d-none')">
                                    Periksa
                                </button>
                            @else
                                <span style="font-size: 13px; font-weight: 600; color: var(--text-dark);">
                                    {{ $item->kondisi_barang }}
                                </span>
                            @endif
                        </td>
                    </tr>

                    {{-- Form pemeriksaan --}}
                    @if($item->status_pengembalian !== 'Sudah Diperiksa')
                        <tr id="form-pemeriksaan-{{ $item->id_pengembalian }}" class="d-none">
                            <td colspan="7" style="background-color: var(--bg-main);">
                                <div class="tw-inset-box" style="background-color: var(--bg-card);">
                                    <h3 style="font-size: 15px; font-weight: 700; color: var(--text-dark); margin-bottom: 14px;">
                                        Pemeriksaan Barang - {{ $item->pesanan->kode_booking ?? '-' }}
                                    </h3>

                                    <form action="{{ route('admin.pengembalian.update', $item->id_pengembalian) }}" method="POST">
                                        @csrf
                                        @method('PATCH')

                                        <div class="row g-3">
                                            <div class="col-md-4">
                                                <label class="tw-label">
                                                    Tanggal Pengembalian Aktual
                                                </label>
                                                <input
                                                    type="date"
                                                    name="tanggal_pengembalian_aktual"
                                                    class="tw-input w-100"
                                                    value="{{ old('tanggal_pengembalian_aktual', now()->toDateString()) }}"
                                                    required>
                                            </div>

                                            <div class="col-md-4">
                                                <label class="tw-label">
                                                    Kondisi Barang
                                                </label>
                                                <select name="kondisi_barang" class="tw-select w-100" required>
                                                    <option value="">Pilih kondisi</option>
                                                    <option value="Baik">Baik</option>
                                                    <option value="Rusak Ringan">Rusak Ringan</option>
                                                    <option value="Rusak Berat">Rusak Berat</option>
                                                    <option value="Tidak Lengkap">Tidak Lengkap</option>
                                                </select>
                                            </div>

                                            <div class="col-md-4">
                                                <label class="tw-label">
                                                    Catatan Admin
                                                </label>
                                                <input
                                                    type="text"
                                                    name="catatan_admin"
                                                    class="tw-input w-100"
                                                    placeholder="Catatan kondisi barang...">
                                            </div>
                                        </div>

                                        <div class="d-flex justify-content-end gap-2 mt-3">
                                            <button
                                                type="button"
                                                class="btn-outline-custom"
                                                onclick="document.getElementById('form-pemeriksaan-{{ $item->id_pengembalian }}').classList.add('d-none')">
                                                Batal
                                            </button>

                                            <button type="submit" class="btn-primary-custom">
                                                Simpan Pemeriksaan
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endif
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <div style="font-weight: 700; color: var(--text-dark); margin-bottom: 4px;">
                                Belum Ada Data Pengembalian
                            </div>
                            <p class="mb-0" style="font-size: 13px; color: var(--text-muted);">
                                Data pengembalian akan muncul setelah pesanan memiliki jadwal pengembalian.
                            </p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="table-card-footer">
        <span>
            Barang yang dikembalikan belum otomatis tersedia sebagai stok. Admin harus memeriksa kondisi barang terlebih dahulu.
        </span>

        @if($pengembalian->hasPages())
            <div>
                {{ $pengembalian->links() }}
            </div>
        @endif
    </div>
</div>
@endsection