<?php

namespace Tests\Feature;

use App\Exceptions\BookingConflictException;
use App\Exceptions\PaymentOverlimitException;
use App\Exceptions\RevisionQuotaExceededException;
use App\Models\Booking;
use App\Models\MediaPackage;
use App\Models\Payment;
use App\Models\Photographer;
use App\Models\User;
use App\Services\BookingService;
use Database\Seeders\AdminUserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class BookingServiceAccessAndReportsTest extends TestCase
{
    use RefreshDatabase;

    public function test_booking_service_throws_domain_exceptions_for_conflict_quota_and_overpayment(): void
    {
        $package = $this->makePackage();
        $photographer = $this->makePhotographer();
        $booking = $this->makeBooking($package, $photographer, [
            'session_date' => today()->addDays(3)->toDateString(),
        ]);
        $service = app(BookingService::class);
        $bookingData = [
            'client_name' => 'Klien Lain',
            'client_phone' => '081111111111',
            'media_package_id' => $package->id,
            'photographer_id' => $photographer->id,
            'session_date' => $booking->session_date->toDateString(),
            'start_time' => '10:00',
            'end_time' => '12:00',
            'location' => 'Studio',
        ];

        try {
            $service->createBooking($bookingData);
            $this->fail('Pemesanan bentrok harus ditolak.');
        } catch (BookingConflictException $exception) {
            $this->assertStringContainsString('berbenturan', $exception->getMessage());
        }

        $noRevisionPackage = $this->makePackage(maxRevisions: 0);
        $revisionBooking = $this->makeBooking($noRevisionPackage, $photographer);
        try {
            $service->requestRevision($revisionBooking, 'Tolong revisi.');
            $this->fail('Kuota revisi nol harus ditolak.');
        } catch (RevisionQuotaExceededException $exception) {
            $this->assertStringContainsString('Kuota revisi', $exception->getMessage());
        }

        $booking->update(['total_price' => 100]);
        try {
            $service->recordPayment($booking, [
                'payment_type' => 'pelunasan',
                'amount' => 101,
                'payment_method' => 'transfer',
            ]);
            $this->fail('Pembayaran melebihi tagihan harus ditolak.');
        } catch (PaymentOverlimitException $exception) {
            $this->assertStringContainsString('Rp 100', $exception->getMessage());
        }
    }

    public function test_registration_assigns_user_role_and_role_routes_are_separated(): void
    {
        $this->post(route('register.store'), [
            'name' => 'Klien Baru',
            'email' => 'klien-baru@gmail.com',
            'password' => 'bebas',
            'password_confirmation' => 'bebas',
        ])->assertRedirect(route('member.dashboard'));

        $client = User::where('email', 'klien-baru@gmail.com')->firstOrFail();
        $this->assertSame('user', $client->role);
        $this->assertTrue(Hash::check('bebas', $client->password));
        $this->get(route('member.dashboard'))->assertOk();
        $this->get(route('dashboard.index'))->assertForbidden();

        auth()->logout();
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)
            ->get(route('dashboard.index'))
            ->assertOk();
        $this->get(route('member.dashboard'))->assertForbidden();
    }

    public function test_demo_accounts_are_seeded_with_the_expected_roles_and_password(): void
    {
        $this->seed(AdminUserSeeder::class);

        foreach ([
            'admin@studio.test' => 'admin',
            'klien@studio.test' => 'user',
        ] as $email => $role) {
            $user = User::where('email', $email)->firstOrFail();
            $this->assertSame($role, $user->role);
            $this->assertTrue(Hash::check('password', $user->password));
        }
    }

    public function test_booking_and_package_search_filters_and_report_totals_work(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);
        $weddingPackage = $this->makePackage('wedding', 'Paket Cerita');
        $productPackage = $this->makePackage('product_shoot', 'Katalog Rona');
        $photographer = $this->makePhotographer();
        $date = today()->toDateString();
        $booking = $this->makeBooking($weddingPackage, $photographer, [
            'client_name' => 'Nadia Pencarian',
            'session_date' => $date,
            'total_price' => 1_000_000,
        ]);
        $this->makeBooking($productPackage, $photographer, [
            'client_name' => 'Klien Produk',
            'session_date' => $date,
        ]);
        Payment::create([
            'booking_id' => $booking->id,
            'payment_type' => 'dp',
            'amount' => 300_000,
            'payment_method' => 'transfer',
            'paid_at' => now(),
            'reference_code' => 'LAPORAN-DP-001',
        ]);

        $this->get(route('dashboard.bookings.index', [
            'search' => 'Nadia',
            'category' => 'wedding',
            'status' => 'scheduled',
            'session_date' => $date,
        ]))
            ->assertOk()
            ->assertSee('Nadia Pencarian')
            ->assertDontSee('Klien Produk');
        $this->get(route('dashboard.packages.index', ['search' => 'Katalog', 'category' => 'product_shoot']))
            ->assertOk()
            ->assertSee('Katalog Rona')
            ->assertDontSee('Paket Cerita');

        $this->get(route('dashboard.reports.index', [
            'start_date' => $date,
            'end_date' => $date,
        ]))
            ->assertOk()
            ->assertSee('Rp 300.000')
            ->assertSee('Pembayaran DP')
            ->assertSee('Pernikahan')
            ->assertSee('Foto Produk')
            ->assertSee('Cetak Laporan');
    }

    private function makePackage(string $type = 'wedding', string $name = 'Paket Uji', int $maxRevisions = 3): MediaPackage
    {
        return MediaPackage::create([
            'code' => strtoupper($type).'-'.uniqid(),
            'name' => $name,
            'package_type' => $type,
            'base_price' => 1_000_000,
            'duration_hours' => 3,
            'max_revisions' => $maxRevisions,
            'edited_photo_count' => 30,
            'config_json' => ['sku_count' => 2, 'studio_lighting' => false],
        ]);
    }

    private function makePhotographer(): Photographer
    {
        return Photographer::create([
            'name' => 'Fotografer Uji',
            'specialty' => 'Wedding dan produk',
            'phone' => '081234567890',
            'email' => uniqid().'@example.test',
            'status' => 'available',
        ]);
    }

    private function makeBooking(MediaPackage $package, Photographer $photographer, array $overrides = []): Booking
    {
        return Booking::create(array_merge([
            'booking_code' => 'BK-'.strtoupper(uniqid()),
            'client_name' => 'Klien Uji',
            'client_phone' => '081234567891',
            'media_package_id' => $package->id,
            'photographer_id' => $photographer->id,
            'session_date' => today()->addDays(5)->toDateString(),
            'start_time' => '09:00',
            'end_time' => '12:00',
            'location' => 'Studio Uji',
            'total_price' => 1_000_000,
            'down_payment_amount' => 300_000,
            'status' => 'scheduled',
        ], $overrides));
    }
}
