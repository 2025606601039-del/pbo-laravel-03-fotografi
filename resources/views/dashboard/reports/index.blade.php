@extends('layouts.app')

@section('title', 'Laporan')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h2 mb-1"><i class="bi bi-bar-chart-fill text-primary me-2"></i>Laporan transaksi</h1>
            <p class="text-secondary mb-0">Ringkasan pendapatan dan piutang berdasarkan periode.</p>
        </div>
        <button type="button" class="btn btn-primary" onclick="window.print()"><i class="bi bi-printer me-2"></i>Cetak Laporan</button>
    </div>

    <form method="GET" action="{{ route('dashboard.reports.index') }}" class="card border-0 shadow-sm mb-4 report-filters">
        <div class="card-body">
            <div class="row g-3 align-items-end">
                <div class="col-md-5">
                    <label for="start_date" class="form-label">Dari tanggal</label>
                    <input id="start_date" name="start_date" type="date" value="{{ $startDate }}" class="form-control" required>
                </div>
                <div class="col-md-5">
                    <label for="end_date" class="form-label">Sampai tanggal</label>
                    <input id="end_date" name="end_date" type="date" value="{{ $endDate }}" class="form-control" required>
                </div>
                <div class="col-md-2 d-grid"><button class="btn btn-outline-primary"><i class="bi bi-funnel me-1"></i>Terapkan</button></div>
            </div>
        </div>
    </form>

    <div class="row g-3 mb-4">
        @foreach ([
            ['label' => 'Total omzet diterima', 'amount' => $totalRevenue, 'icon' => 'bi-cash-stack'],
            ['label' => 'Pembayaran DP', 'amount' => $totalDownPayments, 'icon' => 'bi-wallet2'],
            ['label' => 'Piutang tersisa', 'amount' => $totalReceivable, 'icon' => 'bi-hourglass-split'],
        ] as $metric)
            <div class="col-md-4">
                <div class="card metric-card metric-rose h-100"><div class="card-body">
                    <i class="bi {{ $metric['icon'] }} metric-icon" aria-hidden="true"></i>
                    <p class="metric-label">{{ $metric['label'] }}</p>
                    <p class="metric-value">Rp {{ number_format($metric['amount'], 0, ',', '.') }}</p>
                </div></div>
            </div>
        @endforeach
    </div>

    <section class="card border-0 shadow-sm table-shell mb-4">
        <div class="card-header py-3"><h2 class="h5 mb-0">Rekapitulasi per paket</h2></div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light"><tr><th>Kategori</th><th>Transaksi</th><th>Omzet</th><th>DP</th><th>Piutang</th></tr></thead>
                <tbody>
                    @foreach ($categorySummary as $summary)
                        <tr>
                            <td>{{ $summary['label'] }}<br><span class="small text-secondary">{{ $summary['package_class'] }}</span></td>
                            <td>{{ $summary['booking_count'] }}</td>
                            <td>Rp {{ number_format($summary['revenue'], 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($summary['down_payments'], 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($summary['receivable'], 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    <section class="card border-0 shadow-sm table-shell">
        <div class="card-header py-3">
            <h2 class="h5 mb-0">Detail transaksi</h2>
            <p class="small text-secondary mb-0">{{ \Illuminate\Support\Carbon::parse($startDate)->format('d M Y') }} – {{ \Illuminate\Support\Carbon::parse($endDate)->format('d M Y') }}</p>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light"><tr><th>Tanggal</th><th>Kode booking</th><th>Klien</th><th>Paket</th><th>Jenis</th><th>Metode</th><th>Nominal</th></tr></thead>
                <tbody>
                    @forelse ($transactions as $payment)
                        <tr>
                            <td>{{ $payment->paid_at->format('d M Y') }}</td>
                            <td>{{ $payment->booking->booking_code }}</td>
                            <td>{{ $payment->booking->client_name }}</td>
                            <td>{{ $payment->booking->mediaPackage->name }}</td>
                            <td>{{ strtoupper($payment->payment_type) }}</td>
                            <td>{{ strtoupper($payment->payment_method) }}</td>
                            <td>Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-secondary py-4">Tidak ada transaksi dalam rentang tanggal ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
    <div class="mt-4 report-pagination">{{ $transactions->links() }}</div>
@endsection

@push('scripts')
    <style>
        @media print {
            nav, footer, .report-filters, .report-pagination, button, .navbar { display: none !important; }
            main.container { max-width: 100%; padding: 0 !important; }
            .card { break-inside: avoid; box-shadow: none !important; }
        }
    </style>
@endpush
