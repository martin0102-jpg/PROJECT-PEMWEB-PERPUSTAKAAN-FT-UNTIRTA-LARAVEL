<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Nama pendek (alias) untuk middleware buatan sendiri, dipakai di routes/web.php
        $middleware->alias([
            'role' => \App\Http\Middleware\PastikanRole::class,
            'ganti.password' => \App\Http\Middleware\WajibGantiPassword::class,
        ]);
        // Pengguna yang sudah login dan membuka halaman tamu (masuk/daftar) diarahkan ke dashboard
        $middleware->redirectUsersTo('/dashboard');
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
