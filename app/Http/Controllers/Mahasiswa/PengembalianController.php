<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Exceptions\AturanPerpusException;
use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Services\PengembalianService;
use Illuminate\Http\Request;

class PengembalianController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        // Peminjaman yang boleh diajukan pengembaliannya: disetujui, dan belum punya pengembalian (atau ditolak)
        $bisaDiajukan = Peminjaman::with(['buku', 'pengembalian'])
            ->where('user_id', $user->id)
            ->where('status', 'approved')
            ->where(function ($q) {
                $q->whereDoesntHave('pengembalian')
                  ->orWhereHas('pengembalian', fn ($p) => $p->where('status', 'rejected'));
            })
            ->latest('id')
            ->get();

        $riwayat = Pengembalian::with('peminjaman.buku')
            ->whereHas('peminjaman', fn ($q) => $q->where('user_id', $user->id))
            ->latest('id')
            ->paginate(8);

        return view('mahasiswa.pengembalian.index', ['bisaDiajukan' => $bisaDiajukan, 'riwayat' => $riwayat]);
    }

    public function store(Request $request, PengembalianService $service)
    {
        $data = $request->validate(['peminjaman_id' => ['required', 'integer']]);

        try {
            $service->ajukan($request->user(), (int) $data['peminjaman_id']);
        } catch (AturanPerpusException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('sukses', 'Pengajuan pengembalian terkirim, menunggu persetujuan petugas.');
    }
}
