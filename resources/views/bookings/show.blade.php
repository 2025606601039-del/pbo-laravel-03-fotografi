@extends('layouts.app')

@section('title', 'Detail Pemesanan')

@section('content')
    @php
        $paidTotal = (int) $booking->payments->sum('amount');
        $remainingAmount = max(0, $booking->total_price - $paidTotal);
        $watermarkLayout = $domainPackage instanceof \App\Domain\Contracts\WatermarkInterface
            ? $domainPackage->watermarkLayout()
            : '';
        $galleryCategory = $domainPackage->packageCategory() === 'wedding' ? 'gallery-wedding' : 'gallery-product';
        $canRequestRevision = !in_array($booking->status, ['paid_off', 'cancelled'], true)
            && $remainingRevisions > 0;
        $canRecordPayment = !in_array($booking->status, ['paid_off', 'cancelled'], true)
            && $remainingAmount > 0;
    @endphp

    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <div>
            <a href="{{ route('dashboard.bookings.index') }}" class="small text-decoration-none">&larr; Kembali ke pemesanan</a>
            <h1 class="h2 mt-2 mb-1"><i class="bi bi-person-circle text-primary me-2"></i>{{ $booking->client_name }}</h1>
            <p class="text-secondary mb-0">{{ $booking->booking_code }} · <span class="badge badge-status status-{{ $booking->status }}">{{ str_replace('_', ' ', ucfirst($booking->status)) }}</span></p>
        </div>
        <div class="text-md-end">
            <span class="small text-secondary d-block">Tagihan saat pemesanan</span>
            <strong class="h4">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</strong>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-7">
            <section class="card border-0 shadow-sm mb-3">
                <div class="card-header"><h2 class="h5 mb-0"><i class="bi bi-card-list me-2 text-primary"></i>Ringkasan sesi</h2></div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-4">Tanggal &amp; waktu</dt><dd class="col-sm-8">{{ $booking->session_date->format('d M Y') }}, {{ substr($booking->start_time, 0, 5) }}–{{ substr($booking->end_time, 0, 5) }}</dd>
                        <dt class="col-sm-4">Lokasi</dt><dd class="col-sm-8">{{ $booking->location }}</dd>
                        <dt class="col-sm-4">Telepon klien</dt><dd class="col-sm-8">{{ $booking->client_phone }}</dd>
                        <dt class="col-sm-4">Fotografer</dt><dd class="col-sm-8">{{ $booking->photographer->name }} ({{ $booking->photographer->specialty }})</dd>
                        <dt class="col-sm-4">Paket</dt><dd class="col-sm-8">{{ $booking->mediaPackage->name }} · {{ $domainPackage->packageCategory() }}</dd>
                        <dt class="col-sm-4">Harga domain saat ini</dt><dd class="col-sm-8">Rp {{ number_format($domainPackage->calculateTotalPrice(), 0, ',', '.') }}</dd>
                        <dt class="col-sm-4">DP yang diminta</dt><dd class="col-sm-8">Rp {{ number_format($booking->down_payment_amount, 0, ',', '.') }}</dd>
                        @if ($booking->notes)
                            <dt class="col-sm-4">Catatan</dt><dd class="col-sm-8">{{ $booking->notes }}</dd>
                        @endif
                    </dl>
                </div>
            </section>

            <section class="card border-0 shadow-sm mb-3">
                <div class="card-header d-flex justify-content-between align-items-center gap-2">
                    <h2 class="h5 mb-0"><i class="bi bi-images me-2 text-primary"></i>Galeri preview</h2>
                    @if ($booking->status !== 'paid_off')
                        <span class="small text-secondary">Watermark: {{ $watermarkLayout === 'corner_signature' ? 'tanda sudut' : 'pola diagonal' }}</span>
                    @endif
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('dashboard.bookings.previews.store', $booking) }}" enctype="multipart/form-data" class="border rounded p-3 mb-4">
                        @csrf
                        <div class="row g-3 align-items-end">
                            <div class="col-md-5">
                                <label for="preview_title" class="form-label">Judul galeri</label>
                                <input id="preview_title" name="title" value="{{ old('title') }}" class="form-control" required>
                            </div>
                            <div class="col-md-5">
                                <label for="preview_image" class="form-label">Gambar (JPG, PNG, WebP · maks. 4 MB)</label>
                                <input id="preview_image" name="image" type="file" accept=".jpg,.jpeg,.png,.webp" class="form-control" required>
                            </div>
                            <div class="col-md-2 d-grid">                            <button class="btn btn-primary"><i class="bi bi-cloud-arrow-up-fill me-1"></i>Unggah</button></div>
                        </div>
                    </form>

                    <div class="row g-3">
                        @forelse ($booking->previewGalleries as $gallery)
                            <div class="col-md-6">
                                <article class="gallery-card {{ $galleryCategory }}">
                                    <div class="gallery-card-body">
                                        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                                            <div>
                                                <h3 class="h6 mb-1">{{ $gallery->title }}</h3>
                                                <span class="small text-secondary"><i class="bi bi-clock me-1"></i>{{ $gallery->uploaded_at->format('d M Y H:i') }}</span>
                                            </div>
                                            @if ($booking->status === 'paid_off')
                                                <span class="paid-clean-banner"><i class="bi bi-patch-check-fill"></i>LUNAS • FILE BERSIH SIAP UNDUH</span>
                                            @else
                                                <span class="badge badge-status status-{{ $booking->status }}"><i class="bi bi-shield-lock-fill me-1"></i>PREVIEW BER-WATERMARK</span>
                                            @endif
                                        </div>
                                        <div class="preview-stage {{ $watermarkLayout }}">
                                            <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($gallery->file_path) }}" alt="{{ $gallery->title }}" class="preview-image">
                                            @if ($gallery->is_watermarked && $booking->status !== 'paid_off')
                                                @if ($watermarkLayout === 'corner_signature')
                                                    <div class="watermark-corner"><i class="bi bi-patch-check-fill me-1"></i>{{ $gallery->watermark_text }}</div>
                                                @else
                                                    <div class="watermark-grid" aria-label="{{ $gallery->watermark_text }}">
                                                        @for ($watermarkLine = 0; $watermarkLine < 6; $watermarkLine++)
                                                            <span>{{ $gallery->watermark_text }}</span>
                                                        @endfor
                                                    </div>
                                                @endif
                                            @endif
                                        </div>
                                        @if ($booking->status === 'paid_off')
                                            <a href="{{ route('dashboard.bookings.previews.download', [$booking, $gallery]) }}" class="btn btn-success btn-sm mt-3 w-100"><i class="bi bi-download me-2"></i>Unduh file bersih</a>
                                        @endif
                                    </div>
                                </article>
                            </div>
                        @empty
                            <div class="col-12"><p class="text-secondary mb-0">Belum ada preview. Unggah gambar untuk memulai alur galeri.</p></div>
                        @endforelse
                    </div>
                </div>
            </section>

            <section class="card border-0 shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h2 class="h5 mb-0"><i class="bi bi-pencil-square me-2 text-primary"></i>Revisi</h2>
                    <span class="badge badge-status {{ $remainingRevisions > 0 ? 'status-preview_ready' : 'status-cancelled' }}">Sisa kuota: {{ $remainingRevisions }}</span>
                </div>
                <div class="card-body">
                    @if ($canRequestRevision)
                        <form method="POST" action="{{ route('dashboard.bookings.revisions.store', $booking) }}" class="border rounded p-3 mb-4">
                            @csrf
                            <div class="mb-3">
                                <label for="revision_gallery" class="form-label">Galeri terkait (opsional)</label>
                                <select id="revision_gallery" name="preview_gallery_id" class="form-select">
                                    <option value="">Tidak memilih galeri tertentu</option>
                                    @foreach ($booking->previewGalleries as $gallery)
                                        <option value="{{ $gallery->id }}" @selected((string) old('preview_gallery_id') === (string) $gallery->id)>{{ $gallery->title }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="revision_note" class="form-label">Catatan revisi</label>
                                <textarea id="revision_note" name="request_note" rows="3" class="form-control" required>{{ old('request_note') }}</textarea>
                            </div>
                            <button class="btn btn-outline-primary"><i class="bi bi-send me-1"></i>Ajukan Revisi</button>
                        </form>
                    @elseif ($remainingRevisions === 0)
                        <p class="alert alert-secondary">Kuota revisi paket ini telah habis.</p>
                    @endif

                    @forelse ($booking->revisions as $revision)
                        <div class="{{ !$loop->last ? 'border-bottom pb-3 mb-3' : '' }}">
                            <div class="d-flex justify-content-between gap-3">
                                <div><strong>Revisi #{{ $revision->revision_number }}</strong><p class="mb-0 mt-1">{{ $revision->request_note }}</p></div>
                                <div class="text-end">
                                    <span class="badge badge-status status-{{ $revision->status }}">{{ ucfirst(str_replace('_', ' ', $revision->status)) }}</span>
                                    @if ($revision->status === 'requested')
                                        <form method="POST" action="{{ route('dashboard.bookings.revisions.update', [$booking, $revision]) }}" class="mt-2">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="in_progress">
                                            <button class="btn btn-sm btn-outline-primary">Mulai dikerjakan</button>
                                        </form>
                                    @elseif ($revision->status === 'in_progress')
                                        <form method="POST" action="{{ route('dashboard.bookings.revisions.update', [$booking, $revision]) }}" class="mt-2">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="done">
                                            <button class="btn btn-sm btn-outline-success">Tandai selesai</button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-secondary mb-0">Belum ada permintaan revisi.</p>
                    @endforelse
                </div>
            </section>
        </div>

        <div class="col-lg-5">
            <section class="card border-0 shadow-sm">
                <div class="card-header"><h2 class="h5 mb-0"><i class="bi bi-credit-card-2-front-fill me-2 text-primary"></i>Pembayaran &amp; pelunasan</h2></div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2"><span>Total tagihan</span><strong>Rp {{ number_format($booking->total_price, 0, ',', '.') }}</strong></div>
                    <div class="d-flex justify-content-between mb-2"><span>Sudah dibayar</span><strong>Rp {{ number_format($paidTotal, 0, ',', '.') }}</strong></div>
                    <div class="d-flex justify-content-between border-top pt-2"><span>Sisa tagihan</span><strong>Rp {{ number_format($remainingAmount, 0, ',', '.') }}</strong></div>

                    @if ($canRecordPayment)
                        <hr>
                        <form method="POST" action="{{ route('dashboard.bookings.payments.store', $booking) }}">
                            @csrf
                            <div class="mb-3">
                                <label for="payment_type" class="form-label">Jenis pembayaran</label>
                                <select id="payment_type" name="payment_type" class="form-select" required>
                                    <option value="dp" @selected(old('payment_type') === 'dp')>DP</option>
                                    <option value="pelunasan" @selected(old('payment_type') === 'pelunasan')>Pelunasan</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="payment_amount" class="form-label">Nominal (maks. Rp {{ number_format($remainingAmount, 0, ',', '.') }})</label>
                                <input id="payment_amount" name="amount" type="number" min="1" max="{{ $remainingAmount }}" value="{{ old('amount') }}" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label for="payment_method" class="form-label">Metode pembayaran</label>
                                <select id="payment_method" name="payment_method" class="form-select" required>
                                    <option value="transfer" @selected(old('payment_method') === 'transfer')>Transfer</option>
                                    <option value="qris" @selected(old('payment_method') === 'qris')>QRIS</option>
                                    <option value="cash" @selected(old('payment_method') === 'cash')>Tunai</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="reference_code" class="form-label">Kode referensi unik</label>
                                <input id="reference_code" name="reference_code" value="{{ old('reference_code') }}" class="form-control" required>
                            </div>
                            <button class="btn btn-success w-100"><i class="bi bi-check2-circle me-2"></i>Catat Pembayaran</button>
                        </form>
                    @elseif ($booking->status === 'paid_off')
                        <div class="alert alert-success mt-3 mb-0">Pemesanan lunas. Unduhan file bersih tersedia pada setiap galeri.</div>
                    @endif

                    <hr>
                    @forelse ($booking->payments as $payment)
                        <div class="d-flex justify-content-between small {{ !$loop->last ? 'mb-2' : '' }}">
                            <span>{{ strtoupper($payment->payment_type) }} · {{ ucfirst($payment->payment_method) }}<br><span class="text-secondary">{{ $payment->reference_code }}</span></span>
                            <span class="text-end">Rp {{ number_format($payment->amount, 0, ',', '.') }}<br><span class="text-secondary">{{ $payment->paid_at->format('d M Y') }}</span></span>
                        </div>
                    @empty
                        <p class="small text-secondary mb-0">Belum ada pembayaran tercatat.</p>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
@endsection
