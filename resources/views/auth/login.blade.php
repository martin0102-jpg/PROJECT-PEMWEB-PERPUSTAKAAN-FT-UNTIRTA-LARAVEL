@extends('layouts.guest')
@section('title', 'Masuk')

@section('content')
<div class="auth">
    <aside class="auth-side">
        <h2>Selamat datang kembali</h2>
        <p>Masuk untuk meminjam buku, mengisi kunjungan, dan memantau jatuh tempo Anda.</p>
        <ul>
            <li><span class="stat-ico"><x-icon name="book" :size="20" /></span>Katalog buku lengkap dengan stok</li>
            <li><span class="stat-ico"><x-icon name="clock" :size="20" /></span>Pantau jatuh tempo dan denda</li>
            <li><span class="stat-ico"><x-icon name="award" :size="20" /></span>Ikut peringkat pengunjung terbaik</li>
        </ul>
    </aside>
    <div class="auth-main">
        <div class="auth-card">
            <h1>Masuk</h1>
            <p class="muted">Gunakan NIM (mahasiswa) atau username (petugas).</p>
            <form method="POST" action="{{ route('login.store') }}">
                @csrf
                <div class="field">
                    <label for="username">NIM / Username</label>
                    <input id="username" name="username" class="input @error('username') is-invalid @enderror" value="{{ old('username') }}" required autofocus autocomplete="username">
                    @error('username')<div class="err"><x-icon name="alert" :size="15" />{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label for="password">Password</label>
                    <input id="password" type="password" name="password" class="input @error('password') is-invalid @enderror" required autocomplete="current-password">
                    @error('password')<div class="err"><x-icon name="alert" :size="15" />{{ $message }}</div>@enderror
                </div>
                <button class="btn btn-lg btn-block" type="submit">Masuk</button>
            </form>
            <p class="center muted" style="margin-top:20px">Belum punya akun? <a href="{{ route('register') }}"><b>Daftar di sini</b></a></p>
            <p class="center small muted">Lupa password? Hubungi petugas perpustakaan untuk mereset.</p>
        </div>
    </div>
</div>
@endsection
