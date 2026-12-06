@extends('layouts.app')
@section('title', 'Persetujuan Peminjaman')

@section('content')
<div class="page-head">
    <div><h1>Persetujuan peminjaman</h1><p>Stok berkurang saat Anda menyetujui. Batas pinjam {{ config('perpus.lama_pinjam_hari') }} hari, denda {{ \App\Support\Aturan::rupiah(\App\Support\Aturan::dendaPerHari()) }} per hari.</p></div>
</div>

<div class="card">
    @include('partials.tabs', ['tabs' => $tabs, 'aktif' => $status])

    @if ($daftar->isEmpty())
        <x-empty title="Tidak ada data peminjaman" text="Pengajuan peminjaman mahasiswa akan muncul di sini." />
    @else
        <div class="table-wrap">
            <table class="tbl">
                <thead><tr><th>Tgl pinjam</th><th>Mahasiswa</th><th>Buku</th><th>Stok</th><th>Jatuh tempo</th><th>Status</th><th>Keterangan</th><th>Diproses oleh</th><th>Aksi</th></tr></thead>
                <tbody>
                @foreach ($daftar as $p)
                    <tr>
                        <td>{{ $p->tanggal_pinjam->translatedFormat('d M Y') }}</td>
                        <td><span class="cell-user"><span class="avatar">{{ $p->user->inisial() }}</span><span><b>{{ $p->user->nama }}</b><br><span class="muted small">{{ $p->user->username }}</span></span></span></td>
                        <td>{{ $p->buku->judul }}</td>
                        <td>{{ $p->buku->stok }}</td>
                        <td>{{ $p->tanggal_jatuh_tempo?->translatedFormat('d M Y') ?? '-' }}</td>
                        <td><x-badge :status="$p->status" /></td>
                        <td><x-keterangan :p="$p" /></td>
                        <td>{{ $p->petugas?->nama ?? '-' }}</td>
                        <td class="aksi">
                            @if ($p->status === 'pending')
                                <form class="inline" method="POST" action="{{ route('admin.peminjaman.setujui', $p) }}">@csrf<button class="btn btn-sm btn-ok" type="submit"><x-icon name="check" :size="15" />Setujui</button></form>
                                <form class="inline" method="POST" action="{{ route('admin.peminjaman.tolak', $p) }}" data-confirm="Tolak peminjaman buku &quot;{{ $p->buku->judul }}&quot; oleh {{ $p->user->nama }}?" data-confirm-title="Tolak peminjaman" data-confirm-yes="Ya, tolak" data-confirm-danger="1">@csrf<button class="btn btn-sm btn-danger" type="submit"><x-icon name="x" :size="15" />Tolak</button></form>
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
