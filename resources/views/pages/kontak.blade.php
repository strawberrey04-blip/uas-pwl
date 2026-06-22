@extends('layouts.app')
@section('title', 'Kontak - Klinik Kesehatan KDKMP')
@section('content')

<section class="page-header">
    <div class="container">
        <span class="section-badge">Hubungi Kami</span>
        <h1>Ada Pertanyaan? <span class="text-red">Kami Siap Membantu</span></h1>
        <p>Jangan ragu untuk menghubungi kami kapan saja. Tim kami siap menjawab pertanyaan Anda.</p>
    </div>
</section>

<section class="section" style="padding-bottom:0;">
    <div class="container">
        <div class="kontak-info-grid">
            <div class="kontak-info-card">
                <div class="kontak-info-icon">📞</div>
                <h4>Telepon</h4>
                <p>(0711) 123-4567</p>
                <p>(0711) 123-4568</p>
                <a href="tel:07111234567" class="kontak-info-link">Hubungi Sekarang →</a>
            </div>
            <div class="kontak-info-card">
                <div class="kontak-info-icon">✉️</div>
                <h4>Email</h4>
                <p>info@klinikdesa.co.id</p>
                <p>kdkmp@klinikdesa.co.id</p>
                <a href="mailto:info@klinikdesa.co.id" class="kontak-info-link">Kirim Email →</a>
            </div>
            <div class="kontak-info-card">
                <div class="kontak-info-icon">📍</div>
                <h4>Alamat</h4>
                <p>Jl. Desa Sehat No. 1</p>
                <p>Desa/Kelurahan, Palembang</p>
                <a href="https://maps.google.com" target="_blank" class="kontak-info-link">Lihat di Maps →</a>
            </div>
            <div class="kontak-info-card kontak-info-card-red">
                <div class="kontak-info-icon">🚨</div>
                <h4>Gawat Darurat</h4>
                <p>Hotline 24 Jam</p>
                <p style="font-size:1.5rem; font-weight:800;">(0711) 119</p>
                <a href="tel:0711119" class="kontak-info-link" style="color:white;">Hubungi UGD →</a>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container kontak-grid">
        <div class="reservasi-form-wrap">
            <h3>Kirim Pesan</h3>

            @if(session('success'))
                <div class="alert alert-success">✅ {{ session('success') }}</div>
            @endif

            <form action="{{ route('kontak.store') }}" method="POST" class="reservasi-form">
                @csrf
                <div class="form-row">
                    <div class="form-group">
                        <label for="nama">Nama Lengkap <span class="required">*</span></label>
                        <input type="text" id="nama" name="nama" placeholder="Nama Anda" value="{{ old('nama') }}" required>
                        @error('nama') <span class="form-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label for="no_hp">Nomor HP <span class="required">*</span></label>
                        <input type="tel" id="no_hp" name="no_hp" placeholder="08xxxxxxxxxx" value="{{ old('no_hp') }}" required>
                        @error('no_hp') <span class="form-error">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="email@contoh.com" value="{{ old('email') }}">
                </div>
                <div class="form-group">
                    <label for="subjek">Subjek <span class="required">*</span></label>
                    <select id="subjek" name="subjek" required>
                        <option value="">-- Pilih Subjek --</option>
                        <option value="informasi" {{ old('subjek')=='informasi'?'selected':'' }}>Informasi Layanan</option>
                        <option value="reservasi" {{ old('subjek')=='reservasi'?'selected':'' }}>Pertanyaan Reservasi</option>
                        <option value="tarif" {{ old('subjek')=='tarif'?'selected':'' }}>Informasi Tarif</option>
                        <option value="koperasi" {{ old('subjek')=='koperasi'?'selected':'' }}>Info Koperasi KDKMP</option>
                        <option value="keluhan" {{ old('subjek')=='keluhan'?'selected':'' }}>Keluhan & Saran</option>
                        <option value="lainnya" {{ old('subjek')=='lainnya'?'selected':'' }}>Lainnya</option>
                    </select>
                    @error('subjek') <span class="form-error">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label for="pesan">Pesan <span class="required">*</span></label>
                    <textarea id="pesan" name="pesan" rows="5" placeholder="Tuliskan pesan Anda di sini..." required>{{ old('pesan') }}</textarea>
                    @error('pesan') <span class="form-error">{{ $message }}</span> @enderror
                </div>
                <button type="submit" class="btn btn-primary btn-block">📨 Kirim Pesan</button>
            </form>
        </div>

        <div>
            <div class="map-placeholder">
                <div class="map-inner">
                    <div style="font-size:3rem;">🗺️</div>
                    <p style="font-weight:700; margin-top:0.5rem;">Peta Lokasi</p>
                    <p style="font-size:0.85rem; color:var(--gray-600);">Jl. Kol Burlian Desa Pusar Dusun III</p>
                    <a href="https://maps.google.com" target="_blank" class="btn btn-primary" style="margin-top:1rem;">
                        Buka di Google Maps
                    </a>
                </div>
            </div>
            <div class="info-card" style="margin-top:1.5rem;">
                <h4>🕐 Jam Operasional</h4>
                <div class="jadwal-list">
                    <div class="jadwal-item"><span>Senin – Jumat</span><span>07.00 – 21.00</span></div>
                    <div class="jadwal-item"><span>Sabtu</span><span>07.00 – 17.00</span></div>
                    <div class="jadwal-item"><span>Minggu</span><span>Tutup</span></div>
                    <div class="jadwal-item jadwal-ugd"><span>UGD</span><span>24 Jam</span></div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection