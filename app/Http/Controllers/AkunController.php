<?php

namespace App\Http\Controllers;

use App\Http\Requests\GantiPasswordRequest;

class AkunController extends Controller
{
    public function edit()
    {
        return view('akun.edit');
    }

    public function updatePassword(GantiPasswordRequest $request)
    {
        $request->user()->update([
            'password' => $request->validated()['password'], // di-hash otomatis oleh cast 'hashed'
            'wajib_ganti_password' => false,
        ]);
        $request->session()->regenerate();

        return redirect()->route('dashboard')->with('sukses', 'Password berhasil diganti.');
    }
}
