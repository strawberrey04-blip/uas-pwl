@extends('layouts.app')
@section('title', 'Dokter - Klinik Kesehatan KDKMP')
@section('content')

<section class="page-header">
    <div class="container">
        <span class="section-badge">Tim Medis</span>
        <h1>Dokter <span class="text-red">Klinik Kami</span></h1>
        <p>Temukan dokter yang tepat untuk kebutuhan kesehatan Anda.</p>
    </div>
</section>

<section class="section dokter-section">
    <div class="container">
        <div class="dokter-grid">
            @php
            $dokters = [
                ['nama' => 'dr. Andi Wirawan, Sp.JP',   'spesialis' => 'Spesialis Jantung',        'jadwal' => 'Senin, Rabu, Jumat'],
                ['nama' => 'dr. Sari Dewi, Sp.OG',      'spesialis' => 'Spesialis Kandungan',      'jadwal' => 'Selasa, Kamis, Sabtu'],
                ['nama' => 'dr. Budi Santoso, Sp.PD',   'spesialis' => 'Spesialis Penyakit Dalam', 'jadwal' => 'Senin – Jumat'],
                ['nama' => 'dr. Maya Putri, Sp.A',      'spesialis' => 'Spesialis Anak',           'jadwal' => 'Setiap Hari'],
                ['nama' => 'dr. Rudi Halim, Sp.B',      'spesialis' => 'Spesialis Bedah',          'jadwal' => 'Senin, Rabu, Jumat'],
                ['nama' => 'dr. Lina Susanti, Sp.M',    'spesialis' => 'Spesialis Mata',           'jadwal' => 'Selasa, Kamis'],
                ['nama' => 'dr. Hendra Kusuma, Sp.OT',  'spesialis' => 'Spesialis Ortopedi',       'jadwal' => 'Senin, Kamis, Sabtu'],
                ['nama' => 'dr. Fitri Amalia, Sp.KK',   'spesialis' => 'Spesialis Kulit',          'jadwal' => 'Rabu, Jumat'],
            ];
            @endphp

            @foreach($dokters as $dokter)
            <div class="dokter-card">
                <div class="dokter-avatar" style="font-size:3rem;">👨‍⚕️</div>
                <div class="dokter-info">
                    <h4>{{ $dokter['nama'] }}</h4>
                    <span class="dokter-spesialis">{{ $dokter['spesialis'] }}</span>
                    <div class="dokter-jadwal">🕐 {{ $dokter['jadwal'] }}</div>
                </div>
                <a href="{{ route('reservasi') }}" class="btn-reservasi-sm">Buat Janji</a>
            </div>
            @endforeach
        </div>
    </div>
</section>

@endsection