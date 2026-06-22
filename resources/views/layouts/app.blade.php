<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Klinik Kesehatan KDKMP')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <style>
        :root {
            --primary: #CC0000;
            --primary-dark: #990000;
            --primary-light: #FF3333;
            --primary-bg: #FFF5F5;
            --merah: #CC0000;
            --merah-gelap: #990000;
            --merah-bg: #FFF5F5;
        }
        .text-green { color: var(--primary) !important; }
        .text-red { color: var(--primary) !important; }
        .btn-primary, .btn.btn-primary {
            background: var(--primary) !important;
            border-color: var(--primary) !important;
            color: white !important;
        }
        .btn-primary:hover, .btn.btn-primary:hover {
            background: var(--primary-dark) !important;
        }
        .section-badge {
            background: var(--primary-bg) !important;
            color: var(--primary) !important;
            border: 1px solid var(--primary) !important;
        }
        .page-header {
            background: linear-gradient(135deg, var(--primary-bg) 0%, #fff 60%) !important;
            border-bottom: 3px solid var(--primary) !important;
        }
        .info-card-red, .info-card-green {
            background: var(--primary) !important;
            color: white !important;
        }
        .kontak-info-card-red, .kontak-info-card-green {
            background: var(--primary) !important;
            color: white !important;
        }
        .jadwal-ugd span { color: var(--primary) !important; font-weight: 700; }
        .dokter-spesialis { color: var(--primary) !important; }
        .btn-reservasi-sm {
            background: var(--primary) !important;
            color: white !important;
            border-color: var(--primary) !important;
        }
        .btn-reservasi-sm:hover { background: var(--primary-dark) !important; }
        .kontak-info-link { color: var(--primary) !important; }
        .required { color: var(--primary) !important; }
        .alert-success { background: #f0fff4; border-left: 4px solid #16a34a; }
    </style>
</head>
<body>

    {{-- TOP BAR --}}
    <div class="topbar" style="background: var(--merah-gelap);">
        <div class="container">
            <div class="topbar-left">
                <span>📞 (0711) 123-4567</span>
                <span>✉️ info@klinikdesa.co.id</span>
            </div>
            <div class="topbar-right">
                <span>Senin – Sabtu: 07.00 – 21.00</span>
            </div>
        </div>
    </div>

    {{-- NAVBAR --}}
    <header class="navbar" id="navbar" style="border-bottom: 3px solid var(--merah);">
        <div class="container">
            <a href="{{ route('home') }}" class="logo">
                <div class="logo-icon">
                    <svg width="36" height="36" viewBox="0 0 36 36" fill="none">
                        <rect width="36" height="36" rx="8" fill="#CC0000"/>
                        <path d="M18 8v20M8 18h20" stroke="white" stroke-width="4" stroke-linecap="round"/>
                    </svg>
                </div>
                <div class="logo-text">
                    <span class="logo-name" style="color: var(--merah);">Klinik Kesehatan</span>
                    <span class="logo-tagline">Koperasi Desa/Kelurahan Merah Putih</span>
                </div>
            </a>

            <nav class="nav-links" id="navLinks">
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>

                <div class="nav-dropdown">
                    <a href="#" class="nav-dropdown-toggle">
                        Informasi
                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M6 9l6 6 6-6"/></svg>
                    </a>
                    <div class="dropdown-menu">
                        <a href="{{ route('informasi.berita') }}">Berita & Artikel</a>
                        <a href="{{ route('informasi.pengumuman') }}">Pengumuman</a>
                        <a href="{{ route('informasi.tarif') }}">Informasi Tarif</a>
                    </div>
                </div>

                <a href="{{ route('dokter') }}" class="{{ request()->routeIs('dokter') ? 'active' : '' }}">Dokter</a>
                <a href="{{ route('tentang') }}" class="{{ request()->routeIs('tentang') ? 'active' : '' }}">Tentang Kami</a>
                <a href="{{ route('kontak') }}" class="{{ request()->routeIs('kontak') ? 'active' : '' }}">Kontak</a>
            </nav>

            <a href="{{ route('reservasi') }}" class="btn-reservasi" style="background: var(--merah); color: white;">
                📅 Buat Reservasi
            </a>

            <button class="hamburger" id="hamburger">
                <span></span><span></span><span></span>
            </button>
        </div>
    </header>

    {{-- CONTENT --}}
    <main>
        @yield('content')
    </main>

    {{-- FOOTER --}}
    <footer class="footer" style="background: #1a0000;">
        <div class="footer-top">
            <div class="container footer-grid">
                <div class="footer-brand">
                    <div style="font-size:1.1rem; font-weight:700; color:white; margin-bottom:0.5rem;">
                        🏥 Klinik <span style="color:#FF6666;">Merah Putih</span>
                    </div>
                    <p>Unit Kesehatan Koperasi Desa/Kelurahan Merah Putih. Melayani dengan sepenuh hati untuk warga desa.</p>
                </div>
                <div class="footer-col">
                    <h4>Layanan</h4>
                    <ul>
                        <li><a href="{{ route('layanan.rawat-jalan') }}">Rawat Jalan</a></li>
                        <li><a href="{{ route('layanan.rawat-inap') }}">Rawat Inap</a></li>
                        <li><a href="{{ route('layanan.gawat-darurat') }}">Gawat Darurat</a></li>
                        <li><a href="{{ route('layanan.laboratorium') }}">Laboratorium</a></li>
                        <li><a href="{{ route('layanan.radiologi') }}">Radiologi</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>Informasi</h4>
                    <ul>
                        <li><a href="{{ route('tentang') }}">Tentang Kami</a></li>
                        <li><a href="{{ route('informasi.berita') }}">Berita</a></li>
                        <li><a href="{{ route('informasi.tarif') }}">Tarif</a></li>
                        <li><a href="{{ route('kontak') }}">Kontak</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>Kontak</h4>
                    <p>📞 (0711) 123-4567</p>
                    <p>✉️ info@klinikdesa.co.id</p>
                    <p>📍 Jl. Desa Sehat No. 1, Palembang</p>
                    <p style="margin-top:0.5rem; color:#FF6666; font-size:0.8rem;">Program KDKMP 🇮🇩</p>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <div class="container">
                <p>© {{ date('Y') }} Klinik Kesehatan KDKMP. Hak Cipta Dilindungi. | Program Koperasi Desa/Kelurahan Merah Putih</p>
            </div>
        </div>
    </footer>

    {{-- WHATSAPP BUTTON --}}
    <a href="https://wa.me/62711123456" class="btn-whatsapp" target="_blank">
        <svg width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/>
        </svg>
        <span>Konsultasi Gratis</span>
    </a>

    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>