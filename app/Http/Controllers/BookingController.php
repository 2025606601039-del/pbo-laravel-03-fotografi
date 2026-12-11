<?php

namespace App\Http\Controllers;

use App\Domain\Packages\MediaPackageResolver;
use App\Http\Requests\StoreBookingRequest;
use App\Models\Booking;
use App\Models\MediaPackage;
use App\Models\Photographer;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function __construct(private readonly MediaPackageResolver $resolver) {}

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'session_date' => ['nullable', 'date'],
            'photographer_id' => ['nullable', 'integer', 'exists:photographers,id'],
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

        $booking = DB::transaction(function () use ($data): Booking {
            Photographer::query()
                ->whereKey($data['photographer_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $hasConflict = Booking::query()
                ->where('photographer_id', $data['photographer_id'])
                ->whereDate('session_date', $data['session_date'])
                ->where('status', '!=', 'cancelled')
                ->where('start_time', '<', $data['end_time'])
                ->where('end_time', '>', $data['start_time'])
                ->exists();

            if ($hasConflict) {
                throw ValidationException::withMessages([
                    'start_time' => 'Jadwal fotografer berbenturan dengan pemesanan lain pada tanggal dan waktu tersebut.',
                ]);
            }

            $packageRecord = MediaPackage::findOrFail($data['media_package_id']);
            $domainPackage = $this->resolver->resolve($packageRecord);

            return Booking::create([
                'booking_code' => 'BK-'.now()->format('Ymd').'-'.Str::upper(Str::random(6)),
                'client_name' => $data['client_name'],
                'client_phone' => $data['client_phone'],
                'media_package_id' => $packageRecord->id,
                'photographer_id' => $data['photographer_id'],
                'session_date' => $data['session_date'],
                'start_time' => $data['start_time'],
                'end_time' => $data['end_time'],
                'location' => $data['location'],
                'total_price' => $domainPackage->calculateTotalPrice(),
                'down_payment_amount' => $domainPackage->calculateDownPayment(),
                'status' => 'scheduled',
                'notes' => $data['notes'] ?? null,
            ]);
        });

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
