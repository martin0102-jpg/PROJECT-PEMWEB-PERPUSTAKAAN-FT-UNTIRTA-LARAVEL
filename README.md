# 📚 Perpus FT Untirta — Sistem Informasi Perpustakaan

Sistem Informasi Perpustakaan Fakultas Teknik Universitas Sultan Ageng Tirtayasa berbasis web yang dikembangkan untuk membantu proses pengelolaan perpustakaan, mulai dari pencarian buku, pencatatan kunjungan, peminjaman, pengembalian, hingga pengelolaan data oleh petugas.

Project ini merupakan pengembangan dari project **Sistem Basis Data (SBD)** yang sebelumnya dibuat menggunakan PHP Native. Pada versi ini, aplikasi dikembangkan kembali menggunakan **Laravel Framework** dengan fokus utama pada fitur website, alur penggunaan, antarmuka, serta penerapan konsep pengembangan web modern.

---

---

## 📖 Tentang Project

Perpus FT Untirta merupakan aplikasi perpustakaan berbasis web yang dirancang untuk mempermudah interaksi antara mahasiswa dan petugas perpustakaan.

Aplikasi memiliki dua jenis pengguna utama, yaitu mahasiswa dan petugas. Setiap pengguna memiliki hak akses dan fitur yang berbeda sesuai dengan perannya.

**Mahasiswa** dapat melihat katalog buku, mencari buku yang tersedia, melakukan pencatatan kunjungan, mengajukan peminjaman, serta mengajukan pengembalian buku.

Sementara itu, **petugas** memiliki akses untuk mengelola data buku, memverifikasi kunjungan, memproses permohonan peminjaman dan pengembalian, serta memantau aktivitas perpustakaan.

Selain fungsi utama tersebut, aplikasi juga dilengkapi dengan antarmuka responsif, mode terang dan gelap, notifikasi interaktif, serta berbagai elemen visual untuk meningkatkan kenyamanan pengguna.

## 🔄 Perbedaan Versi Laravel dan SBD

Project Perpus FT Untirta memiliki dua versi pengembangan dengan tujuan dan fokus yang berbeda.

| Aspek | Versi Sistem Basis Data (SBD) | Versi Laravel |
|---|---|---|
| Fokus utama | Perancangan dan pengelolaan database | Pengembangan aplikasi web |
| Backend | PHP Native | Laravel Framework |
| Database | MySQL | MySQL |
| Pengelolaan database | mysqli dan prepared statement | Eloquent ORM dan Query Builder |
| Struktur kode | PHP Native, dipisahkan secara manual | MVC (Model, View, Controller) |
| Routing | Pengelolaan halaman secara manual | Laravel Routing |
| Validasi | Validasi PHP manual | Laravel Form Request dan Validator |
| Autentikasi | Session dan password hashing | Laravel Authentication dan Session |
| Tampilan | HTML, CSS, dan JavaScript | Blade, CSS, dan JavaScript |
| Fokus pembelajaran | Relasi tabel, normalisasi, query, dan integritas data | Routing, MVC, middleware, validasi, dan alur aplikasi |

**Kesimpulan perbedaan:**

- **Versi SBD:** Lebih menekankan bagaimana database dirancang dan bekerja, termasuk struktur tabel, relasi antarentitas, primary key, foreign key, query SQL, serta pengelolaan data.
- **Versi Laravel:** Lebih menekankan bagaimana sistem perpustakaan dibangun dan digunakan melalui website, termasuk tampilan, navigasi, autentikasi, hak akses, validasi, serta proses bisnis aplikasi.

Keduanya memiliki tujuan dan alur bisnis yang sama, tetapi menggunakan pendekatan pengembangan yang berbeda.

## ✨ Fitur Aplikasi

### 👤 1. Pengguna Umum (Tamu)

- Melihat halaman utama perpustakaan.
- Melihat informasi dan pengenalan aplikasi.
- Membuat akun mahasiswa.
- Login ke dalam sistem.

### 🎓 2. Mahasiswa

