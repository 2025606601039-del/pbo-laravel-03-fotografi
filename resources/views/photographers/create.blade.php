@extends('layouts.app')

@section('title', 'Tambah Fotografer')

@section('content')
    <div class="mb-4"><h1 class="h2 mb-1"><i class="bi bi-person-plus me-2"></i>Tambah fotografer</h1><p class="text-secondary mb-0">Masukkan informasi anggota tim.</p></div>
    <div class="card border-0 shadow-sm"><div class="card-body p-4">
        @include('photographers._form', ['action' => route('dashboard.photographers.store'), 'method' => 'POST', 'submitLabel' => 'Simpan Fotografer'])
    </div></div>
@endsection
