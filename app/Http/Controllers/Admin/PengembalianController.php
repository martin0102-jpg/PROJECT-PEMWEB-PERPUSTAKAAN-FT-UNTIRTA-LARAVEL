<?php

namespace App\Http\Controllers\Admin;

use App\Exceptions\AturanPerpusException;
use App\Http\Controllers\Controller;
use App\Models\Pengembalian;
use App\Services\PengembalianService;
use App\Support\Aturan;
use Illuminate\Http\Request;

class PengembalianController extends Controller
{
    public function index(Request $request)
    {
        $status = in_array($request->query('status'), ['pending', 'approved', 'rejected'], true) ? $request->query('status') : null;

        $daftar = Pengembalian::with(['peminjaman.user', 'peminjaman.buku', 'petugas'])
            ->when($status, fn ($q) => $q->where('status', $status))
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $hitung = Pengembalian::selectRaw('status, COUNT(*) as n')->groupBy('status')->pluck('n', 'status');

        return view('admin.pengembalian.index', [
            'daftar' => $daftar,
            'status' => $status,
            'tabs' => [
                'pending' => ['Menunggu', (int) ($hitung['pending'] ?? 0)],
                'approved' => ['Disetujui', (int) ($hitung['approved'] ?? 0)],
                'rejected' => ['Ditolak', (int) ($hitung['rejected'] ?? 0)],
            ],
        ]);
    }

    public function setujui(Request $request, Pengembalian $pengembalian, PengembalianService $service)
    {
        try {
            $hasil = $service->setujui($pengembalian->id, $request->user());
        } catch (AturanPerpusException $e) {
            return back()->with('error', $e->getMessage());
        }

        $pesan = 'Pengembalian disetujui, stok bertambah 1. ';
        $pesan .= $hasil['denda'] > 0
            ? "Terlambat {$hasil['hari']} hari, denda ".Aturan::rupiah($hasil['denda']).'.'
            : 'Tepat waktu, tanpa denda.';

        return back()->with('sukses', $pesan);
    }

    public function tolak(Request $request, Pengembalian $pengembalian, PengembalianService $service)
    {
        return $service->tolak($pengembalian->id, $request->user())
            ? back()->with('sukses', 'Pengembalian ditolak.')
            : back()->with('error', 'Pengembalian sudah diproses sebelumnya.');
    }
}
