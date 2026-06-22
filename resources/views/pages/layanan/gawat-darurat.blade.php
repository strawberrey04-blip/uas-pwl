@extends('layouts.app')
@section('title', 'Gawat Darurat - Klinik Kesehatan KDKMP')
@section('content')

<section class="page-header">
    <div class="container">
        <span class="section-badge">Layanan</span>
        <h1>Gawat <span class="text-red">Darurat</span></h1>
        <p>Penanganan darurat medis 24 jam tanpa henti untuk warga desa.</p>
    </div>
</section>

<section class="section">
    <div class="container" style="max-width:800px;">
        <div style="background:#CC0000; color:white; border-radius:14px; padding:1.5rem; text-align:center; margin-bottom:2rem;">
            <p style="font-size:1rem; margin-bottom:0.5rem;">🚨 Hotline UGD 24 Jam</p>
            <p style="font-size:2rem; font-weight:800;">(0711) 119</p>
        </div>
        <p style="color:var(--gray-600); font-size:1.05rem; line-height:1.9; margin-bottom:2rem;">
            Unit Gawat Darurat (UGD) Klinik Kesehatan KDKMP siap melayani penanganan
            darurat medis selama 24 jam sehari, 7 hari seminggu. Dilengkapi peralatan
            medis modern dan tenaga medis terlatih untuk penanganan cepat dan tepat.
        </p>
        <a href="tel:0711119" class="btn btn-primary">🚨 Hubungi UGD Sekarang</a>
    </div>
</section>

@endsection