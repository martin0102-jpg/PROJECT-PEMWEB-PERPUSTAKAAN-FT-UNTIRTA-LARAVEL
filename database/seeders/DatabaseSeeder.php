<?php

namespace Database\Seeders;

use App\Models\Buku;
use App\Models\Kunjungan;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ----- Akun contoh (password otomatis di-hash oleh model User) -----
        $admin = User::create(['nama' => 'Petugas Perpustakaan', 'username' => 'admin', 'password' => 'admin123', 'role' => 'admin']);
        $andi = User::create(['nama' => 'Andi Pratama', 'username' => '3337220001', 'password' => 'mahasiswa123', 'role' => 'mahasiswa']);
        $siti = User::create(['nama' => 'Siti Rahmawati', 'username' => '3337220002', 'password' => 'mahasiswa123', 'role' => 'mahasiswa']);
        $budi = User::create(['nama' => 'Budi Santoso', 'username' => '3337220003', 'password' => 'mahasiswa123', 'role' => 'mahasiswa']);

        // ----- Koleksi buku -----
        $daftar = [
            ['Berani Tidak Disukai', 'Ichiro Kishimi & Fumitake Koga', 'Gramedia Pustaka Utama', 2019, '9786020633213', 7],
            ['Bumi', 'Tere Liye', 'Gramedia Pustaka Utama', 2014, '9786020332956', 15],
            ['Atomic Habits', 'James Clear', 'Gramedia Pustaka Utama', 2019, '9786020633176', 6],
            ['Laut Bercerita', 'Leila S. Chudori', 'Kepustakaan Populer Gramedia', 2017, '9786024246945', 11],
            ['Cantik Itu Luka', 'Eka Kurniawan', 'Gramedia Pustaka Utama', 2015, '9786020312586', 7],
            ['Filosofi Teras', 'Henry Manampiring', 'Kompas', 2018, '9786024125189', 10],
            ['The Psychology of Money', 'Morgan Housel', 'Gramedia Pustaka Utama', 2021, '9786020653624', 12],
            ['Clean Code', 'Robert C. Martin', 'Prentice Hall', 2008, '9780132350884', 13],
            ['Sistem Basis Data', 'Abraham Silberschatz', 'McGraw-Hill', 2019, '9781260084504', 5],
            ['Dasar-Dasar Pemrograman Web', 'Budi Raharjo', 'Informatika', 2020, '9786026231234', 3],
        ];
        foreach ($daftar as [$judul, $penulis, $penerbit, $tahun, $isbn, $stok]) {
            Buku::create(compact('judul', 'penulis', 'penerbit', 'tahun', 'isbn', 'stok'));
        }

        // ----- Kunjungan terverifikasi bulan ini (untuk mengisi peringkat) -----
        $this->kunjungan($andi, $admin, 6);
        $this->kunjungan($siti, $admin, 3);

        // ----- Contoh peminjaman aktif untuk Andi (jatuh tempo 5 hari lagi) -----
        $buku = Buku::where('judul', 'Clean Code')->first();
        Peminjaman::create([
            'user_id' => $andi->id, 'buku_id' => $buku->id,
            'tanggal_pinjam' => today()->subDays(2), 'tanggal_jatuh_tempo' => today()->addDays(5),
            'status' => 'approved', 'approved_by' => $admin->id, 'approved_at' => now()->subDays(2),
        ]);
        $buku->decrement('stok');

        // ----- Pengajuan yang menunggu (untuk didemokan petugas) -----
        Kunjungan::create(['user_id' => $budi->id, 'tanggal' => today(), 'jam_submit' => '09:00:00', 'status' => 'pending']);
        Peminjaman::create([
            'user_id' => $budi->id, 'buku_id' => Buku::where('judul', 'Bumi')->value('id'),
            'tanggal_pinjam' => today(), 'status' => 'pending',
        ]);
    }

    /** Membuat kunjungan terverifikasi pada awal bulan ini (hari ke-1 dst, tidak termasuk hari ini). */
    private function kunjungan(User $mahasiswa, User $petugas, int $maks): void
    {
        $jumlah = min($maks, (int) today()->format('j') - 1);
        for ($hari = 1; $hari <= $jumlah; $hari++) {
            $tgl = today()->startOfMonth()->addDays($hari - 1);
            $k = new Kunjungan([
                'user_id' => $mahasiswa->id, 'tanggal' => $tgl->toDateString(), 'jam_submit' => '08:00:00',
                'status' => 'verified', 'verified_by' => $petugas->id, 'verified_at' => $tgl->copy()->setTime(9, 0),
            ]);
            $k->created_at = $tgl->copy()->setTime(8, 0); // dipakai sebagai penentu urutan bila jumlah sama
            $k->updated_at = $k->created_at;
            $k->save();
        }
    }
}
