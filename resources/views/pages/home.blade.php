<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Klinik Kesehatan - Koperasi Desa/Kelurahan Merah Putih</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --merah: #CC0000; --merah-gelap: #990000; --merah-bg: #FFF5F5;
            --putih: #FFFFFF; --teks: #1a1a1a; --teks-muted: #666666;
            --font: 'Instrument Sans', sans-serif;
        }
        body { font-family: var(--font); background: var(--putih); color: var(--teks); min-height: 100vh; }

        /* TOP BAR */
        .topbar { background: var(--merah-gelap); color: white; font-size: 0.8rem; padding: 0.4rem 2rem; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.5rem; }
        .topbar-left, .topbar-right { display: flex; align-items: center; gap: 1.2rem; }

        /* NAVBAR */
        nav { background: var(--putih); border-bottom: 3px solid var(--merah); padding: 0.8rem 2rem; display: flex; align-items: center; justify-content: space-between; position: sticky; top: 0; z-index: 100; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
        .logo { display: flex; align-items: center; gap: 0.75rem; text-decoration: none; }
        .logo-icon { width: 48px; height: 48px; background: var(--merah); border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; color: white; }
        .logo-text .nama { font-size: 1.1rem; font-weight: 700; color: var(--merah); }
        .logo-text .sub { font-size: 0.7rem; color: var(--teks-muted); }
        .nav-links { display: flex; align-items: center; gap: 0.25rem; flex-wrap: wrap; }
        .nav-links a { color: var(--teks); text-decoration: none; font-size: 0.9rem; font-weight: 500; padding: 0.4rem 0.85rem; border-radius: 6px; transition: all 0.2s; white-space: nowrap; }
        .nav-links a:hover, .nav-links a.active { background: var(--merah-bg); color: var(--merah); }
        .dropdown { position: relative; }
        .dropdown > a::after { content: ' ▾'; font-size: 0.7rem; }
        .dropdown-menu { display: none; position: absolute; top: 100%; left: 0; background: white; border: 1px solid #eee; border-radius: 8px; box-shadow: 0 8px 24px rgba(0,0,0,0.12); min-width: 180px; z-index: 200; overflow: hidden; }
        .dropdown:hover .dropdown-menu { display: block; }
        .dropdown-menu a { display: block; padding: 0.6rem 1rem; border-radius: 0; color: var(--teks); }
        .dropdown-menu a:hover { background: var(--merah-bg); color: var(--merah); }
        .btn-reservasi { background: var(--merah) !important; color: white !important; padding: 0.5rem 1.25rem !important; border-radius: 8px !important; font-weight: 600 !important; }
        .btn-reservasi:hover { background: var(--merah-gelap) !important; color: white !important; }

        /* HERO */
        .hero { background: linear-gradient(135deg, var(--merah-bg) 0%, #fff 60%); padding: 4rem 2rem; display: flex; align-items: center; justify-content: center; gap: 3rem; flex-wrap: wrap; min-height: 85vh; }
        .hero-content { max-width: 560px; }
        .badge { display: inline-flex; align-items: center; gap: 0.4rem; background: white; border: 1px solid var(--merah); color: var(--merah); font-size: 0.8rem; font-weight: 600; padding: 0.3rem 0.8rem; border-radius: 20px; margin-bottom: 1.5rem; }
        .badge::before { content: '✓'; font-weight: 700; }
        .hero h1 { font-size: clamp(2rem, 5vw, 3rem); font-weight: 700; line-height: 1.2; margin-bottom: 0.5rem; }
        .hero h1 span { color: var(--merah); }
        .hero-subtitle { font-size: 1rem; color: var(--teks-muted); line-height: 1.7; margin-bottom: 0.75rem; }
        .hero-program { font-size: 0.85rem; color: var(--merah-gelap); font-weight: 600; margin-bottom: 2rem; background: var(--merah-bg); padding: 0.5rem 1rem; border-radius: 6px; border-left: 3px solid var(--merah); display: inline-block; }
        .hero-btns { display: flex; gap: 1rem; flex-wrap: wrap; }
        .btn-primary { background: var(--merah); color: white; padding: 0.75rem 1.75rem; border-radius: 10px; font-weight: 600; font-size: 0.95rem; text-decoration: none; transition: all 0.2s; display: inline-flex; align-items: center; gap: 0.4rem; }
        .btn-primary:hover { background: var(--merah-gelap); transform: translateY(-1px); }
        .btn-secondary { background: white; color: var(--merah); padding: 0.75rem 1.75rem; border-radius: 10px; font-weight: 600; font-size: 0.95rem; text-decoration: none; border: 2px solid var(--merah); transition: all 0.2s; display: inline-flex; align-items: center; gap: 0.4rem; }
        .btn-secondary:hover { background: var(--merah-bg); transform: translateY(-1px); }

        /* HERO CARD */
        .hero-image-card { width: 420px; max-width: 100%; background: white; border-radius: 20px; box-shadow: 0 20px 60px rgba(204,0,0,0.12); overflow: hidden; border: 1px solid #f0e0e0; }
        .card-header { background: var(--merah); padding: 1rem 1.5rem; display: flex; align-items: center; gap: 0.75rem; }
        .card-header .icon { font-size: 1.8rem; }
        .card-header .title { color: white; font-weight: 700; font-size: 1rem; line-height: 1.2; }
        .card-header .title small { font-weight: 400; opacity: 0.85; font-size: 0.75rem; display: block; }
        .hero-image-placeholder { height: 220px; background: linear-gradient(135deg, var(--merah-bg), #fff); display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 0.75rem; font-size: 4rem; }
        .hero-image-placeholder p { font-size: 0.9rem; color: var(--teks-muted); }
        .card-stats { display: grid; grid-template-columns: 1fr 1fr 1fr; border-top: 1px solid #f0e0e0; }
        .stat { text-align: center; padding: 1rem 0.5rem; }
        .stat + .stat { border-left: 1px solid #f0e0e0; }
        .stat .num { font-size: 1.3rem; font-weight: 700; color: var(--merah); }
        .stat .lbl { font-size: 0.7rem; color: var(--teks-muted); margin-top: 0.1rem; }

        /* LAYANAN */
        .section { padding: 4rem 2rem; max-width: 1100px; margin: 0 auto; }
        .section-title { text-align: center; margin-bottom: 0.5rem; }
        .section-title h2 { font-size: 1.75rem; font-weight: 700; }
        .section-title h2 span { color: var(--merah); }
        .section-title p { color: var(--teks-muted); margin-top: 0.4rem; font-size: 0.95rem; }
        .divider { width: 60px; height: 4px; background: var(--merah); border-radius: 2px; margin: 0.75rem auto 2.5rem; }
        .layanan-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.25rem; }
        .layanan-card { background: white; border: 1px solid #f0e0e0; border-radius: 14px; padding: 1.5rem; text-align: center; text-decoration: none; color: var(--teks); transition: all 0.2s; box-shadow: 0 2px 8px rgba(0,0,0,0.04); }
        .layanan-card:hover { border-color: var(--merah); box-shadow: 0 8px 24px rgba(204,0,0,0.12); transform: translateY(-3px); }
        .layanan-icon { font-size: 2.5rem; margin-bottom: 0.75rem; }
        .layanan-card h3 { font-size: 1rem; font-weight: 600; margin-bottom: 0.35rem; }
        .layanan-card p { font-size: 0.8rem; color: var(--teks-muted); line-height: 1.5; }

        /* KEUNGGULAN */
        .unggulan-section { background: var(--merah); padding: 4rem 2rem; color: white; }
        .unggulan-inner { max-width: 1100px; margin: 0 auto; }
        .unggulan-inner .section-title h2 { color: white; }
        .unggulan-inner .section-title p { color: rgba(255,255,255,0.8); }
        .unggulan-inner .divider { background: white; }
        .unggulan-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1.5rem; }
        .unggulan-card { background: rgba(255,255,255,0.12); border: 1px solid rgba(255,255,255,0.2); border-radius: 14px; padding: 1.5rem; text-align: center; }
        .unggulan-card .icon { font-size: 2.5rem; margin-bottom: 0.75rem; }
        .unggulan-card h3 { font-size: 1rem; font-weight: 600; margin-bottom: 0.35rem; }
        .unggulan-card p { font-size: 0.82rem; opacity: 0.85; line-height: 1.5; }

        /* PROGRAM */
        .program-section { background: var(--merah-bg); padding: 3.5rem 2rem; }
        .program-inner { max-width: 900px; margin: 0 auto; display: flex; gap: 3rem; align-items: center; flex-wrap: wrap; }
        .program-text { flex: 1; min-width: 260px; }
        .program-text h2 { font-size: 1.5rem; font-weight: 700; margin-bottom: 1rem; }
        .program-text h2 span { color: var(--merah); }
        .program-text p { color: var(--teks-muted); line-height: 1.7; font-size: 0.95rem; margin-bottom: 1rem; }
        .program-list { list-style: none; display: flex; flex-direction: column; gap: 0.5rem; }
        .program-list li { display: flex; align-items: flex-start; gap: 0.5rem; font-size: 0.9rem; }
        .program-list li::before { content: '✓'; color: var(--merah); font-weight: 700; flex-shrink: 0; }
        .program-badge-box { flex: 0 0 260px; background: white; border-radius: 16px; padding: 2rem; text-align: center; border: 2px solid var(--merah); box-shadow: 0 8px 32px rgba(204,0,0,0.1); }
        .program-badge-box .emoji { font-size: 3.5rem; margin-bottom: 0.75rem; }
        .program-badge-box h3 { font-size: 1rem; font-weight: 700; color: var(--merah); }
        .program-badge-box p { font-size: 0.8rem; color: var(--teks-muted); }

        /* CTA */
        .cta-section { padding: 4rem 2rem; text-align: center; max-width: 700px; margin: 0 auto; }
        .cta-section h2 { font-size: 1.75rem; font-weight: 700; margin-bottom: 0.75rem; }
        .cta-section h2 span { color: var(--merah); }
        .cta-section p { color: var(--teks-muted); margin-bottom: 2rem; font-size: 0.95rem; }
        .cta-btns { display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap; }

        /* FOOTER */
        footer { background: #1a0000; color: rgba(255,255,255,0.85); padding: 3rem 2rem 1.5rem; }
        .footer-inner { max-width: 1100px; margin: 0 auto; }
        .footer-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 2rem; margin-bottom: 2rem; }
        .footer-col h4 { color: white; font-size: 0.95rem; font-weight: 600; margin-bottom: 0.75rem; }
        .footer-col p, .footer-col a { font-size: 0.85rem; color: rgba(255,255,255,0.7); line-height: 1.7; text-decoration: none; display: block; }
        .footer-col a:hover { color: white; }
        .footer-logo { font-size: 1.1rem; font-weight: 700; color: white; margin-bottom: 0.5rem; }
        .footer-logo span { color: #FF6666; }
        .footer-bottom { border-top: 1px solid rgba(255,255,255,0.1); padding-top: 1.25rem; display: flex; justify-content: space-between; font-size: 0.8rem; color: rgba(255,255,255,0.5); flex-wrap: wrap; gap: 0.5rem; }

        /* WHATSAPP */
        .wa-float { position: fixed; bottom: 1.5rem; right: 1.5rem; z-index: 999; background: #25D366; color: white; padding: 0.75rem 1.25rem; border-radius: 50px; font-weight: 600; font-size: 0.875rem; text-decoration: none; display: flex; align-items: center; gap: 0.5rem; box-shadow: 0 4px 20px rgba(37,211,102,0.4); transition: transform 0.2s; }
        .wa-float:hover { transform: scale(1.05); }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            nav { padding: 0.7rem 1rem; }
            .nav-links { display: none; }
            .hero { padding: 2.5rem 1rem; text-align: center; }
            .hero-btns { justify-content: center; }
            .hero-image-card { width: 100%; }
            .section { padding: 2.5rem 1rem; }
            .program-inner { flex-direction: column; }
            .program-badge-box { width: 100%; flex: unset; }
        }
    </style>
</head>
<body>

    {{-- TOP BAR --}}
    <div class="topbar">
        <div class="topbar-left">
            <span>📞 (0711) 123-4567</span>
            <span>✉ info@klinikdesa.co.id</span>
        </div>
        <div class="topbar-right">
            <span>⏰ Senin – Sabtu: 07.00 – 21.00</span>
        </div>
    </div>

    {{-- NAVBAR --}}
    <nav>
        <a href="{{ route('home') }}" class="logo">
            <div class="logo-icon">🏥</div>
            <div class="logo-text">
                <div class="nama">Klinik Kesehatan</div>
                <div class="sub">Koperasi Desa/Kelurahan Merah Putih</div>
            </div>
        </a>
        <div class="nav-links">
            <a href="{{ route('home') }}" class="active">Beranda</a>
            <div class="dropdown">
                <a href="#">Layanan</a>
                <div class="dropdown-menu">
                    <a href="{{ route('layanan.rawat-jalan') }}">Rawat Jalan</a>
                    <a href="{{ route('layanan.rawat-inap') }}">Rawat Inap</a>
                    <a href="{{ route('layanan.laboratorium') }}">Laboratorium</a>
                    <a href="{{ route('layanan.radiologi') }}">Radiologi</a>
                    <a href="{{ route('layanan.gawat-darurat') }}">Gawat Darurat</a>
                </div>
            </div>
            <div class="dropdown">
                <a href="#">Informasi</a>
                <div class="dropdown-menu">
                    <a href="{{ route('informasi.berita') }}">Berita</a>
                    <a href="{{ route('informasi.tarif') }}">Tarif</a>
                    <a href="{{ route('informasi.pengumuman') }}">Pengumuman</a>
                </div>
            </div>
            <a href="{{ route('dokter') }}">Dokter</a>
            <a href="{{ route('tentang') }}">Tentang Kami</a>
            <a href="{{ route('kontak') }}">Kontak</a>
            <a href="{{ route('reservasi') }}" class="btn-reservasi">📅 Buat Reservasi</a>
        </div>
    </nav>

    {{-- HERO --}}
    <section class="hero">
        <div class="hero-content">
            <div class="badge">Program Koperasi Desa/Kelurahan Merah Putih</div>
            <h1>Kesehatan Desa, <span>Tanggung Jawab Bersama</span></h1>
            <p class="hero-subtitle">
                Klinik Kesehatan hadir sebagai bagian dari program Koperasi Desa/Kelurahan Merah Putih untuk mewujudkan layanan kesehatan yang terjangkau, berkualitas, dan mudah diakses oleh seluruh masyarakat desa.
            </p>
            <div class="hero-program">🤝 Bagian dari Program KDKMP — Melayani Masyarakat Desa</div>
            <div class="hero-btns">
                <a href="{{ route('reservasi') }}" class="btn-primary">📅 Buat Reservasi</a>
                <a href="{{ route('dokter') }}" class="btn-secondary">👨‍⚕️ Cari Dokter</a>
            </div>
        </div>
        <div class="hero-image-card">
            <div class="card-header">
                <div class="icon">🏥</div>
                <div class="title">
                    Klinik Kesehatan KDKMP
                    <small>Untuk Warga Desa/Kelurahan</small>
                </div>
            </div>
            <div class="hero-image-placeholder">
            <img src="{{ asset('images/gambar1.png')}}">
            </div>
    </section>

    {{-- LAYANAN --}}
    <div class="section">
        <div class="section-title">
            <h2>Layanan <span>Kesehatan Kami</span></h2>
            <p>Berbagai layanan medis untuk masyarakat desa/kelurahan</p>
        </div>
        <div class="divider"></div>
        <div class="layanan-grid">
            <a href="{{ route('layanan.gawat-darurat') }}" class="layanan-card"><div class="layanan-icon">🚑</div><h3>Gawat Darurat</h3><p>Penanganan darurat 24 jam setiap hari</p></a>
            <a href="{{ route('layanan.rawat-jalan') }}" class="layanan-card"><div class="layanan-icon">🩺</div><h3>Rawat Jalan</h3><p>Konsultasi & pemeriksaan dokter umum dan spesialis</p></a>
            <a href="{{ route('layanan.rawat-inap') }}" class="layanan-card"><div class="layanan-icon">🛏️</div><h3>Rawat Inap</h3><p>Perawatan intensif dengan fasilitas lengkap</p></a>
            <a href="{{ route('layanan.laboratorium') }}" class="layanan-card"><div class="layanan-icon">🔬</div><h3>Laboratorium</h3><p>Pemeriksaan lab lengkap & hasil cepat</p></a>
            <a href="{{ route('layanan.radiologi') }}" class="layanan-card"><div class="layanan-icon">📸</div><h3>Radiologi</h3><p>Rontgen, USG, dan pemeriksaan radiologi lainnya</p></a>
            <a href="{{ route('kontak') }}" class="layanan-card"><div class="layanan-icon">💊</div><h3>Apotek</h3><p>Obat-obatan lengkap dengan harga terjangkau</p></a>
        </div>
    </div>

    {{-- KEUNGGULAN --}}
    <div class="unggulan-section">
        <div class="unggulan-inner">
            <div class="section-title">
                <h2>Mengapa <span style="color:rgba(255,255,255,0.85)">Memilih Kami?</span></h2>
                <p>Komitmen kami untuk kesehatan warga desa</p>
            </div>
            <div class="divider"></div>
            <div class="unggulan-grid">
                <div class="unggulan-card"><div class="icon">💰</div><h3>Tarif Terjangkau</h3><p>Biaya pelayanan yang ringan dan transparan untuk warga</p></div>
                <div class="unggulan-card"><div class="icon">👨‍⚕️</div><h3>Tenaga Medis Profesional</h3><p>Dokter dan perawat berpengalaman dan bersertifikat</p></div>
                <div class="unggulan-card"><div class="icon">🏘️</div><h3>Dekat dengan Warga</h3><p>Lokasi strategis di pusat desa/kelurahan</p></div>
                <div class="unggulan-card"><div class="icon">🤝</div><h3>Program KDKMP</h3><p>Didukung penuh oleh Koperasi Desa Merah Putih</p></div>
            </div>
        </div>
    </div>

    {{-- PROGRAM --}}
    <div class="program-section">
        <div class="program-inner">
            <div class="program-text">
                <h2>Tentang Program <span>KDKMP</span></h2>
                <p>Klinik Kesehatan ini merupakan unit usaha dari <strong>Koperasi Desa/Kelurahan Merah Putih (KDKMP)</strong> yang hadir untuk memperkuat ketahanan kesehatan masyarakat desa dari dalam.</p>
                <ul class="program-list">
                    <li>Layanan kesehatan berbasis komunitas desa</li>
                    <li>Harga khusus untuk anggota koperasi</li>
                    <li>Profit kembali ke kas koperasi dan warga</li>
                    <li>Mendukung kemandirian ekonomi desa</li>
                    <li>Terintegrasi dengan program kesehatan nasional</li>
                </ul>
            </div>
            <div class="program-badge-box">
                <div class="emoji">🇮🇩</div>
                <h3>Koperasi Desa/Kelurahan<br>Merah Putih</h3>
                <p style="margin-top:0.5rem">Unit Kesehatan</p>
                <hr style="margin:1rem 0;border:none;border-top:1px solid #f0e0e0">
                <p>Bersama membangun desa sehat & sejahtera</p>
            </div>
        </div>
    </div>

    {{-- CTA --}}
    <div class="cta-section">
        <h2>Siap Periksa <span>Kesehatan Anda?</span></h2>
        <p>Buat reservasi sekarang dan dapatkan pelayanan terbaik dari tim medis kami yang profesional dan ramah.</p>
        <div class="cta-btns">
            <a href="{{ route('reservasi') }}" class="btn-primary">📅 Buat Reservasi Sekarang</a>
            <a href="{{ route('kontak') }}" class="btn-secondary">📞 Hubungi Kami</a>
        </div>
    </div>

    {{-- FOOTER --}}
    <footer>
        <div class="footer-inner">
            <div class="footer-grid">
                <div class="footer-col">
                    <div class="footer-logo">🏥 Klinik <span>Merah Putih</span></div>
                    <p>Unit Kesehatan Koperasi Desa/Kelurahan Merah Putih. Melayani dengan sepenuh hati untuk warga desa.</p>
                </div>
                <div class="footer-col">
                    <h4>Layanan</h4>
                    <a href="{{ route('layanan.rawat-jalan') }}">Rawat Jalan</a>
                    <a href="{{ route('layanan.rawat-inap') }}">Rawat Inap</a>
                    <a href="{{ route('layanan.laboratorium') }}">Laboratorium</a>
                    <a href="{{ route('layanan.radiologi') }}">Radiologi</a>
                    <a href="{{ route('layanan.gawat-darurat') }}">Gawat Darurat</a>
                </div>
                <div class="footer-col">
                    <h4>Informasi</h4>
                    <a href="{{ route('tentang') }}">Tentang Kami</a>
                    <a href="{{ route('dokter') }}">Dokter Kami</a>
                    <a href="{{ route('informasi.tarif') }}">Tarif Layanan</a>
                    <a href="{{ route('informasi.berita') }}">Berita & Info</a>
                    <a href="{{ route('kontak') }}">Kontak</a>
                </div>
                <div class="footer-col">
                    <h4>Kontak</h4>
                    <p>📞 (0711) 123-4567</p>
                    <p>✉ info@klinikdesa.co.id</p>
                    <p>📍 Jl. Kol Burlian Desa Pusar Dusun III</p>
                    <p>⏰ Senin–Sabtu, 07.00–21.00</p>
                </div>
            </div>
            <div class="footer-bottom">
                <span>© 2025 Klinik Kesehatan KDKMP. Hak Cipta Dilindungi.</span>
                <span>Program Koperasi Desa/Kelurahan Merah Putih 🇮🇩</span>
            </div>
        </div>
    </footer>

    {{-- WHATSAPP FLOAT --}}
    <a href="https://wa.me/628001234567" target="_blank" class="wa-float">
        💬 Konsultasi Gratis
    </a>

</body>
</html>