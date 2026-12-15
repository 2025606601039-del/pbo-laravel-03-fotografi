@extends('layouts.app')

@section('title', 'Jadwal & Pemesanan')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div><h1 class="h2 mb-1"><i class="bi bi-calendar2-week-fill text-primary me-2"></i>Jadwal &amp; Pemesanan</h1><p class="text-secondary mb-0">Cari jadwal dan kelola pusat informasi pemesanan.</p></div>
        <a href="{{ route('dashboard.bookings.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-2"></i>Buat Pemesanan</a>
    </div>

    <form method="GET" action="{{ route('dashboard.bookings.index') }}" class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            @php($activeFilterCount = collect($filters)->filter(fn ($value) => $value !== null && $value !== '')->count())
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label for="search" class="form-label">Cari pemesanan</label>
                    <input id="search" name="search" value="{{ $filters['search'] ?? '' }}" class="form-control" placeholder="Kode, nama klien, paket">
                </div>
                <div class="col-md-2">
                    <label for="session_date" class="form-label">Tanggal sesi</label>
                    <input id="session_date" name="session_date" type="date" value="{{ $filters['session_date'] ?? '' }}" class="form-control">
                </div>
                <div class="col-md-2">
                    <label for="photographer_id" class="form-label">Fotografer</label>
                    <select id="photographer_id" name="photographer_id" class="form-select">
                        <option value="">Semua fotografer</option>
                        @foreach ($photographers as $photographer)
                            <option value="{{ $photographer->id }}" @selected((string) ($filters['photographer_id'] ?? '') === (string) $photographer->id)>{{ $photographer->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="status" class="form-label">Status</label>
                    <select id="status" name="status" class="form-select">
                        <option value="">Semua status</option>
                        @foreach (['scheduled' => 'Terjadwal', 'preview_ready' => 'Pratinjau siap', 'revision' => 'Revisi', 'paid_off' => 'Lunas', 'cancelled' => 'Dibatalkan'] as $value => $label)
                            <option value="{{ $value }}" @selected(($filters['status'] ?? '') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="category" class="form-label">Kategori paket</label>
                    <select id="category" name="category" class="form-select">
                        <option value="">Semua kategori</option>
                        @foreach ($categories as $value => $label)
                            <option value="{{ $value }}" @selected(($filters['category'] ?? '') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 d-flex gap-2">
                    <button class="btn btn-outline-primary"><i class="bi bi-funnel me-1"></i>Filter</button>
                    <a href="{{ route('dashboard.bookings.index') }}" class="btn btn-outline-secondary">Hapus filter</a>
                    @if ($activeFilterCount > 0)
                        <span class="align-self-center badge text-bg-light border">{{ $activeFilterCount }} filter aktif</span>
                    @endif
                </div>
            </div>
        </div>
    </form>

    <div class="card border-0 shadow-sm table-shell">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light"><tr><th>Tanggal</th><th>Pemesanan</th><th>Paket</th><th>Fotografer</th><th>Harga domain</th><th>Belum dibayar</th><th>Status</th></tr></thead>
                <tbody>
                    @forelse ($bookings as $item)
                        @php($booking = $item['booking'])
                        @php($domain = $item['domain'])
                        @php($remaining = max(0, $booking->total_price - (int) ($booking->payments_sum_amount ?? 0)))
                        <tr>
                            <td>{{ $booking->session_date->format('d M Y') }}<br><span class="small text-secondary">{{ substr($booking->start_time, 0, 5) }}–{{ substr($booking->end_time, 0, 5) }}</span></td>
                            <td><a href="{{ route('dashboard.bookings.show', $booking) }}" class="fw-semibold text-decoration-none">{{ $booking->client_name }}</a><br><span class="small text-secondary">{{ $booking->booking_code }}</span></td>
                            <td><span class="badge badge-category category-{{ $domain->packageCategory() }}">{{ $domain->packageCategory() === 'wedding' ? 'Wedding' : 'Product Shoot' }}</span><br><span class="small">{{ $booking->mediaPackage->name }}</span></td>
                            <td>{{ $booking->photographer->name }}</td>
                            <td>Rp {{ number_format($domain->calculateTotalPrice(), 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($remaining, 0, ',', '.') }}</td>
                            <td><span class="badge badge-status status-{{ $booking->status }}">{{ str_replace('_', ' ', ucfirst($booking->status)) }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-secondary py-4">Tidak ada pemesanan yang sesuai filter.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-4">{{ $bookings->links() }}</div>
@endsection