**Katalog Buku**
- Melihat daftar buku dengan gambar cover.
- Mencari buku secara langsung.
- Memfilter buku berdasarkan ketersediaan stok.
- Melihat detail dan informasi buku.

**Kunjungan Perpustakaan**
- Mengisi formulir kunjungan.
- Melihat status verifikasi kunjungan.
- Mendapatkan peringkat berdasarkan jumlah kunjungan terverifikasi setiap bulan.

**Peminjaman dan Pengembalian**
- Mengajukan peminjaman buku.
- Melihat status permohonan peminjaman.
- Melihat informasi jatuh tempo.
- Mengajukan pengembalian buku.
- Melihat informasi denda keterlambatan.

**Pengaturan Akun**
- Mengubah password.
- Melihat informasi akun.

### 🛠️ 3. Petugas Perpustakaan

**Dashboard**
- Melihat ringkasan aktivitas perpustakaan.
- Memantau data buku dan transaksi.
- Melihat grafik statistik perpustakaan.

**Manajemen Buku**
- Menambahkan buku baru.
- Mengubah informasi buku.
- Menghapus data buku.
- Mengunggah dan mengganti cover buku.
- Mengelola jumlah stok buku.

**Manajemen Kunjungan**
- Melihat daftar kunjungan mahasiswa.
- Memverifikasi kunjungan.

**Manajemen Peminjaman**
- Melihat pengajuan peminjaman.
- Menyetujui atau menolak peminjaman.
- Memantau transaksi peminjaman aktif.

**Manajemen Pengembalian**
- Melihat pengajuan pengembalian.
- Menyetujui atau menolak pengembalian.
- Memantau buku yang terlambat dikembalikan.

**Manajemen Pengguna**
- Melihat data mahasiswa.
- Melakukan reset password mahasiswa.

### 🎨 4. Antarmuka dan Pengalaman Pengguna

- Sidebar responsif untuk navigasi.
- Mode terang dan gelap.
- Notifikasi toast.
- Dialog konfirmasi sebelum tindakan penting.
- Command Palette yang dapat dibuka menggunakan `Ctrl + K`.
- Animasi kemunculan elemen dan penghitung angka.
- Podium peringkat kunjungan dengan efek konfeti.
- Indikator kekuatan password.
- Fitur unggah cover buku dengan metode drag and drop.

---

## 💻 Teknologi yang Digunakan

| Teknologi | Kegunaan |
|---|---|
| PHP 8.2+ | Bahasa pemrograman backend |
| Laravel | Framework utama aplikasi |
| MySQL | Database aplikasi |
| Eloquent ORM | Pengelolaan data dan relasi database |
| Blade | Template engine untuk tampilan |
| HTML5 | Struktur halaman web |
| CSS3 | Desain dan responsivitas |
| JavaScript | Interaksi dan animasi antarmuka |
| Composer | Dependency management PHP |
| PHPUnit / Laravel Test | Pengujian aplikasi |
| XAMPP / Laragon | Lingkungan server lokal |

Aplikasi menggunakan CSS dan JavaScript yang sudah tersedia di folder `public`, sehingga tidak memerlukan Node.js, npm, maupun Vite untuk menjalankannya.

---

## ⚙️ Persyaratan Sistem

Sebelum melakukan instalasi, pastikan perangkat sudah memiliki:

- Windows 10 atau Windows 11.
- PHP versi 8.2 atau lebih baru.
- Composer.
- MySQL atau MariaDB.
- XAMPP atau Laragon.
- Browser seperti Google Chrome, Microsoft Edge, atau Firefox.

**Ekstensi PHP yang harus aktif:**

- `curl`
- `fileinfo`
- `mbstring`
- `openssl`
- `pdo_mysql`
- `zip`

Untuk memeriksa versi PHP dan Composer, jalankan perintah berikut di terminal:

```bash
php -v
composer -V
```

---

## 🚀 Instalasi dan Konfigurasi

Terdapat dua cara untuk menjalankan aplikasi secara lokal, yaitu menggunakan XAMPP atau Laragon.

