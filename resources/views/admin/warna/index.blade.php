@extends('layouts.admin')

@section('title', 'Manajemen Pilihan Warna')

@section('content')
@php
    $isEdit = !empty($editWarna);
    $formAction = $isEdit
        ? route('admin.warna.update', $editWarna->id_warna)
        : route('admin.warna.store');

    // Helper sederhana untuk pratinjau titik warna berdasarkan nama warna
    $getSwatchColor = function (string $nama): string {
        $key = strtolower($nama);
        $map = [
            'dusty pink' => '#D8A1A8',
            'pink' => '#E8B4BC',
            'blush' => '#ECC5C0',
            'peach' => '#F2C1A6',
            'sage' => '#9CAF98',
            'hijau' => '#7FA07A',
            'ivory' => '#F5EFE0',
            'cream' => '#EFE4CE',
            'krem' => '#EFE4CE',
            'champagne' => '#E8D7BE',
            'putih' => '#FFFFFF',
            'white' => '#FFFFFF',
            'gold' => '#D4AF37',
            'emas' => '#D4AF37',
            'maroon' => '#6D4349',
            'merah' => '#B94A48',
            'terracotta' => '#C66B53',
            'cokelat' => '#8D6E63',
            'lilac' => '#C4B0D4',
            'ungu' => '#9B7EB5',
            'navy' => '#2C3E50',
            'biru' => '#7FA6C9',
            'kuning' => '#E6C86E',
            'abu' => '#B0B0B0',
            'hitam' => '#2D2424',
        ];

        foreach ($map as $kata => $hex) {
            if (str_contains($key, $kata)) {
                return $hex;
            }
        }

        return '#DFC4C8';
    };
@endphp

{{-- HEADER HALAMAN --}}
<div class="page-header align-items-center flex-wrap gap-3">
    <div>
        <h1 class="page-title">Pilihan Warna Dekorasi</h1>
        <p class="page-subtitle">Kelola opsi warna bunga artificial dan kain dekorasi yang tampil saat pelanggan booking</p>
    </div>
    <div>
        <a href="{{ route('admin.produk.index') }}" class="btn-outline-custom">
            <i data-lucide="arrow-left" size="16"></i>
            <span>Kembali ke Produk &amp; Stok</span>
        </a>
    </div>
</div>

{{-- NOTIFIKASI --}}
@if(session('success'))
    <div class="tw-alert tw-alert-success">{{ session('success') }}</div>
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

