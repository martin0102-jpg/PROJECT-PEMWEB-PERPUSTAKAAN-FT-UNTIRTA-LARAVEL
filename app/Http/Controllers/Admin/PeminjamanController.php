<?php

namespace App\Http\Controllers\Admin;

use App\Exceptions\AturanPerpusException;
use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Services\PeminjamanService;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $status = in_array($request->query('status'), ['pending', 'approved', 'rejected', 'terlambat'], true) ? $request->query('status') : null;

        $query = Peminjaman::with(['user', 'buku', 'petugas', 'pengembalian']);
        if ($status === 'terlambat') {
            $query->terlambat()->orderBy('tanggal_jatuh_tempo');
        } else {
            $query->when($status, fn ($q) => $q->where('status', $status))->latest('id');
        }
        $daftar = $query->paginate(10)->withQueryString();

        $hitung = Peminjaman::selectRaw('status, COUNT(*) as n')->groupBy('status')->pluck('n', 'status');

        return view('admin.peminjaman.index', [
            'daftar' => $daftar,
            'status' => $status,
            'tabs' => [
                'pending' => ['Menunggu', (int) ($hitung['pending'] ?? 0)],
                'approved' => ['Disetujui', (int) ($hitung['approved'] ?? 0)],
                'rejected' => ['Ditolak', (int) ($hitung['rejected'] ?? 0)],
                'terlambat' => ['Terlambat', Peminjaman::terlambat()->count()],
            ],
        ]);
    }

    public function setujui(Request $request, Peminjaman $peminjaman, PeminjamanService $service)
    {
        try {
            $jatuhTempo = $service->setujui($peminjaman->id, $request->user());
        } catch (AturanPerpusException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('sukses', 'Peminjaman disetujui, stok berkurang 1. Jatuh tempo: '.$jatuhTempo->translatedFormat('d F Y').'.');
    }

    public function tolak(Request $request, Peminjaman $peminjaman, PeminjamanService $service)
    {
        return $service->tolak($peminjaman->id, $request->user())
            ? back()->with('sukses', 'Peminjaman ditolak.')
            : back()->with('error', 'Peminjaman sudah diproses sebelumnya.');
    }
}
