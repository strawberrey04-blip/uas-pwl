@extends('layouts.app')
@section('title', 'Pengumuman - Klinik Kesehatan KDKMP')
@section('content')

<section class="page-header">
    <div class="container">
        <span class="section-badge">Informasi</span>
        <h1>Pengumuman <span class="text-red">Klinik</span></h1>
        <p>Informasi penting dan pengumuman terbaru dari Klinik Kesehatan KDKMP.</p>
    </div>
</section>

<section class="section">
    <div class="container" style="max-width:800px;">
        @php
        $pengumuman = [
            ['judul' => 'Perubahan Jam Operasional Poli Umum', 'tanggal' => '20 Juni 2025', 'isi' => 'Mulai 1 Juli 2025, Poli Umum beroperasi pukul 07.00 – 20.00 WIB setiap hari kerja.'],
            ['judul' => 'Pendaftaran Anggota KDKMP Dibuka', 'tanggal' => '10 Juni 2025', 'isi' => 'Warga desa dapat mendaftarkan diri sebagai anggota KDKMP untuk mendapatkan layanan kesehatan dengan harga khusus.'],
            ['judul' => 'Dokter Spesialis Baru Bergabung', 'tanggal' => '1 Juni 2025', 'isi' => 'Klinik KDKMP menyambut dr. Ahmad Fauzi, Sp.PD sebagai dokter spesialis penyakit dalam.'],
        ];
        @endphp
        <div style="display:flex; flex-direction:column; gap:1rem;">
            @foreach($pengumuman as $item)
            <div style="background:white; border:1px solid #f0e0e0; border-left:4px solid #CC0000; border-radius:10px; padding:1.25rem; box-shadow:0 2px 8px rgba(0,0,0,0.04);">
                <p style="font-size:0.75rem; color:#CC0000; font-weight:600; margin-bottom:0.3rem;">📢 {{ $item['tanggal'] }}</p>
                <h3 style="font-size:1rem; font-weight:700; margin-bottom:0.4rem;">{{ $item['judul'] }}</h3>
                <p style="font-size:0.88rem; color:#666; line-height:1.6;">{{ $item['isi'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

@endsection