<?php

namespace App\Services;

use App\Exceptions\AturanPerpusException;
use App\Models\Kunjungan;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;

class KunjunganService
{
    /** Mahasiswa mengisi kunjungan. Tanggal dan jam diambil dari server. Satu kali per hari. */
    public function catat(User $user): void
    {
        $hariIni = today()->toDateString();

        if (Kunjungan::where('user_id', $user->id)->where('tanggal', $hariIni)->exists()) {
            throw new AturanPerpusException('Anda sudah mengisi kunjungan hari ini.');
        }

        try {
            Kunjungan::create([
                'user_id' => $user->id,
                'tanggal' => $hariIni,
                'jam_submit' => now()->format('H:i:s'),
                'status' => 'pending',
            ]);
        } catch (UniqueConstraintViolationException) {
            // Dua klik bersamaan menabrak UNIQUE (user_id, tanggal)
            throw new AturanPerpusException('Anda sudah mengisi kunjungan hari ini.');
        }
    }

    /** Petugas memverifikasi: $status = verified | rejected. Hanya yang masih pending yang diproses. */
    public function proses(int $id, User $petugas, string $status): bool
    {
        return Kunjungan::where('id', $id)->where('status', 'pending')->update([
            'status' => $status,
            'verified_by' => $petugas->id,
            'verified_at' => now(),
        ]) > 0;
    }
}
