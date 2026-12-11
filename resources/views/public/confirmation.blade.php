@extends('layouts.client')

@section('title', 'Konfirmasi Pemesanan')

@section('content')
    <section class="section-space">
        <div class="container" style="max-width: 820px">
            <div class="card border-0">
                <div class="card-body p-4 p-lg-5">
                    <div class="text-center mb-4">
                        <div class="benefit-icon mx-auto mb-3"><i class="bi bi-check2-circle"></i></div>
                        <p class="section-eyebrow mb-2">Pemesanan diterima</p>
                        <h1 class="display-6 mb-2">Terima kasih, {{ $booking->client_name }}.</h1>
                        <p class="text-secondary">Simpan kode pemesanan ini untuk melihat perkembangannya nanti.</p>
                    </div>
                    <div class="rounded-4 bg-light p-4 text-center mb-4">
                        <span class="small text-secondary d-block mb-1">Kode pemesanan</span>
                        <strong class="h3 font-monospace">{{ $booking->booking_code }}</strong>
                    </div>
                    <div class="row g-3 mb-4">
                        <div class="col-sm-6"><span class="small text-secondary d-block">Paket</span><strong>{{ $booking->mediaPackage->name }}</strong></div>
                        <div class="col-sm-6"><span class="small text-secondary d-block">Tanggal sesi</span><strong>{{ $booking->session_date->format('d M Y') }}</strong></div>
                        <div class="col-sm-6"><span class="small text-secondary d-block">Total paket</span><strong>Rp {{ number_format($booking->total_price, 0, ',', '.') }}</strong></div>
                        <div class="col-sm-6"><span class="small text-secondary d-block">DP 30% yang perlu dibayar</span><strong class="text-success">Rp {{ number_format($booking->down_payment_amount, 0, ',', '.') }}</strong></div>
                    </div>
                    <div class="alert alert-warning border-0">
                        <h2 class="h6"><i class="bi bi-info-circle me-2"></i>Instruksi pembayaran DP</h2>
                        <ol class="small mb-0">
                            <li>Bayarkan DP sesuai nominal di atas melalui metode pembayaran yang telah disepakati dengan studio.</li>
                            <li>Hubungi studio untuk memperoleh detail rekening atau QRIS resmi sebelum melakukan transfer.</li>
                            <li>Sertakan kode <strong>{{ $booking->booking_code }}</strong> sebagai keterangan pembayaran.</li>
                            <li>Tim studio akan memperbarui status pembayaran setelah bukti pembayaran diverifikasi.</li>
                        </ol>
                    </div>
                    <div class="d-flex flex-wrap justify-content-center gap-2">
                        <a href="{{ route('booking.check', ['booking_code' => $booking->booking_code]) }}" class="btn btn-primary">Cek pemesanan</a>
                        <a href="{{ route('home') }}" class="btn btn-outline-secondary">Kembali ke halaman studio</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
