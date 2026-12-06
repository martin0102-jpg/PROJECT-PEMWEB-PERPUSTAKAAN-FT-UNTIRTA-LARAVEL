@extends('layouts.app')
@section('title', 'Kelola Mahasiswa')

@section('content')
<div class="page-head"><div><h1>Kelola mahasiswa</h1><p>Reset password bagi mahasiswa yang lupa. Password sementara hanya tampil sekali.</p></div></div>

<div class="card">
    <form method="GET" class="toolbar" data-no-loading>
        <div class="search"><x-icon name="search" :size="18" /><input class="input" type="search" name="q" value="{{ $q }}" placeholder="Cari nama atau NIM"></div>
        <button class="btn btn-ghost" type="submit">Cari</button>
    </form>

    @if ($mahasiswa->isEmpty())
        <x-empty title="Akun mahasiswa tidak ditemukan" />
    @else
        <div class="table-wrap">
            <table class="tbl">
                <thead><tr><th>Mahasiswa</th><th>NIM</th><th>Status password</th><th>Aksi</th></tr></thead>
                <tbody>
                @foreach ($mahasiswa as $m)
                    <tr>
                        <td><span class="cell-user"><span class="avatar">{{ $m->inisial() }}</span><b>{{ $m->nama }}</b></span></td>
                        <td>{{ $m->username }}</td>
                        <td>@if ($m->wajib_ganti_password)<span class="badge badge-pending"><x-icon name="clock" :size="13" />Menunggu diganti</span>@else<span class="muted">-</span>@endif</td>
                        <td class="aksi">
                            <form class="inline" method="POST" action="{{ route('admin.mahasiswa.reset', $m) }}" data-confirm="Reset password {{ $m->nama }}? Password lamanya tidak bisa dipakai lagi." data-confirm-title="Reset password" data-confirm-yes="Ya, reset">
                                @csrf
                                <button class="btn btn-sm" type="submit"><x-icon name="key" :size="15" />Reset password</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        {{ $mahasiswa->links() }}
    @endif
</div>
@endsection
