@extends('layouts.client')

@section('title', 'Studio Fotografi Profesional')

@section('content')
    <header class="studio-hero">
        <div class="container py-5 py-lg-6">
            <div class="row align-items-center g-4 py-lg-4">
                <div class="col-lg-7 position-relative z-1">
                    <p class="hero-eyebrow mb-3"><i class="bi bi-stars me-2"></i>Studio fotografi profesional · Pringsewu</p>
                    <h1 class="hero-title mb-4">Cerita indah layak <em>diabadikan.</em></h1>
                    <p class="lead text-white-50 mb-4">Dari momen pernikahan yang intim hingga detail produk yang memikat, kami menangkap cerita Anda melalui karya yang penuh rasa.</p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="#paket" class="btn btn-gold btn-lg">Jelajahi paket <i class="bi bi-arrow-down ms-2"></i></a>
                        <a href="#pesan" class="btn btn-outline-light btn-lg">Konsultasi &amp; booking</a>
                    </div>
                    <div class="d-flex flex-wrap gap-4 mt-5 text-white-50 small">
                        <span><i class="bi bi-check-circle text-warning me-2"></i>Fotografer berpengalaman</span>
                        <span><i class="bi bi-check-circle text-warning me-2"></i>Hasil edit profesional</span>
                        <span><i class="bi bi-check-circle text-warning me-2"></i>Galeri privat online</span>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="hero-art" aria-hidden="true">
                        <div class="hero-lens"><i class="bi bi-camera"></i></div>
                        <span class="position-absolute bottom-0 end-0 text-white-50 small">Momen nyata, cerita abadi.</span>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <section class="section-space" id="layanan">
        <div class="container">
            <div class="row align-items-end g-3 mb-4">
                <div class="col-md-8">
                    <p class="section-eyebrow mb-2">Pengalaman studio</p>
                    <h2 class="display-6 mb-0">Tenang, terarah, dan penuh perhatian.</h2>
                </div>
                <div class="col-md-4 text-md-end text-secondary">Setiap sesi dirancang agar Anda merasa nyaman dan hasil akhirnya terasa personal.</div>
            </div>
            <div class="row g-3">
                <div class="col-md-4">
                    <article class="card h-100"><div class="card-body p-4">
                        <div class="benefit-icon mb-3"><i class="bi bi-heart"></i></div>
                        <h3 class="h5">Momen yang autentik</h3>
                        <p class="text-secondary mb-0">Arahan yang hangat membantu Anda tampil natural, tanpa kehilangan emosi yang sesungguhnya.</p>
                    </div></article>
                </div>
                <div class="col-md-4">
                    <article class="card h-100"><div class="card-body p-4">
                        <div class="benefit-icon mb-3"><i class="bi bi-camera-reels"></i></div>
                        <h3 class="h5">Karya dengan detail</h3>
                        <p class="text-secondary mb-0">Pencahayaan, komposisi, dan penyuntingan disesuaikan dengan karakter setiap cerita dan produk.</p>
                    </div></article>
                </div>
                <div class="col-md-4">
                    <article class="card h-100"><div class="card-body p-4">
                        <div class="benefit-icon mb-3"><i class="bi bi-images"></i></div>
                        <h3 class="h5">Proses yang transparan</h3>
                        <p class="text-secondary mb-0">Pantau progres booking, preview, dan revisi dengan kode booking pribadi Anda.</p>
                    </div></article>
                </div>
            </div>
        </div>
    </section>

    <section class="section-space bg-white" id="paket">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
                <div><p class="section-eyebrow mb-2">Koleksi layanan</p><h2 class="display-6 mb-0">Paket yang sesuai cerita Anda.</h2></div>
                <p class="text-secondary mb-0">DP booking sebesar 30% dari harga paket.</p>
            </div>
            <div class="row g-4">
                @forelse ($packages as $item)
                    @php($package = $item['record'])
                    @php($domain = $item['domain'])
                    @php($price = $domain->calculateTotalPrice())
                    <div class="col-lg-6">
                        <article class="card package-card h-100">
                            <div class="card-body p-4 p-lg-5">
                                <div class="d-flex justify-content-between align-items-start gap-3">
                                    <div>
                                        <span class="badge badge-gold mb-3">{{ $domain->packageCategory() === 'wedding' ? 'Wedding' : 'Product Shoot' }}</span>
                                        <h3 class="h3 mb-1">{{ $package->name }}</h3>
                                        <p class="small text-secondary">{{ $package->duration_hours }} jam sesi · {{ $domain->getMaxRevisions() }}x kesempatan revisi</p>
                                    </div>
                                    <i class="bi {{ $domain->packageCategory() === 'wedding' ? 'bi-heart' : 'bi-box-seam' }} fs-2 text-warning"></i>
                                </div>
                                <div class="package-price">Rp {{ number_format($price, 0, ',', '.') }}</div>
                                <div class="text-secondary small mb-3">DP 30%: <strong class="text-dark">Rp {{ number_format($domain->calculateDownPayment(), 0, ',', '.') }}</strong></div>
                                <hr>
                                <p class="small fw-bold mb-2">Yang Anda dapatkan</p>
                                <ul class="package-deliverables small text-secondary mb-0">
                                    @foreach ($domain->deliverables() as $deliverable)
                                        <li>{{ $deliverable }}</li>
                                    @endforeach
                                    <li>{{ number_format($package->edited_photo_count) }} foto edit resolusi tinggi</li>
                                    <li>{{ $package->duration_hours }} jam sesi fotografi</li>
                                    @if ($domain->packageCategory() === 'product_shoot')
                                        @foreach (($package->config_json['background_options'] ?? []) as $background)
                                            <li>Latar {{ $background }}</li>
                                        @endforeach
                                        @if ($package->config_json['styling'] ?? false)
                                            <li>Styling produk</li>
                                        @endif
                                    @endif
                                </ul>
                                <button type="button" class="btn btn-outline-primary mt-4 select-package" data-package-id="{{ $package->id }}">Pilih paket ini <i class="bi bi-arrow-right ms-1"></i></button>
                            </div>
                        </article>
                    </div>
                @empty
                    <div class="col-12"><div class="alert alert-light border">Paket akan segera tersedia. Silakan hubungi studio untuk informasi lebih lanjut.</div></div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="section-space" id="pesan">
        <div class="container">
            <div class="row g-4 align-items-start">
                <div class="col-lg-5">
                    <p class="section-eyebrow mb-2">Mulai cerita Anda</p>
                    <h2 class="display-6 mb-3">Amankan tanggal sesi.</h2>
                    <p class="text-secondary">Lengkapi detail pemesanan. Sistem akan menghitung harga dan DP berdasarkan paket domain yang dipilih.</p>
                    <div class="card border-0 bg-dark text-white mt-4">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between mb-2"><span class="text-white-50">Total paket</span><strong id="booking-total">Pilih paket</strong></div>
                            <div class="d-flex justify-content-between"><span class="text-white-50">DP 30%</span><strong class="text-warning" id="booking-deposit">—</strong></div>
                            <p class="small text-white-50 mb-0 mt-3">Nominal final dihitung ulang oleh server saat booking dikirim.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="card"><div class="card-body p-4 p-lg-5">
                        <form method="POST" action="{{ route('public.bookings.store') }}" id="public-booking-form">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-6"><label class="form-label" for="client_name">Nama lengkap</label><input id="client_name" name="client_name" value="{{ old('client_name') }}" class="form-control" autocomplete="name" required></div>
                                <div class="col-md-6"><label class="form-label" for="client_phone">Nomor WhatsApp</label><input id="client_phone" name="client_phone" value="{{ old('client_phone') }}" class="form-control" autocomplete="tel" required></div>
                                <div class="col-md-6">
                                    <label class="form-label" for="media_package_id">Pilih paket</label>
                                    <select id="media_package_id" name="media_package_id" class="form-select" required>
                                        <option value="">Pilih paket foto</option>
                                        @foreach ($packages as $item)
                                            <option value="{{ $item['record']->id }}" data-price="{{ $item['domain']->calculateTotalPrice() }}" data-deposit="{{ $item['domain']->calculateDownPayment() }}" @selected((string) old('media_package_id') === (string) $item['record']->id)>{{ $item['record']->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="photographer_id">Fotografer pilihan</label>
                                    <select id="photographer_id" name="photographer_id" class="form-select" required>
                                        <option value="">Pilih fotografer</option>
                                        @foreach ($photographers as $photographer)
                                            <option value="{{ $photographer->id }}" @selected((string) old('photographer_id') === (string) $photographer->id)>{{ $photographer->name }} · {{ $photographer->specialty }}</option>
                                        @endforeach
                                    </select>
                                    @if ($photographers->isEmpty())<div class="form-text text-danger">Belum ada fotografer tersedia. Silakan hubungi studio.</div>@endif
                                </div>
                                <div class="col-md-4"><label class="form-label" for="session_date">Tanggal sesi</label><input id="session_date" name="session_date" type="date" min="{{ today()->toDateString() }}" value="{{ old('session_date') }}" class="form-control" required></div>
                                <div class="col-md-4"><label class="form-label" for="start_time">Mulai</label><input id="start_time" name="start_time" type="time" value="{{ old('start_time') }}" class="form-control" required></div>
                                <div class="col-md-4"><label class="form-label" for="end_time">Selesai</label><input id="end_time" name="end_time" type="time" value="{{ old('end_time') }}" class="form-control" required></div>
                                <div class="col-12"><label class="form-label" for="location">Lokasi sesi</label><input id="location" name="location" value="{{ old('location') }}" class="form-control" placeholder="Alamat studio atau lokasi pilihan" required></div>
                                <div class="col-12"><label class="form-label" for="notes">Catatan tambahan <span class="text-secondary">(opsional)</span></label><textarea id="notes" name="notes" rows="3" class="form-control">{{ old('notes') }}</textarea></div>
                                <div class="col-12 d-grid"><button class="btn btn-primary btn-lg" @disabled($photographers->isEmpty() || $packages->isEmpty())>Kirim pemesanan <i class="bi bi-arrow-right ms-2"></i></button></div>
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
