<?php

namespace App\Providers;

use App\Models\Kunjungan;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Nama hari dan bulan berbahasa Indonesia (mengikuti APP_LOCALE=id)
        Carbon::setLocale(config('app.locale'));

        // Tampilan pagination buatan sendiri (tanpa Tailwind)
        Paginator::defaultView('vendor.pagination.perpus');

        // View composer: angka "menunggu" pada menu sidebar petugas, dihitung setiap layout aplikasi dirender
        View::composer('layouts.app', function ($view) {
            $user = auth()->user();
            $hitung = ['kunjungan' => 0, 'peminjaman' => 0, 'pengembalian' => 0];

            if ($user && $user->isAdmin()) {
                $hitung = [
                    'kunjungan' => Kunjungan::where('status', 'pending')->count(),
                    'peminjaman' => Peminjaman::where('status', 'pending')->count(),
                    'pengembalian' => Pengembalian::where('status', 'pending')->count(),
                ];
            }

            $view->with('navCount', $hitung);
        });
    }
}
