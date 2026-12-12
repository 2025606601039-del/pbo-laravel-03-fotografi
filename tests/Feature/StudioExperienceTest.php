<?php

namespace Tests\Feature;

use App\Domain\Packages\MediaPackageResolver;
use App\Models\Booking;
use App\Models\MediaPackage;
use App\Models\Photographer;
use App\Models\PreviewGallery;
use App\Models\User;
use Database\Seeders\FotografiSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudioExperienceTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_shows_domain_package_details_and_public_booking_form(): void
    {
        $package = $this->makePackage();
        $this->makePhotographer();

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Lensa Rasa Studio')
            ->assertSee('Sistem Pemesanan Jasa Fotografi &amp; Videografi', false)
            ->assertSee('Foto yang terasa dekat')
            ->assertSee('video highlight')
            ->assertSee('video pendek produk')
            ->assertSee($package->name)
            ->assertSee('Foto katalog bersih')
            ->assertSee('Video pendek produk untuk promosi')
            ->assertSee('DP 30%')
            ->assertSee(route('public.bookings.store'));
    }

    public function test_seeded_packages_and_example_bookings_use_the_local_prices(): void
    {
        $this->seed(FotografiSeeder::class);

        $resolver = app(MediaPackageResolver::class);
        $expectedPackages = [
            'WED-INT-01' => ['Wedding Intimate', 1_500_000, 1_500_000, 450_000, 4, 2],
            'WED-FULL-01' => ['Wedding Full Day', 2_500_000, 3_200_000, 960_000, 8, 3],
            'PRO-CAT-01' => ['Katalog Produk UMKM Basic', 350_000, 350_000, 105_000, 2, 2],
            'PRO-SOC-01' => ['Katalog Produk Pro Studio', 500_000, 900_000, 270_000, 4, 3],
        ];

        foreach ($expectedPackages as $code => [$name, $basePrice, $totalPrice, $deposit, $duration, $revisions]) {
            $record = MediaPackage::where('code', $code)->firstOrFail();
            $domain = $resolver->resolve($record);

            $this->assertSame($name, $record->name);
            $this->assertSame($basePrice, $record->base_price);
            $this->assertSame($duration, $record->duration_hours);
            $this->assertSame($revisions, $record->max_revisions);
            $this->assertSame($totalPrice, $domain->calculateTotalPrice());
            $this->assertSame($deposit, $domain->calculateDownPayment());
        }

        $this->assertDatabaseHas('bookings', [
            'booking_code' => 'BK-2026-001',
            'total_price' => 1_500_000,
            'down_payment_amount' => 450_000,
        ]);
        $this->assertDatabaseHas('bookings', [
            'booking_code' => 'BK-2026-002',
            'total_price' => 350_000,
            'down_payment_amount' => 105_000,
        ]);
        $this->assertDatabaseHas('bookings', [
            'booking_code' => 'BK-2026-003',
            'total_price' => 3_200_000,
            'down_payment_amount' => 960_000,
        ]);
    }

    public function test_public_booking_confirms_dp_and_can_be_tracked_with_its_code(): void
    {
        $package = $this->makePackage();
        $photographer = $this->makePhotographer();
        $bookingDate = today()->addDays(10)->toDateString();

        $this->post(route('public.bookings.store'), [
            'client_name' => 'Nadia Klien',
            'client_phone' => '081234567890',
            'media_package_id' => $package->id,
            'photographer_id' => $photographer->id,
            'session_date' => $bookingDate,
            'start_time' => '09:00',
            'end_time' => '12:00',
            'location' => 'Studio Pringsewu',
        ])->assertRedirect();

        $booking = Booking::firstOrFail();
        $this->get(route('booking.confirmation', $booking->booking_code))
            ->assertOk()
            ->assertSee($booking->booking_code)
            ->assertSee('Rp 300.000')
            ->assertSee('Instruksi pembayaran DP');

        PreviewGallery::create([
            'booking_id' => $booking->id,
            'title' => 'Preview produk terbaru',
            'file_path' => 'previews/'.$booking->booking_code.'/preview.jpg',
            'watermark_text' => 'CATALOG PREVIEW',
            'is_watermarked' => true,
            'uploaded_at' => now(),
        ]);

        $this->get(route('booking.check', ['booking_code' => $booking->booking_code]))
            ->assertOk()
            ->assertSee($package->name)
            ->assertSee('Preview produk terbaru')
            ->assertSee('watermark-grid')
            ->assertDontSee('Catat Pembayaran');
    }

    public function test_admin_routes_require_login_and_login_opens_pbo_showcase(): void
    {
        $this->get(route('dashboard.index'))
            ->assertRedirect(route('login'));
        $this->get(route('dashboard.bookings.index'))
            ->assertRedirect(route('login'));

        $admin = User::factory()->create([
            'email' => 'admin@studio.test',
            'password' => 'password',
            'role' => 'admin',
        ]);

        $this->post(route('login.store'), [
            'email' => 'admin@studio.test',
            'password' => 'password',
        ])->assertRedirect(route('dashboard.bookings.index'));

        $this->get(route('dashboard.pbo-showcase'))
            ->assertOk()
            ->assertSee('WatermarkInterface')
            ->assertSee('MediaPackage')
            ->assertSee('Simulasi status booking');
        $this->assertAuthenticatedAs($admin);

        $this->post(route('logout'))->assertRedirect(route('home'));
        $this->assertGuest();
    }

    private function makePackage(): MediaPackage
    {
        return MediaPackage::create([
            'code' => 'PUBLIC-PRODUCT',
            'name' => 'Produk Premium',
            'package_type' => 'product_shoot',
            'base_price' => 1_000_000,
            'duration_hours' => 3,
            'max_revisions' => 2,
            'edited_photo_count' => 30,
            'config_json' => ['sku_count' => 5, 'studio_lighting' => false],
        ]);
    }

    private function makePhotographer(): Photographer
    {
        return Photographer::create([
            'name' => 'Dinda Fotografer',
            'specialty' => 'Produk',
            'phone' => '081234567891',
            'email' => 'dinda-'.uniqid().'@example.test',
            'status' => 'available',
        ]);
    }
}
