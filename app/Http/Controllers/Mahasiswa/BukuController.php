<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    /** Katalog buku (hanya melihat). */
    public function index(Request $request)
    {
        $buku = Buku::cari($request->query('q'))->orderBy('judul')->paginate(12)->withQueryString();

        return view('mahasiswa.buku.index', ['buku' => $buku, 'q' => $request->query('q')]);
    }
}
