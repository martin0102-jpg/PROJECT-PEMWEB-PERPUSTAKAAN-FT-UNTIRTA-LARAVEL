@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="banner">
    <h1>{{ \App\Support\Aturan::sapaan() }}, {{ auth()->user()->nama }}</h1>
    <p>NIM {{ auth()->user()->username }} &middot; selamat membaca!</p>
</div>

@if ($terlambat->isNotEmpty())
    <div class="callout bad">
        <x-icon name="alert-triangle" :size="24" />
        <div>
            <b>{{ $terlambat->count() }} buku terlambat dikembalikan.</b> Perkiraan denda saat ini {{ \App\Support\Aturan::rupiah($totalDenda) }}.
            Anda tidak dapat meminjam lagi sebelum mengembalikannya.
            <a href="{{ route('mahasiswa.pengembalian.index') }}"><b>Ajukan pengembalian</b></a>
        </div>
    </div>
@endif

<div class="stat-grid">
    <x-stat :href="route('mahasiswa.pengembalian.index')" icon="book" label="Buku sedang dipinjam" :value="$aktif->count()" tone="info" />
    <x-stat :href="route('mahasiswa.peminjaman.index')" icon="clock" label="Pengajuan menunggu" :value="$punyaPending ? 1 : 0" />
    <x-stat :href="route('mahasiswa.peminjaman.index')" icon="alert-triangle" label="Buku terlambat" :value="$terlambat->count()" tone="bad" />
    <x-stat :href="route('peringkat')" icon="award" :label="$saya ? 'Peringkat kunjungan bulan ini' : 'Belum ada kunjungan terverifikasi'" :value="$saya ? $saya->peringkat : 0" tone="ok" />
</div>

<div class="grid-2">
    <div class="card">
        <div class="card-h"><h2>Buku yang sedang dipinjam</h2><a class="btn btn-ghost btn-sm" href="{{ route('mahasiswa.peminjaman.index') }}">Riwayat</a></div>
        @forelse ($aktif as $p)
            @php $info = $p->infoTerlambat(); @endphp
            <div class="loan">
                <div class="loan-top">
                    <div><b>{{ $p->buku->judul }}</b><br><span class="muted small">Jatuh tempo {{ $p->tanggal_jatuh_tempo->translatedFormat('d F Y') }}</span></div>
                    <x-keterangan :p="$p" />
                </div>
                <div class="progress {{ $info['hari'] > 0 ? 'bad' : '' }}"><i data-progress="{{ $info['hari'] > 0 ? 100 : $p->persenWaktu() }}"></i></div>
            </div>
        @empty
            <x-empty title="Tidak ada buku yang sedang dipinjam" text="Cari buku yang menarik di katalog, lalu ajukan peminjaman.">
                <a class="btn btn-sm" style="margin-top:10px" href="{{ route('mahasiswa.buku.index') }}">Lihat katalog</a>
            </x-empty>
        @endforelse
    </div>

    <div class="card">
        <div class="card-h"><h2>Menu cepat</h2></div>
        <div class="actions-row" style="flex-direction:column">
            <a class="btn" href="{{ route('mahasiswa.kunjungan.index') }}"><x-icon name="check-square" :size="18" />Isi kunjungan</a>
            <a class="btn btn-ghost" href="{{ route('mahasiswa.buku.index') }}"><x-icon name="book" :size="18" />Lihat katalog buku</a>
            <a class="btn btn-ghost" href="{{ route('mahasiswa.peminjaman.index') }}"><x-icon name="arrow-down" :size="18" />Ajukan peminjaman</a>
            <a class="btn btn-ghost" href="{{ route('mahasiswa.pengembalian.index') }}"><x-icon name="arrow-up" :size="18" />Ajukan pengembalian</a>
        </div>
    </div>
</div>
@endsection
