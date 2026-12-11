@extends('layouts.admin')

@section('title', 'Manajemen Produk & Stok')

@section('content')
    <div class="page-header align-items-center flex-wrap gap-3">
        <div>
            <h1 class="page-title">Manajemen Produk &amp; Stok</h1>
            <p class="page-subtitle">Kelola katalog Hidden Box dan Crystal Box serta stok fisik studio</p>
        </div>
        <div>
            <a href="{{ route('admin.produk.create') }}" class="btn-primary-custom">
                <i data-lucide="plus" size="17"></i>
                <span>Tambah Produk</span>
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="tw-alert tw-alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="tw-alert tw-alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="filter-card">
        <form action="{{ route('admin.produk.index') }}" method="GET" class="justify-content-between">
            <div class="search-input-wrap" style="max-width: 340px;">
                <i data-lucide="search"></i>
                <input
                    type="text"
                    name="q"
                    value="{{ $search }}"
                    class="tw-input"
                    placeholder="Cari nama produk seserahan..."
                >
            </div>

            <div class="status-tabs mb-0">
                <a href="{{ route('admin.produk.index', ['q' => $search, 'jenis' => 'semua', 'status' => $status]) }}"
                class="status-tab {{ $jenis === 'semua' ? 'active' : '' }}">
                    Semua ({{ $totalSemua }})
                </a>
                <a href="{{ route('admin.produk.index', ['q' => $search, 'jenis' => 'hidden_box', 'status' => $status]) }}"
                class="status-tab {{ $jenis === 'hidden_box' ? 'active' : '' }}">
                    Hidden Box
                </a>
                <a href="{{ route('admin.produk.index', ['q' => $search, 'jenis' => 'crystal_box', 'status' => $status]) }}"
                class="status-tab {{ $jenis === 'crystal_box' ? 'active' : '' }}">
                    Crystal Box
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
                        <th style="width: 31%;">Produk</th>
                        <th style="width: 13%;">Kategori</th>
                        <th style="width: 17%;">Opsi Dekorasi</th>
                        <th style="width: 13%;">Harga Sewa</th>
                        <th style="width: 10%;">Stok Fisik</th>
                        <th style="width: 7%;">Status</th>
                        <th style="width: 9%; text-align: right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($produk as $item)
                        @php
                            $fotoUrl = null;
                            if (!empty($item->foto_produk)) {
                                $fotoUrl = str_starts_with($item->foto_produk, 'http')
                                    ? $item->foto_produk
                                    : asset('storage/' . ltrim($item->foto_produk, '/'));
                            }
                        @endphp
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="prod-thumb">
                                        @if($fotoUrl)
                                            <img src="{{ $fotoUrl }}" alt="{{ $item->nama_produk }}">
                                        @else
                                            <i data-lucide="image" size="20" style="color: var(--text-muted);"></i>
                                        @endif
                                    </div>
                                    <div>
                                        <div style="font-weight: 700; font-size: 14.5px; color: var(--text-dark); line-height: 1.3;">
                                            {{ $item->nama_produk }}
                                        </div>
                                        <div style="font-size: 12px; color: var(--text-muted); margin-top: 3px; max-width: 240px;">
                                            {{ \Illuminate\Support\Str::limit($item->deskripsi ?: 'Belum ada deskripsi produk.', 60) }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td style="font-weight: 600;">
                                {{ $item->jenis === 'hidden_box' ? 'Hidden Box' : 'Crystal Box' }}
                            </td>
                            <td style="color: var(--text-muted); line-height: 1.35;">
                                {{ $item->jenis === 'hidden_box' ? 'Warna Bunga & Kain' : 'Warna Bunga Saja' }}
                            </td>
                            <td style="font-weight: 700; color: var(--primary);">
                                Rp {{ number_format($item->harga_sewa, 0, ',', '.') }}
                            </td>
                            <td style="font-weight: 700;">
                                {{ $item->stok_fisik }} unit
                            </td>
                            <td>
                                @if($item->status_produk === 'aktif')
                                    <span class="status-pill status-success">Aktif</span>
                                @else
                                    <span class="status-pill status-neutral">Nonaktif</span>
                                @endif
                            </td>
                            <td style="text-align: right;">
                                <div class="d-inline-flex align-items-center justify-content-end gap-3">
                                    <a href="{{ route('admin.produk.edit', $item->id_produk) }}"
                                       style="font-weight: 700; font-size: 13px; color: var(--primary); text-decoration: none;">
                                        Ubah
                                    </a>

                                    <form action="{{ route('admin.produk.destroy', $item->id_produk) }}"
                                          method="POST"
                                          class="d-inline m-0"
                                          onsubmit="return confirm('Yakin ingin menghapus produk {{ addslashes($item->nama_produk) }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                title="Hapus Produk"
                                                style="background: none; border: none; padding: 0; color: #b94a48; cursor: pointer; display: inline-flex; align-items: center;">
                                            <i data-lucide="trash-2" size="16"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <div style="font-weight: 700; color: var(--text-dark); margin-bottom: 4px;">
                                    Belum Ada Produk Ditemukan
                                </div>
                                <p class="mb-3" style="font-size: 13px; color: var(--text-muted);">
                                    Tambahkan katalog Hidden Box atau Crystal Box terlebih dahulu.
                                </p>
                                <a href="{{ route('admin.produk.create') }}" class="btn-primary-custom">
                                    + Tambah Produk Baru
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="table-card-footer">
            <span>Catatan PRD: Produk yang sudah pernah dipesan tidak dapat dihapus, hanya dapat dinonaktifkan. Perubahan harga tidak mengubah pesanan lama.</span>
        </div>
    </div>
@endsection