@extends('layouts.app')
@section('title', 'Dashboard Petugas')

@section('content')
@php $maks = max(1, collect($grafik)->max('n')); @endphp
<div class="banner">
    <h1>{{ \App\Support\Aturan::sapaan() }}, {{ auth()->user()->nama }}</h1>
    <p>Ringkasan pekerjaan yang menunggu tindakan Anda hari ini.</p>
</div>

<div class="stat-grid">
    <x-stat :href="route('admin.kunjungan.index', ['status' => 'pending'])" icon="check-square" label="Kunjungan menunggu" :value="$kunjunganPending" />
    <x-stat :href="route('admin.peminjaman.index', ['status' => 'pending'])" icon="arrow-down" label="Peminjaman menunggu" :value="$peminjamanPending" />
    <x-stat :href="route('admin.pengembalian.index', ['status' => 'pending'])" icon="arrow-up" label="Pengembalian menunggu" :value="$pengembalianPending" />
    <x-stat :href="route('admin.peminjaman.index', ['status' => 'terlambat'])" icon="alert-triangle" label="Peminjaman terlambat" tone="bad" :value="$terlambat" />
    <x-stat :href="route('admin.buku.index')" icon="book" label="Judul buku" tone="info" :value="$jumlahBuku" />
</div>

<div class="grid-2">
    <div class="card">
        <div class="card-h"><h2>Kunjungan terverifikasi (7 hari terakhir)</h2></div>
        <div class="chart" role="img" aria-label="Grafik kunjungan terverifikasi tujuh hari terakhir">
            @foreach ($grafik as $i => $g)
                <div class="bar">
                    <b>{{ $g['n'] }}</b>
                    <i data-h="{{ max(4, round($g['n'] / $maks * 68)) }}%" data-v="{{ $g['n'] }}" data-delay="{{ $i * 90 }}" title="{{ $g['tanggal'] }}: {{ $g['n'] }} kunjungan"></i>
                    <small>{{ $g['label'] }}</small>
                </div>
            @endforeach
        </div>
    </div>

    <div class="card">
        <div class="card-h"><h2>Pengunjung terbaik bulan ini</h2></div>
        @if ($juara)
            <div class="juara" style="margin:0">
                <span class="trofi"><x-icon name="award" :size="32" /></span>
                <div><small>Peringkat 1</small><strong>{{ $juara->nama }}</strong><span>{{ $juara->username }} &middot; {{ $juara->jumlah }} kunjungan</span></div>
            </div>
            <p style="margin:14px 0 0"><a href="{{ route('peringkat') }}">Lihat peringkat lengkap &rarr;</a></p>
        @else
            <x-empty title="Belum ada kunjungan terverifikasi" text="Verifikasi kunjungan mahasiswa agar peringkat terisi." />
        @endif
    </div>
</div>

<div class="card" style="margin-top:22px">
    <div class="card-h"><h2>Peminjaman menunggu persetujuan</h2><a class="btn btn-ghost btn-sm" href="{{ route('admin.peminjaman.index', ['status' => 'pending']) }}">Lihat semua</a></div>
    @if ($peminjamanTerbaru->isEmpty())
        <x-empty title="Semua beres" text="Tidak ada peminjaman yang menunggu persetujuan." />
    @else
        <ul class="list-plain">
            @foreach ($peminjamanTerbaru as $p)
                <li>
                    <span class="cell-user"><span class="avatar">{{ $p->user->inisial() }}</span><span><b>{{ $p->user->nama }}</b><br><span class="muted small">{{ $p->buku->judul }}</span></span></span>
                    <span class="muted small">{{ $p->tanggal_pinjam->translatedFormat('d M Y') }}</span>
                </li>
            @endforeach
        </ul>
    @endif
</div>
@endsection
