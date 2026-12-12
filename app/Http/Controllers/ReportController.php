<?php

namespace App\Http\Controllers;

use App\Domain\Packages\MediaPackageResolver;
use App\Models\Booking;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);
        $referenceDate = Carbon::parse(
            $validated['start_date'] ?? $validated['end_date'] ?? today()->toDateString()
        );
        $startDate = Carbon::parse(
            $validated['start_date'] ?? $referenceDate->copy()->startOfMonth()->toDateString()
        )->startOfDay();
        $endDate = Carbon::parse(
            $validated['end_date'] ?? $referenceDate->copy()->endOfMonth()->toDateString()
        )->endOfDay();

        $payments = Payment::query()
            ->with(['booking.mediaPackage'])
            ->whereBetween('paid_at', [$startDate, $endDate]);
        $totalRevenue = (int) (clone $payments)->sum('amount');
        $totalDownPayments = (int) (clone $payments)->where('payment_type', 'dp')->sum('amount');

        $categorySummary = collect(MediaPackageResolver::availableCategories())
            ->map(fn (string $label): array => [
                'label' => $label,
                'package_class' => match ($label) {
                    'Pernikahan' => 'WeddingPackage',
                    default => 'ProductShootPackage',
                },
                'booking_count' => 0,
                'revenue' => 0,
                'down_payments' => 0,
                'receivable' => 0,
            ]);

        $categoryBookingIds = [];
        (clone $payments)->with('booking.mediaPackage')->get()->each(
            function (Payment $payment) use ($categorySummary, &$categoryBookingIds): void {
                $category = $payment->booking->mediaPackage->package_type;

                if (! $categorySummary->has($category)) {
                    return;
                }

                $summary = $categorySummary->get($category);
                $summary['revenue'] += $payment->amount;
                $summary['down_payments'] += $payment->payment_type === 'dp' ? $payment->amount : 0;
                $categoryBookingIds[$category][$payment->booking_id] = true;
                $categorySummary->put($category, $summary);
            }
        );

        $outstandingBookings = Booking::query()
            ->with('mediaPackage')
            ->withSum('payments', 'amount')
            ->whereBetween('session_date', [$startDate->toDateString(), $endDate->toDateString()])
            ->whereNotIn('status', ['cancelled', 'paid_off'])
            ->get(['id', 'media_package_id', 'total_price']);

        $totalReceivable = 0;
        $outstandingBookings->each(function (Booking $booking) use (&$totalReceivable, $categorySummary): void {
            $amount = max(0, $booking->total_price - (int) ($booking->payments_sum_amount ?? 0));
            $totalReceivable += $amount;
            $category = $booking->mediaPackage->package_type;

            if ($categorySummary->has($category)) {
                $summary = $categorySummary->get($category);
                $summary['receivable'] += $amount;
                $categorySummary->put($category, $summary);
            }
        });

        foreach ($categoryBookingIds as $category => $bookingIds) {
            $summary = $categorySummary->get($category);
            $summary['booking_count'] = count($bookingIds);
            $categorySummary->put($category, $summary);
        }

        $transactions = (clone $payments)
            ->orderByDesc('paid_at')
            ->paginate(25)
            ->withQueryString();

        return view('dashboard.reports.index', [
            'startDate' => $startDate->toDateString(),
            'endDate' => $endDate->toDateString(),
            'totalRevenue' => $totalRevenue,
            'totalDownPayments' => $totalDownPayments,
            'totalReceivable' => $totalReceivable,
            'categorySummary' => $categorySummary,
            'transactions' => $transactions,
        ]);
    }
}
