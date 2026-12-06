@extends('layouts.app')
@section('title', 'Akun Saya')

@section('content')
<div class="page-head"><div><h1>Akun saya</h1><p>Kelola keamanan akun Anda.</p></div></div>

@if (auth()->user()->wajib_ganti_password)
    <div class="callout warn"><x-icon name="alert-triangle" :size="22" /><div><b>Anda masuk memakai password sementara.</b><br>Buat password baru sekarang untuk melanjutkan ke halaman lain.</div></div>
@endif

<div class="grid-2" style="grid-template-columns: 1fr 1.2fr">
    <div class="card">
        <h2>Informasi akun</h2>
        <div class="cell-user" style="margin-top:10px">
            <span class="avatar" style="width:56px;height:56px;font-size:1.4rem">{{ auth()->user()->inisial() }}</span>
            <div><b>{{ auth()->user()->nama }}</b><br><span class="muted small">{{ auth()->user()->isAdmin() ? 'Username' : 'NIM' }}: {{ auth()->user()->username }}</span><br><span class="badge badge-info" style="margin-top:6px">{{ auth()->user()->isAdmin() ? 'Petugas' : 'Mahasiswa' }}</span></div>
        </div>
    </div>

    <div class="card">
        <h2>Ganti password</h2>
        <form method="POST" action="{{ route('akun.password') }}">
            @csrf @method('PUT')
            <div class="field">
                <label for="password_lama">{{ auth()->user()->wajib_ganti_password ? 'Password sementara' : 'Password lama' }}</label>
                <input id="password_lama" type="password" name="password_lama" class="input @error('password_lama') is-invalid @enderror" required autocomplete="current-password">
                @error('password_lama')<div class="err"><x-icon name="alert" :size="15" />{{ $message }}</div>@enderror
            </div>
            <div class="field">
                <label for="password">Password baru (minimal 6 karakter)</label>
                <input id="password" type="password" name="password" data-strength class="input @error('password') is-invalid @enderror" required autocomplete="new-password">
                @error('password')<div class="err"><x-icon name="alert" :size="15" />{{ $message }}</div>@enderror
            </div>
            <div class="field">
                <label for="password_confirmation">Konfirmasi password baru</label>
                <input id="password_confirmation" type="password" name="password_confirmation" class="input" required autocomplete="new-password">
            </div>
            <button class="btn" type="submit"><x-icon name="key" :size="18" />Simpan password</button>
        </form>
    </div>
</div>
@endsection
