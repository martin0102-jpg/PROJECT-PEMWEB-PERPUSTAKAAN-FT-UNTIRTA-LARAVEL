<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Kunjungan;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function __invoke()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('welcome', [
            'jumlahBuku' => Buku::count(),
            'jumlahMahasiswa' => User::where('role', 'mahasiswa')->count(),
            'jumlahKunjungan' => Kunjungan::where('status', 'verified')->count(),
            'bukuTerbaru' => Buku::latest('id')->take(4)->get(),
        ]);
    }
}
