@extends('layouts.app')
@section('title', 'Laboratorium - Klinik Kesehatan KDKMP')
@section('content')

<section class="page-header">
    <div class="container">
        <span class="section-badge">Layanan</span>
        <h1>Layanan <span class="text-red">Laboratorium</span></h1>
        <p>Pemeriksaan laboratorium lengkap dengan hasil cepat dan akurat.</p>
    </div>
</section>

<section class="section">
    <div class="container" style="max-width:800px;">
        <p style="color:var(--gray-600); font-size:1.05rem; line-height:1.9; margin-bottom:2rem;">
            Laboratorium Klinik Kesehatan KDKMP menyediakan berbagai pemeriksaan
            penunjang diagnostik dengan peralatan modern dan hasil yang cepat.
            Tersedia pemeriksaan darah, urin, feses, dan berbagai tes lainnya
            dengan harga terjangkau untuk warga desa.
        </p>
        <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(180px,1fr)); gap:1rem; margin-bottom:2rem;">
            <div style="background:var(--merah-bg,#FFF5F5); border-radius:10px; padding:1rem; text-align:center; border:1px solid #f0e0e0;">
                <div style="font-size:1.8rem;">🩸</div>
                <p style="font-size:0.85rem; margin-top:0.5rem; font-weight:600;">Tes Darah</p>
            </div>
            <div style="background:var(--merah-bg,#FFF5F5); border-radius:10px; padding:1rem; text-align:center; border:1px solid #f0e0e0;">
                <div style="font-size:1.8rem;">🔬</div>
                <p style="font-size:0.85rem; margin-top:0.5rem; font-weight:600;">Mikrobiologi</p>
            </div>
            <div style="background:var(--merah-bg,#FFF5F5); border-radius:10px; padding:1rem; text-align:center; border:1px solid #f0e0e0;">
                <div style="font-size:1.8rem;">🧪</div>
                <p style="font-size:0.85rem; margin-top:0.5rem; font-weight:600;">Kimia Klinik</p>
            </div>
            <div style="background:var(--merah-bg,#FFF5F5); border-radius:10px; padding:1rem; text-align:center; border:1px solid #f0e0e0;">
                <div style="font-size:1.8rem;">💧</div>
                <p style="font-size:0.85rem; margin-top:0.5rem; font-weight:600;">Urinalisis</p>
            </div>
        </div>
        <a href="{{ route('reservasi') }}" class="btn btn-primary">📅 Buat Reservasi</a>
    </div>
</section>

@endsection