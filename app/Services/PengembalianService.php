<?php

namespace App\Services;

use App\Exceptions\AturanPerpusException;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Models\User;
use App\Support\Aturan;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;

class PengembalianService
{
    /** Mahasiswa mengajukan pengembalian. Stok BELUM bertambah di sini (baru saat disetujui). */
    public function ajukan(User $user, int $peminjamanId): void
    {
        $peminjaman = Peminjaman::where('id', $peminjamanId)
            ->where('user_id', $user->id)
            ->where('status', 'approved')
            ->first();

        if (! $peminjaman) {
            throw new AturanPerpusException('Peminjaman tidak valid.');
        }

        $ada = $peminjaman->pengembalian;
        try {
            if ($ada) {
                // UNIQUE: satu peminjaman hanya punya satu baris pengembalian.
                // Jika yang lama DITOLAK, baris itu dipakai ulang (kembali ke pending).
                if ($ada->status !== 'rejected') {
                    throw new AturanPerpusException('Pengembalian untuk peminjaman ini sudah diajukan.');
                }
                $ada->update([
                    'status' => 'pending',
                    'tanggal_kembali' => today()->toDateString(),
                    'approved_by' => null,
                    'approved_at' => null,
                    'hari_terlambat' => 0,
                    'denda' => 0,
                ]);
            } else {
                Pengembalian::create([
                    'peminjaman_id' => $peminjaman->id,
                    'tanggal_kembali' => today()->toDateString(),
                    'status' => 'pending',
                ]);
            }
        } catch (UniqueConstraintViolationException) {
            throw new AturanPerpusException('Pengembalian untuk peminjaman ini sudah diajukan.');
        }
    }

    /**
     * Petugas menyetujui: status berubah + stok bertambah 1 (satu transaksi).
     * Denda dihitung sampai tanggal PENGAJUAN lalu dibekukan. Mengembalikan [hari, denda].
     */
    public function setujui(int $id, User $petugas): array
    {
        return DB::transaction(function () use ($id, $petugas) {
            $pg = Pengembalian::lockForUpdate()->find($id);
            if (! $pg || $pg->status !== 'pending') {
                throw new AturanPerpusException('Pengembalian tidak ditemukan atau sudah diproses.');
            }

            $peminjaman = Peminjaman::findOrFail($pg->peminjaman_id);
            $hari = Aturan::hariTerlambat($peminjaman->tanggal_jatuh_tempo, $pg->tanggal_kembali);
            $denda = Aturan::denda($hari);

            Buku::where('id', $peminjaman->buku_id)->increment('stok');
            $pg->update([
                'status' => 'approved',
                'approved_by' => $petugas->id,
                'approved_at' => now(),
                'hari_terlambat' => $hari,
                'denda' => $denda,
            ]);

            return ['hari' => $hari, 'denda' => $denda];
        });
    }

    public function tolak(int $id, User $petugas): bool
    {
        return Pengembalian::where('id', $id)->where('status', 'pending')->update([
            'status' => 'rejected',
            'approved_by' => $petugas->id,
            'approved_at' => now(),
        ]) > 0;
    }
}
