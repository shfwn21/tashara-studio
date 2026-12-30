@extends('layouts.app')
@section('title', 'Beranda')

@section('content')
<section class="hero py-5">
    <div class="container py-4">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <span class="badge bg-warning text-dark mb-3">Fotografi &amp; Videografi</span>
                <h1 class="display-4 fw-bold">Abadikan momen,<br><span class="text-brand">ceritakan kisahmu.</span></h1>
                <p class="lead text-white-50">{{ config('tashara.tagline') }} Pilih paket, pilih fotografer &amp; videografer favoritmu, lalu booking langsung dari website.</p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('booking.create') }}" class="btn btn-brand btn-lg"><i class="bi bi-calendar-plus"></i> Booking Sekarang</a>
                    <a href="{{ route('portofolio') }}" class="btn btn-outline-light btn-lg">Lihat Portofolio</a>
                </div>
                <div class="mt-4 d-flex flex-wrap gap-3 small">
                    <a class="text-white text-decoration-none" href="https://wa.me/{{ config('tashara.whatsapp') }}" target="_blank" rel="noopener noreferrer"><i class="bi bi-whatsapp text-success"></i> {{ config('tashara.whatsapp_display') }}</a>
                    <a class="text-white text-decoration-none" href="{{ config('tashara.instagram') }}" target="_blank" rel="noopener noreferrer"><i class="bi bi-instagram text-danger"></i> {{ config('tashara.instagram_handle') }}</a>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="hero-card text-center rounded-4 p-4 p-md-5">
                   <img src="{{ asset('images/logo-tashara2.webp') }}"
                alt="Logo Tashara Studio"
            class="img-fluid rounded-4 mb-4"
             style="max-width:260px;background:#ffffff;padding:14px;">
                    <div class="row g-2 text-start">
                        <div class="col-6"><div class="hero-detail rounded-3 p-3 h-100"><small class="text-white-50">Mulai booking</small><div class="fw-semibold"><i class="bi bi-calendar-check text-brand me-1"></i> Online</div></div></div>
                        <div class="col-6"><div class="hero-detail rounded-3 p-3 h-100"><small class="text-white-50">Uang muka</small><div class="fw-semibold"><i class="bi bi-wallet2 text-brand me-1"></i> {{ config('tashara.dp_percent') }}%</div></div></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="container py-4" aria-label="Keunggulan layanan">
    <div class="row g-3">
        <div class="col-md-4"><div class="service-point"><i class="bi bi-grid-1x2 text-brand"></i><span>Pilihan paket foto dan video</span></div></div>
        <div class="col-md-4"><div class="service-point"><i class="bi bi-calendar2-check text-brand"></i><span>Pilih tanggal dan crew langsung</span></div></div>
        <div class="col-md-4"><div class="service-point"><i class="bi bi-shield-check text-brand"></i><span>Pembayaran bertahap dan tercatat</span></div></div>
    </div>
</section>

<section id="paket" class="container py-5">
    <h2 class="section-title text-center mb-1">Paket <span>Layanan</span></h2>
    <p class="text-center text-muted mb-4">DP {{ config('tashara.dp_percent') }}% untuk mengunci jadwal, sisanya dilunasi sebelum acara selesai.</p>
    <div class="row g-4 justify-content-center">
        @forelse($packages as $p)
        <div class="col-md-6 col-lg-3">
            <div class="card h-100 border-0 shadow-sm card-hover">
                <div class="card-body d-flex flex-column">
                    <span class="badge bg-dark align-self-start mb-2">{{ $p->typeLabel() }}</span>
                    <h5>{{ $p->name }}</h5>
                    <div class="fs-4 fw-bold text-brand">{{ \App\Support\Money::rp($p->price) }}</div>
                    <small class="text-muted mb-2">{{ $p->duration_hours }} jam &middot; DP {{ \App\Support\Money::rp($p->dpAmount()) }}</small>
                    <p class="small">{{ $p->description }}</p>
                    <ul class="small ps-3 flex-grow-1">
                        @foreach($p->featureList() as $f)<li>{{ $f }}</li>@endforeach
                    </ul>
                    <a href="{{ route('booking.create', ['paket' => $p->id]) }}" class="btn btn-brand w-100 mt-2">Pilih Paket</a>
                </div>
            </div>
        </div>
        @empty
        <p class="text-center text-muted">Belum ada paket.</p>
        @endforelse
    </div>
