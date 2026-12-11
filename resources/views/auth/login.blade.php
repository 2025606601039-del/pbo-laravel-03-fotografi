@extends('layouts.client')

@section('title', 'Login Panel Studio')

@section('content')
    <main class="auth-shell container py-5">
        <div class="card w-100" style="max-width: 460px">
            <div class="card-body p-4 p-lg-5">
                <div class="text-center mb-4">
                    <div class="benefit-icon mx-auto mb-3"><i class="bi bi-camera2"></i></div>
                    <p class="section-eyebrow mb-2">Akses terbatas</p>
                    <h1 class="h2 mb-2">Panel Studio</h1>
                    <p class="text-secondary mb-0">Masuk untuk mengelola jadwal dan galeri klien.</p>
                </div>
                <form method="POST" action="{{ route('login.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="email" class="form-label">Email admin</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" class="form-control" autocomplete="username" required autofocus>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Kata sandi</label>
                        <input id="password" name="password" type="password" class="form-control" autocomplete="current-password" required>
                    </div>
                    <div class="form-check mb-4">
                        <input id="remember" name="remember" type="checkbox" class="form-check-input">
                        <label for="remember" class="form-check-label">Ingat saya</label>
                    </div>
                    <button class="btn btn-primary w-100"><i class="bi bi-box-arrow-in-right me-2"></i>Masuk ke dashboard</button>
                </form>
            </div>
        </div>
    </main>
@endsection
