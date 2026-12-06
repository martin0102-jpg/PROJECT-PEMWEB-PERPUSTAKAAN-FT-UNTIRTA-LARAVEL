@extends('layouts.app')
@section('title', 'Katalog Buku')

@section('content')
<div class="page-head"><div><h1>Katalog buku</h1><p>Klik sebuah buku untuk melihat detail dan mengajukan peminjaman.</p></div></div>

<div class="card">
    <form method="GET" class="toolbar" data-no-loading>
        <div class="search"><x-icon name="search" :size="18" /><input class="input" type="search" name="q" value="{{ $q }}" data-filter=".book-card" placeholder="Cari judul, penulis, atau ISBN"></div>
        <span class="chip" data-toggle-tersedia role="button" tabindex="0"><x-icon name="check" :size="15" />Tersedia saja</span>
        <button class="btn btn-ghost" type="submit">Cari</button>
    </form>

    @if ($buku->isEmpty())
        <x-empty title="Buku tidak ditemukan" text="Coba kata kunci lain." />
    @else
        <div class="book-grid">
            @foreach ($buku as $b)
                <div class="book-card reveal" tabindex="0" role="button" aria-label="Lihat detail {{ $b->judul }}" style="--i: {{ $loop->index % 8 }}"
                     data-book data-id="{{ $b->id }}" data-judul="{{ $b->judul }}" data-penulis="{{ $b->penulis }}" data-penerbit="{{ $b->penerbit }}"
                     data-tahun="{{ $b->tahun }}" data-isbn="{{ $b->isbn }}" data-stok="{{ $b->stok }}" data-cover="{{ $b->gambar_url }}" data-inisial="{{ $b->inisial() }}">
                    <div class="cover">
                        @if ($b->gambar_url)<img src="{{ $b->gambar_url }}" alt="Cover {{ $b->judul }}" loading="lazy">@else{{ $b->inisial() }}@endif
                        <span class="stok-tag badge {{ $b->stok > 0 ? 'badge-ok' : 'badge-bad' }}">{{ $b->stok > 0 ? 'Stok '.$b->stok : 'Habis' }}</span>
                    </div>
                    <div class="book-info"><h3>{{ $b->judul }}</h3><span class="pen">{{ $b->penulis }} &middot; {{ $b->tahun }}</span></div>
                </div>
            @endforeach
        </div>
        <div id="hasil-kosong" style="display:none"><x-empty title="Tidak ada buku yang cocok" text="Ubah kata kunci atau matikan filter tersedia." /></div>
        {{ $buku->links() }}
    @endif
</div>
@endsection

@push('modals')
<div class="modal" id="modal-buku" role="dialog" aria-modal="true" aria-labelledby="bk-judul">
    <div class="modal-box">
        <div class="modal-body">
            <div class="book-detail">
                <div class="cover" id="bk-cover"></div>
                <div>
                    <span class="badge" id="bk-stok"></span>
                    <h2 id="bk-judul" style="margin-top:10px"></h2>
                    <p id="bk-penulis" class="muted" style="margin:0 0 6px"></p>
                    <p id="bk-meta" class="small muted"></p>
                </div>
            </div>
        </div>
        <form method="POST" action="{{ route('mahasiswa.peminjaman.store') }}" class="modal-foot">
            @csrf
            <input type="hidden" name="buku_id" id="bk-id">
            <button type="button" class="btn btn-ghost" data-tutup-buku>Tutup</button>
            <button type="submit" class="btn" id="bk-pinjam"><x-icon name="arrow-down" :size="18" />Ajukan pinjam</button>
        </form>
    </div>
</div>
@endpush
