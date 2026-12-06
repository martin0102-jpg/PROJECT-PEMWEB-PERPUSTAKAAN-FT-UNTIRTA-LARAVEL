@extends('layouts.app')
@section('title', 'Peminjaman')

@section('content')
<div class="page-head"><div><h1>Peminjaman</h1><p>Batas pinjam {{ config('perpus.lama_pinjam_hari') }} hari sejak disetujui. Denda {{ \App\Support\Aturan::rupiah(\App\Support\Aturan::dendaPerHari()) }} per hari keterlambatan.</p></div></div>

<div class="card">
    <div class="card-h"><h2>Ajukan peminjaman</h2></div>
    @if ($adaTerlambat)
        <div class="callout bad" style="margin:0"><x-icon name="alert-triangle" :size="22" /><div>Anda masih punya buku yang terlambat dikembalikan. <a href="{{ route('mahasiswa.pengembalian.index') }}"><b>Kembalikan dulu</b></a> sebelum meminjam lagi.</div></div>
    @elseif ($punyaPending)
        <div class="callout info" style="margin:0"><x-icon name="clock" :size="22" /><div>Masih ada pengajuan yang menunggu persetujuan petugas. Pengajuan baru bisa dibuat setelah diproses.</div></div>
    @elseif ($bukuTersedia->isEmpty())
        <x-empty title="Semua buku sedang habis" text="Coba lagi nanti." />
    @else
        <form method="POST" action="{{ route('mahasiswa.peminjaman.store') }}" class="toolbar" style="margin:0">
            @csrf
            <div class="field" style="flex:1;min-width:240px;margin:0">
                <label for="buku_id" class="sr">Pilih buku</label>
                <select id="buku_id" name="buku_id" class="select input" required>
                    <option value="">Pilih buku yang ingin dipinjam</option>
                    @foreach ($bukuTersedia as $b)
                        <option value="{{ $b->id }}" @selected($dipilih === $b->id)>{{ $b->judul }} - {{ $b->penulis }} (stok {{ $b->stok }})</option>
                    @endforeach
                </select>
            </div>
            <button class="btn" type="submit"><x-icon name="arrow-down" :size="18" />Ajukan peminjaman</button>
        </form>
    @endif
</div>

<div class="card">
    <div class="card-h"><h2>Riwayat peminjaman</h2></div>
    @forelse ($riwayat as $p)
        @php $info = $p->infoTerlambat(); @endphp
        <div class="loan">
            <div class="loan-top">
                <div><b>{{ $p->buku->judul }}</b><br><span class="muted small">Diajukan {{ $p->tanggal_pinjam->translatedFormat('d F Y') }}@if ($p->tanggal_jatuh_tempo) &middot; jatuh tempo {{ $p->tanggal_jatuh_tempo->translatedFormat('d F Y') }}@endif</span></div>
                <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center"><x-badge :status="$p->status" /><x-keterangan :p="$p" /></div>
            </div>
            <x-stepper :p="$p" />
            @if ($info['aktif'])
                <div class="progress {{ $info['hari'] > 0 ? 'bad' : '' }}"><i data-progress="{{ $info['hari'] > 0 ? 100 : $p->persenWaktu() }}"></i></div>
            @endif
        </div>
    @empty
        <x-empty title="Belum ada peminjaman" text="Ajukan peminjaman pertama Anda dari katalog buku.">
            <a class="btn btn-sm" style="margin-top:10px" href="{{ route('mahasiswa.buku.index') }}">Lihat katalog</a>
        </x-empty>
    @endforelse
    {{ $riwayat->links() }}
</div>
@endsection