**Penting:** Pilih salah satu metode instalasi saja. Tidak perlu menginstal project dua kali jika hanya ingin menjalankannya menggunakan salah satu server lokal.

### 1. Menggunakan XAMPP

**Langkah 1 — Menjalankan XAMPP**

1. Buka XAMPP Control Panel.
2. Jalankan Apache dan MySQL.
3. Pastikan keduanya berhasil berjalan.

**Langkah 2 — Membuat Database**

1. Buka browser.
2. Akses `http://localhost/phpmyadmin`.
3. Pilih menu Database.
4. Buat database baru dengan nama:

```sql
perpus_laravel
```

5. Gunakan collation `utf8mb4_unicode_ci`.

Database cukup dibuat dalam keadaan kosong. Tabel akan dibuat otomatis melalui migration Laravel.

**Langkah 3 — Membuat Project Laravel**

Buka CMD atau terminal, kemudian jalankan:

```bash
cd C:\xampp\htdocs

composer create-project laravel/laravel perpus-laravel
```

Tunggu hingga proses instalasi Laravel selesai.

**Langkah 4 — Memasukkan File Project**

Ekstrak paket project yang diberikan, kemudian salin seluruh isi folder paket ke:

```text
C:\xampp\htdocs\perpus-laravel
```

Jika terdapat file dengan nama yang sama, pilih opsi untuk menimpa file.

Alternatif menggunakan CMD:

```bash
xcopy /E /Y /I "LOKASI\perpus-laravel-paket\*" "C:\xampp\htdocs\perpus-laravel\"
```

Ganti `LOKASI` sesuai tempat penyimpanan folder paket.

**Langkah 5 — Menghapus Migration Bawaan**

Masuk ke folder project:

```bash
cd C:\xampp\htdocs\perpus-laravel
```

Hapus tiga migration bawaan Laravel agar tidak bentrok dengan struktur tabel `users` yang digunakan aplikasi:

```bash
del database\migrations\0001_01_01_*.php
```

Pastikan migration bawaan tersebut sudah tidak ada sebelum melanjutkan.

**Langkah 6 — Mengatur File Environment**

Gunakan konfigurasi `.env.example` dari paket project:

```bash
copy /Y .env.example .env
```

Pastikan konfigurasi database di file `.env` sesuai dengan pengaturan MySQL lokal:

```env
APP_NAME="Perpus FT Untirta"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=perpus_laravel
DB_USERNAME=root
DB_PASSWORD=
```

Jika MySQL menggunakan password, sesuaikan nilai `DB_PASSWORD`.

**Langkah 7 — Membuat Application Key**

Jalankan:

```bash
php artisan key:generate
```

**Langkah 8 — Membuat Tabel dan Data Awal**

Jalankan:

```bash
php artisan migrate:fresh --seed
```

Perintah tersebut akan membuat seluruh tabel berdasarkan migration dan memasukkan data awal melalui seeder.

**Langkah 9 — Menjalankan Aplikasi**

Jalankan:

```bash
php artisan serve
```

Buka browser dan akses:

```text
http://127.0.0.1:8000
```

Aplikasi sudah dapat digunakan.

---

### 2. Menggunakan Laragon

Instalasi menggunakan Laragon pada dasarnya sama dengan XAMPP. Perbedaannya terletak pada lokasi folder project dan pengelolaan server lokal.

**Langkah 1 — Menjalankan Laragon**

1. Buka Laragon.
2. Klik tombol Start All.
3. Pastikan Apache dan MySQL sudah berjalan.

**Langkah 2 — Membuat Database**

1. Buka Laragon.
2. Pilih menu Database atau buka phpMyAdmin jika tersedia.
3. Buat database baru dengan nama:

```sql
perpus_laravel
```

4. Gunakan collation `utf8mb4_unicode_ci`.

Jika phpMyAdmin belum tersedia, database juga dapat dibuat melalui HeidiSQL atau aplikasi pengelola database lain yang terhubung ke MySQL Laragon.

**Langkah 3 — Membuat Project Laravel**

Buka terminal Laragon atau CMD:

