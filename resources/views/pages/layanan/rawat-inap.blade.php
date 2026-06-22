@extends('layouts.app')
@section('title', 'Rawat Inap - RS Karya Sehat')
@section('content')
<section class="page-header">
    <div class="container">
        <span class="section-badge">Layanan</span>
        <h1>Rawat <span class="text-green">Inap</span></h1>
        <p>Fasilitas kamar rawat inap nyaman dengan perawatan penuh.</p>
    </div>
</section>
<section class="section">
    <div class="container" style="max-width:800px;">
        <p style="color:var(--gray-600); font-size:1.05rem; line-height:1.9; margin-bottom:2rem;">
            Kami menyediakan berbagai kelas kamar rawat inap mulai dari kelas III
            hingga VIP dengan fasilitas lengkap dan tenaga perawat siaga 24 jam.
        </p>
        <a href="{{ route('reservasi') }}" class="btn btn-primary">📅 Buat Reservasi</a>
    </div>
</section>
@endsection