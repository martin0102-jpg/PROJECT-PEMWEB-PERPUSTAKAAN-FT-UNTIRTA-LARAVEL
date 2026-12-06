<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\Aturan;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index(Request $request)
    {
        $kata = $request->query('q');
        $mahasiswa = User::where('role', 'mahasiswa')
            ->when($kata, fn ($q) => $q->where(fn ($w) => $w->where('nama', 'like', "%{$kata}%")->orWhere('username', 'like', "%{$kata}%")))
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('admin.mahasiswa.index', ['mahasiswa' => $mahasiswa, 'q' => $kata]);
    }

    /** Reset password mahasiswa: dibuat password sementara acak yang tampil satu kali. */
    public function resetPassword(User $user)
    {
        if ($user->role !== 'mahasiswa') {
            abort(404); // akun admin tidak bisa direset lewat antarmuka
        }

        $sementara = Aturan::passwordSementara();
        $user->update(['password' => $sementara, 'wajib_ganti_password' => true]);

        return back()->with('penting', "Password sementara untuk {$user->nama} ({$user->username}): {$sementara}. Berikan kepada yang bersangkutan, ia wajib menggantinya saat masuk.");
    }
}
