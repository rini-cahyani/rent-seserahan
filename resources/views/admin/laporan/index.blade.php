@extends('layouts.admin')

@section('title', 'Laporan Penyewaan')

@section('content')
<div class="page-header align-items-center flex-wrap gap-3">
    <div>
        <h1 class="page-title">Laporan Penyewaan</h1>
        <p class="page-subtitle">
            Rekapitulasi pesanan, jumlah unit, nilai sewa, dan kondisi pengembalian.
        </p>
    </div>

    <div class="d-flex flex-wrap gap-2">
        <button type="button" class="btn-outline-custom" onclick="window.print()">
            <i data-lucide="printer" size="16"></i>
            <span>Cetak Laporan</span>
        </button>

        <button type="button" class="btn-outline-custom" disabled style="opacity: 0.55; cursor: not-allowed;">
            <i data-lucide="file-spreadsheet" size="16"></i>
            <span>Ekspor CSV</span>
        </button>
    </div>
</div>

{{-- Filter Laporan --}}
<div class="card">
    <div style="font-size: 15px; font-weight: 700; color: var(--text-dark); margin-bottom: 14px;">
        Filter Laporan
    </div>

    <form method="GET" action="{{ url()->current() }}">
        <div class="row g-3 align-items-end">
            <div class="col-12 col-md-6 col-xl">
                <label class="tw-label">Dari Tanggal Acara</label>
                <input type="date"
                       name="tanggal_mulai"
                       class="tw-input w-100"
                       value="{{ request('tanggal_mulai') }}">
            </div>

            <div class="col-12 col-md-6 col-xl">
                <label class="tw-label">Sampai Tanggal Acara</label>
                <input type="date"
                       name="tanggal_selesai"
                       class="tw-input w-100"
                       value="{{ request('tanggal_selesai') }}">
            </div>

            <div class="col-12 col-md-6 col-xl">
                <label class="tw-label">Status Pesanan</label>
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
                <label class="tw-label">Status Pembayaran</label>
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
                <label class="tw-label">Produk</label>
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
                <button type="submit" class="btn-primary-custom" style="height: 42px;">
                    Terapkan
                </button>
                <a href="{{ url()->current() }}" class="btn-outline-custom" style="height: 42px;">
                    Reset
                </a>
            </div>
        </div>
    </form>
</div>

{{-- Ringkasan Laporan --}}
@php
    $kartuRingkasan = [
        [
            'label' => 'Jumlah Pesanan',
            'nilai' => $ringkasan['jumlah_pesanan'] ?? 0,
            'ikon' => 'clipboard-list',
            'bg' => 'var(--primary-soft)',
            'color' => 'var(--primary)',
            'value_color' => 'var(--text-dark)',
        ],
        [
            'label' => 'Unit Hidden Box',
            'nilai' => $ringkasan['unit_hidden_box'] ?? 0,
            'ikon' => 'package',
            'bg' => 'var(--bg-accent-soft)',
            'color' => 'var(--text-muted)',
            'value_color' => 'var(--text-dark)',
        ],
        [
            'label' => 'Unit Crystal Box',
            'nilai' => $ringkasan['unit_crystal_box'] ?? 0,
            'ikon' => 'boxes',
            'bg' => 'var(--warning-bg)',
            'color' => 'var(--warning-text)',
            'value_color' => 'var(--text-dark)',
        ],
        [
            'label' => 'Total Nilai Sewa',
            'nilai' => 'Rp ' . number_format($ringkasan['total_nilai_sewa'] ?? 0, 0, ',', '.'),
            'ikon' => 'wallet',
            'bg' => 'var(--success-bg)',
            'color' => 'var(--success-text)',
            'value_color' => 'var(--primary)',
        ],
    ];
@endphp

