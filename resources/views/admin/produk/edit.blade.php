@extends('layouts.admin')

@section('title', 'Ubah Data Produk')

@section('content')
@php
    $fotoUrl = null;
    if (!empty($produk->foto_produk)) {
        $fotoUrl = str_starts_with($produk->foto_produk, 'http')
            ? $produk->foto_produk
            : asset('storage/' . ltrim($produk->foto_produk, '/'));
    }
@endphp

<div class="page-header align-items-center flex-wrap gap-3">
    <div>
        <h1 class="page-title">Ubah Data Produk</h1>
        <p class="page-subtitle">Perbarui informasi katalog, harga sewa, status tampil, atau stok fisik studio</p>
    </div>
    <div>
        <a href="{{ route('admin.produk.index') }}" class="btn-outline-custom">
            <i data-lucide="arrow-left" size="16"></i>
            <span>Kembali ke Daftar Produk</span>
        </a>
    </div>
</div>

@if($errors->any())
    <div class="tw-alert tw-alert-danger">
        <ul class="mb-0 ps-3">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card">
    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-4">
        <div>
            <div style="font-size: 11.5px; font-weight: 700; letter-spacing: 0.7px; color: var(--primary); text-transform: uppercase;">
                Formulir Produk
            </div>
            <h4 class="mb-0" style="font-size: 20px; font-weight: 700; color: var(--text-dark);">
                Ubah Data Produk
            </h4>
        </div>
        <span class="status-pill status-primary">Mode: Ubah Produk</span>
    </div>

    <form action="{{ route('admin.produk.update', $produk->id_produk) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="mb-3">
                    <label for="nama_produk" class="tw-label">Nama Produk *</label>
                    <input
                        type="text"
                        id="nama_produk"
                        name="nama_produk"
                        value="{{ old('nama_produk', $produk->nama_produk) }}"
                        class="tw-input w-100"
                        required
                    >
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="jenis" class="tw-label">Jenis Kategori *</label>
                        <select id="jenis" name="jenis" class="tw-select w-100" required>
                            <option value="hidden_box" {{ old('jenis', $produk->jenis) === 'hidden_box' ? 'selected' : '' }}>
                                Hidden Box (Warna Bunga &amp; Kain)
                            </option>
                            <option value="crystal_box" {{ old('jenis', $produk->jenis) === 'crystal_box' ? 'selected' : '' }}>
                                Crystal Box (Warna Bunga Saja)
                            </option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="status_produk" class="tw-label">Status Produk *</label>
                        <select id="status_produk" name="status_produk" class="tw-select w-100" required>
                            <option value="aktif" {{ old('status_produk', $produk->status_produk) === 'aktif' ? 'selected' : '' }}>
                                Aktif (Tampil di Katalog)
                            </option>
                            <option value="nonaktif" {{ old('status_produk', $produk->status_produk) === 'nonaktif' ? 'selected' : '' }}>
                                Nonaktif (Sembunyikan dari Katalog)
                            </option>
                        </select>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="harga_sewa" class="tw-label">Harga Sewa / Acara (Rp) *</label>
                        <input
                            type="number"
                            id="harga_sewa"
                            name="harga_sewa"
                            value="{{ old('harga_sewa', (int) $produk->harga_sewa) }}"
                            min="0"
                            step="1000"
                            class="tw-input w-100"
                            required
                        >
                    </div>
                    <div class="col-md-6">
                        <label for="stok_fisik" class="tw-label">Stok Fisik (Unit) *</label>
                        <input
                            type="number"
                            id="stok_fisik"
                            name="stok_fisik"
                            value="{{ old('stok_fisik', $produk->stok_fisik) }}"
                            min="{{ $minStok }}"
                            class="tw-input w-100"
                            required
                        >
                        @if($minStok > 0)
                            <div style="font-size: 11.5px; color: var(--text-muted); margin-top: 5px;">
                                Minimal {{ $minStok }} unit (alokasi terbesar pesanan aktif mendatang).
                            </div>
                        @endif
                    </div>
                </div>

                <div>
                    <label for="deskripsi" class="tw-label">Deskripsi Produk</label>
                    <textarea
                        id="deskripsi"
                        name="deskripsi"
                        rows="4"
                        class="tw-textarea"
                        placeholder="Tuliskan detail bahan box, ukuran, atau hiasan bunga..."
                    >{{ old('deskripsi', $produk->deskripsi) }}</textarea>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="tw-inset-box h-100 d-flex flex-column justify-content-between" style="border-radius: 20px;">
                    <div>
                        <label class="tw-label mb-2">Foto Produk *</label>
                        <div class="prod-photo-preview mb-2">
                            <img id="previewImg"
                                 src="{{ $fotoUrl ?? '' }}"
                                 alt="{{ $produk->nama_produk }}"
                                 style="{{ $fotoUrl ? 'display: block;' : 'display: none;' }}">
                            <div id="previewPlaceholder" class="text-center px-3" style="color: var(--text-muted); font-size: 12.5px; {{ $fotoUrl ? 'display: none;' : '' }}">
                                <i data-lucide="image" size="28" class="mb-2" style="color: var(--primary);"></i>
                                <div>Belum ada foto produk</div>
                            </div>
                        </div>
                        <div style="font-size: 11.5px; color: var(--text-muted); margin-bottom: 12px;">
                            Format JPG, PNG, atau WebP &bull; Maks. 2 MB
                        </div>

                        <input
                            type="file"
                            id="foto_produk"
                            name="foto_produk"
                            accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                            class="d-none"
                        >
                        <label for="foto_produk" class="btn-outline-custom w-100">
                            <i data-lucide="upload" size="15"></i>
                            <span>Ganti Foto Produk</span>
                        </label>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn-primary-custom w-100" style="padding: 13px 20px; font-size: 14px;">
                            Simpan Data Produk
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
document.getElementById('foto_produk').addEventListener('change', function (e) {
    const file = e.target.files[0];
    if (!file) return;

    const reader = new FileReader();
    reader.onload = function (event) {
        const img = document.getElementById('previewImg');
        const placeholder = document.getElementById('previewPlaceholder');
        img.src = event.target.result;
        img.style.display = 'block';
        if (placeholder) placeholder.style.display = 'none';
    };
    reader.readAsDataURL(file);
});
</script>
@endsection