@extends('layouts.app')

@section('title', 'Arsitektur PBO')

@section('content')
    <div class="mb-4">
        <p class="section-eyebrow mb-2">Demo presentasi</p>
        <h1 class="display-6 mb-1"><i class="bi bi-diagram-3-fill text-primary me-2"></i>Arsitektur PBO dalam aksi</h1>
        <p class="text-secondary mb-0">WeddingPackage dan ProductShootPackage menerapkan kontrak MediaPackage dengan aturan harga, deliverables, dan watermark yang berbeda.</p>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-lg-6">
            <article class="card h-100"><div class="card-body p-4">
                <span class="badge badge-gold mb-3"><i class="bi bi-bezier2 me-1"></i>Abstraksi &amp; pewarisan</span>
                <h2 class="h5">MediaPackage <small class="text-secondary">(abstract)</small></h2>
                <p class="text-secondary">Menetapkan kontrak bersama untuk kalkulasi harga, DP, deliverables, kategori, dan kuota revisi.</p>
                <div class="pbo-code p-3">abstract calculateTotalPrice(): int<br>abstract deliverables(): array<br>abstract packageCategory(): string</div>
            </div></article>
        </div>
        <div class="col-lg-6">
            <article class="card h-100"><div class="card-body p-4">
                <span class="badge badge-gold mb-3">Interface</span>
                <h2 class="h5">WatermarkInterface</h2>
                <p class="text-secondary">Kontrak label watermark, aturan tampil, serta tata letak spesifik setiap jenis paket.</p>
                <div class="pbo-code p-3">getWatermarkLabel(code): string<br>shouldApplyWatermark(status): bool<br>watermarkLayout(): string</div>
            </div></article>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-body d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div><strong>Simulasi status booking</strong><p class="small text-secondary mb-0">Perubahan status memperbarui kebijakan watermark setiap paket.</p></div>
            <select id="simulated-status" class="form-select" style="max-width: 240px">
                <option value="preview_ready">Preview belum lunas</option>
                <option value="paid_off">Sudah lunas</option>
            </select>
        </div>
    </div>

    <div class="row g-3">
        @forelse ($packages as $item)
            @php($record = $item['record'])
            @php($domain = $item['domain'])
            <div class="col-lg-6">
                <article class="card h-100">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between gap-3 mb-3">
                            <div>
                                <span class="badge badge-gold">{{ $domain->packageCategory() }}</span>
                                <h2 class="h4 mt-2 mb-1">{{ $record->name }}</h2>
                                <span class="small text-secondary">{{ $record->code }}</span>
                            </div>
                            <i class="bi {{ $domain->packageCategory() === 'wedding' ? 'bi-heart' : 'bi-box-seam' }} fs-2 package-category-icon category-{{ $domain->packageCategory() }}"></i>
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-6"><div class="rounded bg-light p-3"><span class="small text-secondary d-block">Harga polymorphic</span><strong>Rp {{ number_format($domain->calculateTotalPrice(), 0, ',', '.') }}</strong></div></div>
                            <div class="col-6"><div class="rounded bg-light p-3"><span class="small text-secondary d-block">DP 30%</span><strong>Rp {{ number_format($domain->calculateDownPayment(), 0, ',', '.') }}</strong></div></div>
                        </div>
                        <p class="small fw-bold mb-2">Deliverables dari <code>deliverables()</code></p>
                        <ul class="small text-secondary">
                            @foreach ($domain->deliverables() as $deliverable)<li>{{ $deliverable }}</li>@endforeach
                        </ul>
                        <hr>
                        <div class="d-flex justify-content-between align-items-start gap-3">
                            <div>
                                <span class="small text-secondary d-block">WatermarkInterface · {{ $domain->watermarkLayout() }}</span>
                                <strong>{{ $item['watermark'] }}</strong>
                            </div>
                            <span class="badge badge-status watermark-state {{ $domain->shouldApplyWatermark('preview_ready') ? 'status-revision' : 'status-paid_off' }}" data-watermarked="{{ $domain->shouldApplyWatermark('preview_ready') ? 'true' : 'false' }}">
                                {{ $domain->shouldApplyWatermark('preview_ready') ? 'Watermark aktif' : 'Tanpa watermark' }}
                            </span>
                        </div>
                        <p class="small text-secondary mb-0 mt-2">Implementasi class: <code>{{ class_basename($domain) }}</code> · Turunan abstrak <code>MediaPackage</code>.</p>
                    </div>
                </article>
            </div>
        @empty
            <div class="col-12"><div class="alert alert-info">Belum ada paket dalam database untuk didemonstrasikan.</div></div>
        @endforelse
    </div>
@endsection

@push('scripts')
    <script>
        document.getElementById('simulated-status').addEventListener('change', function () {
            const isPaid = this.value === 'paid_off';
            document.querySelectorAll('.watermark-state').forEach((badge) => {
                badge.textContent = isPaid ? 'Tanpa watermark' : 'Watermark aktif';
                badge.classList.toggle('status-paid_off', isPaid);
                badge.classList.toggle('status-revision', !isPaid);
            });
        });
    </script>
@endpush
