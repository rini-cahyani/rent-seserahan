
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'TwinsArt | Rental Seserahan')</title>

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- CSS Pelanggan -->
    <link rel="stylesheet" href="{{ asset('css/pelanggan.css') }}">
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-light sticky-top">
        <div class="container">

            <a class="navbar-brand d-flex align-items-center" href="{{ url('/') }}">
            <img src="{{ asset('image/twinsArt.png') }}" alt="TwinsArt" height="50">
            </a>

            <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarMenu"
                aria-controls="navbarMenu"
                aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarMenu">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">

                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/') }}#beranda">Beranda</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/') }}#katalog">Katalog</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/') }}#informasi">Informasi</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/') }}#cek-booking">Cek Booking</a>
                    </li>

                    <li class="nav-item">
                        <a class="btn btn-booking" href="{{ url('/') }}#booking-sekarang">Booking Sekarang</a>
                    </li>

                </ul>
            </div>
        </div>
    </nav>

    <!-- KONTEN HALAMAN -->
    @yield('content')

    <!-- FOOTER -->
        <footer class="footer pt-5 pb-4">
            <div class="container">
                <div class="row g-4 text-start">

                    <!-- Kolom 1: Brand & Sosial Media -->
                    <div class="col-lg-4 col-md-6">
                        <h4 class="mb-3">TwinsArt</h4>
                        <p class="mb-3">
                            Rental seserahan dengan desain elegan dan menarik untuk melengkapi momen lamaran maupun pernikahan istimewamu.
                        </p>
                        <div class="d-flex gap-3">
                            <a href="https://instagram.com" target="_blank" class="text-decoration-none fs-5" aria-label="Instagram">
                                <i class="bi bi-instagram"></i>
                            </a>
                            <a href="https://tiktok.com" target="_blank" class="text-decoration-none fs-5" aria-label="TikTok">
                                <i class="bi bi-tiktok"></i>
                            </a>
                            <a href="https://wa.me/6281234567890" target="_blank" class="text-decoration-none fs-5" aria-label="WhatsApp">
                                <i class="bi bi-whatsapp"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Kolom 2: Kontak & Alamat Studio -->
                    <div class="col-lg-4 col-md-6">
                        <h5 class="fw-semibold mb-3">Kontak & Alamat</h5>
                        <ul class="list-unstyled d-flex flex-column gap-2 mb-0 small">
                            <li class="d-flex align-items-start gap-2">
                                <i class="bi bi-geo-alt-fill mt-1"></i>
                                <span>GG. Al-Barokah No. 39, RT.004/RW.001, Jatijajar, Depok</span>
                            </li>
                            <li class="d-flex align-items-center gap-2">
                                <i class="bi bi-whatsapp"></i>
                                <a href="https://wa.me/6289516252332" target="_blank" class="text-decoration-none">
                                    +62 9516252332 (Admin TwinsArt)
                                </a>
                            </li>
                            <li class="d-flex align-items-center gap-2">
                                <i class="bi bi-envelope-fill"></i>
                                <span>twinsart.florist25@gmail.com</span>
                            </li>
                        </ul>
                    </div>

                    <!-- Kolom 3: Google Maps Embed -->
                    <div class="col-lg-4 col-md-12">
                        <h5 class="fw-semibold mb-3">Lokasi Studio</h5>
                        <div class="ratio ratio-16x9 rounded-3 overflow-hidden shadow-sm">
                            <iframe
                                src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d15858.99395686243!2d106.862354!3d-6.426351!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69eb000608031d%3A0xf89cd3411f488cad!2sTwinsart%20Florist!5e0!3m2!1sid!2sid!4v1796896931230!5m2!1sid!2sid" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin">
                            </iframe>
                        </div>
                    </div>

                </div>

                <div class="footer-divider my-4"></div>

                <div class="text-center">
                    <small>
                        &copy; 2026 TwinsArt. All Rights Reserved.
                    </small>
                </div>
            </div>
        </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

    <!-- JS Pelanggan -->
    <script src="{{ asset('js/pelanggan.js') }}"></script>

</body>
</html>
