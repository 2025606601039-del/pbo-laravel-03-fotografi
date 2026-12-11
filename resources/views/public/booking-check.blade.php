@extends('layouts.client')

@section('title', 'Cek Booking')

@section('content')
    <section class="section-space">
        <div class="container" style="max-width: 900px">
            <div class="text-center mb-4">
                <p class="section-eyebrow mb-2">Portal klien</p>
                <h1 class="display-6 mb-2">Cek progres booking</h1>
                <p class="text-secondary">Masukkan kode booking untuk melihat jadwal, status pengerjaan, dan preview foto Anda.</p>
            </div>
            <div class="card mb-4">
                <div class="card-body p-4">
                    <form method="GET" action="{{ route('booking.check') }}" class="row g-3 align-items-end">
                        <div class="col-md-9">
                            <label for="booking_code" class="form-label">Kode booking</label>
                            <input id="booking_code" name="booking_code" value="{{ request('booking_code') }}" class="form-control form-control-lg" placeholder="Contoh: BK-2026-001" required>
                        </div>
                        <div class="col-md-3 d-grid"><button class="btn btn-primary btn-lg">Cari booking</button></div>
                    </form>
                </div>
            </div>

            @if ($notFound)
                <div class="alert alert-warning text-center">Kode booking tidak ditemukan. Periksa kembali kode yang tertera pada konfirmasi pemesanan.</div>
            @endif

            @if ($booking)
                @php($watermarkLayout = $booking->mediaPackage->package_type === 'wedding' ? 'corner_signature' : 'diagonal_grid')
                <article class="card">
                    <div class="card-body p-4 p-lg-5">
                        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
                            <div>
                                <span class="badge badge-gold mb-2">{{ $booking->booking_code }}</span>
                                <h2 class="h3 mb-1">{{ $booking->mediaPackage->name }}</h2>
                                <p class="text-secondary mb-0">{{ $booking->session_date->format('d M Y') }} · {{ substr($booking->start_time, 0, 5) }}–{{ substr($booking->end_time, 0, 5) }}</p>
                            </div>
                            <span class="badge badge-status status-{{ $booking->status }}">{{ str_replace('_', ' ', ucfirst($booking->status)) }}</span>
                        </div>
                        <div class="row g-3 mb-4">
                            <div class="col-sm-6"><span class="small text-secondary d-block">Lokasi</span><strong>{{ $booking->location }}</strong></div>
                            <div class="col-sm-6"><span class="small text-secondary d-block">Total paket</span><strong>Rp {{ number_format($booking->total_price, 0, ',', '.') }}</strong></div>
                            <div class="col-sm-6"><span class="small text-secondary d-block">DP booking</span><strong>Rp {{ number_format($booking->down_payment_amount, 0, ',', '.') }}</strong></div>
                            <div class="col-sm-6"><span class="small text-secondary d-block">Status pengerjaan</span><strong>{{ $booking->status === 'paid_off' ? 'Pembayaran lunas' : ($booking->status === 'preview_ready' ? 'Preview siap dilihat' : ($booking->status === 'revision' ? 'Sedang dalam proses revisi' : ucfirst($booking->status))) }}</strong></div>
                        </div>

                        <h3 class="h5 mb-3">Galeri preview <span class="badge badge-gold">{{ $booking->previewGalleries->count() }}</span></h3>
                        @forelse ($booking->previewGalleries as $gallery)
                            <div class="mb-4">
                                <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                                    <strong>{{ $gallery->title }}</strong>
                                    <span class="badge {{ $booking->status === 'paid_off' ? 'text-bg-success' : 'badge-gold' }}">{{ $booking->status === 'paid_off' ? 'Siap diunduh oleh studio' : 'Preview ber-watermark' }}</span>
                                </div>
                                <div class="preview-stage {{ $watermarkLayout }}">
                                    <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($gallery->file_path) }}" alt="{{ $gallery->title }}" class="preview-image">
                                    @if ($gallery->is_watermarked && $booking->status !== 'paid_off')
                                        @if ($watermarkLayout === 'corner_signature')
                                            <div class="watermark-corner">{{ $gallery->watermark_text }}</div>
                                        @else
                                            <div class="watermark-grid" aria-label="{{ $gallery->watermark_text }}">
                                                @for ($watermarkLine = 0; $watermarkLine < 6; $watermarkLine++)
                                                    <span>{{ $gallery->watermark_text }}</span>
                                                @endfor
                                            </div>
                                        @endif
                                    @endif
                                </div>
                            </div>
                        @empty
                            <p class="text-secondary">Preview akan muncul di sini setelah sesi foto selesai diproses.</p>
                        @endforelse

                        <h3 class="h5 mt-4 mb-3">Pembaruan revisi</h3>
                        @forelse ($booking->revisions as $revision)
                            <div class="border rounded-3 p-3 mb-2">
                                <div class="d-flex justify-content-between gap-3">
                                    <strong>Revisi #{{ $revision->revision_number }}</strong>
                                    <span class="badge badge-status">{{ ucfirst(str_replace('_', ' ', $revision->status)) }}</span>
                                </div>
                                <p class="small text-secondary mb-0 mt-2">{{ $revision->request_note }}</p>
                            </div>
                        @empty
                            <p class="text-secondary mb-0">Belum ada permintaan revisi.</p>
                        @endforelse
                    </div>
                </article>
            @endif
        </div>
    </section>
@endsection
