<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AkunController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Mahasiswa;
use App\Http\Controllers\PeringkatController;
use Illuminate\Support\Facades\Route;

// ---------- Halaman publik ----------
Route::get('/', HomeController::class)->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/masuk', [LoginController::class, 'create'])->name('login');
    Route::post('/masuk', [LoginController::class, 'store'])->name('login.store');
    Route::get('/daftar', [RegisterController::class, 'create'])->name('register');
    Route::post('/daftar', [RegisterController::class, 'store'])->name('register.store');
});

// ---------- Harus login ----------
Route::middleware('auth')->group(function () {
    Route::post('/keluar', [LoginController::class, 'destroy'])->name('logout');
    Route::get('/akun', [AkunController::class, 'edit'])->name('akun.edit');
    Route::put('/akun/password', [AkunController::class, 'updatePassword'])->name('akun.password');

    // Akun dengan password sementara wajib mengganti password dulu sebelum mengakses halaman lain
    Route::middleware('ganti.password')->group(function () {
        Route::get('/dashboard', function () {
            return redirect()->route(auth()->user()->isAdmin() ? 'admin.dashboard' : 'mahasiswa.dashboard');
        })->name('dashboard');

        Route::get('/peringkat', PeringkatController::class)->name('peringkat');

        // ----- Petugas -----
        Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
            Route::get('/', Admin\DashboardController::class)->name('dashboard');
            Route::resource('buku', Admin\BukuController::class)->except('show')->parameters(['buku' => 'buku']);

            Route::get('mahasiswa', [Admin\MahasiswaController::class, 'index'])->name('mahasiswa.index');
            Route::post('mahasiswa/{user}/reset-password', [Admin\MahasiswaController::class, 'resetPassword'])->name('mahasiswa.reset');

            Route::get('kunjungan', [Admin\KunjunganController::class, 'index'])->name('kunjungan.index');
            Route::patch('kunjungan/{kunjungan}', [Admin\KunjunganController::class, 'proses'])->name('kunjungan.proses');

            Route::get('peminjaman', [Admin\PeminjamanController::class, 'index'])->name('peminjaman.index');
            Route::post('peminjaman/{peminjaman}/setujui', [Admin\PeminjamanController::class, 'setujui'])->name('peminjaman.setujui');
            Route::post('peminjaman/{peminjaman}/tolak', [Admin\PeminjamanController::class, 'tolak'])->name('peminjaman.tolak');

            Route::get('pengembalian', [Admin\PengembalianController::class, 'index'])->name('pengembalian.index');
            Route::post('pengembalian/{pengembalian}/setujui', [Admin\PengembalianController::class, 'setujui'])->name('pengembalian.setujui');
            Route::post('pengembalian/{pengembalian}/tolak', [Admin\PengembalianController::class, 'tolak'])->name('pengembalian.tolak');
        });

        // ----- Mahasiswa -----
        Route::middleware('role:mahasiswa')->prefix('mahasiswa')->name('mahasiswa.')->group(function () {
            Route::get('/', Mahasiswa\DashboardController::class)->name('dashboard');
            Route::get('buku', [Mahasiswa\BukuController::class, 'index'])->name('buku.index');
            Route::get('kunjungan', [Mahasiswa\KunjunganController::class, 'index'])->name('kunjungan.index');
            Route::post('kunjungan', [Mahasiswa\KunjunganController::class, 'store'])->name('kunjungan.store');
            Route::get('peminjaman', [Mahasiswa\PeminjamanController::class, 'index'])->name('peminjaman.index');
            Route::post('peminjaman', [Mahasiswa\PeminjamanController::class, 'store'])->name('peminjaman.store');
            Route::get('pengembalian', [Mahasiswa\PengembalianController::class, 'index'])->name('pengembalian.index');
            Route::post('pengembalian', [Mahasiswa\PengembalianController::class, 'store'])->name('pengembalian.store');
        });
    });
});