<div class="row g-4">
    {{-- KOLOM KIRI: FILTER & DAFTAR WARNA --}}
    <div class="col-lg-8">
        <div class="filter-card">
            <form action="{{ route('admin.warna.index') }}" method="GET" class="justify-content-between">
                <div class="search-input-wrap" style="max-width: 260px;">
                    <i data-lucide="search"></i>
                    <input
                        type="text"
                        name="q"
                        value="{{ $search }}"
                        class="tw-input"
                        placeholder="Cari nama warna..."
                    >
                </div>

                <div class="status-tabs mb-0">
                    <a href="{{ route('admin.warna.index', ['q' => $search, 'jenis' => 'semua', 'status' => $status]) }}"
                       class="status-tab {{ $jenis === 'semua' ? 'active' : '' }}">
                        Semua ({{ $totalSemua }})
                    </a>
                    <a href="{{ route('admin.warna.index', ['q' => $search, 'jenis' => 'bunga', 'status' => $status]) }}"
                       class="status-tab {{ $jenis === 'bunga' ? 'active' : '' }}">
                        Bunga ({{ $totalBunga }})
                    </a>
                    <a href="{{ route('admin.warna.index', ['q' => $search, 'jenis' => 'kain', 'status' => $status]) }}"
                       class="status-tab {{ $jenis === 'kain' ? 'active' : '' }}">
                        Kain ({{ $totalKain }})
                    </a>
                </div>

                <div>
                    <input type="hidden" name="jenis" value="{{ $jenis }}">
                    <select name="status" onchange="this.form.submit()" class="tw-select" style="border-radius: 999px; font-weight: 600;">
                        <option value="semua" {{ $status === 'semua' ? 'selected' : '' }}>Status: Semua</option>
                        <option value="aktif" {{ $status === 'aktif' ? 'selected' : '' }}>Status: Aktif</option>
                        <option value="nonaktif" {{ $status === 'nonaktif' ? 'selected' : '' }}>Status: Nonaktif</option>
                    </select>
                </div>
            </form>
        </div>

        <div class="table-card">
            <div class="table-responsive">
                <table class="tw-table">
                    <thead>
                        <tr>
                            <th style="width: 40%;">Nama Warna</th>
                            <th style="width: 26%;">Kategori Opsi</th>
                            <th style="width: 18%;">Status</th>
                            <th style="width: 16%; text-align: right;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($daftarWarna as $item)
                            @php
                                $sedangDiedit = $isEdit && (int) $editWarna->id_warna === (int) $item->id_warna;
                            @endphp
                            <tr style="{{ $sedangDiedit ? 'background-color: var(--bg-main);' : '' }}">
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <span style="width: 22px; height: 22px; border-radius: 50%; background-color: {{ $getSwatchColor($item->nama_warna) }}; border: 1px solid var(--border-color); flex-shrink: 0;"></span>
                                        <span style="font-weight: 700; font-size: 14px; color: var(--text-dark);">
                                            {{ $item->nama_warna }}
                                        </span>
                                    </div>
                                </td>
                                <td style="font-weight: 600;">
                                    {{ $item->jenis_warna === 'bunga' ? 'Warna Bunga' : 'Warna Kain' }}
                                </td>
                                <td>
                                    @if($item->status === 'aktif')
                                        <span class="status-pill status-success">Aktif</span>
                                    @else
                                        <span class="status-pill status-neutral">Nonaktif</span>
                                    @endif
                                </td>
                                <td style="text-align: right;">
                                    <div class="d-inline-flex align-items-center justify-content-end gap-3">
                                        <a href="{{ route('admin.warna.index', ['q' => $search, 'jenis' => $jenis, 'status' => $status, 'edit' => $item->id_warna]) }}"
                                           style="font-weight: 700; font-size: 13px; color: var(--primary); text-decoration: none;">
                                            Ubah
                                        </a>

                                        <form action="{{ route('admin.warna.destroy', $item->id_warna) }}"
                                              method="POST"
                                              class="d-inline m-0"
                                              onsubmit="return confirm('Yakin ingin menghapus warna {{ addslashes($item->nama_warna) }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    title="Hapus Warna"
                                                    style="background: none; border: none; padding: 0; color: #b94a48; cursor: pointer; display: inline-flex; align-items: center;">
                                                <i data-lucide="trash-2" size="16"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-5">
                                    <div style="font-weight: 700; color: var(--text-dark); margin-bottom: 4px;">
                                        Belum Ada Data Warna
                                    </div>
                                    <p class="mb-0" style="font-size: 13px; color: var(--text-muted);">
                                        Tambahkan pilihan warna bunga atau kain melalui formulir di samping.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="table-card-footer">
                <span>Hidden Box memakai Warna Bunga &amp; Kain, sedangkan Crystal Box hanya memakai Warna Bunga.</span>
            </div>
        </div>
    </div>

    {{-- KOLOM KANAN: FORM TAMBAH / UBAH WARNA --}}
    <div class="col-lg-4">
        <div class="card">
            <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                <div>
                    <div style="font-size: 11px; font-weight: 700; letter-spacing: 0.7px; color: var(--primary); text-transform: uppercase;">
                        Formulir Warna
                    </div>
                    <h4 class="mb-0" style="font-size: 18px; font-weight: 700; color: var(--text-dark);">
                        {{ $isEdit ? 'Ubah Pilihan Warna' : 'Tambah Warna Baru' }}
                    </h4>
                </div>
                <span class="status-pill status-primary">
                    {{ $isEdit ? 'Mode: Ubah' : 'Mode: Tambah' }}
                </span>
            </div>

            <form action="{{ $formAction }}" method="POST">
                @csrf
                @if($isEdit)
                    @method('PUT')
                @endif

                <div class="mb-3">
                    <label for="jenis_warna" class="tw-label">Kategori Opsi *</label>
                    <select id="jenis_warna" name="jenis_warna" class="tw-select w-100" required>
                        <option value="bunga" {{ old('jenis_warna', $editWarna->jenis_warna ?? 'bunga') === 'bunga' ? 'selected' : '' }}>
                            Warna Bunga (Hidden &amp; Crystal Box)
                        </option>
                        <option value="kain" {{ old('jenis_warna', $editWarna->jenis_warna ?? '') === 'kain' ? 'selected' : '' }}>
                            Warna Kain (Khusus Hidden Box)
                        </option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="nama_warna" class="tw-label">Nama Warna *</label>
                    <input
                        type="text"
                        id="nama_warna"
                        name="nama_warna"
                        value="{{ old('nama_warna', $editWarna->nama_warna ?? '') }}"
                        class="tw-input w-100"
                        placeholder="Contoh: Dusty Pink, Sage Green, Ivory"
                        maxlength="50"
                        required
                    >
                </div>

                <div class="mb-4">
                    <label for="status" class="tw-label">Status Tampil *</label>
                    <select id="status" name="status" class="tw-select w-100" required>
                        <option value="aktif" {{ old('status', $editWarna->status ?? 'aktif') === 'aktif' ? 'selected' : '' }}>
                            Aktif (Tampil di Form Booking)
                        </option>
                        <option value="nonaktif" {{ old('status', $editWarna->status ?? '') === 'nonaktif' ? 'selected' : '' }}>
                            Nonaktif (Stok Bahan Habis)
                        </option>
                    </select>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn-primary-custom w-100" style="padding: 12px 20px;">
                        {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Pilihan Warna' }}
                    </button>

                    @if($isEdit)
                        <a href="{{ route('admin.warna.index', ['q' => $search, 'jenis' => $jenis, 'status' => $status]) }}"
                           class="btn-outline-custom w-100">
                            Batal Ubah
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>
</div>
@endsection