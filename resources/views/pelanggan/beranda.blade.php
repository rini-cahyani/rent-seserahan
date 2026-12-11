@extends('layouts.pelanggan')

@section('title', 'Beranda - TwinsArt')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/katalog.css') }}">
@endpush

@section('content')

@php
    $katalogJenis1 = [
        [
            'banner' => 'Hidden Box',
            'gambar' => asset('image/HiddenBox_1.jpeg')
        ],
        [
            'banner' => 'Hidden Box',
            'gambar' => asset('image/HiddenBox_2.jpeg')
        ],
        [
            'banner' => 'Hidden Box',
            'gambar' => asset('image/HiddenBox_3.jpeg')
        ],
        [
            'banner' => 'Hidden Box',
            'gambar' => asset('image/HiddenBox_4.jpeg')
        ],
        [
            'banner' => 'Hidden Box',
            'gambar' => asset('image/HiddenBox_5.jpeg')
        ],
        [
            'banner' => 'Hidden Box',
            'gambar' => asset('image/HiddenBox_6.jpeg')
        ],
    ];

    $katalogJenis2 = [
        [
            'banner' => 'Crystal Box',
            'gambar' => asset('image/CrystalBox_1.jpeg')
        ],
        [
            'banner' => 'Crystal Box',
            'gambar' => asset('image/CrystalBox_2.jpeg')
        ],
        [
            'banner' => 'Crystal Box',
            'gambar' => asset('image/CrystalBox_3.jpeg')
        ],
        [
            'banner' => 'Crystal Box',
            'gambar' => asset('image/CrystalBox_4.jpeg')
        ],
        [
            'banner' => 'Crystal Box',
            'gambar' => asset('image/CrystalBox_5.jpeg')
        ],
        [
            'banner' => 'Crystal Box',
            'gambar' => asset('image/CrystalBox_6.jpeg')
        ],
    ];
