<?php

namespace App\Http\Controllers;

use App\Domain\Contracts\WatermarkInterface;
use App\Domain\Packages\MediaPackageResolver;
use App\Models\Booking;
use App\Models\MediaPackage;
use App\Models\Photographer;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(private readonly MediaPackageResolver $resolver) {}

    public function __invoke(): View
    {
        $unpaidBookings = Booking::query()
            ->whereNotIn('status', ['cancelled', 'paid_off'])
            ->withSum('payments', 'amount')
            ->get(['id', 'total_price']);

        $unpaidTotal = $unpaidBookings->sum(
            fn (Booking $booking): int => max(
                0,
                $booking->total_price - (int) ($booking->payments_sum_amount ?? 0)
            )
        );

        $upcomingBookings = Booking::query()
            ->with(['photographer', 'mediaPackage'])
            ->whereDate('session_date', '>=', today())
            ->where('status', '!=', 'cancelled')
            ->orderBy('session_date')
            ->orderBy('start_time')
            ->limit(8)
            ->get();

        return view('dashboard', [
            'packageCount' => MediaPackage::count(),
            'availablePhotographerCount' => Photographer::where('status', 'available')->count(),
            'activeSessionCount' => Booking::whereIn('status', ['scheduled', 'preview_ready', 'revision'])->count(),
            'unpaidTotal' => $unpaidTotal,
            'upcomingBookings' => $upcomingBookings,
        ]);
    }

    public function pboShowcase(): View
    {
        $packages = MediaPackage::query()
            ->orderBy('package_type')
            ->orderBy('name')
            ->get()
            ->map(function (MediaPackage $record): array {
                $domain = $this->resolver->resolve($record);

                if (! $domain instanceof WatermarkInterface) {
                    throw new \LogicException('Paket domain tidak mendukung kontrak watermark.');
                }

                return [
                    'record' => $record,
                    'domain' => $domain,
                    'watermark' => $domain->getWatermarkLabel('BK-DEMO-001'),
                ];
            });

        return view('dashboard.pbo-showcase', compact('packages'));
    }
}
