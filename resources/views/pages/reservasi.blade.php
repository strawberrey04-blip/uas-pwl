@extends('layouts.app')
@section('title', 'Buat Reservasi - Klinik Kesehatan KDKMP')
@section('content')

<section class="page-header">
    <div class="container">
        <span class="section-badge">Pendaftaran Online</span>
        <h1>Buat <span class="text-red">Reservasi</span></h1>
        <p>Daftarkan jadwal kunjungan Anda secara online. Mudah, cepat, dan tanpa antri lama.</p>
    </div>
</section>

<section class="section">
    <div class="container reservasi-grid">

        <div class="reservasi-form-wrap">
            <h3>Isi Data Reservasi</h3>

            @if(session('success'))
                <div class="alert alert-success">✅ {{ session('success') }}</div>
            @endif

            <form action="{{ route('reservasi.store') }}" method="POST" class="reservasi-form">
                @csrf
                <div class="form-group">
                    <label for="nama">Nama Lengkap <span class="required">*</span></label>
                    <input type="text" id="nama" name="nama" placeholder="Masukkan nama lengkap Anda" value="{{ old('nama') }}" required>
                    @error('nama') <span class="form-error">{{ $message }}</span> @enderror
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="no_hp">Nomor HP <span class="required">*</span></label>
                        <input type="tel" id="no_hp" name="no_hp" placeholder="08xxxxxxxxxx" value="{{ old('no_hp') }}" required>
                        @error('no_hp') <span class="form-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label for="tgl_lahir">Tanggal Lahir</label>
                        <input type="date" id="tgl_lahir" name="tgl_lahir" value="{{ old('tgl_lahir') }}">
                    </div>
                </div>
                <div class="form-group">
                    <label for="poli">Pilih Poli / Spesialis <span class="required">*</span></label>
                    <select id="poli" name="poli" required>
                        <option value="">-- Pilih Poli --</option>
                        <option value="umum" {{ old('poli')=='umum'?'selected':'' }}>Poli Umum</option>
                        <option value="jantung" {{ old('poli')=='jantung'?'selected':'' }}>Poli Jantung</option>
                        <option value="kandungan" {{ old('poli')=='kandungan'?'selected':'' }}>Poli Kandungan</option>
                        <option value="anak" {{ old('poli')=='anak'?'selected':'' }}>Poli Anak</option>
                        <option value="penyakit-dalam" {{ old('poli')=='penyakit-dalam'?'selected':'' }}>Poli Penyakit Dalam</option>
                        <option value="ortopedi" {{ old('poli')=='ortopedi'?'selected':'' }}>Poli Ortopedi</option>
                        <option value="mata" {{ old('poli')=='mata'?'selected':'' }}>Poli Mata</option>
                        <option value="gigi" {{ old('poli')=='gigi'?'selected':'' }}>Poli Gigi & Mulut</option>
                    </select>
                    @error('poli') <span class="form-error">{{ $message }}</span> @enderror
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="tanggal">Tanggal Kunjungan <span class="required">*</span></label>
                        <input type="date" id="tanggal" name="tanggal" min="{{ date('Y-m-d', strtotime('+1 day')) }}" value="{{ old('tanggal') }}" required>
                        @error('tanggal') <span class="form-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label for="jam">Jam Kunjungan <span class="required">*</span></label>
                        <select id="jam" name="jam" required>
                            <option value="">-- Pilih Jam --</option>
                            <option value="07:00" {{ old('jam')=='07:00'?'selected':'' }}>07:00</option>
                            <option value="08:00" {{ old('jam')=='08:00'?'selected':'' }}>08:00</option>
                            <option value="09:00" {{ old('jam')=='09:00'?'selected':'' }}>09:00</option>
                            <option value="10:00" {{ old('jam')=='10:00'?'selected':'' }}>10:00</option>
                            <option value="13:00" {{ old('jam')=='13:00'?'selected':'' }}>13:00</option>
                            <option value="14:00" {{ old('jam')=='14:00'?'selected':'' }}>14:00</option>
                            <option value="15:00" {{ old('jam')=='15:00'?'selected':'' }}>15:00</option>
                        </select>
                        @error('jam') <span class="form-error">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="form-group">
                    <label for="jaminan">Jenis Jaminan <span class="required">*</span></label>
                    <select id="jaminan" name="jaminan" required>
                        <option value="">-- Pilih Jaminan --</option>
                        <option value="umum" {{ old('jaminan')=='umum'?'selected':'' }}>Umum / Pribadi</option>
                        <option value="bpjs" {{ old('jaminan')=='bpjs'?'selected':'' }}>BPJS Kesehatan</option>
                        <option value="asuransi" {{ old('jaminan')=='asuransi'?'selected':'' }}>Asuransi Swasta</option>
                        <option value="koperasi" {{ old('jaminan')=='koperasi'?'selected':'' }}>Anggota Koperasi KDKMP</option>
                    </select>
                    @error('jaminan') <span class="form-error">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label for="keluhan">Keluhan / Catatan</label>
                    <textarea id="keluhan" name="keluhan" rows="4" placeholder="Tuliskan keluhan atau catatan tambahan (opsional)">{{ old('keluhan') }}</textarea>
                </div>
                <button type="submit" class="btn btn-primary btn-block">📅 Konfirmasi Reservasi</button>
            </form>
        </div>

        <div class="reservasi-info">
            <div class="info-card">
                <h4>📋 Syarat & Ketentuan</h4>
                <ul>
                    <li>Reservasi dilakukan minimal 1 hari sebelum kunjungan</li>
                    <li>Hadir 15 menit sebelum jadwal yang ditentukan</li>
                    <li>Bawa kartu identitas (KTP/KK)</li>
                    <li>Bawa kartu BPJS jika menggunakan jaminan BPJS</li>
                    <li>Anggota KDKMP mendapat prioritas & diskon khusus</li>
                    <li>Konfirmasi akan dikirim via WhatsApp</li>
                </ul>
            </div>
            <div class="info-card info-card-red">
                <h4>📞 Butuh Bantuan?</h4>
                <p>Hubungi kami jika ada pertanyaan seputar reservasi.</p>
                <a href="tel:0711123456" class="btn btn-white" style="margin-top:1rem; width:100%; justify-content:center;">
                    (0711) 123-4567
                </a>
            </div>
            <div class="info-card">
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