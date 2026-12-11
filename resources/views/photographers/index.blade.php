@extends('layouts.app')

@section('title', 'Fotografer')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div><h1 class="h2 mb-1"><i class="bi bi-people-fill text-primary me-2"></i>Fotografer</h1><p class="text-secondary mb-0">Kelola profil, spesialisasi, dan ketersediaan tim.</p></div>
        <a href="{{ route('dashboard.photographers.create') }}" class="btn btn-primary"><i class="bi bi-person-plus-fill me-2"></i>Tambah Fotografer</a>
    </div>

    <div class="card border-0 shadow-sm table-shell">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light"><tr><th>Nama</th><th>Spesialisasi</th><th>Telepon</th><th>Email</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
                <tbody>
                    @forelse ($photographers as $photographer)
                        <tr>
                            <td class="fw-semibold">{{ $photographer->name }}</td>
                            <td>{{ ucfirst($photographer->specialty) }}</td>
                            <td>{{ $photographer->phone }}</td>
                            <td>{{ $photographer->email }}</td>
                            <td><span class="badge badge-photographer {{ $photographer->status }}">{{ $photographer->status === 'available' ? 'Tersedia' : 'Sibuk' }}</span></td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('dashboard.photographers.edit', $photographer) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                                <form method="POST" action="{{ route('dashboard.photographers.destroy', $photographer) }}" class="d-inline" onsubmit="return confirm('Hapus fotografer ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash3 me-1"></i>Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-secondary py-4">Belum ada data fotografer.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-4">{{ $photographers->links() }}</div>
@endsection
