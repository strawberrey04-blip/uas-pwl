@extends('layouts.app')
@section('title', 'Berita - Klinik Kesehatan KDKMP')
@section('content')

<section class="page-header">
    <div class="container">
        <span class="section-badge">Informasi</span>
        <h1>Berita & <span class="text-red">Artikel</span></h1>
        <p>Informasi terkini seputar kesehatan dan program KDKMP.</p>
    </div>
</section>

<section class="section">
    <div class="container" style="max-width:900px;">
        <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(260px,1fr)); gap:1.5rem;">
            @php
            $berita = [
                ['judul' => 'Program Vaksinasi Gratis untuk Warga Desa', 'tanggal' => '15 Juni 2025', 'emoji' => '💉', 'deskripsi' => 'Klinik KDKMP mengadakan program vaksinasi gratis bagi seluruh warga desa terdaftar.'],
                ['judul' => 'Pemeriksaan Kesehatan Gratis Hari Koperasi', 'tanggal' => '12 Juli 2025', 'emoji' => '🏥', 'deskripsi' => 'Dalam rangka Hari Koperasi Nasional, KDKMP menggelar pemeriksaan kesehatan gratis.'],
                ['judul' => 'Tips Menjaga Kesehatan di Musim Hujan', 'tanggal' => '1 Agustus 2025', 'emoji' => '🌧️', 'deskripsi' => 'Dokter klinik KDKMP berbagi tips menjaga daya tahan tubuh di musim hujan.'],
            ];
            @endphp
            @foreach($berita as $item)
            <div style="background:white; border:1px solid #f0e0e0; border-radius:14px; padding:1.5rem; box-shadow:0 2px 8px rgba(0,0,0,0.04);">
                <div style="font-size:2rem; margin-bottom:0.75rem;">{{ $item['emoji'] }}</div>
                <p style="font-size:0.75rem; color:#CC0000; font-weight:600; margin-bottom:0.4rem;">{{ $item['tanggal'] }}</p>
                <h3 style="font-size:1rem; font-weight:700; margin-bottom:0.5rem;">{{ $item['judul'] }}</h3>
                <p style="font-size:0.85rem; color:#666; line-height:1.6;">{{ $item['deskripsi'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

@endsection