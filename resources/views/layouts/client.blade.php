<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#121417">
    <title>@yield('title', 'Fotografi Profesional') | Lensa Kita</title>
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
            <a class="navbar-brand fw-semibold" href="{{ route('home') }}"><i class="bi bi-camera2 me-2"></i>Lensa Kita</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#clientNavigation" aria-controls="clientNavigation" aria-expanded="false" aria-label="Buka navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="clientNavigation">
                <div class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                    <a class="nav-link" href="{{ route('home') }}#layanan">Layanan</a>
                    <a class="nav-link" href="{{ route('home') }}#paket">Paket</a>
                    <a class="nav-link" href="{{ route('booking.check') }}"><i class="bi bi-search me-1"></i>Cek booking</a>
                    <a class="btn btn-sm btn-gold ms-lg-2" href="{{ route('home') }}#pesan">Pesan sesi</a>
                </div>
            </div>
        </div>
    </nav>

    @if (session('success'))
        <div class="container pt-3"><div class="alert alert-success mb-0">{{ session('success') }}</div></div>
    @endif
    @if ($errors->any())
        <div class="container pt-3">
            <div class="alert alert-danger">
                <p class="fw-semibold mb-1">Periksa kembali data yang dimasukkan:</p>
                <ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        </div>
    @endif

    @yield('content')

    <footer class="studio-footer py-4">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
            <span class="font-display fs-5 text-white">Lensa Kita Photography</span>
            <span class="small">Momen berharga, diceritakan dengan cahaya.</span>
            <a class="small text-white-50 text-decoration-none" href="{{ route('login') }}">Panel studio</a>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
