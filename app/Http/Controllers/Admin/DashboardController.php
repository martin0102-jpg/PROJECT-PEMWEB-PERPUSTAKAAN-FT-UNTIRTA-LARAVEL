<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Kunjungan;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Services\PeringkatService;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __invoke(PeringkatService $peringkat)
    {
        // Grafik batang: kunjungan terverifikasi 7 hari terakhir
        $mulai = today()->subDays(6);
        $perHari = DB::table('kunjungan')
            ->where('status', 'verified')
            ->where('tanggal', '>=', $mulai->toDateString())
            ->groupBy('tanggal')
            ->selectRaw('tanggal, COUNT(*) as n')
            ->pluck('n', 'tanggal');

        $grafik = [];
        for ($i = 0; $i < 7; $i++) {
            $hari = $mulai->copy()->addDays($i);
            $grafik[] = ['label' => $hari->translatedFormat('D'), 'tanggal' => $hari->format('d/m'), 'n' => (int) ($perHari[$hari->toDateString()] ?? 0)];
        }

        return view('admin.dashboard', [
            'kunjunganPending' => Kunjungan::where('status', 'pending')->count(),
            'peminjamanPending' => Peminjaman::where('status', 'pending')->count(),
            'pengembalianPending' => Pengembalian::where('status', 'pending')->count(),
            'terlambat' => Peminjaman::terlambat()->count(),
            'jumlahBuku' => Buku::count(),
            'grafik' => $grafik,
            'juara' => $peringkat->daftar(now()->format('Y-m'))->first(),
            'peminjamanTerbaru' => Peminjaman::with(['user', 'buku'])->where('status', 'pending')->latest('id')->take(5)->get(),
        ]);
    }
}
