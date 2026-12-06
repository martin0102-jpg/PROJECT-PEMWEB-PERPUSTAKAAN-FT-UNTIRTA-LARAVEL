@extends('layouts.app')
@section('title', 'Kunjungan')

@section('content')
<div class="page-head"><div><h1>Kunjungan</h1><p>NIM, tanggal, dan jam terisi otomatis. Petugas akan memverifikasinya.</p></div></div>

<div class="card">
    <div class="card-h">
        <div>
            <h2>Kunjungan hari ini</h2>
            <p class="muted" style="margin:0">{{ auth()->user()->nama }} ({{ auth()->user()->username }}) &middot; {{ now()->translatedFormat('l, d F Y') }}</p>
        </div>
        @if ($sudahHariIni)
            <span class="badge badge-ok"><x-icon name="check" :size="14" />Sudah tercatat hari ini</span>
        @else
            <form method="POST" action="{{ route('mahasiswa.kunjungan.store') }}">@csrf<button class="btn btn-lg" type="submit"><x-icon name="check-square" :size="20" />Isi kunjungan hari ini</button></form>
        @endif
    </div>
</div>

<div class="card">
    <div class="card-h"><h2>Riwayat kunjungan</h2></div>
    @if ($riwayat->isEmpty())
        <x-empty title="Belum ada kunjungan" text="Isi kunjungan pertama Anda dengan tombol di atas." />
    @else
        <div class="table-wrap">
            <table class="tbl">
                <thead><tr><th>Tanggal</th><th>Jam</th><th>Status</th><th>Diverifikasi oleh</th></tr></thead>
                <tbody>
                @foreach ($riwayat as $k)
                    <tr><td>{{ $k->tanggal->translatedFormat('d F Y') }}</td><td>{{ substr($k->jam_submit, 0, 5) }}</td><td><x-badge :status="$k->status" /></td><td>{{ $k->petugas?->nama ?? '-' }}</td></tr>
                @endforeach
                </tbody>
            </table>
        </div>
        {{ $riwayat->links() }}
    @endif
</div>
@endsection
