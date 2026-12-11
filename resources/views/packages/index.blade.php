@extends('layouts.app')

@section('title', 'Paket Foto')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div><h1 class="h2 mb-1">Paket Foto</h1><p class="text-secondary mb-0">Harga dan output dihitung oleh domain paket.</p></div>
        <a href="{{ route('dashboard.packages.create') }}" class="btn btn-primary">Tambah Paket</a>
    </div>

    <div class="row g-3">
        @forelse ($packages as $item)
            @php($package = $item['record'])
            @php($domain = $item['domain'])
            <div class="col-lg-6">
                <article class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between gap-3">
                            <div>
                                <span class="badge text-bg-primary mb-2">{{ $domain->packageCategory() === 'wedding' ? 'Pernikahan' : 'Foto Produk' }}</span>
                                <h2 class="h5 mb-1">{{ $package->name }}</h2>
                                <p class="small text-secondary mb-3">{{ $package->code }} · {{ $package->duration_hours }} jam</p>
                            </div>
                            <div class="text-end">
                                <a href="{{ route('dashboard.packages.edit', $package) }}" class="btn btn-sm btn-outline-secondary">Ubah</a>
                            </div>
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-6"><div class="rounded bg-light p-2"><span class="small text-secondary d-block">Harga dasar</span><strong>Rp {{ number_format($package->base_price, 0, ',', '.') }}</strong></div></div>
                            <div class="col-6"><div class="rounded bg-light p-2"><span class="small text-secondary d-block">Harga kalkulasi domain</span><strong>Rp {{ number_format($domain->calculateTotalPrice(), 0, ',', '.') }}</strong></div></div>
                            <div class="col-6"><div class="rounded bg-light p-2"><span class="small text-secondary d-block">DP 30%</span><strong>Rp {{ number_format($domain->calculateDownPayment(), 0, ',', '.') }}</strong></div></div>
                            <div class="col-6"><div class="rounded bg-light p-2"><span class="small text-secondary d-block">Batas revisi</span><strong>{{ $domain->getMaxRevisions() }} kali</strong></div></div>
                        </div>
                        <p class="small fw-semibold mb-1">Deliverables</p>
                        <ul class="small text-secondary mb-0">
                            @foreach ($domain->deliverables() as $deliverable)
                                <li>{{ $deliverable }}</li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="card-footer bg-white border-0 pt-0 text-end">
                        <form method="POST" action="{{ route('dashboard.packages.destroy', $package) }}" onsubmit="return confirm('Hapus paket ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </div>
                </article>
            </div>
        @empty
            <div class="col-12"><div class="alert alert-info">Belum ada paket foto.</div></div>
        @endforelse
    </div>

    <div class="mt-4">{{ $packages->links() }}</div>
@endsection
