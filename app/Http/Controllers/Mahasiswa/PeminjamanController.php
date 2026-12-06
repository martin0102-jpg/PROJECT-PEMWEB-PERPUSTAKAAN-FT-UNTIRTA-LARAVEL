<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Exceptions\AturanPerpusException;
use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Services\PeminjamanService;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        return view('mahasiswa.peminjaman.index', [
            'riwayat' => Peminjaman::with(['buku', 'pengembalian'])->where('user_id', $user->id)->latest('id')->paginate(8),
            'bukuTersedia' => Buku::tersedia()->orderBy('judul')->get(['id', 'judul', 'penulis', 'stok']),
            'punyaPending' => Peminjaman::where('user_id', $user->id)->where('status', 'pending')->exists(),
            'adaTerlambat' => Peminjaman::where('user_id', $user->id)->terlambat()->exists(),
            'dipilih' => (int) $request->query('buku', 0),
        ]);
    }

    public function store(Request $request, PeminjamanService $service)
    {
        $data = $request->validate(['buku_id' => ['required', 'integer']], [], ['buku_id' => 'Buku']);

        try {
            $service->ajukan($request->user(), (int) $data['buku_id']);
        } catch (AturanPerpusException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('mahasiswa.peminjaman.index')->with('sukses', 'Pengajuan peminjaman terkirim, menunggu persetujuan petugas.');
    }
}
