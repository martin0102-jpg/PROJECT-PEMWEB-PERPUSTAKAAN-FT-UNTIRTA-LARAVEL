<?php

namespace App\Services;

use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class PeringkatService
{
    /**
     * Peringkat kunjungan per bulan ($bulan berformat YYYY-MM).
     * Hanya kunjungan berstatus verified yang dihitung. Jika jumlah sama, yang lebih dulu
     * mencapai jumlah itu (kunjungan terakhirnya lebih awal) berada di atas.
     * Tidak ada tabel peringkat: daftarnya dihitung dari tabel kunjungan (data turunan).
     */
    public function daftar(string $bulan): Collection
    {
        $awal = Carbon::createFromFormat('Y-m-d', $bulan.'-01')->startOfDay();
        $akhir = $awal->copy()->addMonth();

        $baris = DB::table('kunjungan as k')
            ->join('users as u', 'u.id', '=', 'k.user_id')
            ->where('k.status', 'verified')
            ->where('k.tanggal', '>=', $awal->toDateString())
            ->where('k.tanggal', '<', $akhir->toDateString())
            ->groupBy('u.id', 'u.nama', 'u.username')
            ->selectRaw('u.id, u.nama, u.username, COUNT(*) as jumlah, MAX(k.created_at) as terakhir')
            ->orderByDesc('jumlah')
            ->orderBy('terakhir')
            ->get();

        $no = 0;

        return $baris->map(function ($b) use (&$no) {
            $b->peringkat = ++$no;

            return $b;
        });
    }
}
