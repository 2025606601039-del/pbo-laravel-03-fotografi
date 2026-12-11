<?php

namespace App\Http\Controllers;

use App\Domain\Contracts\WatermarkInterface;
use App\Domain\Packages\MediaPackage as DomainMediaPackage;
use App\Domain\Packages\MediaPackageResolver;
use App\Http\Requests\StorePaymentRequest;
use App\Http\Requests\StorePreviewGalleryRequest;
use App\Http\Requests\StoreRevisionRequest;
use App\Http\Requests\UpdateRevisionStatusRequest;
use App\Models\Booking;
use App\Models\PreviewGallery;
use App\Models\Revision;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use LogicException;
use RuntimeException;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class BookingWorkflowController extends Controller
{
    public function __construct(private readonly MediaPackageResolver $resolver) {}

    public function storePreview(
        StorePreviewGalleryRequest $request,
        Booking $booking
    ): RedirectResponse {
        $data = $request->validated();
        $path = $request->file('image')->store('previews/'.$booking->booking_code, 'public');

        if ($path === false) {
            throw new RuntimeException('Gagal menyimpan file preview ke penyimpanan publik.');
        }

        DB::transaction(function () use ($booking, $data, $path): void {
            $lockedBooking = Booking::query()->whereKey($booking->id)->lockForUpdate()->firstOrFail();
            $domainPackage = $this->resolver->resolve($lockedBooking->mediaPackage()->firstOrFail());
            $watermarkPackage = $this->watermarkPackage($domainPackage);

            $lockedBooking->previewGalleries()->create([
                'title' => $data['title'],
                'file_path' => $path,
                'watermark_text' => $watermarkPackage->getWatermarkLabel($lockedBooking->booking_code),
                'is_watermarked' => $watermarkPackage->shouldApplyWatermark($lockedBooking->status),
                'uploaded_at' => now(),
            ]);

            if ($lockedBooking->status === 'scheduled') {
                $lockedBooking->update(['status' => 'preview_ready']);
            }
        });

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

        DB::transaction(function () use ($booking, $data): void {
            $lockedBooking = Booking::query()->whereKey($booking->id)->lockForUpdate()->firstOrFail();

            if (in_array($lockedBooking->status, ['paid_off', 'cancelled'], true)) {
                throw ValidationException::withMessages([
                    'request_note' => 'Revisi tidak dapat diajukan untuk pemesanan yang lunas atau dibatalkan.',
                ]);
            }

            $domainPackage = $this->resolver->resolve($lockedBooking->mediaPackage()->firstOrFail());
            $usedCount = $lockedBooking->revisions()->count();

            if ($domainPackage->remainingRevisions($usedCount) === 0) {
                throw ValidationException::withMessages([
                    'request_note' => 'Kuota revisi paket ini telah habis.',
                ]);
            }

            $revisionNumber = (int) $lockedBooking->revisions()->max('revision_number') + 1;

            $lockedBooking->revisions()->create([
                'preview_gallery_id' => $data['preview_gallery_id'] ?? null,
                'revision_number' => $revisionNumber,
                'request_note' => $data['request_note'],
                'status' => 'requested',
            ]);
            $lockedBooking->update(['status' => 'revision']);
        });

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

        DB::transaction(function () use ($booking, $data): void {
            $lockedBooking = Booking::query()->whereKey($booking->id)->lockForUpdate()->firstOrFail();

            if ($lockedBooking->status === 'cancelled') {
                throw ValidationException::withMessages([
                    'amount' => 'Pembayaran tidak dapat dicatat untuk pemesanan yang dibatalkan.',
                ]);
            }

            $totalPaid = (int) $lockedBooking->payments()->sum('amount');
            $remaining = max(0, $lockedBooking->total_price - $totalPaid);

            if ($data['amount'] > $remaining) {
                throw ValidationException::withMessages([
                    'amount' => 'Nominal pembayaran melebihi sisa tagihan sebesar Rp '.number_format($remaining, 0, ',', '.').'.',
                ]);
            }

            $lockedBooking->payments()->create([
                'payment_type' => $data['payment_type'],
                'amount' => $data['amount'],
                'payment_method' => $data['payment_method'],
                'paid_at' => now(),
                'reference_code' => $data['reference_code'],
            ]);

            if ($totalPaid + (int) $data['amount'] >= $lockedBooking->total_price) {
                $lockedBooking->update(['status' => 'paid_off']);
                $lockedBooking->previewGalleries()->update(['is_watermarked' => false]);
            }
        });

        return back()->with('success', 'Pembayaran berhasil dicatat.');
    }

    private function watermarkPackage(DomainMediaPackage $domainPackage): WatermarkInterface
    {
        if (! $domainPackage instanceof WatermarkInterface) {
            throw new LogicException('Paket domain tidak mendukung kebijakan watermark.');
        }

        return $domainPackage;
    }
}
