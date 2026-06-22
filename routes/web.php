<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.home');
})->name('home');

Route::get('/tentang', function () {
    return view('pages.tentang');
})->name('tentang');

Route::get('/dokter', function () {
    return view('pages.dokter');
})->name('dokter');

Route::get('/kontak', function () {
    return view('pages.kontak');
})->name('kontak');

Route::get('/reservasi', function () {
    return view('pages.reservasi');
})->name('reservasi');

Route::prefix('layanan')->group(function () {
    Route::get('/rawat-jalan', fn() => view('pages.layanan.rawat-jalan'))->name('layanan.rawat-jalan');
    Route::get('/rawat-inap', fn() => view('pages.layanan.rawat-inap'))->name('layanan.rawat-inap');
    Route::get('/gawat-darurat', fn() => view('pages.layanan.gawat-darurat'))->name('layanan.gawat-darurat');
    Route::get('/laboratorium', fn() => view('pages.layanan.laboratorium'))->name('layanan.laboratorium');
    Route::get('/radiologi', fn() => view('pages.layanan.radiologi'))->name('layanan.radiologi');
});

Route::prefix('informasi')->group(function () {
    Route::get('/berita', fn() => view('pages.informasi.berita'))->name('informasi.berita');
    Route::get('/pengumuman', fn() => view('pages.informasi.pengumuman'))->name('informasi.pengumuman');
    Route::get('/tarif', fn() => view('pages.informasi.tarif'))->name('informasi.tarif');
});

Route::post('/reservasi', function () {
    request()->validate([
        'nama'    => 'required',
        'no_hp'   => 'required',
        'poli'    => 'required',
        'tanggal' => 'required|date|after:today',
        'jam'     => 'required',
        'jaminan' => 'required',
    ]);

    return back()->with('success', 'Reservasi berhasil! Kami akan menghubungi Anda via WhatsApp untuk konfirmasi.');
})->name('reservasi.store');

Route::post('/kontak', function () {
    request()->validate([
        'nama'   => 'required',
        'no_hp'  => 'required',
        'subjek' => 'required',
        'pesan'  => 'required',
    ]);

    return back()->with('success', 'Pesan Anda berhasil dikirim! Kami akan segera menghubungi Anda.');
})->name('kontak.store');