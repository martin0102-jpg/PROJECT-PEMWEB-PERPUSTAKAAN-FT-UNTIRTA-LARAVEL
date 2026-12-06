<?php

namespace App\Http\Controllers;

use App\Services\PeringkatService;
use App\Support\Aturan;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class PeringkatController extends Controller
{
    public function __invoke(Request $request, PeringkatService $service)
    {
        $bulan = Aturan::bulanValid($request->query('bulan')) ?? now()->format('Y-m');
        $semua = $service->daftar($bulan);

        // Pilihan bulan: 12 bulan terakhir
        $opsi = collect(range(0, 11))->map(fn ($i) => now()->startOfMonth()->subMonths($i)->format('Y-m'))->all();
        if (! in_array($bulan, $opsi, true)) {
            array_unshift($opsi, $bulan);
        }

        $user = $request->user();

        return view('peringkat.index', [
            'bulan' => $bulan,
            'labelBulan' => Carbon::createFromFormat('Y-m-d', $bulan.'-01')->translatedFormat('F Y'),
            'opsi' => $opsi,
            'top' => $semua->take(10),
            'juara' => $semua->first(),
            'saya' => $semua->firstWhere('id', $user->id),
            'total' => $semua->count(),
            'lihatNim' => $user->isAdmin(),
        ]);
    }
}
