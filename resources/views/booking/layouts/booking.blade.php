{{-- Layout header & footer sementara khusus halaman pengajuan. --}}
{{-- Nanti dapat diganti @extends('layouts.public') jika Orang 2 sudah membuat layout publik utama. --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'TwinsArt Rent Seserahan')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="ta-body">
    @php
        $alamatFooter = $pengaturan['alamat_pengambilan'] ?? ($booking['alamat_pengambilan'] ?? 'Jl. Melati Indah No. 18, Bandung');
        $jamFooter = $pengaturan['jam_operasional'] ?? ($booking['jam_operasional'] ?? 'Senin — Minggu, 09.00 — 17.00 WIB');
        $waFooter = $pengaturan['nomor_wa_admin'] ?? '6281234567890';
    @endphp

    <!-- Navbar -->
    <header class="ta-navbar">
        <div class="ta-container ta-navbar__inner">
            <a href="{{ url('/') }}" class="ta-brand">
                <span class="ta-brand__badge" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 20c0-6-4.5-9.5-7-10.5 0 4.5 2.5 8 7 10.5Z" />
                        <path d="M12 20c0-6 4.5-9.5 7-10.5 0 4.5-2.5 8-7 10.5Z" />
                        <path d="M12 20V5c-2.5 2.2-3.5 5-3.5 7.5" />
                        <path d="M12 5c2.5 2.2 3.5 5 3.5 7.5" />
                    </svg>
                </span>
                <span class="ta-brand__text">
                    <span class="ta-brand__name">TwinsArt</span>
                    <span class="ta-brand__sub">RENT SESERAHAN</span>
                </span>
            </a>

            <nav class="ta-nav" aria-label="Navigasi Utama">
                {{-- [DISKUSI-ORANG2] Sesuaikan URL Beranda & Katalog dengan route milik Frontend Pelanggan. --}}
                <a href="{{ url('/') }}" class="ta-nav__link">Beranda</a>
                <a href="{{ url('/katalog') }}" class="ta-nav__link">Katalog</a>
                <a href="{{ route('booking.create') }}" class="ta-nav__link {{ request()->routeIs('booking.create', 'booking.success') ? 'ta-nav__link--active' : '' }}">
                    Form Booking
                </a>
                <a href="{{ route('booking.check') }}" class="ta-nav__link {{ request()->routeIs('booking.check', 'booking.status') ? 'ta-nav__link--active' : '' }}">
                    Cek Booking
                </a>
            </nav>

            <a href="{{ route('booking.create') }}" class="ta-btn ta-btn--primary ta-btn--nav">Ajukan Booking</a>
        </div>
    </header>

    <!-- Main Content -->
    <main class="ta-main">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="ta-footer">
        <div class="ta-container ta-footer__grid">
            <section>
                <h2 class="ta-footer__title">TwinsArt Florist</h2>
                <p class="ta-footer__text">
                    Sistem informasi penyewaan box seserahan Hidden Box dan Crystal Box dengan dekorasi bunga artificial.
                    Harga sewa berlaku per unit per akhir pekan/acara.
                </p>
            </section>

            <section>
                <h2 class="ta-footer__title">Lokasi &amp; Jam Operasional</h2>
                <address class="ta-footer__text ta-address">
                    Pengambilan (H-1) &amp; Pengembalian (maks. H+2):<br>
                    {{ $alamatFooter }}<br>
                    {{ $jamFooter }}
                </address>
            </section>

            <section>
                <h2 class="ta-footer__title">Kontak &amp; Navigasi</h2>
                <p class="ta-footer__text">WhatsApp Admin: +{{ ltrim($waFooter, '+') }}</p>
                <nav class="ta-footer__links" aria-label="Navigasi Footer">
                    {{-- [DISKUSI-ORANG2] [DISKUSI-NAIMA] Sesuaikan link Beranda, Katalog, dan Portal Admin. --}}
                    <a href="{{ url('/') }}">Beranda</a>
                    <a href="{{ url('/katalog') }}">Katalog</a>
                    <a href="{{ route('booking.check') }}">Cek Booking</a>
                    <a href="{{ url('/admin/login') }}">Portal Admin</a>
                </nav>
            </section>
        </div>
    </footer>
</body>
</html>
