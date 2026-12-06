<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kunjungan;
use App\Services\KunjunganService;
use Illuminate\Http\Request;

class KunjunganController extends Controller
{
    public function index(Request $request)
    {
        $status = in_array($request->query('status'), ['pending', 'verified', 'rejected'], true) ? $request->query('status') : null;

        $daftar = Kunjungan::with(['user', 'petugas'])
            ->when($status, fn ($q) => $q->where('status', $status))
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $hitung = Kunjungan::selectRaw('status, COUNT(*) as n')->groupBy('status')->pluck('n', 'status');

        return view('admin.kunjungan.index', [
            'daftar' => $daftar,
            'status' => $status,
            'tabs' => [
                'pending' => ['Menunggu', (int) ($hitung['pending'] ?? 0)],
                'verified' => ['Terverifikasi', (int) ($hitung['verified'] ?? 0)],
                'rejected' => ['Ditolak', (int) ($hitung['rejected'] ?? 0)],
            ],
        ]);
    }

    public function proses(Request $request, Kunjungan $kunjungan, KunjunganService $service)
    {
        $status = $request->input('aksi') === 'verifikasi' ? 'verified' : 'rejected';

        return $service->proses($kunjungan->id, $request->user(), $status)
            ? back()->with('sukses', $status === 'verified' ? 'Kunjungan diverifikasi.' : 'Kunjungan ditolak.')
            : back()->with('error', 'Kunjungan sudah diproses sebelumnya.');
    }
}
