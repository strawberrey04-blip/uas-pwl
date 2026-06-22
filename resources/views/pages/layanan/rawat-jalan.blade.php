@extends('layouts.app')
@section('title', 'Rawat Jalan - RS Karya Sehat')
@section('content')

<section class="page-header">
    <div class="container">
        <span class="section-badge">Layanan</span>
        <h1>Rawat <span class="text-green">Jalan</span></h1>
        <p>Konsultasi dokter spesialis tanpa perlu menginap.</p>
    </div>
</section>

<section class="section">
    <div class="container" style="max-width:800px;">
        <p style="color:var(--gray-600); font-size:1.05rem; line-height:1.9; margin-bottom:2rem;">
            Layanan rawat jalan RS Karya Sehat melayani pasien yang membutuhkan
            konsultasi dan pemeriksaan tanpa perlu menginap. Tersedia lebih dari
            20 poli spesialis dengan jadwal dokter yang fleksibel setiap hari.
        </p>
        <a href="{{ route('reservasi') }}" class="btn btn-primary">📅 Buat Reservasi</a>
    </div>
</section>

@endsection