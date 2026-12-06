@extends('layouts.app')
@section('title', 'Kelola Buku')

@section('content')
<div class="page-head">
    <div><h1>Kelola buku</h1><p>Tambah, ubah, hapus buku, atur stok, dan unggah cover.</p></div>
    <a class="btn" href="{{ route('admin.buku.create') }}"><x-icon name="plus" :size="18" />Tambah buku</a>
</div>

<div class="card">
    <form method="GET" class="toolbar" data-no-loading>
        <div class="search"><x-icon name="search" :size="18" /><input class="input" type="search" name="q" value="{{ $q }}" placeholder="Cari judul, penulis, atau ISBN"></div>
        <button class="btn btn-ghost" type="submit">Cari</button>
    </form>

    @if ($buku->isEmpty())
        <x-empty title="Buku tidak ditemukan" text="Coba kata kunci lain atau tambahkan buku baru." />
    @else
        <div class="table-wrap">
            <table class="tbl">
                <thead><tr><th>Cover</th><th>Judul</th><th>Penulis</th><th>Penerbit</th><th>Tahun</th><th>Stok</th><th>Aksi</th></tr></thead>
                <tbody>
                @foreach ($buku as $b)
                    <tr>
                        <td>@if ($b->gambar_url)<img class="thumb" src="{{ $b->gambar_url }}" alt="" loading="lazy">@else<span class="thumb">{{ $b->inisial() }}</span>@endif</td>
                        <td><b>{{ $b->judul }}</b><br><span class="muted small">{{ $b->isbn ?: '-' }}</span></td>
                        <td>{{ $b->penulis }}</td>
                        <td>{{ $b->penerbit ?: '-' }}</td>
                        <td>{{ $b->tahun }}</td>
                        <td><span class="badge {{ $b->stok > 0 ? 'badge-ok' : 'badge-bad' }}">{{ $b->stok }}</span></td>
                        <td class="aksi">
                            <a class="btn btn-sm btn-ghost" href="{{ route('admin.buku.edit', $b) }}"><x-icon name="edit" :size="15" />Ubah</a>
                            <form class="inline" method="POST" action="{{ route('admin.buku.destroy', $b) }}" data-confirm="Hapus buku &quot;{{ $b->judul }}&quot;? Tindakan ini tidak dapat dibatalkan." data-confirm-title="Hapus buku" data-confirm-yes="Ya, hapus" data-confirm-danger="1">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger" type="submit"><x-icon name="trash" :size="15" />Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        {{ $buku->links() }}
    @endif
</div>
@endsection
