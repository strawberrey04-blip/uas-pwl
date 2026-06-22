@extends('layouts.app')
@section('title', 'Tarif - Klinik Kesehatan KDKMP')
@section('content')

<section class="page-header">
    <div class="container">
        <span class="section-badge">Informasi</span>
        <h1>Informasi <span class="text-red">Tarif</span></h1>
        <p>Tarif layanan kesehatan yang transparan dan terjangkau untuk warga desa.</p>
    </div>
</section>

<section class="section">
    <div class="container" style="max-width:800px;">
        <div style="background:#FFF5F5; border:1px solid #f0e0e0; border-radius:10px; padding:1rem 1.5rem; margin-bottom:2rem; border-left:4px solid #CC0000;">
            <p style="font-size:0.9rem; color:#CC0000; font-weight:600;">🤝 Anggota KDKMP mendapatkan diskon khusus untuk semua layanan!</p>
        </div>
        @php
        $tarif = [
            ['layanan' => 'Konsultasi Dokter Umum', 'umum' => 'Rp 50.000', 'bpjs' => 'Gratis', 'kdkmp' => 'Rp 35.000'],
            ['layanan' => 'Konsultasi Dokter Spesialis', 'umum' => 'Rp 150.000', 'bpjs' => 'Sesuai tarif', 'kdkmp' => 'Rp 120.000'],
            ['layanan' => 'Pemeriksaan Laboratorium Dasar', 'umum' => 'Rp 75.000', 'bpjs' => 'Gratis', 'kdkmp' => 'Rp 55.000'],
            ['layanan' => 'Rontgen Thorax', 'umum' => 'Rp 120.000', 'bpjs' => 'Gratis', 'kdkmp' => 'Rp 95.000'],
            ['layanan' => 'USG', 'umum' => 'Rp 200.000', 'bpjs' => 'Sesuai tarif', 'kdkmp' => 'Rp 160.000'],
            ['layanan' => 'Rawat Inap / Malam (Kelas III)', 'umum' => 'Rp 200.000', 'bpjs' => 'Gratis', 'kdkmp' => 'Rp 150.000'],
        ];
        @endphp
        <div style="overflow-x:auto;">
            <table style="width:100%; border-collapse:collapse; font-size:0.9rem;">
                <thead>
                    <tr style="background:#CC0000; color:white;">
                        <th style="padding:0.75rem 1rem; text-align:left; border-radius:8px 0 0 0;">Layanan</th>
                        <th style="padding:0.75rem 1rem; text-align:center;">Umum</th>
                        <th style="padding:0.75rem 1rem; text-align:center;">BPJS</th>
                        <th style="padding:0.75rem 1rem; text-align:center; border-radius:0 8px 0 0;">Anggota KDKMP</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($tarif as $i => $t)
                    <tr style="background: {{ $i % 2 == 0 ? '#fff' : '#FFF5F5' }}; border-bottom:1px solid #f0e0e0;">
                        <td style="padding:0.75rem 1rem; font-weight:500;">{{ $t['layanan'] }}</td>
                        <td style="padding:0.75rem 1rem; text-align:center;">{{ $t['umum'] }}</td>
                        <td style="padding:0.75rem 1rem; text-align:center;">{{ $t['bpjs'] }}</td>
                        <td style="padding:0.75rem 1rem; text-align:center; color:#CC0000; font-weight:600;">{{ $t['kdkmp'] }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <p style="font-size:0.8rem; color:#666; margin-top:1rem;">* Tarif dapat berubah sewaktu-waktu. Hubungi kami untuk informasi terbaru.</p>
    </div>
</section>

@endsection