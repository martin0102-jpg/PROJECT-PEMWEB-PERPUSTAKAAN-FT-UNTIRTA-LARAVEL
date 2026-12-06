# Perpus FT Untirta (Laravel)

Sistem informasi perpustakaan Fakultas Teknik berbasis web. Versi Laravel dari project Sistem Basis Data,
dibuat untuk tugas akhir mata kuliah Pemrograman Website.

## Fitur
- **Tamu:** halaman depan, daftar akun, masuk.
- **Mahasiswa:** katalog buku bergambar (cari langsung, filter stok, detail buku), isi kunjungan, ajukan pinjam dan kembali,
  jatuh tempo dan denda, peringkat kunjungan bulanan, ganti password.
- **Petugas:** kelola buku dan cover, verifikasi kunjungan, setujui atau tolak peminjaman dan pengembalian,
  pantau buku terlambat, reset password mahasiswa, dashboard dengan grafik.
- **Antarmuka:** sidebar responsif, mode terang/gelap, notifikasi toast, dialog konfirmasi, palet perintah (Ctrl+K),
  animasi muncul dan hitung naik, podium peringkat dengan konfeti, indikator kekuatan password, unggah cover seret-lepas.

## Instalasi (Windows + XAMPP)
Prasyarat: PHP 8.2 atau lebih baru, Composer, dan MySQL dari XAMPP.
Ekstensi PHP yang aktif: curl, fileinfo, mbstring, openssl, pdo_mysql, zip.

1. Buka phpMyAdmin, buat database kosong bernama **perpus_laravel** (collation `utf8mb4_unicode_ci`).
2. Buat project Laravel baru, lalu salin isi paket ini ke dalamnya dan timpa file yang sama:
   ```
   cd C:\xampp\htdocs
   composer create-project laravel/laravel perpus-laravel
   xcopy /E /Y /I "LOKASI\perpus-laravel-paket\*" "C:\xampp\htdocs\perpus-laravel\"
   cd perpus-laravel
   ```
3. Hapus tiga migration bawaan Laravel (tabel users bawaan akan bentrok dengan tabel users kami):
   ```
   del database\migrations\0001_01_01_*.php
   ```
4. Gunakan konfigurasi .env dari paket, lalu buat kunci aplikasi:
   ```
   copy /Y .env.example .env
   php artisan key:generate
   ```
5. Buat tabel dan isi data contoh:
   ```
   php artisan migrate:fresh --seed
   ```
6. Jalankan server, lalu buka http://127.0.0.1:8000
   ```
   php artisan serve
   ```
7. (Opsional) Jalankan tes otomatis: `php artisan test`

Tidak perlu Node, npm, atau Vite. CSS dan JavaScript ada di folder `public`.


## Pemetaan konsep Laravel (untuk laporan)
| Konsep | Lokasi |
|---|---|
| Routing, grup rute, nama rute, resource route | `routes/web.php` |
| Middleware buatan sendiri (role, wajib ganti password) | `app/Http/Middleware`, alias di `bootstrap/app.php` |
| Migration (skema, foreign key, unique, index) | `database/migrations` |
| Seeder dan Factory | `database/seeders`, `database/factories` |
| Model Eloquent, relasi, scope, accessor, cast | `app/Models` |
| Controller (resource dan single action) | `app/Http/Controllers` |
| Form Request (validasi) | `app/Http/Requests` |
| Service layer (logika bisnis, transaksi `DB::transaction`, `lockForUpdate`) | `app/Services` |
| Autentikasi, hash password, pembatas login (`RateLimiter`) | `Auth\LoginController`, model `User` |
| Blade: layout, komponen anonim, partial, `@push`/`@stack`, `@error` | `resources/views` |
| Pagination kustom | `resources/views/vendor/pagination/perpus.blade.php`, `AppServiceProvider` |
| View composer | `app/Providers/AppServiceProvider.php` |
| Lokalisasi pesan validasi (bahasa Indonesia) | `lang/id/validation.php` |
| Konfigurasi aturan lewat `.env` | `config/perpus.php` |
| Feature test | `tests/Feature/PerpusTest.php` |

## Catatan desain
- Alur bisnis sama dengan versi SBD: stok berubah hanya saat disetujui, denda dibekukan saat pengembalian disetujui,
  satu pengembalian per peminjaman, satu kunjungan per hari, peringkat dihitung dari kunjungan terverifikasi (tanpa tabel sendiri).
- Cover buku disimpan di `public/uploads/buku` agar tidak perlu `storage:link` (yang kadang butuh izin administrator di Windows).
- Stok memakai kolom `unsignedInteger` sehingga database menolak nilai negatif.


