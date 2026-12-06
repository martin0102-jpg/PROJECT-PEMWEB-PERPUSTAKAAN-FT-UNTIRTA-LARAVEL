<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Membatasi halaman berdasarkan role. Pemakaian di rute: ->middleware('role:admin'). */
class PastikanRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        $user = $request->user();

        if (! $user || $user->role !== $role) {
            // Role tidak sesuai: arahkan ke dashboard miliknya sendiri
            return redirect()->route($user && $user->isAdmin() ? 'admin.dashboard' : 'mahasiswa.dashboard');
        }

        return $next($request);
    }
}
