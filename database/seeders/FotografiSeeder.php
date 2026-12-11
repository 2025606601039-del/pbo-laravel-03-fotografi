<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\MediaPackage;
use App\Models\Payment;
use App\Models\Photographer;
use App\Models\PreviewGallery;
use App\Models\Revision;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class FotografiSeeder extends Seeder
{
    public function run(): void
    {
        $photographers = collect([
            [
                'name' => 'Aulia Rahman',
                'specialty' => 'Fotografi pernikahan, candid, dan video highlight',
                'phone' => '081234567801',
                'email' => 'aulia@lensa-rasa.test',
                'status' => 'available',
            ],
            [
                'name' => 'Dinda Prameswari',
                'specialty' => 'Foto produk, still life, dan video pendek produk',
                'phone' => '081234567802',
                'email' => 'dinda@lensa-rasa.test',
                'status' => 'busy',
            ],
            [
                'name' => 'Rizky Firmansyah',
                'specialty' => 'Pernikahan, potret keluarga, dan videografi',
                'phone' => '081234567803',
                'email' => 'rizky@lensa-rasa.test',
                'status' => 'available',
            ],
        ])->mapWithKeys(fn (array $data) => [
            $data['email'] => Photographer::create($data),
        ]);

        $packages = collect([
            [
                'code' => 'WED-INT-01',
                'name' => 'Wedding Intimate',
                'package_type' => 'wedding',
                'base_price' => 1500000,
                'duration_hours' => 4,
                'max_revisions' => 2,
                'edited_photo_count' => 150,
                'config_json' => ['album' => false, 'second_photographer' => false],
            ],
            [
                'code' => 'WED-FULL-01',
                'name' => 'Wedding Full Day',
                'package_type' => 'wedding',
                'base_price' => 2500000,
                'duration_hours' => 8,
                'max_revisions' => 3,
                'edited_photo_count' => 400,
                'config_json' => ['album' => true, 'second_photographer' => true],
            ],
            [
                'code' => 'PRO-CAT-01',
                'name' => 'Katalog Produk UMKM Basic',
                'package_type' => 'product_shoot',
                'base_price' => 350000,
                'duration_hours' => 2,
                'max_revisions' => 2,
                'edited_photo_count' => 30,
                'config_json' => [
                    'background_options' => ['putih', 'abu-abu'],
                    'styling' => false,
                    'sku_count' => 10,
                    'studio_lighting' => false,
                ],
            ],
            [
                'code' => 'PRO-SOC-01',
                'name' => 'Katalog Produk Pro Studio',
                'package_type' => 'product_shoot',
                'base_price' => 500000,
                'duration_hours' => 4,
                'max_revisions' => 3,
                'edited_photo_count' => 50,
                'config_json' => [
                    'background_options' => ['studio', 'lifestyle'],
                    'styling' => true,
                    'sku_count' => 20,
                    'studio_lighting' => true,
                ],
            ],
        ])->mapWithKeys(fn (array $data) => [
            $data['code'] => MediaPackage::create($data),
        ]);

        $bookingExamples = [
            [
                'booking_code' => 'BK-2026-001',
                'client_name' => 'Nadia Putri',
                'client_phone' => '081298765401',
                'package' => 'WED-INT-01',
                'photographer' => 'aulia@lensa-rasa.test',
                'session_days_ago' => 21,
                'start_time' => '08:00:00',
                'end_time' => '12:00:00',
                'location' => 'Gedung Serbaguna Pringsewu',
                'total_price' => 1500000,
                'down_payment_amount' => 450000,
                'status' => 'preview_ready',
                'notes' => 'Akad dan resepsi keluarga inti.',
                'gallery_title' => 'Pratinjau akad Nadia dan Fajar',
                'gallery_path' => 'previews/BK-2026-001/pratinjau.jpg',
                'revision_note' => 'Tolong cerahkan foto di area pelaminan.',
                'revision_status' => 'done',
                'payment_method' => 'transfer',
            ],
            [
                'booking_code' => 'BK-2026-002',
                'client_name' => 'Toko Rona Nusantara',
                'client_phone' => '081298765402',
                'package' => 'PRO-CAT-01',
                'photographer' => 'dinda@lensa-rasa.test',
                'session_days_ago' => 14,
                'start_time' => '09:00:00',
                'end_time' => '11:00:00',
                'location' => 'Studio Lensa Rasa, Pringsewu',
                'total_price' => 350000,
                'down_payment_amount' => 105000,
                'status' => 'revision',
                'notes' => 'Katalog koleksi kerajinan anyaman.',
                'gallery_title' => 'Pratinjau katalog koleksi anyaman',
                'gallery_path' => 'previews/BK-2026-002/katalog.jpg',
                'revision_note' => 'Ganti latar produk menjadi putih bersih.',
                'revision_status' => 'requested',
                'payment_method' => 'qris',
            ],
            [
                'booking_code' => 'BK-2026-003',
                'client_name' => 'Keluarga Bapak Hendra',
                'client_phone' => '081298765403',
                'package' => 'WED-FULL-01',
                'photographer' => 'rizky@lensa-rasa.test',
                'session_days_ago' => 7,
                'start_time' => '07:00:00',
                'end_time' => '15:00:00',
                'location' => 'Balai Pekon Sukoharjo',
                'total_price' => 3200000,
                'down_payment_amount' => 960000,
                'status' => 'preview_ready',
                'notes' => 'Dokumentasi akad, resepsi, dan foto keluarga.',
                'gallery_title' => 'Pratinjau pernikahan keluarga Hendra',
                'gallery_path' => 'previews/BK-2026-003/pernikahan.jpg',
                'revision_note' => 'Mohon rapikan warna foto keluarga di halaman.',
                'revision_status' => 'in_progress',
                'payment_method' => 'cash',
            ],
        ];

        foreach ($bookingExamples as $example) {
            $booking = Booking::create([
                'booking_code' => $example['booking_code'],
                'client_name' => $example['client_name'],
                'client_phone' => $example['client_phone'],
                'media_package_id' => $packages[$example['package']]->id,
                'photographer_id' => $photographers[$example['photographer']]->id,
                'session_date' => Carbon::today()->subDays($example['session_days_ago']),
                'start_time' => $example['start_time'],
                'end_time' => $example['end_time'],
                'location' => $example['location'],
                'total_price' => $example['total_price'],
                'down_payment_amount' => $example['down_payment_amount'],
                'status' => $example['status'],
                'notes' => $example['notes'],
            ]);

            $gallery = PreviewGallery::create([
                'booking_id' => $booking->id,
                'title' => $example['gallery_title'],
                'file_path' => $example['gallery_path'],
                'watermark_text' => 'Lensa Rasa Studio',
                'is_watermarked' => true,
                'uploaded_at' => now()->subDays(3),
            ]);

            Revision::create([
                'booking_id' => $booking->id,
                'preview_gallery_id' => $gallery->id,
                'revision_number' => 1,
                'request_note' => $example['revision_note'],
                'status' => $example['revision_status'],
            ]);

            Payment::create([
                'booking_id' => $booking->id,
                'payment_type' => 'dp',
                'amount' => $example['down_payment_amount'],
                'payment_method' => $example['payment_method'],
                'paid_at' => now()->subDays($example['session_days_ago'] + 5),
                'reference_code' => 'DP-'.$example['booking_code'],
            ]);
        }
    }
}
