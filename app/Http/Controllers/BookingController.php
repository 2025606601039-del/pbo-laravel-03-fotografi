<?php

namespace App\Http\Controllers;

use App\Domain\Packages\MediaPackageResolver;
use App\Exceptions\BookingConflictException;
use App\Exceptions\PaymentOverlimitException;
use App\Exceptions\RevisionQuotaExceededException;
use App\Http\Requests\StoreBookingRequest;
use App\Models\Booking;
use App\Models\MediaPackage;
use App\Models\Photographer;
use App\Services\BookingService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function __construct(
        private readonly MediaPackageResolver $resolver,
        private readonly BookingService $bookingService
    ) {}

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'session_date' => ['nullable', 'date'],
            'photographer_id' => ['nullable', 'integer', 'exists:photographers,id'],
            'category' => ['nullable', Rule::in(array_keys(MediaPackageResolver::availableCategories()))],
            'search' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', Rule::in([
                'scheduled',
                'preview_ready',
                'revision',
                'paid_off',
                'cancelled',
            ])],
        ]);

        $bookings = Booking::query()
            ->with(['photographer', 'mediaPackage'])
            ->withSum('payments', 'amount')
            ->when(
                $filters['session_date'] ?? null,
                fn (Builder $query, string $date) => $query->whereDate('session_date', $date)
            )
            ->when(
                $filters['photographer_id'] ?? null,
                fn (Builder $query, int $photographerId) => $query->where('photographer_id', $photographerId)
            )
            ->when(
                $filters['status'] ?? null,
                fn (Builder $query, string $status) => $query->where('status', $status)
            )
            ->when(
                $filters['category'] ?? null,
                fn (Builder $query, string $category) => $query->whereHas(
                    'mediaPackage',
                    fn (Builder $packageQuery) => $packageQuery->where('package_type', $category)
                )
            )
            ->when($filters['search'] ?? null, function (Builder $query, string $search): void {
                $query->where(function (Builder $matches) use ($search): void {
                    $matches
                        ->where('booking_code', 'like', '%'.$search.'%')
                        ->orWhere('client_name', 'like', '%'.$search.'%')
                        ->orWhere('client_phone', 'like', '%'.$search.'%')
                        ->orWhereHas('mediaPackage', fn (Builder $packageQuery) => $packageQuery
                            ->where('name', 'like', '%'.$search.'%'));
                });
            })
            ->orderByDesc('session_date')
            ->orderByDesc('start_time')
            ->paginate(12)
            ->withQueryString()
            ->through(fn (Booking $booking): array => [
                'booking' => $booking,
                'domain' => $this->resolver->resolve($booking->mediaPackage),
            ]);

        return view('bookings.index', [
            'bookings' => $bookings,
            'photographers' => Photographer::orderBy('name')->get(),
            'filters' => $filters,
            'categories' => MediaPackageResolver::availableCategories(),
        ]);
    }

    public function create(): View
    {
        $packages = MediaPackage::orderBy('name')->get()->map(
            fn (MediaPackage $record): array => [
                'record' => $record,
                'domain' => $this->resolver->resolve($record),
            ]
        );

        return view('bookings.create', [
            'packages' => $packages,
            'photographers' => Photographer::where('status', 'available')->orderBy('name')->get(),
        ]);
    }

    public function store(StoreBookingRequest $request): RedirectResponse
    {
        $data = $request->validated();

        try {
            $booking = $this->bookingService->createBooking($data);
        } catch (BookingConflictException|RevisionQuotaExceededException|PaymentOverlimitException $exception) {
            return back()->withErrors(['start_time' => $exception->getMessage()])->withInput();
        }

        if ($request->routeIs('public.bookings.store')) {
            return redirect()
                ->route('booking.confirmation', $booking->booking_code)
                ->with('success', 'Pemesanan berhasil dibuat. Simpan kode booking untuk memeriksa progres.');
        }

        return redirect()
            ->route('dashboard.bookings.show', $booking)
            ->with('success', 'Pemesanan berhasil dibuat. Harga dan DP dihitung oleh sistem.');
    }

    public function show(Booking $booking): View
    {
        $booking->load([
            'photographer',
            'mediaPackage',
            'previewGalleries',
            'revisions.previewGallery',
            'payments',
        ]);
        $domainPackage = $this->resolver->resolve($booking->mediaPackage);
        $remainingRevisions = $domainPackage->remainingRevisions($booking->revisions->count());

        return view('bookings.show', compact('booking', 'domainPackage', 'remainingRevisions'));
    }
}
