# PBO Laravel 03 - Fotografi

Aplikasi manajemen layanan fotografi untuk mata kuliah **Pemrograman
Berorientasi Objek**, S1 Sistem dan Teknologi Informasi, FILKOM,
Universitas Muhammadiyah Pringsewu.

- **Nama:** Isnaini Maratu Choiriyah
- **Proyek:** `pbo-laravel-03-fotografi`
- **Stack:** Laravel 11, PHP 8.2, MySQL, Blade, Bootstrap 5.3.2 CDN

## Pemetaan konsep PBO

| Konsep | Penerapan dalam proyek |
| --- | --- |
| Enkapsulasi | Properti paket dan aturan validasi harga/durasi direpresentasikan oleh kelas domain [MediaPackage](app/Domain/Packages/MediaPackage.php). |
| Abstraksi | `MediaPackage` adalah kelas abstrak yang menetapkan kontrak `calculateTotalPrice()`, `deliverables()`, dan `packageCategory()`. |
| Pewarisan | [WeddingPackage](app/Domain/Packages/WeddingPackage.php) dan [ProductShootPackage](app/Domain/Packages/ProductShootPackage.php) mewarisi aturan dasar paket. |
| Polimorfisme | [MediaPackageResolver](app/Domain/Packages/MediaPackageResolver.php) menghasilkan tipe domain sesuai kategori paket; controller menghitung harga tanpa bergantung pada jenis konkretnya. |
| Interface | [WatermarkInterface](app/Domain/Contracts/WatermarkInterface.php) menetapkan kontrak label, kebijakan, dan tata letak watermark untuk kedua jenis paket. |
| Relasi objek | Model [Booking](app/Models/Booking.php) memiliki relasi ke paket, fotografer, preview, revisi, dan pembayaran. |
| Transaksi | [BookingWorkflowController](app/Http/Controllers/BookingWorkflowController.php) membungkus perubahan revisi dan pembayaran dalam transaksi database. |

## Tahap 5 — UI studio, autentikasi, dan showcase PBO

- Halaman publik `/` memuat profil studio, seluruh paket beserta deliverables domain, simulasi DP 30%, dan form pemesanan langsung.
- Klien menerima kode booking dan instruksi pembayaran DP, lalu dapat melihat status, revisi, serta preview ber-watermark di `/cek-booking`.
- Panel operasional di `/dashboard` mewajibkan login. Seed akun demo: `admin@studio.test` / `password`. Ganti kata sandi sebelum aplikasi dipublikasikan.
- Halaman `/dashboard/pbo-showcase` mendemonstrasikan kalkulasi harga polymorphic dan kebijakan watermark dari paket aktif di database.
- Google Fonts, Bootstrap Icons, dan Bootstrap dimuat melalui CDN; build Vite maupun Node.js tidak diperlukan.

## Modul aplikasi

- **Dashboard admin:** ringkasan paket, ketersediaan fotografer, sesi aktif, tagihan, dan jadwal berikutnya.
- **Paket Foto:** CRUD paket Wedding dan Product Shoot; harga, DP, dan deliverables mengikuti kelas domain.
- **Fotografer:** CRUD profil, spesialisasi, kontak, dan status.
- **Jadwal & Pemesanan:** filter jadwal, validasi bentrok, dan detail booking.
- **Alur booking:** upload preview dengan watermark, kuota dan status revisi, pencatatan DP/pelunasan, serta unduhan gambar bersih setelah lunas.

## Menjalankan di XAMPP dan Windows PowerShell

1. Jalankan Apache dan MySQL dari XAMPP.
2. Buat database MySQL bernama `pbo_laravel_03_fotografi` melalui phpMyAdmin.
3. Buka PowerShell dan masuk ke folder proyek:

   ```powershell
   Set-Location D:\xampp\htdocs\pbo-laravel-03-fotografi
   ```

4. Pasang dependensi, siapkan `.env`, lalu buat application key:

   ```powershell
   composer install --no-blocking
   if (-not (Test-Path .env)) { Copy-Item .env.example .env }
   php artisan key:generate
   ```

   `.env.example` telah memakai MySQL XAMPP (`root`, tanpa password) dan
   database `pbo_laravel_03_fotografi`. Sesuaikan bila kredensial lokal berbeda.
5. Siapkan tabel, contoh data, dan tautan storage:

   ```powershell
   php artisan storage:link
   php artisan migrate:fresh --seed
   ```

6. Jalankan aplikasi:

   ```powershell
   php artisan serve
   ```

   Buka `http://127.0.0.1:8000`. Bootstrap dimuat melalui CDN sehingga tidak
   perlu menjalankan Vite atau Node.js.

### Menjalankan pengujian

```powershell
php artisan test
```

Tes menggunakan SQLite in-memory agar tidak mengubah database MySQL lokal.

> Composer 2.11 melaporkan advisori keamanan pada dependensi Laravel 11 yang
> diminta untuk proyek pembelajaran ini. Opsi `--no-blocking` memungkinkan
> instalasi; tinjau advisori sebelum aplikasi digunakan secara publik.

## Perintah GitHub (PowerShell)

Jika folder belum menjadi repositori Git, jalankan inisialisasi berikut dan
ganti `NAMA-USER` dengan pemilik repositori GitHub. Jika remote `origin` sudah
disiapkan, lewati inisialisasi dan penambahan remote.

```powershell
Set-Location D:\xampp\htdocs\pbo-laravel-03-fotografi
git init
git branch -M main
$GitHubUser = "NAMA-USER"
git remote add origin "https://github.com/$GitHubUser/pbo-laravel-03-fotografi.git"
git add .
git commit -m "feat: lengkapi alur manajemen fotografi"
git push -u origin main
```
