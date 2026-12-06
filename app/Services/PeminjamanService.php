<?php

namespace App\Services;

use App\Exceptions\AturanPerpusException;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\User;
use App\Support\Aturan;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class PeminjamanService
{
    /** Mahasiswa mengajukan pinjam. Stok BELUM berkurang di sini (baru saat disetujui). */
    public function ajukan(User $user, int $bukuId): void
    {
        if (Peminjaman::where('user_id', $user->id)->where('status', 'pending')->exists()) {
            throw new AturanPerpusException('Masih ada pengajuan yang menunggu persetujuan. Tunggu diproses dulu.');
        }
        if (Peminjaman::where('user_id', $user->id)->terlambat()->exists()) {
            throw new AturanPerpusException('Anda masih punya buku yang terlambat dikembalikan. Kembalikan dulu sebelum meminjam lagi.');
        }

        $buku = Buku::find($bukuId);
        if (! $buku) {
            throw new AturanPerpusException('Buku tidak ditemukan.');
        }
        if ($buku->stok < 1) {
            throw new AturanPerpusException('Stok buku sedang habis.');
        }

        Peminjaman::create([
            'user_id' => $user->id,
            'buku_id' => $buku->id,
            'tanggal_pinjam' => today()->toDateString(),
            'status' => 'pending',
        ]);
    }

    /**
     * Petugas menyetujui: status berubah + stok berkurang 1 dalam SATU TRANSAKSI.
     * Jika salah satu langkah gagal, semuanya dibatalkan (rollback). Mengembalikan tanggal jatuh tempo.
     */
    public function setujui(int $id, User $petugas): Carbon
    {
        return DB::transaction(function () use ($id, $petugas) {
            // lockForUpdate: kunci baris agar tidak diproses ganda oleh dua petugas bersamaan
            $p = Peminjaman::lockForUpdate()->find($id);
            if (! $p || $p->status !== 'pending') {
                throw new AturanPerpusException('Peminjaman tidak ditemukan atau sudah diproses.');
            }

            // "stok > 0" memastikan stok tidak pernah negatif
            $berkurang = Buku::where('id', $p->buku_id)->where('stok', '>', 0)->decrement('stok');
            if ($berkurang === 0) {
                throw new AturanPerpusException('Stok buku habis, peminjaman tidak dapat disetujui.');
            }

            $jatuhTempo = today()->addDays(Aturan::lamaPinjam());
            $p->update([
                'status' => 'approved',
                'approved_by' => $petugas->id,
                'approved_at' => now(),
                'tanggal_jatuh_tempo' => $jatuhTempo->toDateString(),
            ]);

            return $jatuhTempo;
        });
    }

    public function tolak(int $id, User $petugas): bool
    {
        return Peminjaman::where('id', $id)->where('status', 'pending')->update([
            'status' => 'rejected',
            'approved_by' => $petugas->id,
            'approved_at' => now(),
        ]) > 0;
    }
}
