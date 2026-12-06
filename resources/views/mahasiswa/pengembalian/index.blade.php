@extends('layouts.app')
@section('title', 'Pengembalian')

@section('content')
<div class="page-head"><div><h1>Pengembalian</h1><p>Stok bertambah setelah petugas menyetujui. Denda dihitung sampai tanggal Anda mengajukan.</p></div></div>

<div class="card">
    <div class="card-h"><h2>Buku yang dapat dikembalikan</h2></div>
    @forelse ($bisaDiajukan as $p)
        @php $hari = \App\Support\Aturan::hariTerlambat($p->tanggal_jatuh_tempo); @endphp
        <div class="loan">
            <div class="loan-top">
                <div><b>{{ $p->buku->judul }}</b><br><span class="muted small">Dipinjam {{ $p->tanggal_pinjam->translatedFormat('d F Y') }} &middot; jatuh tempo {{ $p->tanggal_jatuh_tempo?->translatedFormat('d F Y') ?? '-' }}</span></div>
                <form method="POST" action="{{ route('mahasiswa.pengembalian.store') }}" data-confirm="Ajukan pengembalian buku &quot;{{ $p->buku->judul }}&quot;?" data-confirm-title="Ajukan pengembalian" data-confirm-yes="Ya, ajukan">
                    @csrf
                    <input type="hidden" name="peminjaman_id" value="{{ $p->id }}">
                    <button class="btn btn-sm" type="submit"><x-icon :name="$p->pengembalian ? 'refresh' : 'arrow-up'" :size="16" />{{ $p->pengembalian ? 'Ajukan lagi' : 'Ajukan pengembalian' }}</button>
                </form>
            </div>
            @if ($hari > 0)
                <span class="badge badge-bad" style="width:fit-content"><x-icon name="alert-triangle" :size="13" />Terlambat {{ $hari }} hari &middot; perkiraan denda {{ \App\Support\Aturan::rupiah(\App\Support\Aturan::denda($hari)) }}</span>
            @elseif ($p->pengembalian)
                <span class="muted small">Pengembalian sebelumnya ditolak, silakan ajukan lagi.</span>
            @endif
        </div>
    @empty
        <x-empty title="Tidak ada buku yang perlu dikembalikan" text="Buku yang sudah disetujui peminjamannya akan muncul di sini." />
    @endforelse
</div>

<div class="card">
    <div class="card-h"><h2>Riwayat pengembalian</h2></div>
    @if ($riwayat->isEmpty())
        <x-empty title="Belum ada pengajuan pengembalian" />
    @else
        <div class="table-wrap">
            <table class="tbl">
                <thead><tr><th>Tgl pinjam</th><th>Tgl kembali</th><th>Buku</th><th>Status</th><th>Denda</th></tr></thead>
                <tbody>
                @foreach ($riwayat as $g)
                    <tr>
                        <td>{{ $g->peminjaman->tanggal_pinjam->translatedFormat('d M Y') }}</td>
                        <td>{{ $g->tanggal_kembali->translatedFormat('d M Y') }}</td>
                        <td>{{ $g->peminjaman->buku->judul }}</td>
                        <td><x-badge :status="$g->status" /></td>
                        <td>@if ($g->status === 'approved' && $g->denda > 0)<b>{{ \App\Support\Aturan::rupiah($g->denda) }}</b> <span class="muted small">({{ $g->hari_terlambat }} hari)</span>@else - @endif</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        {{ $riwayat->links() }}
    @endif
</div>
@endsection
