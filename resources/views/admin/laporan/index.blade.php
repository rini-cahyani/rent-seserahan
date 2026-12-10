@extends('layouts.admin')

@section('title', 'Laporan Penyewaan')

@section('content')
<div class="container-fluid px-0">

    {{-- Header Halaman --}}
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <div>
            <h1 class="h3 fw-semibold mb-1">Laporan Penyewaan</h1>
            <p class="text-muted mb-0">
                Rekapitulasi pesanan, jumlah unit, nilai sewa, dan kondisi pengembalian.
            </p>
        </div>

        <div class="d-flex gap-2">
            <button type="button" class="btn btn-outline-secondary rounded-pill"
                    onclick="window.print()">
                <i data-lucide="printer" class="me-1"></i>
                Cetak Laporan
            </button>

            <button type="button" class="btn btn-outline-secondary rounded-pill" disabled>
                <i data-lucide="file-spreadsheet" class="me-1"></i>
                Ekspor CSV
            </button>
        </div>
    </div>

    {{-- Filter Laporan --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
            <h2 class="h6 fw-semibold mb-3">Filter Laporan</h2>

            <form method="GET">
                <div class="row g-3 align-items-end">

                    <div class="col-12 col-md-6 col-xl">
                        <label class="form-label small mb-2">Dari Tanggal Acara</label>
                        <input type="date"
                               name="tanggal_mulai"
                               class="tw-input w-100"
                               value="{{ request('tanggal_mulai') }}">
                    </div>

                    <div class="col-12 col-md-6 col-xl">
                        <label class="form-label small mb-2">Sampai Tanggal Acara</label>
                        <input type="date"
                               name="tanggal_selesai"
                               class="tw-input w-100"
                               value="{{ request('tanggal_selesai') }}">
                    </div>

                    <div class="col-12 col-md-6 col-xl">
                        <label class="form-label small mb-2">Status Pesanan</label>
                        <select name="status_pesanan" class="tw-select w-100">
                            <option value="">Semua Status</option>
                            @foreach(($daftarStatusPesanan ?? []) as $status)
                                <option value="{{ $status }}"
                                    @selected(request('status_pesanan') === $status)>
                                    {{ $status }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12 col-md-6 col-xl">
                        <label class="form-label small mb-2">Status Pembayaran</label>
                        <select name="status_pembayaran" class="tw-select w-100">
                            <option value="">Semua Status</option>
                            @foreach(($daftarStatusPembayaran ?? []) as $status)
                                <option value="{{ $status }}"
                                    @selected(request('status_pembayaran') === $status)>
                                    {{ $status }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12 col-md-6 col-xl">
                        <label class="form-label small mb-2">Produk</label>
                        <select name="produk_id" class="tw-select w-100">
                            <option value="">Semua Produk</option>
                            @foreach(($daftarProduk ?? []) as $produk)
                                <option value="{{ $produk->id_produk }}"
                                    @selected((string) request('produk_id') === (string) $produk->id_produk)>
                                    {{ $produk->nama_produk }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12 col-md-6 col-xl-auto d-flex gap-2">
                        <button type="submit"
                                class="btn btn-primary rounded-pill px-4"
                                style="height: 42px;">
                            Terapkan
                        </button>
                        <a href="{{ url()->current() }}"
                           class="btn btn-light rounded-pill px-3"
                           style="height: 42px; display: flex; align-items: center;">
                            Reset
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- Ringkasan Laporan --}}
    @php
        $kartuRingkasan = [
            [
                'label' => 'Jumlah Pesanan',
                'nilai' => $ringkasan['jumlah_pesanan'] ?? 0,
                'ikon' => 'clipboard-list'
            ],
            [
                'label' => 'Unit Hidden Box',
                'nilai' => $ringkasan['unit_hidden_box'] ?? 0,
                'ikon' => 'package'
            ],
            [
                'label' => 'Unit Crystal Box',
                'nilai' => $ringkasan['unit_crystal_box'] ?? 0,
                'ikon' => 'boxes'
            ],
            [
                'label' => 'Total Nilai Sewa',
                'nilai' => 'Rp ' . number_format($ringkasan['total_nilai_sewa'] ?? 0, 0, ',', '.'),
                'ikon' => 'wallet'
            ],
        ];
    @endphp

    <div class="row g-3 mb-4">
        @foreach($kartuRingkasan as $kartu)
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="small text-muted">
                                {{ $kartu['label'] }}
                            </span>
                            <i data-lucide="{{ $kartu['ikon'] }}" class="text-muted"></i>
                        </div>

                        <h3 class="fw-semibold mb-0">
                            {{ $kartu['nilai'] }}
                        </h3>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Tabel Riwayat Penyewaan --}}
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">

            <div class="mb-3">
                <h2 class="h5 fw-semibold mb-1">Riwayat Penyewaan</h2>
                <p class="small text-muted mb-0">
                    Data pesanan berdasarkan periode yang dipilih.
                </p>
            </div>

            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr class="small text-muted">
                            <th>Kode & Tgl Acara</th>
                            <th>Pelanggan</th>
                            <th>Rincian Produk</th>
                            <th>Total Biaya</th>
                            <th>DP 20%</th>
                            <th>Pelunasan</th>
                            <th>Pembayaran</th>
                            <th>Pengembalian & Kondisi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse(($laporan ?? collect()) as $item)
                            <tr>
                                <td>
                                    <div class="fw-semibold">
                                        {{ $item->kode_pesanan ?? '—' }}
                                    </div>
                                    <small class="text-muted">
                                        {{ $item->tanggal_acara ?? '—' }}
                                    </small>
                                </td>

                                <td>
                                    {{ $item->nama_pelanggan ?? '—' }}
                                </td>

                                <td>
                                    {{ $item->rincian_produk ?? '—' }}
                                </td>

                                <td>
                                    Rp {{ number_format($item->total_biaya ?? 0, 0, ',', '.') }}
                                </td>

                                <td>
                                    Rp {{ number_format($item->jumlah_dp ?? 0, 0, ',', '.') }}
                                </td>

                                <td>
                                    Rp {{ number_format($item->jumlah_pelunasan ?? 0, 0, ',', '.') }}
                                </td>

                                <td>
                                    {{ $item->status_pembayaran ?? '—' }}
                                </td>

                                <td>
                                    <div>{{ $item->status_pengembalian ?? '—' }}</div>
                                    <small class="text-muted">
                                        Kondisi: {{ $item->kondisi_pengembalian ?? '—' }}
                                    </small>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-5">
                                    Belum ada data laporan untuk ditampilkan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>

</div>
@endsection