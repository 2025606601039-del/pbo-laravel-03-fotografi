# 1. Nama & Deskripsi Aplikasi

## Sistem Pemesanan Jasa Fotografi & Videografi — Lensa Rasa Studio

Lensa Rasa Studio adalah aplikasi berbasis web untuk mengelola layanan fotografi dan videografi, mulai dari katalog paket dan pemesanan sesi hingga galeri pratinjau ber-watermark, revisi, pembayaran, serta laporan transaksi. Aplikasi dibuat sebagai proyek Tugas Besar Praktikum Pemrograman Berorientasi Objek dengan Laravel.

# 2. Identitas Mahasiswa

- **Nama:** Isnaini Maratu Choiriyah
- **NPM:** [2025606601039]
- **Kelas:** [B]
- **Prodi:** S1 Sistem dan Teknologi Informasi - FILKOM UMPRI

# 3. Teknologi yang Digunakan

- PHP 8.2
- Laravel 11
- MySQL
- Bootstrap 5.3.2

# 4. Daftar Fitur Aplikasi

- Registrasi akun klien, login, dan logout.
- Dua role terpisah: **Admin** dan **User/Klien**.
- Dashboard admin untuk aktivitas studio dan dashboard klien untuk memantau pemesanan miliknya.
- Operasi pengelolaan enam entitas utama: fotografer, paket media, pemesanan, galeri preview, revisi, dan pembayaran.
- Validasi tanggal tidak boleh masa lalu, rentang waktu selesai harus setelah mulai, pengecekan bentrok jadwal, pembatasan kuota revisi, dan proteksi unduhan file bersih sampai pembayaran lunas.
- Pencarian kata kunci serta filter kategori, status, tanggal, dan fotografer pada katalog/pemesanan, lengkap dengan ringkasan jumlah filter aktif.
- Laporan omzet, DP, piutang, rekap paket, detail transaksi, dan cetak laporan.
- Dynamic watermark pada galeri preview yang dibuka setelah booking lunas.
- Dua kategori paket domain: **WeddingPackage** dan **ProductShootPackage**.

# 5. Pemetaan Implementasi 14 Materi PBO

| No. | Konsep PBO | Class, method, atau properti | Path implementasi |
| ---: | --- | --- | --- |
| 1 | Class dan objek | `WeddingPackage`, `ProductShootPackage`, objek hasil `MediaPackageResolver::resolve()` | `app/Domain/Packages/WeddingPackage.php`; `app/Domain/Packages/ProductShootPackage.php`; `app/Domain/Packages/MediaPackageResolver.php` |
| 2 | Properti/atribut | Properti `name`, `basePrice`, `durationHours`, `maxRevisions` | `app/Domain/Packages/MediaPackage.php` |
| 3 | Method dan tipe data | `calculateTotalPrice(): int`, `deliverables(): array`, `createBooking(): Booking` | `app/Domain/Packages/MediaPackage.php`; `app/Services/BookingService.php` |
| 4 | Constructor | `MediaPackage::__construct()` dan constructor paket turunan | `app/Domain/Packages/MediaPackage.php`; `app/Domain/Packages/WeddingPackage.php`; `app/Domain/Packages/ProductShootPackage.php` |
| 5 | Destructor | `MediaPackage::__destruct()` mencatat pelepasan objek ke log | `app/Domain/Packages/MediaPackage.php` |
| 6 | Enkapsulasi | Properti `private`/`protected`, getter, `setBasePrice()`, `setMaxRevisions()` | `app/Domain/Packages/MediaPackage.php` |
| 7 | Abstraksi | Abstract class `MediaPackage` dan kontrak method kalkulasi/deliverables | `app/Domain/Packages/MediaPackage.php` |
| 8 | Pewarisan | `WeddingPackage` dan `ProductShootPackage` mewarisi `MediaPackage` | `app/Domain/Packages/WeddingPackage.php`; `app/Domain/Packages/ProductShootPackage.php` |
| 9 | Polimorfisme | Resolver menghasilkan implementasi paket berdasarkan `package_type` | `app/Domain/Packages/MediaPackageResolver.php` |
| 10 | Interface | `WatermarkInterface` diterapkan oleh kedua paket konkret | `app/Domain/Contracts/WatermarkInterface.php`; `app/Domain/Packages/WeddingPackage.php`; `app/Domain/Packages/ProductShootPackage.php` |
| 11 | Trait | `FormatsRupiah::formatRupiah()` dan `generateReferenceCode()` | `app/Traits/FormatsRupiah.php`; `app/Domain/Packages/MediaPackage.php`; `app/Services/BookingService.php` |
| 12 | Exception handling | `BookingConflictException`, `RevisionQuotaExceededException`, `PaymentOverlimitException` | `app/Exceptions/BookingConflictException.php`; `app/Exceptions/RevisionQuotaExceededException.php`; `app/Exceptions/PaymentOverlimitException.php` |
| 13 | Relasi/asosiasi objek | Booking berelasi dengan user, paket, fotografer, preview, revisi, dan pembayaran | `app/Models/Booking.php`; `app/Models/User.php` |
| 14 | Static, final, dan service layer | Resolver `final` dengan `availableCategories()` static; `calculateDownPayment()` final; proses bisnis di `BookingService` | `app/Domain/Packages/MediaPackageResolver.php`; `app/Domain/Packages/MediaPackage.php`; `app/Services/BookingService.php` |

