@extends('layouts.guest')
@section('title', 'Daftar')

@section('content')
<div class="auth">
    <aside class="auth-side">
        <h2>Bergabung dengan Perpus FT Untirta</h2>
        <p>Buat akun mahasiswa dalam hitungan detik dan mulai meminjam buku.</p>
        <ul>
            <li><span class="stat-ico"><x-icon name="zap" :size="20" /></span>Pendaftaran cepat hanya dengan NIM</li>
            <li><span class="stat-ico"><x-icon name="shield" :size="20" /></span>Password disimpan terenkripsi</li>
            <li><span class="stat-ico"><x-icon name="check-square" :size="20" /></span>Langsung bisa mengisi kunjungan</li>
        </ul>
    </aside>
    <div class="auth-main">
        <div class="auth-card">
            <h1>Daftar akun</h1>
            <p class="muted">Isi data berikut untuk membuat akun mahasiswa.</p>
            <form method="POST" action="{{ route('register.store') }}">
                @csrf
                <div class="field">
                    <label for="nim">NIM</label>
                    <input id="nim" name="nim" inputmode="numeric" maxlength="20" class="input @error('nim') is-invalid @enderror" value="{{ old('nim') }}" required autofocus>
                    @error('nim')<div class="err"><x-icon name="alert" :size="15" />{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label for="nama">Nama lengkap</label>
                    <input id="nama" name="nama" maxlength="100" class="input @error('nama') is-invalid @enderror" value="{{ old('nama') }}" required autocomplete="name">
                    @error('nama')<div class="err"><x-icon name="alert" :size="15" />{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label for="password">Password (minimal 6 karakter)</label>
                    <input id="password" type="password" name="password" data-strength class="input @error('password') is-invalid @enderror" required autocomplete="new-password">
                    @error('password')<div class="err"><x-icon name="alert" :size="15" />{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label for="password_confirmation">Konfirmasi password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" class="input" required autocomplete="new-password">
                </div>
                <button class="btn btn-lg btn-block" type="submit">Daftar</button>
            </form>
            <p class="center muted" style="margin-top:20px">Sudah punya akun? <a href="{{ route('login') }}"><b>Masuk di sini</b></a></p>
        </div>
    </div>
</div>
@endsection
