<?php

namespace App\Support;

use Carbon\CarbonInterface;

/** Fungsi bantu seputar aturan perpustakaan, denda, dan format tampilan. */
class Aturan
{
    public static function lamaPinjam(): int
    {
        return (int) config('perpus.lama_pinjam_hari');
    }

    public static function dendaPerHari(): int
    {
        return (int) config('perpus.denda_per_hari');
    }

    /** Jumlah hari terlambat: selisih $sampai (default hari ini) dengan jatuh tempo; minimal 0. */
    public static function hariTerlambat(?CarbonInterface $jatuhTempo, ?CarbonInterface $sampai = null): int
    {
        if (! $jatuhTempo) {
            return 0;
        }
        $sampai = $sampai ?? today();
        $selisih = ($sampai->copy()->startOfDay()->getTimestamp() - $jatuhTempo->copy()->startOfDay()->getTimestamp()) / 86400;

        return max(0, (int) round($selisih));
    }

    public static function denda(int $hari): int
    {
        return $hari * self::dendaPerHari();
    }

    /** Sisa hari menuju jatuh tempo (negatif jika sudah lewat). */
    public static function sisaHari(CarbonInterface $jatuhTempo): int
    {
        return (int) round(($jatuhTempo->copy()->startOfDay()->getTimestamp() - today()->getTimestamp()) / 86400);
    }

    public static function rupiah(int $angka): string
    {
        return 'Rp '.number_format($angka, 0, ',', '.');
    }

    /** 3337220001 menjadi 3337****01 (privasi saat ditampilkan ke sesama mahasiswa). */
    public static function samarkanNim(string $nim): string
    {
        $n = strlen($nim);

        return $n <= 6 ? str_repeat('*', $n) : substr($nim, 0, 4).str_repeat('*', $n - 6).substr($nim, -2);
    }

    public static function sapaan(): string
    {
        $jam = (int) now()->format('G');

        return match (true) {
            $jam < 11 => 'Selamat pagi',
            $jam < 15 => 'Selamat siang',
            $jam < 18 => 'Selamat sore',
            default => 'Selamat malam',
        };
    }

    /** Password sementara acak tanpa karakter yang mudah tertukar (0/O, 1/l/I). */
    public static function passwordSementara(int $panjang = 8): string
    {
        $huruf = 'abcdefghjkmnpqrstuvwxyzABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        $hasil = '';
        for ($i = 0; $i < $panjang; $i++) {
            $hasil .= $huruf[random_int(0, strlen($huruf) - 1)];
        }

        return $hasil;
    }

    /** Validasi format bulan "YYYY-MM"; null jika tidak valid. */
    public static function bulanValid(?string $bulan): ?string
    {
        if ($bulan && preg_match('/^(\d{4})-(0[1-9]|1[0-2])$/', $bulan, $m) && (int) $m[1] >= 2000 && (int) $m[1] <= 2100) {
            return $bulan;
        }

        return null;
    }
}
