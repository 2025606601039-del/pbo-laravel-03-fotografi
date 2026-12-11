@extends('layouts.app')

@section('title', 'Ubah Paket')

@section('content')
    <div class="mb-4"><h1 class="h2 mb-1"><i class="bi bi-pencil-square me-2"></i>Ubah paket foto</h1><p class="text-secondary mb-0">{{ $package->code }} · {{ $package->name }}</p></div>
    <div class="card border-0 shadow-sm"><div class="card-body p-4">
        @include('packages._form', ['action' => route('dashboard.packages.update', $package), 'method' => 'PUT', 'submitLabel' => 'Simpan Perubahan'])
    </div></div>
@endsection
