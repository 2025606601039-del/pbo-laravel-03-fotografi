<?php

namespace App\Http\Controllers;

use App\Exceptions\BookingConflictException;
use App\Exceptions\PaymentOverlimitException;
use App\Exceptions\RevisionQuotaExceededException;
use App\Http\Requests\StorePaymentRequest;
use App\Http\Requests\StorePreviewGalleryRequest;
use App\Http\Requests\StoreRevisionRequest;
use App\Http\Requests\UpdateRevisionStatusRequest;
use App\Models\Booking;
use App\Models\PreviewGallery;
use App\Models\Revision;
use App\Services\BookingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class BookingWorkflowController extends Controller
{
    public function __construct(private readonly BookingService $bookingService) {}

    public function storePreview(
        StorePreviewGalleryRequest $request,
        Booking $booking
    ): RedirectResponse {
        $data = $request->validated();
        try {
            $this->bookingService->uploadPreview($booking, $request->file('image'), $data['title']);
        } catch (BookingConflictException|RevisionQuotaExceededException|PaymentOverlimitException $exception) {
            return $this->backWithDomainError($exception);
        }

        return back()->with('success', 'Preview berhasil diunggah ke galeri pemesanan.');
    }

    public function downloadClean(
        Booking $booking,
        PreviewGallery $previewGallery
    ): BinaryFileResponse {
        abort_unless($previewGallery->booking_id === $booking->id, 404);
        abort_unless($booking->status === 'paid_off', 403, 'Unduhan file bersih tersedia setelah pelunasan.');

        $disk = Storage::disk('public');
        abort_unless($disk->exists($previewGallery->file_path), 404);

        return response()->download(
            $disk->path($previewGallery->file_path),
            basename($previewGallery->file_path)
        );
    }

    public function storeRevision(
        StoreRevisionRequest $request,
        Booking $booking
    ): RedirectResponse {
        $data = $request->validated();

        try {
            $this->bookingService->requestRevision(
                $booking,
                $data['request_note'],
                $data['preview_gallery_id'] ?? null
            );
        } catch (BookingConflictException|RevisionQuotaExceededException|PaymentOverlimitException $exception) {
            return $this->backWithDomainError($exception);
        }

        return back()->with('success', 'Permintaan revisi berhasil diajukan.');
    }

    public function updateRevisionStatus(
        UpdateRevisionStatusRequest $request,
        Booking $booking,
        Revision $revision
    ): RedirectResponse {
        abort_unless($revision->booking_id === $booking->id, 404);

        $nextStatus = $request->validated('status');

        DB::transaction(function () use ($revision, $nextStatus): void {
            $lockedRevision = Revision::query()->whereKey($revision->id)->lockForUpdate()->firstOrFail();
            $expectedStatus = match ($lockedRevision->status) {
                'requested' => 'in_progress',
                'in_progress' => 'done',
                default => null,
            };

            if ($nextStatus !== $expectedStatus) {
                throw ValidationException::withMessages([
                    'status' => 'Status revisi sudah berubah. Muat ulang halaman sebelum melanjutkan.',
                ]);
            }

            $lockedRevision->update(['status' => $nextStatus]);
        });

        return back()->with('success', 'Status revisi berhasil diperbarui.');
    }

    public function storePayment(
        StorePaymentRequest $request,
        Booking $booking
    ): RedirectResponse {
        $data = $request->validated();

        try {
            $this->bookingService->recordPayment($booking, $data);
        } catch (BookingConflictException|RevisionQuotaExceededException|PaymentOverlimitException $exception) {
            return $this->backWithDomainError($exception);
        }

        return back()->with('success', 'Pembayaran berhasil dicatat.');
    }

    private function backWithDomainError(
        BookingConflictException|RevisionQuotaExceededException|PaymentOverlimitException $exception
    ): RedirectResponse {
        $field = match (true) {
            $exception instanceof BookingConflictException => 'start_time',
            $exception instanceof RevisionQuotaExceededException => 'request_note',
            $exception instanceof PaymentOverlimitException => 'amount',
        };

        return back()->withErrors([$field => $exception->getMessage()])->withInput();
    }
}
