<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class LoginController extends Controller
{
    public function create()
    {
        return view('auth.login');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [], ['username' => 'NIM / username', 'password' => 'Password']);

        // Pembatas percobaan: 5 kali salah, tunggu 60 detik
        $kunci = Str::lower($data['username']).'|'.$request->ip();
        if (RateLimiter::tooManyAttempts($kunci, 5)) {
            $detik = RateLimiter::availableIn($kunci);

            return back()->withInput($request->only('username'))
                ->withErrors(['username' => "Terlalu banyak percobaan. Coba lagi dalam {$detik} detik."]);
        }

        if (Auth::attempt(['username' => $data['username'], 'password' => $data['password']])) {
            RateLimiter::clear($kunci);
            $request->session()->regenerate(); // cegah session fixation

            return redirect()->intended(route('dashboard'));
        }

        RateLimiter::hit($kunci, 60);

        // Pesan sengaja dibuat sama agar tidak membocorkan apakah NIM terdaftar
        return back()->withInput($request->only('username'))
            ->withErrors(['username' => 'NIM/username atau password salah.']);
    }

    public function destroy(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
