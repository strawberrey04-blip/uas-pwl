@extends('layouts.app')
@section('title', 'Tentang Kami - Klinik Kesehatan KDKMP')
@section('content')

<section class="page-header">
    <div class="container">
        <span class="section-badge">Profil Klinik</span>
        <h1>Tentang <span class="text-red">Klinik Kesehatan KDKMP</span></h1>
        <p>Melayani masyarakat desa/kelurahan dengan sepenuh hati.</p>
    </div>
</section>

<section class="section">
    <div class="container" style="max-width:800px; text-align:center;">
        <p style="color:var(--gray-600); font-size:1.05rem; line-height:1.9;">
            Klinik Kesehatan KDKMP merupakan unit usaha dari <strong>Koperasi Desa/Kelurahan Merah Putih</strong>
            yang hadir untuk mewujudkan layanan kesehatan yang terjangkau, berkualitas, dan mudah diakses
            oleh seluruh masyarakat desa. Kami memiliki tenaga medis profesional dan fasilitas modern
            yang terus kami tingkatkan demi kesehatan warga desa.
        </p>
        <a href="{{ route('reservasi') }}" class="btn btn-primary" style="margin-top:2rem;">
            📅 Buat Reservasi Sekarang
        </a>
    </div>
</section>

<section class="section" style="background:var(--merah-bg); padding:3rem 2rem;">
    <div class="container" style="max-width:900px;">
        <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:1.5rem; text-align:center;">
            <div style="background:white; border-radius:14px; padding:2rem; border:1px solid #f0e0e0;">
                <div style="font-size:2.5rem;">🏥</div>
                <h3 style="color:var(--merah); margin:0.5rem 0;">Visi</h3>
                <p style="font-size:0.9rem; color:var(--gray-600);">Menjadi klinik kesehatan terbaik dan terpercaya untuk masyarakat desa/kelurahan</p>
            </div>
            <div style="background:white; border-radius:14px; padding:2rem; border:1px solid #f0e0e0;">
                <div style="font-size:2.5rem;">❤️</div>
                <h3 style="color:var(--merah); margin:0.5rem 0;">Misi</h3>
                <p style="font-size:0.9rem; color:var(--gray-600);">Memberikan pelayanan kesehatan yang terjangkau, berkualitas, dan berbasis komunitas desa</p>
            </div>
            <div style="background:white; border-radius:14px; padding:2rem; border:1px solid #f0e0e0;">
                <div style="font-size:2.5rem;">🤝</div>
                <h3 style="color:var(--merah); margin:0.5rem 0;">Nilai</h3>
                <p style="font-size:0.9rem; color:var(--gray-600);">Gotong royong, amanah, profesional, dan berpihak pada kesejahteraan warga desa</p>
            </div>
        </div>
    </div>
</section>

@endsection