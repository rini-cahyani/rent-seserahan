@extends('layouts.pelanggan')

@section('title', 'Beranda - TwinsArt')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/katalog.css') }}">
@endpush

@section('content')

@php
    // Data statis (contoh) untuk 2 jenis seserahan, masing-masing 6 item
    $katalogJenis1 = [
        [
            'id' => 101,
            'nama' => 'Royal Gold Akrilik (6 Box)',
            'harga' => 350000,
            'isi' => '6 Box Akrilik Full + Alas Bludru Cream + Bunga Artificial',
            'gambar' => 'https://images.unsplash.com/photo-1515934751635-c81c6bc9a2d8?w=600'
        ],
        [
            'id' => 102,
            'nama' => 'Crystal Clear Akrilik (5 Box)',
            'harga' => 300000,
            'isi' => '5 Box Akrilik Bening + Tray Putih + Pita Satin',
            'gambar' => 'https://images.unsplash.com/photo-1511285560929-80b456fea0bc?w=600'
        ],
        [
            'id' => 103,
            'nama' => 'Blush Rose Akrilik (6 Box)',
            'harga' => 365000,
            'isi' => '6 Box Akrilik + Rangkaian Bunga Nuansa Dusty Pink',
            'gambar' => 'https://images.unsplash.com/photo-1520854221256-17451cc331bf?w=600'
        ],
        [
            'id' => 104,
            'nama' => 'Sage Elegance Akrilik (7 Box)',
            'harga' => 410000,
            'isi' => '7 Box Akrilik Premium + Bunga Tema Sage Green & Putih',
            'gambar' => 'https://images.unsplash.com/photo-1519741497674-611481863552?w=600'
        ],
        [
            'id' => 105,
            'nama' => 'Terrarium Ring & Mahar Set',
            'harga' => 150000,
            'isi' => '2 Box Kaca List Kuningan Khusus Cincin & Logam Mulia',
            'gambar' => 'https://images.unsplash.com/photo-1544078751-58fee2d8a03b?w=600'
        ],
        [
            'id' => 106,
            'nama' => 'Luxury Mirror Akrilik (6 Box)',
            'harga' => 385000,
            'isi' => '6 Box Akrilik dengan Alas Cermin Gold + Jasa Hias',
            'gambar' => 'https://images.unsplash.com/photo-1523438885200-e635ba2c371e?w=600'
        ],
    ];

    $katalogJenis2 = [
        [
            'id' => 201,
            'nama' => 'Garden Pink',
            'harga' => 275000,
            'isi' => '5 Tray Kayu Jati + Tutup Mika Tebal + Dried Flower',
            'gambar' => 'https://images.unsplash.com/photo-1519225421980-715cb0215aed?w=600'
        ],
        [
            'id' => 202,
            'nama' => 'Klasik Rotan Putih (6 Box)',
            'harga' => 250000,
            'isi' => '6 Keranjang Rotan Putih + Tutup Mika + Bunga Pastel',
            'gambar' => 'https://images.unsplash.com/photo-1522673607200-164d1b6ce486?w=600'
        ],
        [
            'id' => 203,
            'nama' => 'Natural Rotan Anyam (5 Box)',
            'harga' => 235000,
            'isi' => '5 Box Rotan Cokelat Natural + Renda & Bunga Kering',
            'gambar' => 'https://images.unsplash.com/photo-1465495976277-4387d4b0b4c6?w=600'
        ],
        [
            'id' => 204,
            'nama' => 'Boho Chic Kayu Pinus (6 Box)',
            'harga' => 290000,
            'isi' => '6 Box Kayu Pinus + Dekorasi Pampas & Terracotta',
            'gambar' => 'https://images.unsplash.com/photo-1507504031003-b417219a0fde?w=600'
        ],
        [
            'id' => 205,
            'nama' => 'Vintage Lace Rotan (4 Box)',
            'harga' => 210000,
            'isi' => '4 Keranjang Rotan + Alas Kain Renda + Tutup Mika',
            'gambar' => 'https://images.unsplash.com/photo-1529636798458-92182e662485?w=600'
        ],
        [
            'id' => 206,
            'nama' => 'Javanese Wood Tray (6 Box)',
            'harga' => 310000,
            'isi' => '6 Tray Kayu Ukir Klasik + Tutup Mika + Bunga Melati',
            'gambar' => 'https://images.unsplash.com/photo-1515934751635-c81c6bc9a2d8?w=600'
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
                    Geser untuk menjelajahi berbagai pilihan paket box seserahan. Seluruh paket sudah termasuk jasa rangkai dan hias bunga.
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
                        <p class="text-muted small mb-0">Box seserahan dengan dekorasi bunga artificial dan kain dekorasi. (Geser untuk melihat berdasarkan tema)</p>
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
                            <div class="card product-card h-100 shadow-sm">
                                <div class="position-relative">
                                    <img src="{{ $item['gambar'] }}" class="product-card-img" alt="{{ $item['nama'] }}">
                                    <span class="badge bg-white text-dark position-absolute top-0 start-0 m-3 shadow-sm">
                                        Hidden Box
                                    </span>
                                </div>
                                <div class="card-body d-flex flex-column p-4">
                                    <h5 class="fw-semibold mb-2">{{ $item['nama'] }}</h5>
                                    <p class="text-muted small mb-3 flex-grow-1">{{ $item['isi'] }}</p>

                                    <div class="border-top pt-3">
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <span class="text-muted small">Harga Sewa</span>
                                            <span class="fw-bold fs-6 text-dark">
                                                Rp {{ number_format($item['harga'], 0, ',', '.') }} <small class="text-muted fw-normal">/ 3 hari</small>
                                            </span>
                                        </div>
                                        <div class="d-flex gap-2">
                                            <a href="{{ url('/produk/' . $item['id']) }}" class="btn btn-outline-custom btn-sm flex-fill">
                                                Detail
                                            </a>
                                            <a href="{{ url('/booking?paket=' . urlencode($item['nama'])) }}" class="btn btn-primary-custom btn-sm flex-fill">
                                                Booking
                                            </a>
                                        </div>
                                    </div>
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
                        <p class="text-muted small mb-0">Box seserahan dengan desain transparan. (Geser untuk melihat berdasarkan tema)</p>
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
                            <div class="card product-card h-100 shadow-sm">
                                <div class="position-relative">
                                    <img src="{{ $item['gambar'] }}" class="product-card-img" alt="{{ $item['nama'] }}">
                                    <span class="badge bg-white text-dark position-absolute top-0 start-0 m-3 shadow-sm">
                                        Crystal Box
                                    </span>
                                </div>
                                <div class="card-body d-flex flex-column p-4">
                                    <h5 class="fw-semibold mb-2">{{ $item['nama'] }}</h5>
                                    <p class="text-muted small mb-3 flex-grow-1">{{ $item['isi'] }}</p>

                                    <div class="border-top pt-3">
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <span class="text-muted small">Harga Sewa</span>
                                            <span class="fw-bold fs-6 text-dark">
                                                Rp {{ number_format($item['harga'], 0, ',', '.') }} <small class="text-muted fw-normal">/ 3 hari</small>
                                            </span>
                                        </div>
                                        <div class="d-flex gap-2">
                                            <a href="{{ url('/produk/' . $item['id']) }}" class="btn btn-outline-custom btn-sm flex-fill">
                                                Detail
                                            </a>
                                            <a href="{{ url('/booking?paket=' . urlencode($item['nama'])) }}" class="btn btn-primary-custom btn-sm flex-fill">
                                                Booking
                                            </a>
                                        </div>
                                    </div>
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

@endsection

@push('scripts')
    <script src="{{ asset('js/katalog.js') }}"></script>
@endpush