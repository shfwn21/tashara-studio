<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="@yield('meta_description', config('tashara.tagline') . ' — layanan fotografi dan videografi profesional untuk momen spesialmu.')">
    <meta name="theme-color" content="#111111">
    <title>@yield('title', 'Tashara Studio') - {{ config('tashara.name') }}</title>
    <link rel="icon" href="{{ asset('images/logo.tashara2.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root { --brand: #F7931E; --dark: #111; }
        body { background: #faf8f5; }
        a, button, input, select, textarea { -webkit-tap-highlight-color: transparent; }
        :focus-visible { outline: 3px solid rgba(247,147,30,.8); outline-offset: 3px; }
        .skip-link { position: absolute; top: -50px; left: 1rem; z-index: 1100; padding: .6rem 1rem; background: #fff; color: #111; border-radius: .5rem; }
        .skip-link:focus { top: .5rem; }
        .btn-brand { background: var(--brand); border-color: var(--brand); color: #fff; font-weight: 600; }
        .btn-brand:hover { background: #db7f0f; border-color: #db7f0f; color: #fff; }
        .btn-outline-brand { border-color: var(--brand); color: var(--brand); }
        .btn-outline-brand:hover { background: var(--brand); color: #fff; }
        .text-brand { color: var(--brand) !important; }
        .navbar .nav-link.active, .navbar .nav-link:hover { color: var(--brand); }
        .hero { background: radial-gradient(ellipse at 82% 25%, rgba(247,147,30,.22), transparent 34%), linear-gradient(135deg, #111 58%, #3a2406); color: #fff; }
        .hero .badge { letter-spacing: .04em; }
        .hero-card { background: rgba(255,255,255,.07); border: 1px solid rgba(255,255,255,.14); box-shadow: 0 1.5rem 3rem rgba(0,0,0,.2); }
        .hero-detail { background: rgba(0,0,0,.22); }
        .service-point { display: flex; align-items: center; gap: .75rem; min-height: 64px; padding: 1rem 1.1rem; background: #fff; border: 1px solid #eee8df; border-radius: .9rem; font-weight: 600; }
        .service-point i { font-size: 1.3rem; }
        .section-title { font-weight: 800; }
        .section-title span { color: var(--brand); }
        .card-hover { transition: transform .2s ease, box-shadow .2s ease; }
        .card-hover:hover { transform: translateY(-4px); box-shadow: 0 .5rem 1.2rem rgba(0,0,0,.12); }
        .portofolio-image, .portofolio-placeholder { width: 100%; height: clamp(150px, 24vw, 260px); object-fit: cover; }
        .portofolio-placeholder { background-size: cover; }
        .navbar-brand img { object-fit: contain; }
        .avatar { width: 64px; height: 64px; border-radius: 50%; background: var(--brand); color: #fff;
                  display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 1.3rem; }
        .wa-float { position: fixed; right: 18px; bottom: 18px; z-index: 1030; width: 56px; height: 56px; border-radius: 50%;
                    background: #25D366; color: #fff; font-size: 1.8rem; display: flex; align-items: center;
                    justify-content: center; box-shadow: 0 4px 12px rgba(0,0,0,.3); text-decoration: none; }
        footer { background: var(--dark); color: #ccc; }
        footer a { color: #ccc; text-decoration: none; }
        footer a:hover { color: var(--brand); }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { scroll-behavior: auto !important; transition-duration: .01ms !important; }
        }
    </style>
    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100">
<a href="#main-content" class="skip-link">Lewati ke konten utama</a>
<nav class="navbar navbar-expand-lg bg-white shadow-sm sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2 fw-bold py-0" href="{{ route('home') }}">
   <img src="{{ asset('images/logo.tashara2.png') }}"
     alt="Tashara Studio"
     style="height: 68px !important; max-height: 72px !important; width: auto !important; object-fit: contain;">
</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav" aria-controls="nav" aria-expanded="false" aria-label="Buka navigasi"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#paket">Paket</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('portofolio') ? 'active' : '' }}" href="{{ route('portofolio') }}">Portofolio</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#tim">Tim</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#kontak">Kontak</a></li>
                @auth
                    @if(auth()->user()->isAdmin())
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.dashboard') }}">Admin</a></li>
                    @else
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('booking.index') ? 'active' : '' }}" href="{{ route('booking.index') }}">Booking Saya</a></li>
                    @endif
                    <li class="nav-item ms-lg-2">
                        <form method="POST" action="{{ route('logout') }}" class="d-inline">@csrf
                            <button class="btn btn-sm btn-outline-secondary">Keluar ({{ \Illuminate\Support\Str::words(auth()->user()->name, 1, '') }})</button>
                        </form>
                    </li>
                @else
                    <li class="nav-item ms-lg-2"><a class="btn btn-sm btn-outline-brand" href="{{ route('login') }}">Masuk</a></li>
                    <li class="nav-item"><a class="btn btn-sm btn-brand" href="{{ route('register') }}">Daftar</a></li>
                @endauth
                <li class="nav-item"><a class="btn btn-sm btn-dark ms-lg-1" href="{{ route('booking.create') }}"><i class="bi bi-camera"></i> Booking</a></li>
            </ul>
        </div>
    </div>
</nav>

<main id="main-content" class="flex-grow-1">
    @if(session('success') || session('error'))
        <div class="container mt-3">
            @if(session('success'))<div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>@endif
            @if(session('error'))<div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>@endif
        </div>
    @endif
    @yield('content')
</main>

<footer class="mt-5 pt-5 pb-3">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-5">
                <div class="d-flex align-items-center gap-2 mb-2"><img src="{{ asset('images/logo.tashara2.png') }}" height="44" alt="">=""><h5 class="text-white mb-0">Tashara Studio</h5></div>
                <p class="small">{{ config('tashara.tagline') }}</p>
            </div>
            <div class="col-md-4">
                <h6 class="text-white">Hubungi Kami</h6>
                <ul class="list-unstyled small">
                    <li><a href="https://wa.me/{{ config('tashara.whatsapp') }}" target="_blank" rel="noopener noreferrer"><i class="bi bi-whatsapp"></i> {{ config('tashara.whatsapp_display') }}</a></li>
                    <li><a href="{{ config('tashara.instagram') }}" target="_blank" rel="noopener noreferrer"><i class="bi bi-instagram"></i> {{ config('tashara.instagram_handle') }}</a></li>
                </ul>
            </div>
            <div class="col-md-3">
                <h6 class="text-white">Menu</h6>
                <ul class="list-unstyled small">
                    <li><a href="{{ route('portofolio') }}">Portofolio</a></li>
                    <li><a href="{{ route('booking.create') }}">Booking</a></li>
                    <li><a href="{{ route('login') }}">Masuk</a></li>
                </ul>
            </div>
        </div>
        <hr class="border-secondary">
        <p class="small text-center mb-0">&copy; {{ date('Y') }} Tashara Studio. Muhammad Dhani Pratama (2024230002) &amp; Shafwan Fadhiil Ilham (2024230021) - Teknologi Informasi.</p>
    </div>
</footer>

<a class="wa-float" href="https://wa.me/{{ config('tashara.whatsapp') }}?text={{ urlencode('Halo Tashara Studio, saya ingin bertanya tentang jasa foto/video.') }}" target="_blank" rel="noopener noreferrer" title="Chat WhatsApp" aria-label="Chat Tashara Studio melalui WhatsApp"><i class="bi bi-whatsapp"></i></a>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