@endphp

    <!-- HERO -->
    <section id="beranda" class="hero-section">
        <div class="container">
            <div class="row align-items-center min-vh-75">
                <div class="col-lg-7 hero-content">
                    <span class="hero-label">
                        PENYEWAAN SESERAHAN
                    </span>

                    <h1>
                        Hadirkan Keindahan
                        <span>Di Hari Bahagiamu</span>
                    </h1>

                    <p>
                        Wujudkan momen istimewa dengan pilihan
                        seserahan yang elegan dan berkesan bersama TwinsArt.
                    </p>

                    <div class="d-flex flex-wrap gap-3">
                        <a href="#katalog" class="btn btn-primary-custom">
                            Lihat Katalog
                        </a>

                        <a href="{{ url('/booking') }}" class="btn btn-outline-custom">
                            Mulai Booking
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- TENTANG KAMI -->
    <section class="about-section section-padding">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <img
                        src="{{ asset('image/TentangKami.JPEG') }}"
                        alt="Dekorasi pernikahan"
                        class="img-fluid about-image">
                </div>

                <div class="col-lg-6">
                    <span class="section-label">TENTANG KAMI</span>

                    <h2 class="section-title">
                        Hadirkan Keindahan di Hari Spesialmu
                    </h2>

                    <p class="section-description">
                        TwinsArt menyediakan layanan penyewaan seserahan
                        dengan desain yang elegan dan menarik untuk
                        melengkapi momen spesialmu.
                    </p>

                    <p class="section-description">
                        Kami menghadirkan pilihan box seserahan yang dapat
                        disesuaikan dengan kebutuhan acara, sehingga
                        persiapan hari istimewa menjadi lebih praktis.
                    </p>

                    <a href="#katalog" class="text-link">
                        Lihat koleksi kami
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>


    <!-- KATALOG SESERAHAN (2 JENIS SLIDER) -->
    <div id="katalog" class="bg-light border-top border-bottom">
        <!-- HEADER KATALOG -->
        <section class="pt-5 pb-3">
            <div class="container text-center">
                <span class="section-label">KOLEKSI KAMI </span>
                <h2 class="section-title mb-2">Katalog Seserahan TwinsArt</h2>
                <p class="section-description mx-auto mb-0" style="max-width: 600px;">
                    Geser untuk melihat berbagai pilihan seserahan.
                </p>
            </div>
        </section>

        <!-- JENIS 1: HIDDEN BOX -->
        <section class="py-4">
            <div class="container">
                <div class="d-flex justify-content-between align-items-end mb-4">
                    <div>
                        <span class="section-label">JENIS 01</span>
                        <h3 class="section-title mb-1">Hidden Box</h3>
                        <div class="d-flex flex-wrap align-items-center gap-3">
                            <p class="text-muted small mb-0">Box seserahan dengan dekorasi bunga artificial dan kain dekorasi.</p>
                            <a href="{{ url('/booking') }}" class="btn btn-primary-custom btn-sm">
                                Booking
                            </a>
                        </div>
                    </div>

                    <!-- Tombol Geser Kiri & Kanan -->
                    <div class="d-flex gap-2">
                        <button type="button" class="slider-nav-btn" onclick="geserSlider('sliderJenis1', -1)" aria-label="Geser Kiri">
                            <i class="bi bi-chevron-left"></i>
                        </button>
                        <button type="button" class="slider-nav-btn" onclick="geserSlider('sliderJenis1', 1)" aria-label="Geser Kanan">
                            <i class="bi bi-chevron-right"></i>
                        </button>
                    </div>
                </div>

                <div class="catalog-slider-wrapper">
                    <div class="catalog-slider" id="sliderJenis1">
                        @foreach($katalogJenis1 as $item)
                        <div class="catalog-slide-item">
                            <div class="card product-card shadow-sm overflow-hidden"
                                 onclick="bukaPreviewFoto('{{ $item['gambar'] }}', '{{ $item['banner'] }}')"
                                 role="button"
                                 style="cursor: pointer;">
                                <div class="position-relative">
                                    <img src="{{ $item['gambar'] }}" class="product-card-img" alt="{{ $item['banner'] }}">
                                    <span class="badge bg-white text-dark position-absolute top-0 start-0 m-3 shadow-sm">
                                        {{ $item['banner'] }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        <!-- JENIS 2: CRYSTAL BOX -->
        <section class="pt-3 pb-5">
            <div class="container">
                <div class="d-flex justify-content-between align-items-end mb-4">
                    <div>
                        <span class="section-label">JENIS 02</span>
                        <h3 class="section-title mb-1">Crystal Box</h3>
                        <div class="d-flex flex-wrap align-items-center gap-3">
                            <p class="text-muted small mb-0">Box seserahan dengan desain transparan.</p>
                            <a href="{{ url('/booking') }}" class="btn btn-primary-custom btn-sm">
                                Booking
                            </a>
                        </div>
                    </div>

                    <!-- Tombol Geser Kiri & Kanan -->
                    <div class="d-flex gap-2">
                        <button type="button" class="slider-nav-btn" onclick="geserSlider('sliderJenis2', -1)" aria-label="Geser Kiri">
                            <i class="bi bi-chevron-left"></i>
                        </button>
                        <button type="button" class="slider-nav-btn" onclick="geserSlider('sliderJenis2', 1)" aria-label="Geser Kanan">
                            <i class="bi bi-chevron-right"></i>
                        </button>
                    </div>
                </div>

                <div class="catalog-slider-wrapper">
                    <div class="catalog-slider" id="sliderJenis2">
                        @foreach($katalogJenis2 as $item)
                        <div class="catalog-slide-item">
                            <div class="card product-card shadow-sm overflow-hidden"
                                 onclick="bukaPreviewFoto('{{ $item['gambar'] }}', '{{ $item['banner'] }}')"
                                 role="button"
                                 style="cursor: pointer;">
                                <div class="position-relative">
                                    <img src="{{ $item['gambar'] }}" class="product-card-img" alt="{{ $item['banner'] }}">
                                    <span class="badge bg-white text-dark position-absolute top-0 start-0 m-3 shadow-sm">
                                        {{ $item['banner'] }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- INFORMASI PENYEWAAN -->
    <section id="informasi" class="info-section section-padding">
        <div class="container">
            <div class="section-heading">
                <span class="section-label">TENTANG PENYEWAAN</span>
                <h2 class="section-title">Informasi Penyewaan</h2>
                <p class="section-description">
                    Perhatikan beberapa ketentuan sebelum melakukan booking.
                </p>
            </div>

            <div class="row g-4">
                <div class="col-md-6 col-lg-4">
                    <div class="info-card h-100">
                        <i class="bi bi-wallet2"></i>
                        <h5>Uang Muka (DP)</h5>
                        <p>DP sebesar 20% dibayarkan maksimal 48 jam setelah konfirmasi booking.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="info-card h-100">
                        <i class="bi bi-calendar-check"></i>
                        <h5>Pelunasan</h5>
                        <p>Pelunasan dilakukan sebelum pengambilan produk pada H-1 acara.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="info-card h-100">
                        <i class="bi bi-box-seam"></i>
                        <h5>Pengambilan</h5>
                        <p>Produk dapat diambil pada H-1 sesuai jadwal yang telah disepakati.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="info-card h-100">
                        <i class="bi bi-arrow-return-left"></i>
                        <h5>Pengembalian</h5>
                        <p>Produk dikembalikan paling lambat H+2 setelah acara.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="info-card h-100">
                        <i class="bi bi-tags"></i>
                        <h5>Harga Sewa</h5>
                        <p>Harga dihitung per unit berdasarkan periode akhir pekan atau acara.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="info-card h-100">
                        <i class="bi bi-boxes"></i>
                        <h5>Ketersediaan Produk</h5>
                        <p>Stok menyesuaikan tanggal acara dan ketersediaan produk.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- MODAL PREVIEW FOTO -->
    <div class="modal fade" id="modalPreviewFoto" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content bg-transparent border-0">
                <div class="modal-body p-0 position-relative text-center">
                    <button type="button"
                            class="btn-close btn-close-white position-absolute top-0 end-0 m-3 p-2 bg-dark bg-opacity-75 rounded-circle"
                            data-bs-dismiss="modal"
                            aria-label="Tutup"
                            style="z-index: 10;">
                    </button>

                    <span id="previewBadge" class="badge bg-white text-dark position-absolute top-0 start-0 m-3 shadow"></span>

                    <img id="previewGambar"
                         src=""
                         alt="Preview Seserahan"
                         class="img-fluid rounded-3 shadow-lg"
                         style="max-height: 85vh; width: auto; object-fit: contain;">
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script src="{{ asset('js/katalog.js') }}"></script>
@endpush