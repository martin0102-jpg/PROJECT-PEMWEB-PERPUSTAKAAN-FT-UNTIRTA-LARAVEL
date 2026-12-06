<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;
use App\Models\User;

class RegisterController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }

    public function store(RegisterRequest $request)
    {
        // Role ditulis langsung 'mahasiswa', TIDAK diambil dari input form
        User::create([
            'nama' => $request->validated()['nama'],
            'username' => $request->validated()['nim'],
            'password' => $request->validated()['password'],
            'role' => 'mahasiswa',
        ]);

        return redirect()->route('login')->with('sukses', 'Pendaftaran berhasil. Silakan masuk.');
    }
}
