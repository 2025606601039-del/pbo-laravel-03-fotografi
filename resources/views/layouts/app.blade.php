<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard Studio') | Lensa Kita Photography</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/studio.css') }}" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark navbar-studio">
        <div class="container">
            <a class="navbar-brand fw-semibold" href="{{ route('dashboard.index') }}"><i class="bi bi-camera2 me-2"></i>Lensa Kita <span class="text-white-50 small">STUDIO</span></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavigation" aria-controls="mainNavigation" aria-expanded="false" aria-label="Buka navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNavigation">
                <div class="navbar-nav ms-auto">
                    <a class="nav-link {{ request()->routeIs('dashboard.index') ? 'active' : '' }}" href="{{ route('dashboard.index') }}"><i class="bi bi-grid me-1"></i>Dashboard</a>
                    <a class="nav-link {{ request()->routeIs('dashboard.packages.*') ? 'active' : '' }}" href="{{ route('dashboard.packages.index') }}">Paket Foto</a>
                    <a class="nav-link {{ request()->routeIs('dashboard.photographers.*') ? 'active' : '' }}" href="{{ route('dashboard.photographers.index') }}">Fotografer</a>
                    <a class="nav-link {{ request()->routeIs('dashboard.bookings.*') ? 'active' : '' }}" href="{{ route('dashboard.bookings.index') }}">Jadwal &amp; Pemesanan</a>
                    <a class="nav-link {{ request()->routeIs('dashboard.pbo-showcase') ? 'active' : '' }}" href="{{ route('dashboard.pbo-showcase') }}">Arsitektur PBO</a>
                    <a class="nav-link" href="{{ route('home') }}" target="_blank" rel="noopener">Lihat situs</a>
                    <form method="POST" action="{{ route('logout') }}" class="ms-lg-2">
                        @csrf
                        <button class="btn btn-sm btn-outline-light">Keluar</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <main class="container py-4 py-lg-5">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                <p class="fw-semibold mb-1">Periksa kembali data yang dimasukkan:</p>
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
