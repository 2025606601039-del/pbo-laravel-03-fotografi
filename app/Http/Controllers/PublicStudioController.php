<?php

namespace App\Http\Controllers;

use App\Domain\Packages\MediaPackageResolver;
use App\Models\Booking;
use App\Models\MediaPackage;
use App\Models\Photographer;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PublicStudioController extends Controller
{
    public function __construct(private readonly MediaPackageResolver $resolver) {}

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'category' => ['nullable', Rule::in(array_keys(MediaPackageResolver::availableCategories()))],
        ]);

        $packages = MediaPackage::query()
            ->when(
                $filters['search'] ?? null,
                fn ($query, string $search) => $query->where('name', 'like', '%'.$search.'%')
            )
            ->when(
                $filters['category'] ?? null,
                fn ($query, string $category) => $query->where('package_type', $category)
            )
            ->orderBy('package_type')
            ->orderBy('base_price')
            ->get()
            ->map(fn (MediaPackage $record): array => [
                'record' => $record,
                'domain' => $this->resolver->resolve($record),
            ]);

        return view('public.home', [
            'packages' => $packages,
            'filters' => $filters,
            'categories' => MediaPackageResolver::availableCategories(),
            'photographers' => Photographer::query()
                ->where('status', 'available')
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function confirmation(string $bookingCode): View
    {
        $booking = Booking::query()
            ->with(['mediaPackage', 'photographer'])
            ->where('booking_code', $bookingCode)
            ->firstOrFail();

        return view('public.confirmation', compact('booking'));
    }

    public function check(Request $request): View
    {
        $validated = $request->validate([
            'booking_code' => ['nullable', 'string', 'max:255'],
        ]);
        $booking = null;
        $notFound = false;

        if (! empty($validated['booking_code'])) {
            $booking = Booking::query()
                ->with(['mediaPackage', 'previewGalleries', 'revisions'])
                ->where('booking_code', $validated['booking_code'])
                ->first();
            $notFound = $booking === null;
        }

        return view('public.booking-check', compact('booking', 'notFound'));
    }
}
