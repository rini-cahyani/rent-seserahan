@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
    {{-- HEADER HALAMAN --}}
    <div class="page-header">
        <div>
            <h1 class="page-title">Dashboard Admin</h1>
            <p class="page-subtitle">{{ $tanggalHariIni ?? '-' }} &bull; Zona Waktu WIB</p>
        </div>
        <div class="d-flex flex-wrap align-items-center gap-2">
            <span class="btn-outline-custom" style="cursor: default;">Periode: {{ $periode ?? '-' }}</span>
            <a href="{{ url('/') }}" target="_blank" class="btn-outline-custom">
                <i data-lucide="external-link" size="15"></i>
                <span>Lihat Situs Publik</span>
            </a>
        </div>
    </div>

    {{-- 4 KARTU KPI UTAMA --}}
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="kpi-card">
                <div class="kpi-header">
                    <span class="kpi-label">Total Booking</span>
                    <span class="kpi-icon" style="background-color: var(--primary-soft); color: var(--primary);">
                        <i data-lucide="clipboard-list" size="16"></i>
                    </span>
                </div>
                <div>
                    <div class="kpi-value" style="color: var(--text-dark);">{{ $totalBooking ?? 0 }}</div>
                    <div class="kpi-sub">Bulan {{ $periode ?? '-' }}</div>
                </div>
            </div>
        </div>
        
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="kpi-card">
                <div class="kpi-header">
                    <span class="kpi-label">Menunggu Pembayaran</span>
                    <span class="kpi-icon" style="background-color: var(--warning-bg); color: var(--warning-text);">
                        <i data-lucide="hourglass" size="16"></i>
                    </span>
                </div>
                <div>
                    <div class="kpi-value" style="color: var(--warning-text);">{{ $menungguPembayaran ?? 0 }}</div>
                    <div class="kpi-sub">{{ $detailMenungguPembayaran ?? '-' }}</div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="kpi-card">
                <div class="kpi-header">
                    <span class="kpi-label">Sedang Disewa</span>
                    <span class="kpi-icon" style="background-color: var(--primary-soft); color: var(--primary);">
                        <i data-lucide="calendar-heart" size="16"></i>
                    </span>
                </div>
                <div>
                    <div class="kpi-value" style="color: var(--primary);">{{ $sedangDisewa ?? 0 }}</div>
                    <div class="kpi-sub">{{ $detailSedangDisewa ?? '-' }}</div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="kpi-card">
                <div class="kpi-header">
                    <span class="kpi-label">Booking Selesai</span>
                    <span class="kpi-icon" style="background-color: var(--success-bg); color: var(--success-text);">
                        <i data-lucide="check-circle-2" size="16"></i>
                    </span>
                </div>
                <div>
                    <div class="kpi-value" style="color: var(--success-text);">{{ $bookingSelesai ?? 0 }}</div>
                    <div class="kpi-sub">Sudah diperiksa &amp; siap sewa</div>
                </div>
            </div>
        </div>
    </div>

    {{-- TABEL PESANAN TERBARU & VERIFIKASI DP --}}
    {{-- BARIS TENGAH: RINGKASAN STATUS PESANAN & STOK + PENGINGAT H-7 --}}
    <div class="row g-3 mb-4">
        {{-- KOLOM KIRI: RINGKASAN STATUS PESANAN --}}
        <div class="col-12 col-lg-7">
            <div class="card h-100 mb-0">
                <div class="d-flex justify-content-between align-items-start mb-4">
                    <div>
                        <h2 class="h6 fw-bold mb-1">Ringkasan Status Pesanan</h2>
                        <p class="page-subtitle">Sebaran pesanan aktif sesuai alur penyewaan TwinsArt</p>
                    </div>
                    <a href="{{ url('/admin/pesanan') }}" class="text-decoration-none fw-semibold" style="font-size: 13px; color: var(--primary);">
                        Kelola Pesanan
                    </a>
                </div>

                <div class="status-row">
                    <div class="status-name">Menunggu Pembayaran DP</div>
                    <div class="status-track">
                        <div class="status-fill" style="width: {{ $persenMenungguDp ?? 0 }}%; background-color: var(--warning-text);"></div>
                    </div>
                    <div class="status-count" style="color: var(--text-dark);">{{ $jumlahMenungguDp ?? 0 }} <span>pesanan</span></div>
                </div>
                
                <div class="status-row">
                    <div class="status-name">Menunggu Verifikasi DP</div>
                    <div class="status-track">
                        <div class="status-fill" style="width: {{ $persenVerifikasiDp ?? 0 }}%; background-color: var(--primary);"></div>
                    </div>
                    <div class="status-count" style="color: var(--primary);">{{ $jumlahVerifikasiDp ?? 0 }} <span>pesanan</span></div>
                </div>

                <div class="status-row">
                    <div class="status-name">Disetujui &amp; Siap Ambil</div>
                    <div class="status-track">
                        <div class="status-fill" style="width: {{ $persenSiapAmbil ?? 0 }}%; background-color: var(--success-text);"></div>
                    </div>
                    <div class="status-count" style="color: var(--text-dark);">{{ $jumlahSiapAmbil ?? 0 }} <span>pesanan</span></div>
                </div>

                <div class="status-row">
                    <div class="status-name">Sedang Disewa</div>
                    <div class="status-track">
                        <div class="status-fill" style="width: {{ $persenSedangDisewa ?? 0 }}%; background-color: #8E5B62;"></div>
                    </div>
                    <div class="status-count" style="color: var(--text-dark);">{{ $jumlahSedangDisewa ?? 0 }} <span>pesanan</span></div>
                </div>

                <div class="status-row">
                    <div class="status-name">Menunggu Pemeriksaan</div>
                    <div class="status-track">
                        <div class="status-fill" style="width: {{ $persenPemeriksaan ?? 0 }}%; background-color: var(--warning-text);"></div>
                    </div>
                    <div class="status-count" style="color: var(--text-dark);">{{ $jumlahPemeriksaan ?? 0 }} <span>pesanan</span></div>
                </div>
            </div>
        </div>

        {{-- KOLOM KANAN: STOK AKHIR PEKAN & PENGINGAT PERSIAPAN (H-7) --}}
        <div class="col-12 col-lg-5 d-flex flex-column gap-3">
            <div class="card mb-0">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h6 fw-bold mb-0">Stok Akhir Pekan</h2>
                    <span style="font-size: 12px; font-weight: 600; color: var(--warning-text);">{{ $rentangAkhirPekan ?? '-' }}</span>
                </div>

                @forelse ($stokAkhirPekan ?? [] as $stok)
                    <div class="d-flex justify-content-between align-items-center mb-2" style="font-size: 13px;">
                        <span class="fw-semibold">{{ $stok->nama_produk }} <span class="fw-normal text-muted">(Fisik: {{ $stok->stok_fisik }})</span></span>
                        <span class="fw-semibold" style="color: var(--success-text);">{{ $stok->terpakai }} terpakai &bull; {{ $stok->sisa }} sisa</span>
                    </div>
                @empty
                    <p class="text-muted small mb-0">Data stok akhir pekan belum tersedia.</p>
                @endforelse
            </div>

            <div class="reminder-card flex-grow-1 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h2 class="h6 fw-bold mb-0">Pengingat Persiapan (H-7)</h2>
                        <span style="font-size: 12px; font-weight: 600; color: var(--primary);">Perlu Dihubungi</span>
                    </div>

                    @if (!empty($pengingatH7))
                        <p class="fw-semibold mb-1" style="font-size: 13px;">
                            {{ $pengingatH7->kode_pesanan }} &bull; {{ $pengingatH7->nama_pelanggan }} ({{ $pengingatH7->tanggal_acara }})
                        </p>
                        <p class="mb-3" style="font-size: 12px; color: var(--text-muted);">
                            {{ $pengingatH7->ringkasan_unit }}
                        </p>
                    @else
                        <p class="mb-3" style="font-size: 12px; color: var(--text-muted);">
                            Tidak ada jadwal persiapan H-7 dalam waktu dekat.
                        </p>
                    @endif
                </div>

                @if (!empty($pengingatH7))
                    <div>
                        <a href="https://wa.me/{{ $pengingatH7->no_whatsapp }}" target="_blank" class="btn-primary-custom" style="border-radius: 12px; padding: 8px 16px;">
                            <i data-lucide="message-square" size="15"></i>
                            <span>Konfirmasi via WhatsApp</span>
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- TABEL DAFTAR BOOKING TERBARU --}}
    <div class="table-card">
        <div class="table-card-header">
            <div>
                <h2 class="h6 fw-bold mb-1">Daftar Booking Terbaru</h2>
                <p class="page-subtitle">Diurutkan dari tanggal acara terdekat</p>
            </div>
            <a href="{{ url('/admin/pesanan') }}" class="text-decoration-none fw-semibold" style="font-size: 13px; color: var(--primary);">
                Lihat Semua Pesanan
            </a>
        </div>

        <div class="table-responsive">
            <table class="table tw-table">
                <thead>
                    <tr>
                        <th>Kode Booking</th>
                        <th>Pelanggan</th>
                        <th>Tanggal Acara</th>
                        <th>Ringkasan Unit</th>
                        <th>Total &amp; DP 20%</th>
                        <th>Status Pesanan</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($daftarBooking ?? [] as $booking)
                        <tr>
                            <td class="fw-semibold" style="color: var(--primary);">{{ $booking->kode_pesanan }}</td>
                            <td>
                                <div class="fw-semibold">{{ $booking->nama_pelanggan }}</div>
                                <div style="font-size: 12px; color: var(--text-muted);">{{ $booking->no_whatsapp }}</div>
                            </td>
                            <td class="fw-medium">{{ $booking->tanggal_acara }}</td>
                            <td style="max-width: 140px;">{{ $booking->ringkasan_unit }}</td>
                            <td>
                                <div class="fw-bold">Rp {{ number_format($booking->total_harga, 0, ',', '.') }}</div>
                                <div style="font-size: 12px; font-weight: 500; color: var(--text-muted);">{{ $booking->keterangan_dp }}</div>
                            </td>
                            <td>
                                <span class="status-pill" style="background-color: var(--primary-soft); color: var(--primary);">
                                    {{ $booking->status_pesanan }}
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="{{ url('/admin/pesanan/' . $booking->id) }}" class="text-decoration-none fw-semibold" style="color: var(--primary);">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4" style="color: var(--text-muted);">
                                Belum ada data booking masuk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection