@extends('layouts.app')

@section('title', 'Ubah Fotografer')

@section('content')
    <div class="mb-4"><h1 class="h2 mb-1"><i class="bi bi-person-gear me-2"></i>Ubah fotografer</h1><p class="text-secondary mb-0">{{ $photographer->name }}</p></div>
    <div class="card border-0 shadow-sm"><div class="card-body p-4">
        @include('photographers._form', ['action' => route('dashboard.photographers.update', $photographer), 'method' => 'PUT', 'submitLabel' => 'Simpan Perubahan'])
    </div></div>
@endsection
