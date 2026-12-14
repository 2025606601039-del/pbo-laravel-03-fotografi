@extends('layouts.client')

@section('title', 'Daftar Akun Klien')

@section('content')
    <main class="auth-shell container py-5">
        <div class="card w-100" style="max-width: 500px">
            <div class="card-body p-4 p-lg-5">
                <div class="text-center mb-4">
                    <div class="benefit-icon mx-auto mb-3"><i class="bi bi-person-plus"></i></div>
                    <p class="section-eyebrow mb-2">Akun klien</p>
                    <h1 class="h2 mb-2">Buat akun</h1>
                    <p class="text-secondary mb-0">Daftar untuk melihat pemesanan Anda di satu tempat.</p>
                </div>
                <form method="POST" action="{{ route('register.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label">Nama</label>
                        <input id="name" name="name" value="{{ old('name') }}" class="form-control" autocomplete="name" required autofocus>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" class="form-control" autocomplete="email" required>
                        <div class="form-text">Gunakan email valid yang belum pernah didaftarkan.</div>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Kata sandi</label>
                        <input id="password" name="password" type="password" class="form-control" autocomplete="new-password" required>
                        <div class="form-text">Buat kata sandi sendiri, lalu masukkan ulang dengan sama persis.</div>
                    </div>
                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label">Ulangi kata sandi</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" class="form-control" autocomplete="new-password" required>
                    </div>
                    <button class="btn btn-primary w-100"><i class="bi bi-person-check me-2"></i>Daftar sebagai klien</button>
                </form>
                <p class="text-center text-secondary small mt-4 mb-0">Sudah memiliki akun? <a href="{{ route('login') }}">Masuk</a></p>
            </div>
        </div>
    </main>
@endsection
