@extends('layouts.client')

@section('title', 'Dashboard Klien')

@section('content')
    <main class="container section-space">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <p class="section-eyebrow mb-2">Ruang klien</p>
                <h1 class="h2 mb-1">Halo, {{ auth()->user()->name }}</h1>
                <p class="text-secondary mb-0">Pantau pemesanan dan galeri pratinjau Anda.</p>
            </div>
            <a href="{{ route('home') }}#pesan" class="btn btn-primary"><i class="bi bi-calendar-plus me-2"></i>Buat pemesanan</a>
        </div>
        <div class="card border-0 shadow-sm table-shell">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light"><tr><th>Kode</th><th>Tanggal</th><th>Paket</th><th>Fotografer</th><th>Status</th><th></th></tr></thead>
                    <tbody>
                        @forelse ($bookings as $booking)
                            <tr>
                                <td class="fw-semibold">{{ $booking->booking_code }}</td>
                                <td>{{ $booking->session_date->format('d M Y') }}</td>
                                <td>{{ $booking->mediaPackage->name }}</td>
                                <td>{{ $booking->photographer->name }}</td>
                                <td><span class="badge badge-status status-{{ $booking->status }}">{{ str_replace('_', ' ', ucfirst($booking->status)) }}</span></td>
                                <td><a href="{{ route('booking.confirmation', $booking->booking_code) }}" class="btn btn-sm btn-outline-primary">Lihat progres</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center text-secondary py-4">Belum ada pemesanan yang terhubung ke akun ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="mt-4">{{ $bookings->links() }}</div>
    </main>
@endsection
