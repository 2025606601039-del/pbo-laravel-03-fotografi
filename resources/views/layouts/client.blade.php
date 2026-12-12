<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#FAF6F2">
    <title>Sistem Pemesanan Jasa Fotografi &amp; Videografi | @yield('title', 'Lensa Rasa Studio')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lora:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/studio.css') }}" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light navbar-studio">
        <div class="container">
            <a class="navbar-brand fw-semibold d-flex align-items-center gap-2" href="{{ route('home') }}">
                <i class="bi bi-camera2 brand-mark" aria-hidden="true"></i>
                <span><span class="d-block">Lensa Rasa Studio</span><span class="navbar-brand-service d-block">Sistem Pemesanan Jasa Fotografi &amp; Videografi</span></span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#clientNavigation" aria-controls="clientNavigation" aria-expanded="false" aria-label="Buka navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="clientNavigation">
                <div class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                    <a class="nav-link" href="{{ route('home') }}#layanan"><i class="bi bi-stars"></i>Layanan</a>
                    <a class="nav-link" href="{{ route('home') }}#paket"><i class="bi bi-grid"></i>Paket</a>
                    <a class="nav-link" href="{{ route('booking.check') }}"><i class="bi bi-search me-1"></i>Cek booking</a>
                    <a class="btn btn-sm btn-gold ms-lg-2" href="{{ route('home') }}#pesan"><i class="bi bi-calendar-plus me-1"></i>Pesan sesi</a>
                    @auth
                        @if (auth()->user()->role === 'admin')
                            <a class="nav-link" href="{{ route('dashboard.index') }}">Dashboard admin</a>
                        @else
                            <a class="nav-link" href="{{ route('member.dashboard') }}">Dashboard saya</a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="btn btn-sm btn-outline-secondary">Keluar</button>
                        </form>
                    @else
                        <a class="nav-link" href="{{ route('login') }}">Masuk</a>
                        <a class="nav-link" href="{{ route('register') }}">Daftar</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    @if (session('success'))
        <div class="container pt-3"><div class="alert alert-success alert-icon mb-0"><i class="bi bi-check-circle-fill"></i><div class="alert-icon-content">{{ session('success') }}</div></div></div>
    @endif
    @if (session('error'))
        <div class="container pt-3"><div class="alert alert-danger alert-icon mb-0"><i class="bi bi-exclamation-octagon-fill"></i><div class="alert-icon-content">{{ session('error') }}</div></div></div>
    @endif
    @if ($errors->any())
        <div class="container pt-3">
            <div class="alert alert-danger alert-icon">
                <i class="bi bi-exclamation-octagon-fill"></i>
                <div class="alert-icon-content">
                    <p class="fw-semibold mb-1">Periksa kembali data yang dimasukkan:</p>
                    <ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            </div>
        </div>
    @endif

    @yield('content')

    <footer class="studio-footer py-4">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
            <span class="font-display fs-5 text-white">Lensa Rasa Studio</span>
            <span class="small">Dokumentasi foto di Pringsewu dan sekitarnya.</span>
            <a class="small text-white-50 text-decoration-none" href="{{ route('login') }}">Panel studio</a>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
