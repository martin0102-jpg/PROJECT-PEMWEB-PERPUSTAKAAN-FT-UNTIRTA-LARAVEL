<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Exceptions\AturanPerpusException;
use App\Http\Controllers\Controller;
use App\Models\Kunjungan;
use App\Services\KunjunganService;
use Illuminate\Http\Request;

class KunjunganController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        return view('mahasiswa.kunjungan.index', [
            'riwayat' => Kunjungan::with('petugas')->where('user_id', $user->id)->latest('id')->paginate(10),
            'sudahHariIni' => Kunjungan::where('user_id', $user->id)->where('tanggal', today()->toDateString())->exists(),
        ]);
    }

    public function store(Request $request, KunjunganService $service)
    {
        // user_id selalu dari sesi login, bukan dari form, sehingga tidak bisa dipalsukan
        try {
            $service->catat($request->user());
        } catch (AturanPerpusException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('sukses', 'Kunjungan berhasil dikirim, menunggu verifikasi petugas.');
    }
}
