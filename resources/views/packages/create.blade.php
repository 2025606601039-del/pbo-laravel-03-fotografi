@extends('layouts.app')

@section('title', 'Tambah Paket')

@section('content')
    <div class="mb-4"><h1 class="h2 mb-1">Tambah Paket Foto</h1><p class="text-secondary mb-0">Atur detail dan opsi yang memengaruhi harga domain.</p></div>
    <div class="card border-0 shadow-sm"><div class="card-body p-4">
        @include('packages._form', ['action' => route('dashboard.packages.store'), 'method' => 'POST', 'submitLabel' => 'Simpan Paket'])
    </div></div>
@endsection
