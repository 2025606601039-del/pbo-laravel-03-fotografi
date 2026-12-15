@extends('layouts.app')

@section('title', 'Buat Pemesanan')

@section('content')
    <div class="mb-4"><h1 class="h2 mb-1"><i class="bi bi-calendar-plus-fill text-primary me-2"></i>Buat Pemesanan</h1><p class="text-secondary mb-0">Harga dan DP akan dihitung ulang oleh sistem berdasarkan paket domain.</p></div>
    <div class="card border-0 shadow-sm"><div class="card-body p-4">
        <form method="POST" action="{{ route('dashboard.bookings.store') }}">
            @csrf
            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    Periksa kembali data pemesanan yang belum valid.
                </div>
            @endif
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="client_name" class="form-label">Nama klien</label>
                    <input id="client_name" name="client_name" value="{{ old('client_name') }}" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label for="client_phone" class="form-label">Telepon klien</label>
                    <input id="client_phone" name="client_phone" value="{{ old('client_phone') }}" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label for="media_package_id" class="form-label">Paket foto</label>
                    <select id="media_package_id" name="media_package_id" class="form-select" required>
                        <option value="">Pilih paket</option>
                        @foreach ($packages as $item)
                            <option value="{{ $item['record']->id }}" @selected((string) old('media_package_id') === (string) $item['record']->id)>
                                {{ $item['record']->name }} — Rp {{ number_format($item['domain']->calculateTotalPrice(), 0, ',', '.') }} (DP Rp {{ number_format($item['domain']->calculateDownPayment(), 0, ',', '.') }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label for="photographer_id" class="form-label">Fotografer tersedia</label>
                    <select id="photographer_id" name="photographer_id" class="form-select" required>
                        <option value="">Pilih fotografer</option>
                        @foreach ($photographers as $photographer)
                            <option value="{{ $photographer->id }}" @selected((string) old('photographer_id') === (string) $photographer->id)>{{ $photographer->name }} — {{ $photographer->specialty }}</option>
                        @endforeach
                    </select>
                    @if ($photographers->isEmpty())
                        <div class="form-text text-danger">Belum ada fotografer berstatus tersedia.</div>
                    @endif
                </div>
                <div class="col-md-4">
                    <label for="session_date" class="form-label">Tanggal sesi</label>
                    <input id="session_date" name="session_date" type="date" min="{{ today()->toDateString() }}" value="{{ old('session_date') }}" class="form-control @error('session_date') is-invalid @enderror" required>
                    @error('session_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label for="start_time" class="form-label">Waktu mulai</label>
                    <input id="start_time" name="start_time" type="time" value="{{ old('start_time') }}" class="form-control @error('start_time') is-invalid @enderror" required>
                    @error('start_time')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label for="end_time" class="form-label">Waktu selesai</label>
                    <input id="end_time" name="end_time" type="time" value="{{ old('end_time') }}" class="form-control @error('end_time') is-invalid @enderror" required>
                    @error('end_time')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <label for="location" class="form-label">Lokasi sesi</label>
                    <input id="location" name="location" value="{{ old('location') }}" class="form-control" required>
                </div>
                <div class="col-12">
                    <label for="notes" class="form-label">Catatan (opsional)</label>
                    <textarea id="notes" name="notes" rows="3" class="form-control">{{ old('notes') }}</textarea>
                </div>
            </div>
            <div class="d-flex gap-2 mt-4">
                <button class="btn btn-primary" @disabled($photographers->isEmpty() || $packages->isEmpty())><i class="bi bi-check2-circle me-2"></i>Simpan Pemesanan</button>
                <a href="{{ route('dashboard.bookings.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div></div>
@endsection
