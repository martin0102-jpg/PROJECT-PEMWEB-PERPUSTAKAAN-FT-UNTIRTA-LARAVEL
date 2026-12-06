<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Akun dengan password sementara (hasil reset petugas) harus menggantinya terlebih dahulu. */
class WajibGantiPassword
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $user->wajib_ganti_password) {
            return redirect()->route('akun.edit')->with('penting', 'Ganti password sementara Anda terlebih dahulu untuk melanjutkan.');
        }

        return $next($request);
    }
}