</section>

<section class="bg-white py-5">
    <div class="container">
        <h2 class="section-title text-center mb-4">Cara <span>Booking &amp; Bayar</span></h2>
        <div class="row g-3 text-center">
            @foreach([
                ['bi-person-plus', '1. Daftar / Masuk', 'Buat akun pelanggan.'],
                ['bi-calendar-plus', '2. Isi Booking', 'Pilih paket, tanggal, dan crew.'],
                ['bi-cash-coin', '3. Bayar DP ' . config('tashara.dp_percent') . '%', 'Transfer & unggah bukti dalam ' . config('tashara.dp_hours') . ' jam.'],
                ['bi-patch-check', '4. Jadwal Terkonfirmasi', 'Admin memverifikasi, jadwal terkunci.'],
                ['bi-wallet2', '5. Pelunasan', 'Bayar sisa ' . (100 - config('tashara.dp_percent')) . '% dan unggah bukti.'],
                ['bi-camera', '6. Sesi Foto/Video', 'Crew datang, hasil kami kirim.'],
            ] as [$icon, $t, $d])
            <div class="col-6 col-lg-2">
                <i class="bi {{ $icon }} fs-1 text-brand"></i>
                <h6 class="mt-2">{{ $t }}</h6>
                <small class="text-muted">{{ $d }}</small>
            </div>
            @endforeach
        </div>
        <p class="text-center small text-muted mt-4 mb-0">Jika DP belum dibayar dalam {{ config('tashara.dp_hours') }} jam, booking otomatis dibatalkan dan jadwal dibuka kembali.</p>
    </div>
</section>

<section class="container py-5">
    <h2 class="section-title text-center mb-4">Portofolio <span>Terbaru</span></h2>
    <div class="row g-3">
        @foreach($portofolios as $item)
            <div class="col-6 col-lg-4">@include('partials.portofolio-card', ['item' => $item])</div>
        @endforeach
    </div>
    <div class="text-center mt-4"><a href="{{ route('portofolio') }}" class="btn btn-outline-dark">Lihat Semua</a></div>
</section>

<section id="tim" class="bg-white py-5">
    <div class="container">
        <h2 class="section-title text-center mb-4">Tim <span>Kami</span></h2>
        <div class="row g-4 justify-content-center">
            @foreach($crews as $c)
            <div class="col-6 col-lg-3">
                <div class="card border-0 shadow-sm h-100 text-center">
                    <div class="card-body">
                        <div class="avatar mx-auto mb-2">{{ $c->initials() }}</div>
                        <h6 class="mb-0">{{ $c->name }}</h6>
                        <span class="badge {{ $c->role === 'fotografer' ? 'bg-warning text-dark' : 'bg-dark' }} my-1">{{ $c->roleLabel() }}</span>
                        <div class="small text-muted">{{ $c->specialty }}</div>
                        @if($c->bio)<div class="small mt-1">{{ $c->bio }}</div>@endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<section id="kontak" class="container py-5 text-center">
    <h2 class="section-title mb-3">Hubungi <span>Kami</span></h2>
    <p class="text-muted">Ada pertanyaan sebelum booking? Chat langsung.</p>
    <a href="https://wa.me/{{ config('tashara.whatsapp') }}" target="_blank" rel="noopener noreferrer" class="btn btn-success btn-lg me-2"><i class="bi bi-whatsapp"></i> {{ config('tashara.whatsapp_display') }}</a>
    <a href="{{ config('tashara.instagram') }}" target="_blank" rel="noopener noreferrer" class="btn btn-dark btn-lg"><i class="bi bi-instagram"></i> {{ config('tashara.instagram_handle') }}</a>
</section>
@endsection
