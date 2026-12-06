@extends('layouts.app')
@section('title', 'Persetujuan Pengembalian')

@section('content')
<div class="page-head"><div><h1>Persetujuan pengembalian</h1><p>Stok bertambah saat Anda menyetujui. Denda dihitung sampai tanggal pengajuan lalu dibekukan.</p></div></div>

<div class="card">
    @include('partials.tabs', ['tabs' => $tabs, 'aktif' => $status])

    @if ($daftar->isEmpty())
        <x-empty title="Tidak ada data pengembalian" text="Pengajuan pengembalian mahasiswa akan muncul di sini." />
    @else
        <div class="table-wrap">
            <table class="tbl">
                <thead><tr><th>Tgl pinjam</th><th>Tgl kembali</th><th>Mahasiswa</th><th>Buku</th><th>Jatuh tempo</th><th>Terlambat</th><th>Denda</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                @foreach ($daftar as $g)
                    @php
                        $p = $g->peminjaman;
                        $hari = $g->status === 'approved' ? (int) $g->hari_terlambat : \App\Support\Aturan::hariTerlambat($p->tanggal_jatuh_tempo, $g->tanggal_kembali);
                        $denda = $g->status === 'approved' ? (int) $g->denda : \App\Support\Aturan::denda($hari);
                        $tampil = $g->status !== 'rejected';
                    @endphp
                    <tr>
                        <td>{{ $p->tanggal_pinjam->translatedFormat('d M Y') }}</td>
                        <td>{{ $g->tanggal_kembali->translatedFormat('d M Y') }}</td>
                        <td><span class="cell-user"><span class="avatar">{{ $p->user->inisial() }}</span><span><b>{{ $p->user->nama }}</b><br><span class="muted small">{{ $p->user->username }}</span></span></span></td>
                        <td>{{ $p->buku->judul }}</td>
                        <td>{{ $p->tanggal_jatuh_tempo?->translatedFormat('d M Y') ?? '-' }}</td>
                        <td>@if ($tampil && $hari > 0)<span class="badge badge-bad">{{ $hari }} hari</span>@elseif ($tampil)<span class="muted">Tepat waktu</span>@else - @endif</td>
                        <td>@if ($tampil && $denda > 0)<b>{{ \App\Support\Aturan::rupiah($denda) }}</b>@else - @endif</td>
                        <td><x-badge :status="$g->status" /></td>
                        <td class="aksi">
                            @if ($g->status === 'pending')
                                <form class="inline" method="POST" action="{{ route('admin.pengembalian.setujui', $g) }}">@csrf<button class="btn btn-sm btn-ok" type="submit"><x-icon name="check" :size="15" />Setujui</button></form>
                                <form class="inline" method="POST" action="{{ route('admin.pengembalian.tolak', $g) }}" data-confirm="Tolak pengembalian buku &quot;{{ $p->buku->judul }}&quot; oleh {{ $p->user->nama }}?" data-confirm-title="Tolak pengembalian" data-confirm-yes="Ya, tolak" data-confirm-danger="1">@csrf<button class="btn btn-sm btn-danger" type="submit"><x-icon name="x" :size="15" />Tolak</button></form>
                            @else
                                <span class="muted">-</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        {{ $daftar->links() }}
    @endif
</div>
@endsection
