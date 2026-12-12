<?php

namespace App\Services;

use App\Domain\Contracts\WatermarkInterface;
use App\Domain\Packages\MediaPackageResolver;
use App\Exceptions\BookingConflictException;
use App\Exceptions\PaymentOverlimitException;
use App\Exceptions\RevisionQuotaExceededException;
use App\Models\Booking;
use App\Models\MediaPackage;
use App\Models\Payment;
use App\Models\Photographer;
use App\Models\PreviewGallery;
use App\Models\Revision;
use App\Traits\FormatsRupiah;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use LogicException;
use RuntimeException;
use Throwable;

class BookingService
{
    use FormatsRupiah;

    public function __construct(private readonly MediaPackageResolver $resolver) {}

    public function createBooking(array $data): Booking
    {
        return DB::transaction(function () use ($data): Booking {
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
                throw new BookingConflictException(
                    'Jadwal fotografer berbenturan dengan pemesanan lain pada tanggal dan waktu tersebut.'
                );
            }

            $packageRecord = MediaPackage::query()->findOrFail($data['media_package_id']);
            $domainPackage = $this->resolver->resolve($packageRecord);

            return Booking::create([
                'booking_code' => $this->generateReferenceCode('BK'),
                'user_id' => auth()->id(),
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
    }

    public function uploadPreview(Booking $booking, UploadedFile $file, string $title): PreviewGallery
    {
        $path = $file->store('previews/'.$booking->booking_code, 'public');

        if ($path === false) {
            throw new RuntimeException('Gagal menyimpan file preview ke penyimpanan publik.');
        }

        try {
            return DB::transaction(function () use ($booking, $path, $title): PreviewGallery {
                $lockedBooking = Booking::query()
                    ->whereKey($booking->id)
                    ->lockForUpdate()
                    ->firstOrFail();
                $domainPackage = $this->resolver->resolve($lockedBooking->mediaPackage()->firstOrFail());

                if (! $domainPackage instanceof WatermarkInterface) {
                    throw new LogicException('Paket domain tidak mendukung kebijakan watermark.');
                }

                $gallery = $lockedBooking->previewGalleries()->create([
                    'title' => $title,
                    'file_path' => $path,
                    'watermark_text' => $domainPackage->getWatermarkLabel($lockedBooking->booking_code),
                    'is_watermarked' => $domainPackage->shouldApplyWatermark($lockedBooking->status),
                    'uploaded_at' => now(),
                ]);

                if ($lockedBooking->status === 'scheduled') {
                    $lockedBooking->update(['status' => 'preview_ready']);
                }

                return $gallery;
            });
        } catch (Throwable $exception) {
            Storage::disk('public')->delete($path);

            throw $exception;
        }
    }

    public function requestRevision(Booking $booking, string $note, ?int $previewId = null): Revision
    {
        return DB::transaction(function () use ($booking, $note, $previewId): Revision {
            $lockedBooking = Booking::query()
                ->whereKey($booking->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (in_array($lockedBooking->status, ['paid_off', 'cancelled'], true)) {
                throw ValidationException::withMessages([
                    'request_note' => 'Revisi tidak dapat diajukan untuk pemesanan yang lunas atau dibatalkan.',
                ]);
            }

            if ($previewId !== null && ! $lockedBooking->previewGalleries()->whereKey($previewId)->exists()) {
                throw ValidationException::withMessages([
                    'preview_gallery_id' => 'Galeri yang dipilih bukan milik pemesanan ini.',
                ]);
            }

            $domainPackage = $this->resolver->resolve($lockedBooking->mediaPackage()->firstOrFail());
            $usedCount = $lockedBooking->revisions()->count();

            if ($domainPackage->remainingRevisions($usedCount) === 0) {
                throw new RevisionQuotaExceededException('Kuota revisi paket ini telah habis.');
            }

            $revision = $lockedBooking->revisions()->create([
                'preview_gallery_id' => $previewId,
                'revision_number' => (int) $lockedBooking->revisions()->max('revision_number') + 1,
                'request_note' => $note,
                'status' => 'requested',
            ]);
            $lockedBooking->update(['status' => 'revision']);

            return $revision;
        });
    }

    public function recordPayment(Booking $booking, array $data): Payment
    {
        return DB::transaction(function () use ($booking, $data): Payment {
            $lockedBooking = Booking::query()
                ->whereKey($booking->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedBooking->status === 'cancelled') {
                throw ValidationException::withMessages([
                    'amount' => 'Pembayaran tidak dapat dicatat untuk pemesanan yang dibatalkan.',
                ]);
            }

            $totalPaid = (int) $lockedBooking->payments()->sum('amount');
            $remaining = max(0, $lockedBooking->total_price - $totalPaid);

            if ($data['amount'] > $remaining) {
                throw new PaymentOverlimitException(
                    'Nominal pembayaran melebihi sisa tagihan sebesar '.$this->formatRupiah($remaining).'.'
                );
            }

            $payment = $lockedBooking->payments()->create([
                'payment_type' => $data['payment_type'],
                'amount' => $data['amount'],
                'payment_method' => $data['payment_method'],
                'paid_at' => now(),
                'reference_code' => $data['reference_code'] ?? $this->generateReferenceCode(),
            ]);

            if ($totalPaid + (int) $data['amount'] >= $lockedBooking->total_price) {
                $lockedBooking->update(['status' => 'paid_off']);
                $lockedBooking->previewGalleries()->update(['is_watermarked' => false]);
            }

            return $payment;
        });
    }
}
