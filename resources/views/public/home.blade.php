@extends('layouts.client')

@section('title', 'Lensa Rasa Studio — Pringsewu')

@section('content')
    <header class="studio-hero">
        <div class="container hero-inner">
            <div class="row align-items-center g-3">
                <div class="col-lg-7 hero-copy">
                    <p class="hero-eyebrow mb-2">Lensa Rasa Studio <span class="mx-1">·</span> Pringsewu</p>
                    <h1 class="hero-title">Foto yang terasa dekat dengan cerita Anda.</h1>
                    <p class="hero-description mb-2">Sistem Pemesanan Jasa Fotografi &amp; Videografi</p>
                    <p class="hero-description mb-0">Dokumentasi pernikahan, lamaran, video highlight, foto katalog UMKM, dan video pendek produk di Pringsewu &amp; sekitarnya.</p>
                    <div class="d-flex flex-wrap gap-2 hero-actions">
                        <a href="#paket" class="btn btn-primary">Lihat pilihan paket</a>
                        <a href="#pesan" class="btn btn-outline-secondary">Tanya jadwal</a>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="hero-lookbook" aria-label="Contoh suasana sesi foto pernikahan dan produk">
                        <figure class="lookbook-photo mb-0">
                            <img src="https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&amp;fit=crop&amp;w=600&amp;q=80" alt="Pasangan pengantin di suasana pernikahan yang hangat">
                            <figcaption class="lookbook-caption">Hari istimewa</figcaption>
                        </figure>
                        <figure class="lookbook-photo mb-0">
                            <img src="https://images.unsplash.com/photo-1544816155-12df9643f363?auto=format&amp;fit=crop&amp;w=600&amp;q=80" alt="Detail produk dan perlengkapan bernuansa natural">
                            <figcaption class="lookbook-caption">Foto katalog</figcaption>
                        </figure>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <section class="section-space pt-4" id="paket">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
                <div>
                    <p class="section-eyebrow mb-2">Pilihan layanan</p>
                    <h2 class="h2 mb-0">Paket foto</h2>
                </div>
                <p class="text-secondary mb-0">DP sebesar 30% untuk mengamankan tanggal sesi.</p>
            </div>
            <form method="GET" action="{{ route('home') }}" class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <div class="row g-3 align-items-end">
                        <div class="col-md-6">
                            <label for="catalog-search" class="form-label">Cari paket</label>
                            <input id="catalog-search" name="search" value="{{ $filters['search'] ?? '' }}" class="form-control" placeholder="Nama paket">
                        </div>
                        <div class="col-md-4">
                            <label for="catalog-category" class="form-label">Kategori</label>
                            <select id="catalog-category" name="category" class="form-select">
                                <option value="">Semua kategori</option>
                                @foreach ($categories as $value => $label)
                                    <option value="{{ $value }}" @selected(($filters['category'] ?? '') === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2 d-grid"><button class="btn btn-outline-primary"><i class="bi bi-search me-1"></i>Cari</button></div>
                    </div>
                </div>
            </form>
            <div class="row g-3">
                @forelse ($packages as $item)
                    @php($package = $item['record'])
                    @php($domain = $item['domain'])
                    @php($price = $domain->calculateTotalPrice())
                    <div class="col-lg-6">
                        <article class="card package-card category-{{ $domain->packageCategory() }} h-100">
                            <div class="card-body p-4">
                                <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
                                    <div>
                                        <span class="badge badge-category category-{{ $domain->packageCategory() }} mb-2">{{ $domain->packageCategory() === 'wedding' ? 'Pernikahan, Lamaran & Video' : 'Foto & Video Produk' }}</span>
                                        <h3 class="h4 mb-1">{{ $package->name }}</h3>
                                        <p class="small text-secondary mb-0">{{ $package->duration_hours }} jam sesi <span class="mx-1">·</span> {{ $domain->getMaxRevisions() }}x revisi</p>
                                    </div>
                                    <i class="bi {{ $domain->packageCategory() === 'wedding' ? 'bi-heart' : 'bi-basket' }} fs-4 package-category-icon" aria-hidden="true"></i>
                                </div>
                                <div class="package-price-card mb-3">
                                    <div class="package-price">Rp {{ number_format($price, 0, ',', '.') }}</div>
                                    <div class="small text-secondary">DP 30% <span class="mx-1">·</span> <strong class="text-body">Rp {{ number_format($domain->calculateDownPayment(), 0, ',', '.') }}</strong></div>
                                </div>
                                <p class="small fw-semibold mb-2">Termasuk dalam paket</p>
                                <ul class="package-deliverables small text-secondary mb-0">
                                    @foreach ($domain->deliverables() as $deliverable)
                                        <li>{{ $deliverable }}</li>
                                    @endforeach
                                    <li>{{ number_format($package->edited_photo_count) }} foto edit resolusi tinggi</li>
                                    @if ($domain->packageCategory() === 'product_shoot')
                                        <li>{{ $package->config_json['sku_count'] ?? 1 }} SKU produk</li>
                                        @foreach (($package->config_json['background_options'] ?? []) as $background)
                                            <li>Latar {{ $background }}</li>
                                        @endforeach
                                        @if ($package->config_json['styling'] ?? false)
                                            <li>Styling produk</li>
                                        @endif
                                    @endif
                                </ul>
                                <button type="button" class="btn btn-outline-primary mt-3 select-package" data-package-id="{{ $package->id }}">Pilih paket ini</button>
                            </div>
                        </article>
                    </div>
                @empty
                    <div class="col-12"><div class="alert alert-info">Informasi paket dapat ditanyakan langsung kepada studio.</div></div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="pb-5" id="layanan">
        <div class="container">
            <div class="row g-3">
                <div class="col-md-4">
                    <article class="card h-100"><div class="card-body p-3 p-lg-4">
                        <div class="benefit-icon mb-3"><i class="bi bi-heart"></i></div>
                        <h3 class="h5">Pernikahan dan lamaran</h3>
                        <p class="small text-secondary mb-0">Dokumentasi yang sederhana dan hangat, dari persiapan hingga momen bersama keluarga.</p>
                    </div></article>
                </div>
                <div class="col-md-4">
                    <article class="card h-100"><div class="card-body p-3 p-lg-4">
                        <div class="benefit-icon mb-3"><i class="bi bi-basket"></i></div>
                        <h3 class="h5">Katalog produk UMKM</h3>
                        <p class="small text-secondary mb-0">Foto produk untuk kebutuhan katalog dan materi promosi usaha lokal.</p>
                    </div></article>
                </div>
                <div class="col-md-4">
                    <article class="card h-100"><div class="card-body p-3 p-lg-4">
                        <div class="benefit-icon mb-3"><i class="bi bi-chat-dots"></i></div>
                        <h3 class="h5">Bicarakan kebutuhan Anda</h3>
                        <p class="small text-secondary mb-0">Ceritakan konsep dan tanggal yang diinginkan. Kami bantu pilih sesi yang sesuai.</p>
                    </div></article>
                </div>
            </div>
        </div>
    </section>

    <section class="section-space pt-2" id="pesan">
        <div class="container">
            <div class="row g-4 align-items-start">
                <div class="col-lg-5">
                    <p class="section-eyebrow mb-2">Pemesanan</p>
                    <h2 class="h2 mb-3">Cek tanggal sesi</h2>
                    <p class="text-secondary">Isi detail rencana sesi. Harga dan DP akan dihitung sesuai paket yang Anda pilih. Kami akan menghubungi Anda untuk konfirmasi.</p>
                    <div class="card booking-summary-card mt-4">
                        <div class="card-body p-3 p-lg-4">
                            <div class="d-flex justify-content-between mb-2"><span class="text-secondary">Harga paket</span><strong id="booking-total">Pilih paket</strong></div>
                            <div class="d-flex justify-content-between"><span class="text-secondary">DP 30%</span><strong id="booking-deposit">—</strong></div>
                            <p class="small text-secondary mb-0 mt-3">Perkiraan ditampilkan sebelum mengirim permintaan.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="card"><div class="card-body p-4">
                        <form method="POST" action="{{ route('public.bookings.store') }}" id="public-booking-form">
                            @csrf
                            @if ($errors->any())
                                <div class="alert alert-danger" role="alert">
                                    Periksa kembali data pemesanan yang belum valid.
                                </div>
                            @endif
                            <div class="row g-3">
                                <div class="col-md-6"><label class="form-label" for="client_name">Nama</label><input id="client_name" name="client_name" value="{{ old('client_name') }}" class="form-control" autocomplete="name" required></div>
                                <div class="col-md-6"><label class="form-label" for="client_phone">Nomor WhatsApp</label><input id="client_phone" name="client_phone" value="{{ old('client_phone') }}" class="form-control" autocomplete="tel" required></div>
                                <div class="col-md-6">
                                    <label class="form-label" for="media_package_id">Paket foto &amp; video</label>
                                    <select id="media_package_id" name="media_package_id" class="form-select" required>
                                        <option value="">Pilih paket</option>
                                        @foreach ($packages as $item)
                                            <option value="{{ $item['record']->id }}" data-price="{{ $item['domain']->calculateTotalPrice() }}" data-deposit="{{ $item['domain']->calculateDownPayment() }}" @selected((string) old('media_package_id') === (string) $item['record']->id)>{{ $item['record']->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="photographer_id">Kru foto &amp; video</label>
                                    <select id="photographer_id" name="photographer_id" class="form-select" required>
                                        <option value="">Pilih fotografer</option>
                                        @foreach ($photographers as $photographer)
                                            <option value="{{ $photographer->id }}" @selected((string) old('photographer_id') === (string) $photographer->id)>{{ $photographer->name }} · {{ $photographer->specialty }}</option>
                                        @endforeach
                                    </select>
                                    @if ($photographers->isEmpty())<div class="form-text text-danger">Silakan hubungi studio untuk menanyakan jadwal fotografer.</div>@endif
                                </div>
                                <div class="col-md-4"><label class="form-label" for="session_date">Tanggal</label><input id="session_date" name="session_date" type="date" min="{{ today()->toDateString() }}" value="{{ old('session_date') }}" class="form-control @error('session_date') is-invalid @enderror" required>@error('session_date')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                                <div class="col-md-4"><label class="form-label" for="start_time">Mulai</label><input id="start_time" name="start_time" type="time" value="{{ old('start_time') }}" class="form-control @error('start_time') is-invalid @enderror" required>@error('start_time')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                                <div class="col-md-4"><label class="form-label" for="end_time">Selesai</label><input id="end_time" name="end_time" type="time" value="{{ old('end_time') }}" class="form-control @error('end_time') is-invalid @enderror" required>@error('end_time')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                                <div class="col-12"><label class="form-label" for="location">Lokasi sesi</label><input id="location" name="location" value="{{ old('location') }}" class="form-control" placeholder="Alamat studio atau lokasi pilihan" required></div>
                                <div class="col-12"><label class="form-label" for="notes">Catatan <span class="text-secondary">(opsional)</span></label><textarea id="notes" name="notes" rows="3" class="form-control">{{ old('notes') }}</textarea></div>
                                <div class="col-12 d-grid"><button class="btn btn-primary" @disabled($photographers->isEmpty() || $packages->isEmpty())>Kirim permintaan pemesanan</button></div>
                            </div>
                        </form>
                    </div></div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        (function () {
            const select = document.getElementById('media_package_id');
            const total = document.getElementById('booking-total');
            const deposit = document.getElementById('booking-deposit');
            const formatRupiah = (amount) => new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                maximumFractionDigits: 0
            }).format(amount);

            function updateEstimate() {
                const option = select.options[select.selectedIndex];
                total.textContent = option.dataset.price ? formatRupiah(Number(option.dataset.price)) : 'Pilih paket';
                deposit.textContent = option.dataset.deposit ? formatRupiah(Number(option.dataset.deposit)) : '—';
            }

            select.addEventListener('change', updateEstimate);
            document.querySelectorAll('.select-package').forEach((button) => {
                button.addEventListener('click', () => {
                    select.value = button.dataset.packageId;
                    updateEstimate();
                    document.getElementById('pesan').scrollIntoView({ behavior: 'smooth' });
                });
            });
            updateEstimate();
        }());
    </script>
@endpush
