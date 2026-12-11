<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Panel Admin') - TwinsArt</title>
    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="icon" type="png" href="{{ asset('image/logo twinsart.png') }}">

    {{-- 1. Bootstrap 5 CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- 2. CSS & JS khusus admin --}}
    <style>
        {!! file_get_contents(resource_path('css/admin.css')) !!}
    </style>

    {{-- 3. Ikon Lucide --}}
    <script src="https://unpkg.com/lucide@latest"></script>
    @stack('styles')
</head>
<body>
    <div class="admin-wrapper">
        {{-- SIDEBAR KIRI --}}
        <aside class="sidebar">
            <div>
                <div class="sidebar-brand">
                    <div class="brand-logo">
                        <img src="{{ asset('image/logo twinsart.png') }}" alt="Logo TA Florist">
                    </div>
                    <div>
                        <div class="brand-title">TwinsArt</div>
                        <div class="brand-subtitle">Admin</div>
                    </div>
                </div>

                <ul class="sidebar-menu">
                    <li>
                        <a href="{{ url('/admin') }}" class="sidebar-link {{ request()->is('admin') ? 'active' : '' }}">
                            <span class="sidebar-link-left">
                                <i data-lucide="layout-grid" size="17"></i>
                                <span>Dashboard</span>
                            </span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('/admin/pesanan') }}" class="sidebar-link {{ request()->is('admin/pesanan*') ? 'active' : '' }}">
                            <span class="sidebar-link-left">
                                <i data-lucide="file-text" size="17"></i>
                                <span>Daftar Pesanan</span>
                            </span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('/admin/pembayaran') }}" class="sidebar-link {{ request()->is('admin/pembayaran*') ? 'active' : '' }}">
                            <span class="sidebar-link-left">
                                <i data-lucide="check-circle-2" size="17"></i>
                                <span>Verifikasi DP</span>
                            </span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('/admin/produk') }}" class="sidebar-link {{ request()->is('admin/produk*') ? 'active' : '' }}">
                            <span class="sidebar-link-left">
                                <i data-lucide="package" size="17"></i>
                                <span>Produk &amp; Stok</span>
                            </span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('admin/warna') }}" class="sidebar-link {{ request()->routeIs('admin/warna.*') ? 'active' : '' }}">
                            <span class="sidebar-link-left">
                                <i data-lucide="palette" size="18"></i>
                                <span>Pilihan Warna</span>
                            </span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('/admin/pengembalian') }}" class="sidebar-link {{ request()->is('admin/pengembalian*') ? 'active' : '' }}">
                            <span class="sidebar-link-left">
                                <i data-lucide="archive-restore" size="17"></i>
                                <span>Pengembalian</span>
                            </span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('/admin/laporan') }}" class="sidebar-link {{ request()->is('admin/laporan*') ? 'active' : '' }}">
                            <span class="sidebar-link-left">
                                <i data-lucide="bar-chart-2" size="17"></i>
                                <span>Laporan</span>
                            </span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('/admin/pengaturan') }}" class="sidebar-link {{ request()->is('admin/pengaturan*') ? 'active' : '' }}">
                            <span class="sidebar-link-left">
                                <i data-lucide="sliders-horizontal" size="17"></i>
                                <span>Pengaturan</span>
                            </span>
                        </a>
                    </li>
                </ul>
            </div>

            {{-- BAGIAN BAWAH SIDEBAR (SUDAH DIRAPIKAN) --}}
            <div class="sidebar-footer" style="width: 100%; padding: 14px 18px; border-top: 1px solid rgba(0, 0, 0, 0.06); margin-top: auto;">
                <div style="margin-bottom: 10px; line-height: 1.3;">
                    <div style="font-weight: 600; font-size: 13px; color: #2d2424;">
                        {{ auth()->user()->nama ?? session('admin_nama', 'Admin TwinsArt') }}
                    </div>
                    <div style="font-size: 11.5px; color: #8c7b7b;">
                        {{ auth()->user()->username ?? session('admin_username', 'admin.twinsart') }}
                    </div>
                </div>

                <div class="sidebar-footer-actions" style="display: flex; align-items: center; justify-content: space-between; gap: 8px; width: 100%;">
                    <a href="#" style="font-size: 12px; color: #6e5d5d; text-decoration: none; white-space: nowrap;">
                        Ganti Password
                    </a>

                    <form action="{{ route('admin.logout') }}" method="POST" style="margin: 0;">
                        @csrf
                        <button type="submit" class="btn btn-link p-0 text-dark text-decoration-none d-inline-flex align-items-center gap-1" style="font-size: 12.5px; font-weight: 600; white-space: nowrap;">
                            <i data-lucide="log-out" size="14"></i>
                            Keluar
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        {{-- KONTEN UTAMA KANAN --}}
        <main class="main-content">
            @yield('content')
        </main>
    </div>

    {{-- Bootstrap 5 JS Bundle --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        {!! file_get_contents(resource_path('js/admin.js')) !!}
    </script>

    <script>
        lucide.createIcons();
    </script>
    @stack('scripts')
</body>
</html>