<div class="row g-3 mb-4">
    @foreach($kartuRingkasan as $kartu)
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="kpi-card">
                <div class="kpi-header">
                    <span class="kpi-label">{{ $kartu['label'] }}</span>
                    <span class="kpi-icon" style="background-color: {{ $kartu['bg'] }}; color: {{ $kartu['color'] }};">
                        <i data-lucide="{{ $kartu['ikon'] }}" size="17"></i>
                    </span>
                </div>
                <div class="kpi-value" style="color: {{ $kartu['value_color'] }}; {{ $kartu['label'] === 'Total Nilai Sewa' ? 'font-size: 22px;' : '' }}">
                    {{ $kartu['nilai'] }}
                </div>
            </div>
        </div>
    @endforeach
</div>

{{-- Tabel Riwayat Penyewaan --}}
<div class="table-card">
    <div class="table-card-header">
        <div>
            <h2 style="font-size: 17px; font-weight: 700; color: var(--text-dark); margin-bottom: 2px;">
                Riwayat Penyewaan
            </h2>
            <p class="mb-0" style="font-size: 12.5px; color: var(--text-muted);">
                Data pesanan berdasarkan periode dan filter yang dipilih.
            </p>
        </div>
    </div>

    <div class="table-responsive">
        <table class="tw-table">
            <thead>
                <tr>
                    <th>Kode &amp; Tgl Acara</th>
                    <th>Pelanggan</th>
                    <th>Rincian Produk</th>
                    <th>Total Biaya</th>
                    <th>Nominal DP</th>
                    <th>Pelunasan</th>
                    <th>Pembayaran</th>
                    <th>Pengembalian &amp; Kondisi</th>
                </tr>
            </thead>

            <tbody>
                @forelse(($laporan ?? collect()) as $item)
                    <tr>
                        <td>
                            <div style="font-weight: 700; color: var(--primary);">
                                {{ $item->kode_pesanan ?? '—' }}
                            </div>
                            <div style="font-size: 12px; color: var(--text-muted);">
                                {{ $item->tanggal_acara ?? '—' }}
                            </div>
                        </td>

                        <td style="font-weight: 600; color: var(--text-dark);">
                            {{ $item->nama_pelanggan ?? '—' }}
                        </td>

                        <td style="color: var(--text-dark);">
                            {{ $item->rincian_produk ?? '—' }}
                        </td>

                        <td style="font-weight: 700; color: var(--primary);">
                            Rp {{ number_format($item->total_biaya ?? 0, 0, ',', '.') }}
                        </td>

                        <td>
                            Rp {{ number_format($item->jumlah_dp ?? 0, 0, ',', '.') }}
                        </td>

                        <td>
                            Rp {{ number_format($item->jumlah_pelunasan ?? 0, 0, ',', '.') }}
                        </td>

                        <td>
                            @if(!empty($item->status_pembayaran))
                                @php
                                    $statusBayar = strtolower($item->status_pembayaran);
                                    $pillClass = str_contains($statusBayar, 'lunas')
                                        ? 'status-success'
                                        : (str_contains($statusBayar, 'dp') || str_contains($statusBayar, 'menunggu')
                                            ? 'status-warning'
                                            : 'status-neutral');
                                @endphp
                                <span class="status-pill {{ $pillClass }}">
                                    {{ $item->status_pembayaran }}
                                </span>
                            @else
                                <span style="color: var(--text-muted);">—</span>
                            @endif
                        </td>

                        <td>
                            <div style="font-weight: 600; color: var(--text-dark);">
                                {{ $item->status_pengembalian ?? '—' }}
                            </div>
                            <div style="font-size: 12px; color: var(--text-muted);">
                                Kondisi: {{ $item->kondisi_pengembalian ?? '—' }}
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-5">
                            <div style="font-weight: 700; color: var(--text-dark); margin-bottom: 4px;">
                                Belum Ada Data Laporan
                            </div>
                            <p class="mb-0" style="font-size: 13px; color: var(--text-muted);">
                                Tidak ada data penyewaan yang sesuai dengan filter atau periode yang dipilih.
                            </p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="table-card-footer">
        <span>Gunakan tombol Cetak Laporan di kanan atas untuk menyimpan salinan PDF atau mencetak rekap penyewaan.</span>
    </div>
</div>
@endsection