```bash
cd C:\laragon\www

composer create-project laravel/laravel perpus-laravel
```

**Langkah 4 — Memasukkan File Project**

Salin seluruh isi folder paket project ke:

```text
C:\laragon\www\perpus-laravel
```

Timpa file yang memiliki nama sama jika Windows menampilkan konfirmasi.

**Langkah 5 — Menghapus Migration Bawaan**

Masuk ke folder project:

```bash
cd C:\laragon\www\perpus-laravel
```

Kemudian jalankan:

```bash
del database\migrations\0001_01_01_*.php
```

**Langkah 6 — Mengatur Environment**

Salin konfigurasi:

```bash
copy /Y .env.example .env
```

Periksa konfigurasi database pada file `.env`:

```env
APP_NAME="Perpus FT Untirta"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=perpus_laravel
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan username, password, dan port apabila konfigurasi MySQL Laragon berbeda.

**Langkah 7 — Membuat Application Key**

```bash
php artisan key:generate
```

**Langkah 8 — Membuat Tabel dan Data Awal**

```bash
php artisan migrate:fresh --seed
```

**Langkah 9 — Menjalankan Aplikasi**

```bash
php artisan serve
```

Buka browser:

```text
http://127.0.0.1:8000
```

Selesai. Aplikasi sudah dapat dijalankan melalui Laragon.

**Catatan:** Walaupun Laragon menyediakan virtual host otomatis, penggunaan `php artisan serve` merupakan cara yang paling sederhana dan konsisten untuk menjalankan project ini.

---

## 🌐 Cara Menjalankan Aplikasi

Setelah proses instalasi selesai, berikut cara menjalankan aplikasi setiap kali ingin digunakan.

1. Buka XAMPP atau Laragon.
2. Jalankan MySQL.
3. Buka terminal pada folder project.
4. Jalankan perintah:

```bash
php artisan serve
```

5. Buka browser.
6. Akses alamat:

```text
http://127.0.0.1:8000
```

Untuk menghentikan server, tekan `Ctrl + C` pada terminal.

---

## 🔑 Akun Demo

Akun demo dapat digunakan untuk mencoba fitur mahasiswa dan petugas.

Akun yang tersedia mengikuti data yang dibuat oleh seeder pada project.

| Jenis Akun | Username / Email | Password |
|---|---|---|
| Petugas | Sesuai data seeder | Sesuai data seeder |
| Mahasiswa | Sesuai data seeder | Sesuai data seeder |

**Catatan:** Periksa file `database/seeders` untuk mengetahui kredensial akun demo yang sebenarnya. Jangan menggunakan kredensial contoh yang belum diverifikasi.

---

## 📂 Struktur Project

Berikut beberapa direktori penting dalam project Laravel:

```text
perpus-laravel/
│
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   ├── Middleware/
│   │   └── Requests/
│   ├── Models/
│   ├── Providers/
│   └── Services/
│
├── bootstrap/
│   └── app.php
│
├── config/
│   └── perpus.php
│
├── database/
│   ├── factories/
│   ├── migrations/
│   └── seeders/
│
├── lang/
│   └── id/
│
├── public/
│   ├── uploads/
│   │   └── buku/
│   ├── css/
│   ├── js/
│   └── ...
│
├── resources/
│   └── views/
│
├── routes/
│   └── web.php
│
├── tests/
│   └── Feature/
│
├── .env
├── .env.example
├── artisan
├── composer.json
└── README.md
```

---

## 🧩 Konsep Laravel yang Diterapkan

Project ini menerapkan beberapa konsep utama Laravel sebagai bagian dari pembelajaran Pemrograman Website.

| Konsep | Implementasi |
|---|---|
| Routing | `routes/web.php` |
| Route Group dan Middleware | Pengaturan hak akses pengguna |
| Resource Route | Pengelolaan resource aplikasi |
| MVC | Pemisahan Model, View, dan Controller |
| Middleware Custom | Pembatasan role dan kewajiban mengganti password |
| Migration | Pembuatan struktur tabel database |
| Seeder dan Factory | Pembuatan data awal dan data pengujian |
| Eloquent ORM | Pengelolaan data dan relasi antarmodel |
| Controller | Pengaturan alur permintaan aplikasi |
| Form Request | Validasi input pengguna |
| Service Layer | Pemisahan logika bisnis aplikasi |
| Database Transaction | Menjaga konsistensi transaksi |
| Authentication | Login dan pengelolaan sesi pengguna |
| Password Hashing | Pengamanan password menggunakan hash |
| Rate Limiter | Pembatasan percobaan login |
| Blade Template | Pembuatan halaman dinamis |
| Pagination | Pembagian data ke beberapa halaman |
| View Composer | Penyediaan data untuk tampilan |
| Localization | Pesan validasi berbahasa Indonesia |
| Environment Configuration | Pengaturan aplikasi melalui `.env` |
| Feature Testing | Pengujian fitur aplikasi |

---

## 🔁 Alur Sistem

### 1. Alur Mahasiswa

1. Mahasiswa melakukan registrasi akun.
2. Mahasiswa login ke aplikasi.
3. Mahasiswa masuk ke halaman dashboard.
4. Mahasiswa dapat melihat dan mencari buku melalui katalog.
5. Mahasiswa mengisi kunjungan perpustakaan.
6. Mahasiswa mengajukan peminjaman buku.
7. Petugas melakukan verifikasi pengajuan.
8. Jika disetujui, transaksi peminjaman menjadi aktif dan stok buku berkurang.
9. Mahasiswa mengajukan pengembalian buku.
10. Petugas memverifikasi pengembalian.
11. Jika disetujui, stok buku dikembalikan dan denda keterlambatan dihitung atau dibekukan.

### 2. Alur Petugas

1. Petugas login menggunakan akun petugas.
2. Petugas masuk ke dashboard.
3. Petugas dapat mengelola data buku dan stok.
4. Petugas memverifikasi kunjungan mahasiswa.
5. Petugas memproses pengajuan peminjaman.
6. Petugas memproses pengajuan pengembalian.
7. Petugas memantau buku yang terlambat dikembalikan.
8. Petugas dapat melakukan reset password mahasiswa.

---

## 🧪 Pengujian

Project menyediakan pengujian otomatis menggunakan fitur testing Laravel.

Untuk menjalankan seluruh pengujian, gunakan:

```bash
php artisan test
```

Pengujian fitur perpustakaan terdapat pada:

```text
tests/Feature/PerpusTest.php
```

Pengujian dapat digunakan untuk memeriksa beberapa bagian sistem, seperti autentikasi, hak akses, serta proses bisnis perpustakaan.

---

## ⚠️ Catatan Penting

1. Pastikan PHP, Composer, dan MySQL sudah terinstal dengan benar.
2. Pastikan ekstensi PHP yang dibutuhkan Laravel sudah aktif.
3. Pastikan nama database pada `.env` sesuai dengan database yang dibuat.
4. File `.env` tidak boleh dibagikan secara publik karena dapat berisi konfigurasi sensitif.
5. Jangan menghapus migration project karena dibutuhkan untuk membangun struktur database.
6. Perintah `php artisan migrate:fresh --seed` akan menghapus seluruh tabel beserta data yang ada sebelum membuat ulang database. Gunakan hanya pada database project lokal yang memang boleh di-reset.
7. Cover buku disimpan di `public/uploads/buku`, sehingga tidak memerlukan perintah `php artisan storage:link`.
8. Jika port 3306 sudah digunakan aplikasi lain, sesuaikan konfigurasi database pada `.env`.
9. Jika port 8000 sedang digunakan, jalankan aplikasi menggunakan port lain:

```bash
php artisan serve --port=8001
```

Kemudian buka `http://127.0.0.1:8001`.

---


---

## 📄 Lisensi

Project ini dikembangkan untuk keperluan pembelajaran dan tugas akademik. Penggunaan dan pengembangan lebih lanjut dapat disesuaikan dengan kebutuhan masing-masing.
