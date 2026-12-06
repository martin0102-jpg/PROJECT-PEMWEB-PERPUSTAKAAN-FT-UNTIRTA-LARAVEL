@extends('layouts.app')
@section('title', 'Peringkat Kunjungan')

@section('content')
@php
    $medali = [1 => '🥇', 2 => '🥈', 3 => '🥉'];
    $nimTampil = fn ($nim) => $lihatNim ? $nim : \App\Support\Aturan::samarkanNim($nim);
    $pod = [[2, $top->get(1), '120px'], [1, $top->get(0), '170px'], [3, $top->get(2), '90px']];
@endphp
<div class="banner">
    <h1>Peringkat kunjungan</h1>
    <p>Pengunjung paling rajin bulan {{ $labelBulan }}</p>
</div>

@if ($juara)
    <div class="juara" data-confetti="{{ $bulan }}">
        <span class="trofi"><x-icon name="award" :size="34" /></span>
        <div><small>Pengunjung terbaik {{ $labelBulan }}</small><strong>{{ $juara->nama }}</strong><span>{{ $nimTampil($juara->username) }} &middot; {{ $juara->jumlah }} kunjungan</span></div>
    </div>

    <div class="podium" aria-hidden="true">
        @foreach ($pod as $i => [$no, $orang, $tinggi])
            @if ($orang)
                <div class="pod">
                    <div class="avatar">{{ mb_strtoupper(mb_substr($orang->nama, 0, 1)) }}</div>
                    <b class="small">{{ \Illuminate\Support\Str::limit($orang->nama, 14) }}</b><br><span class="muted small">{{ $orang->jumlah }} kunjungan</span>
                    <div class="pod-blok" data-h="{{ $tinggi }}" data-delay="{{ $i * 160 }}" style="margin-top:8px">{{ $no }}</div>
                </div>
            @else
                <div class="pod"></div>
            @endif
        @endforeach
    </div>
@endif

@if (! $lihatNim)
    <div class="callout {{ $saya ? 'info' : 'warn' }}">
        <x-icon :name="$saya ? 'award' : 'info'" :size="22" />
        <div>@if ($saya)Peringkat Anda bulan ini: <b>#{{ $saya->peringkat }}</b> dari {{ $total }} pengunjung ({{ $saya->jumlah }} kunjungan).@else Anda belum punya kunjungan terverifikasi di bulan ini.@endif</div>
    </div>
@endif

<div class="card">
    <form method="GET" class="toolbar" data-no-loading>
        <select name="bulan" class="select input" style="max-width:240px" data-auto-submit aria-label="Pilih bulan">
            @foreach ($opsi as $o)
                <option value="{{ $o }}" @selected($o === $bulan)>{{ \Illuminate\Support\Carbon::createFromFormat('Y-m-d', $o.'-01')->translatedFormat('F Y') }}</option>
            @endforeach
        </select>
        <button class="btn btn-ghost" type="submit">Tampilkan</button>
    </form>

    @if ($top->isEmpty())
        <x-empty title="Belum ada kunjungan terverifikasi" text="Peringkat terisi setelah petugas memverifikasi kunjungan di bulan ini." />
    @else
        <div class="table-wrap">
            <table class="tbl">
                <thead><tr><th>Peringkat</th><th>Nama</th><th>NIM</th><th>Kunjungan</th></tr></thead>
                <tbody>
                @foreach ($top as $r)
                    <tr class="{{ ! $lihatNim && $r->id === auth()->id() ? 'saya' : '' }}">
                        <td><b>{{ $medali[$r->peringkat] ?? '#'.$r->peringkat }}</b></td>
                        <td><span class="cell-user"><span class="avatar">{{ mb_strtoupper(mb_substr($r->nama, 0, 1)) }}</span>{{ $r->nama }}</span></td>
                        <td>{{ $nimTampil($r->username) }}</td>
                        <td><b>{{ $r->jumlah }}</b></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endif
    <p class="muted small" style="margin:14px 0 0">Hanya kunjungan berstatus <b>Terverifikasi</b> yang dihitung. Jika jumlahnya sama, yang lebih dulu mencapai jumlah tersebut berada di atas.</p>
</div>
@endsection
