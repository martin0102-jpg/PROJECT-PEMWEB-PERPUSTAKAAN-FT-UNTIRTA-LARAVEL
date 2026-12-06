<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Services\PeringkatService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request, PeringkatService $peringkat)
    {
        $user = $request->user();

        // Peminjaman yang masih dipegang (disetujui dan belum selesai dikembalikan)
        $aktif = Peminjaman::with(['buku', 'pengembalian'])
            ->where('user_id', $user->id)
            ->where('status', 'approved')
            ->where(function ($q) {
                $q->whereDoesntHave('pengembalian')
                  ->orWhereHas('pengembalian', fn ($p) => $p->where('status', '!=', 'approved'));
            })
            ->orderBy('tanggal_jatuh_tempo')
            ->get();

        $terlambat = $aktif->filter(fn ($p) => $p->infoTerlambat()['hari'] > 0)->values();

        return view('mahasiswa.dashboard', [
            'aktif' => $aktif,
            'terlambat' => $terlambat,
            'totalDenda' => $terlambat->sum(fn ($p) => $p->infoTerlambat()['denda']),
            'punyaPending' => Peminjaman::where('user_id', $user->id)->where('status', 'pending')->exists(),
            'saya' => $peringkat->daftar(now()->format('Y-m'))->firstWhere('id', $user->id),
        ]);
    }
}
