@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h2 mb-1">Ringkasan studio</h1>
            <p class="text-secondary mb-0">Jadwal dan aktivitas Lensa Rasa Studio, Pringsewu.</p>
        </div>
        <a href="{{ route('home') }}#pesan" class="btn btn-primary"><i class="bi bi-plus-circle me-2"></i>Lihat halaman studio</a>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card metric-card metric-indigo h-100"><div class="card-body">
                <i class="bi bi-camera-reels metric-icon" aria-hidden="true"></i>
                <p class="metric-label">Total Paket Foto</p>
                <p class="metric-value">{{ $packageCount }}</p>
            </div></div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card metric-card metric-emerald h-100"><div class="card-body">
                <i class="bi bi-people-fill metric-icon" aria-hidden="true"></i>
                <p class="metric-label">Fotografer Tersedia</p>
                <p class="metric-value">{{ $availablePhotographerCount }}</p>
            </div></div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card metric-card metric-amber h-100"><div class="card-body">
                <i class="bi bi-calendar2-check metric-icon" aria-hidden="true"></i>
                <p class="metric-label">Jadwal Sesi Aktif</p>
                <p class="metric-value">{{ $activeSessionCount }}</p>
            </div></div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card metric-card metric-rose h-100"><div class="card-body">
                <i class="bi bi-wallet2 metric-icon" aria-hidden="true"></i>
                <p class="metric-label">Tagihan Belum Lunas</p>
                <p class="metric-value">Rp {{ number_format($unpaidTotal, 0, ',', '.') }}</p>
            </div></div>
        </div>
    </div>

    <section class="card border-0 shadow-sm table-shell">
        <div class="card-header d-flex justify-content-between align-items-center py-3">
            <h2 class="h5 mb-0"><i class="bi bi-calendar3 me-2 text-primary"></i>Jadwal terdekat</h2>
            <a href="{{ route('dashboard.bookings.index') }}" class="btn btn-sm btn-outline-primary">Semua pemesanan <i class="bi bi-arrow-right ms-1"></i></a>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr><th>Tanggal &amp; waktu</th><th>Klien</th><th>Paket</th><th>Fotografer</th><th>Status</th></tr>
                </thead>
                <tbody>
                    @forelse ($upcomingBookings as $booking)
                        <tr>
                            <td>{{ $booking->session_date->format('d M Y') }}<br><span class="text-secondary small">{{ substr($booking->start_time, 0, 5) }}–{{ substr($booking->end_time, 0, 5) }}</span></td>
                            <td><a href="{{ route('dashboard.bookings.show', $booking) }}" class="fw-semibold text-decoration-none">{{ $booking->client_name }}</a><br><span class="small text-secondary">{{ $booking->booking_code }}</span></td>
                            <td>{{ $booking->mediaPackage->name }}</td>
                            <td>{{ $booking->photographer->name }}</td>
                            <td><span class="badge badge-status status-{{ $booking->status }}">{{ str_replace('_', ' ', ucfirst($booking->status)) }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-secondary py-4">Belum ada jadwal mendatang.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