# 6. Panduan Instalasi & Konfigurasi Database

Panduan berikut menggunakan Windows PowerShell, XAMPP, dan MySQL lokal.

1. Jalankan Apache dan MySQL melalui XAMPP.
2. Clone repositori proyek dan masuk ke foldernya:

   ```powershell
   Set-Location D:\xampp\htdocs
   git clone https://github.com/<USERNAME>/pbo-laravel-03-fotografi.git
   Set-Location D:\xampp\htdocs\pbo-laravel-03-fotografi
   ```

3. Pasang dependensi PHP dan buat konfigurasi lokal:

   ```powershell
   composer install
   if (-not (Test-Path .env)) { Copy-Item .env.example .env }
   php artisan key:generate
   ```

   Jika file `.env` sudah tersedia, jangan menimpanya; sesuaikan konfigurasi yang ada.

4. Buat database MySQL `pbo_laravel_03_fotografi` melalui phpMyAdmin. Pastikan bagian database di `.env` menunjuk ke database tersebut:

   ```dotenv
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=pbo_laravel_03_fotografi
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. Migrasikan tabel, isi data demo, dan siapkan akses file publik:

   ```powershell
   php artisan migrate:fresh --seed
   php artisan storage:link
   ```

   Perintah `migrate:fresh` menghapus tabel aplikasi pada database yang dipilih sebelum membuatnya kembali. Pastikan database yang dipakai adalah database lokal untuk proyek ini.

6. Jalankan server pengembangan:

   ```powershell
   php artisan serve
   ```

   Buka `http://127.0.0.1:8000`. Bootstrap 5.3.2 dimuat melalui CDN.

**Akun demo bawaan (hanya untuk mencoba login)**

Email `@studio.test` berikut adalah akun contoh yang dibuat oleh seeder, bukan syarat atau batasan untuk mendaftar akun baru.

| Role | Email | Kata sandi |
| --- | --- | --- |
| Admin | `admin@studio.test` | `password` |
| User/Klien | `klien@studio.test` | `password` |

Saat mendaftar, klien dapat menggunakan alamat email valid apa pun yang belum terdaftar dan kata sandi pilihan sendiri. Kata sandi harus diisi dan konfirmasinya harus sama; tidak ada batas minimal panjang.

Jalankan pengujian dengan `php artisan test`. Pengujian menggunakan database SQLite in-memory dan tidak memerlukan database MySQL lokal.

# 7. Screenshot Tampilan Aplikasi

Simpan gambar aplikasi di folder `docs/screenshots/`, lalu ganti nama berkas slot berikut bila diperlukan.

### Halaman Katalog

![Halaman Katalog](docs/screenshots/katalog.png)

### Login/Register

![Halaman Login dan Register](docs/screenshots/login-register.png)

### Dashboard Admin

![Dashboard Admin](docs/screenshots/dashboard-admin.png)

### Galeri Preview Watermark vs Lunas

![Galeri Preview Watermark dan status lunas](docs/screenshots/galeri-watermark-lunas.png)

### Halaman Laporan

![Halaman Laporan](docs/screenshots/laporan.png)

# 8. Tautan Video Demonstrasi YouTube

[https://youtu.be/VBlqFjUd4_8 ]
