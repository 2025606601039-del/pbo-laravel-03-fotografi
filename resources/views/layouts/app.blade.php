<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistem Pemesanan Jasa Fotografi &amp; Videografi | @yield('title', 'Panel Studio')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lora:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/studio.css') }}" rel="stylesheet">
    <style>
        :root {
            --studio-bg: #FAF6F2;
            --studio-paper: #FFFDFB;
            --studio-line: #EADFD8;
            --studio-ink: #3B3232;
            --studio-muted: #786B6B;
            --studio-pink: #C97B84;
            --studio-pink-soft: #FDF2F4;
            --studio-pink-line: #F3D5DA;
            --studio-sage: #6B8E78;
            --studio-sage-soft: #F2F7F4;
            --studio-sage-line: #D4E3D9;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light navbar-studio">
        <div class="container">
            <a class="navbar-brand fw-semibold d-flex align-items-center gap-2" href="{{ route('dashboard.index') }}">
                <i class="bi bi-camera2 brand-mark" aria-hidden="true"></i>
                <span><span class="d-block">Lensa Rasa Studio</span><span class="navbar-brand-service d-block">Sistem Pemesanan Jasa Fotografi &amp; Videografi</span></span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavigation" aria-controls="mainNavigation" aria-expanded="false" aria-label="Buka navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNavigation">
                <div class="navbar-nav ms-auto">
                    <a class="nav-link {{ request()->routeIs('dashboard.index') ? 'active' : '' }}" href="{{ route('dashboard.index') }}"><i class="bi bi-grid-1x2-fill"></i>Dashboard</a>
                    <a class="nav-link {{ request()->routeIs('dashboard.packages.*') ? 'active' : '' }}" href="{{ route('dashboard.packages.index') }}"><i class="bi bi-camera-fill"></i>Paket Foto</a>
                    <a class="nav-link {{ request()->routeIs('dashboard.photographers.*') ? 'active' : '' }}" href="{{ route('dashboard.photographers.index') }}"><i class="bi bi-people-fill"></i>Fotografer</a>
                    <a class="nav-link {{ request()->routeIs('dashboard.bookings.*') ? 'active' : '' }}" href="{{ route('dashboard.bookings.index') }}"><i class="bi bi-calendar2-week-fill"></i>Jadwal &amp; Pemesanan</a>
                    <a class="nav-link {{ request()->routeIs('dashboard.reports.*') ? 'active' : '' }}" href="{{ route('dashboard.reports.index') }}"><i class="bi bi-bar-chart-fill"></i>Laporan</a>
                    <a class="nav-link {{ request()->routeIs('dashboard.pbo-showcase') ? 'active' : '' }}" href="{{ route('dashboard.pbo-showcase') }}"><i class="bi bi-diagram-3-fill"></i>Arsitektur PBO</a>
                    <a class="nav-link" href="{{ route('home') }}" target="_blank" rel="noopener"><i class="bi bi-box-arrow-up-right"></i>Lihat situs</a>
                    <form method="POST" action="{{ route('logout') }}" class="ms-lg-2">
                        @csrf
                        <button class="btn btn-sm btn-outline-secondary"><i class="bi bi-box-arrow-right me-1"></i>Keluar</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <main class="container py-4 py-lg-5">
        @if (session('success'))
            <div class="alert alert-success alert-icon alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill"></i>
                <div class="alert-icon-content">{{ session('success') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger alert-icon alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-octagon-fill"></i>
                <div class="alert-icon-content">{{ session('error') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger alert-icon" role="alert">
                <i class="bi bi-exclamation-octagon-fill"></i>
                <div class="alert-icon-content">
                    <p class="fw-semibold mb-1">Periksa kembali data yang dimasukkan:</p>
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
