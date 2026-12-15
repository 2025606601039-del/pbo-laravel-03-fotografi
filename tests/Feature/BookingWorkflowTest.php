<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\MediaPackage;
use App\Models\Payment;
use App\Models\Photographer;
use App\Models\PreviewGallery;
use App\Models\Revision;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BookingWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create(['role' => 'admin']));
    }

    public function test_booking_rejects_past_dates(): void
    {
        $package = $this->makePackage();
        $photographer = $this->makePhotographer();

        $this->from(route('dashboard.bookings.create'))
            ->post(route('dashboard.bookings.store'), $this->bookingInput(
                $package,
                $photographer,
                today()->subDay()->toDateString()
            ))
            ->assertRedirect(route('dashboard.bookings.create'))
            ->assertSessionHasErrors('session_date');
    }

    public function test_booking_rejects_end_time_before_start_time(): void
    {
        $package = $this->makePackage();
        $photographer = $this->makePhotographer();
        $date = today()->addDays(2)->toDateString();

        $this->from(route('dashboard.bookings.create'))
            ->post(route('dashboard.bookings.store'), $this->bookingInput(
                $package,
                $photographer,
                $date,
                ['start_time' => '15:00', 'end_time' => '14:00']
            ))
            ->assertRedirect(route('dashboard.bookings.create'))
            ->assertSessionHasErrors('end_time');
    }

    public function test_booking_creation_uses_domain_price_and_rejects_overlapping_slots(): void
    {
        $package = $this->makePackage();
        $photographer = $this->makePhotographer();
        $date = today()->addDays(4)->toDateString();
        $this->makeBooking($package, $photographer, [
            'session_date' => $date,
            'start_time' => '09:00',
            'end_time' => '12:00',
        ]);

        $this->from(route('dashboard.bookings.create'))
            ->post(route('dashboard.bookings.store'), $this->bookingInput($package, $photographer, $date, [
                'start_time' => '11:00',
                'end_time' => '13:00',
            ]))
            ->assertRedirect(route('dashboard.bookings.create'))
            ->assertSessionHasErrors('start_time');

        $this->assertDatabaseCount('bookings', 1);
    }

    public function test_booking_prices_are_not_taken_from_submitted_values(): void
    {
        $package = $this->makePackage('wedding', [
            'second_shooter' => true,
            'include_drone' => false,
        ]);
        $photographer = $this->makePhotographer();
        $date = today()->addDays(5)->toDateString();

        $response = $this->post(route('dashboard.bookings.store'), $this->bookingInput($package, $photographer, $date, [
            'total_price' => 1,
            'down_payment_amount' => 1,
        ]));

        $booking = Booking::firstOrFail();
        $response->assertRedirect(route('dashboard.bookings.show', $booking));
        $this->assertSame(1_700_000, $booking->total_price);
        $this->assertSame(510_000, $booking->down_payment_amount);
    }

    public function test_first_preview_is_watermarked_and_moves_scheduled_booking_to_preview_ready(): void
    {
        Storage::fake('public');
        $package = $this->makePackage();
        $photographer = $this->makePhotographer();
        $booking = $this->makeBooking($package, $photographer, ['status' => 'scheduled']);

        $this->post(route('dashboard.bookings.previews.store', $booking), [
            'title' => 'Pratinjau akad',
            'image' => UploadedFile::fake()->image('preview.jpg'),
        ])->assertRedirect();

        $booking->refresh();
        $gallery = $booking->previewGalleries()->firstOrFail();

        $this->assertSame('preview_ready', $booking->status);
        $this->assertSame('PROOF • '.$booking->booking_code.' • STUDIO', $gallery->watermark_text);
        $this->assertTrue($gallery->is_watermarked);
        Storage::disk('public')->assertExists($gallery->file_path);
        $this->get(route('dashboard.bookings.show', $booking))
            ->assertOk()
            ->assertSee('watermark-corner')
            ->assertSee($gallery->watermark_text);
    }

    public function test_revision_quota_is_enforced_and_status_advances_in_order(): void
    {
        $package = $this->makePackage('wedding', [], 1);
        $photographer = $this->makePhotographer();
        $booking = $this->makeBooking($package, $photographer, ['status' => 'preview_ready']);
        $gallery = $this->makeGallery($booking);
        $revision = Revision::create([
            'booking_id' => $booking->id,
            'preview_gallery_id' => $gallery->id,
            'revision_number' => 1,
            'request_note' => 'Tolong cerahkan foto.',
            'status' => 'requested',
        ]);

        $this->from(route('dashboard.bookings.show', $booking))
            ->post(route('dashboard.bookings.revisions.store', $booking), [
                'preview_gallery_id' => $gallery->id,
                'request_note' => 'Permintaan revisi kedua.',
            ])
            ->assertRedirect(route('dashboard.bookings.show', $booking))
            ->assertSessionHasErrors('request_note');

        $this->assertDatabaseCount('revisions', 1);

        $this->patch(route('dashboard.bookings.revisions.update', [$booking, $revision]), [
            'status' => 'in_progress',
        ])->assertRedirect();
        $this->assertSame('in_progress', $revision->fresh()->status);

        $this->patch(route('dashboard.bookings.revisions.update', [$booking, $revision->fresh()]), [
            'status' => 'done',
        ])->assertRedirect();
        $this->assertSame('done', $revision->fresh()->status);
    }

    public function test_clean_download_is_forbidden_until_payment_completes_booking(): void
    {
        Storage::fake('public');
        $package = $this->makePackage('product_shoot');
        $photographer = $this->makePhotographer();
        $booking = $this->makeBooking($package, $photographer, [
            'status' => 'preview_ready',
            'total_price' => 1_000_000,
            'down_payment_amount' => 300_000,
        ]);
        Payment::create([
            'booking_id' => $booking->id,
            'payment_type' => 'dp',
            'amount' => 300_000,
            'payment_method' => 'transfer',
            'paid_at' => now(),
            'reference_code' => 'TEST-DP-001',
        ]);
        $gallery = $this->makeGallery($booking);
        Storage::disk('public')->put($gallery->file_path, 'gambar-uji');

        $this->get(route('dashboard.bookings.previews.download', [$booking, $gallery]))
            ->assertForbidden();

        $this->post(route('dashboard.bookings.payments.store', $booking), [
            'payment_type' => 'pelunasan',
            'amount' => 700_000,
            'payment_method' => 'qris',
            'reference_code' => 'TEST-PELUNASAN-001',
        ])->assertRedirect();

        $this->assertSame('paid_off', $booking->fresh()->status);
        $this->assertFalse($gallery->fresh()->is_watermarked);
        $this->get(route('dashboard.bookings.previews.download', [$booking, $gallery]))
            ->assertOk()
            ->assertDownload('preview.jpg');
        $this->get(route('dashboard.bookings.show', $booking))
            ->assertOk()
            ->assertSee('LUNAS • FILE BERSIH SIAP UNDUH')
            ->assertSee('Unduh file bersih');
    }

    public function test_payment_cannot_exceed_remaining_balance(): void
    {
        $package = $this->makePackage();
        $photographer = $this->makePhotographer();
        $booking = $this->makeBooking($package, $photographer, [
            'total_price' => 1_000_000,
            'down_payment_amount' => 300_000,
        ]);
        Payment::create([
            'booking_id' => $booking->id,
            'payment_type' => 'dp',
            'amount' => 300_000,
            'payment_method' => 'transfer',
            'paid_at' => now(),
            'reference_code' => 'TEST-DP-OVERPAY',
        ]);

        $this->from(route('dashboard.bookings.show', $booking))
            ->post(route('dashboard.bookings.payments.store', $booking), [
                'payment_type' => 'pelunasan',
                'amount' => 700_001,
                'payment_method' => 'transfer',
                'reference_code' => 'TEST-OVERPAY-001',
            ])
            ->assertRedirect(route('dashboard.bookings.show', $booking))
            ->assertSessionHasErrors('amount');

        $this->assertDatabaseCount('payments', 1);
        $this->assertSame('scheduled', $booking->fresh()->status);
    }

    private function makePackage(
        string $type = 'wedding',
        array $config = [],
        int $maxRevisions = 3
    ): MediaPackage {
        return MediaPackage::create([
            'code' => 'TEST-'.strtoupper($type).'-'.uniqid(),
            'name' => 'Paket Uji',
            'package_type' => $type,
            'base_price' => 1_000_000,
            'duration_hours' => 4,
            'max_revisions' => $maxRevisions,
            'edited_photo_count' => 50,
            'config_json' => $config,
        ]);
    }

    private function makePhotographer(): Photographer
    {
        return Photographer::create([
            'name' => 'Fotografer Uji',
            'specialty' => 'wedding',
            'phone' => '081234567890',
            'email' => 'fotografer-'.uniqid().'@example.test',
            'status' => 'available',
        ]);
    }

    private function makeBooking(
        MediaPackage $package,
        Photographer $photographer,
        array $overrides = []
    ): Booking {
        return Booking::create(array_merge([
            'booking_code' => 'BK-TEST-'.strtoupper(uniqid()),
            'client_name' => 'Klien Uji',
            'client_phone' => '081234567891',
            'media_package_id' => $package->id,
            'photographer_id' => $photographer->id,
            'session_date' => today()->addDays(2)->toDateString(),
            'start_time' => '09:00',
            'end_time' => '12:00',
            'location' => 'Studio Uji',
            'total_price' => 1_000_000,
            'down_payment_amount' => 300_000,
            'status' => 'scheduled',
            'notes' => null,
        ], $overrides));
    }

    private function makeGallery(Booking $booking): PreviewGallery
    {
        return PreviewGallery::create([
            'booking_id' => $booking->id,
            'title' => 'Preview Uji',
            'file_path' => 'previews/'.$booking->booking_code.'/preview.jpg',
            'watermark_text' => 'PROOF • '.$booking->booking_code.' • STUDIO',
            'is_watermarked' => true,
            'uploaded_at' => now(),
        ]);
    }

    private function bookingInput(
        MediaPackage $package,
        Photographer $photographer,
        string $date,
        array $overrides = []
    ): array {
        return array_merge([
            'client_name' => 'Klien Pemesanan',
            'client_phone' => '081234567892',
            'media_package_id' => $package->id,
            'photographer_id' => $photographer->id,
            'session_date' => $date,
            'start_time' => '13:00',
            'end_time' => '15:00',
            'location' => 'Lokasi Pemotretan',
            'notes' => null,
        ], $overrides);
    }
}
