@props(['p'])
@php
    $i = $p->infoTerlambat();
    $sk = $p->pengembalian?->status;
@endphp
@if ($p->status !== 'approved' || ! $p->tanggal_jatuh_tempo)
    <span class="muted">-</span>
@elseif ($i['final'])
    @if ($i['denda'] > 0)
        <span class="badge badge-bad"><x-icon name="alert-triangle" :size="13" />Denda {{ \App\Support\Aturan::rupiah($i['denda']) }} ({{ $i['hari'] }} hari)</span>
    @else
        <span class="badge badge-ok"><x-icon name="check" :size="13" />Tepat waktu</span>
    @endif
@elseif ($i['hari'] > 0)
    <span class="badge badge-bad"><x-icon name="alert-triangle" :size="13" />Terlambat {{ $i['hari'] }} hari &middot; {{ \App\Support\Aturan::rupiah($i['denda']) }}</span>
@elseif ($sk === 'pending')
    <span class="badge badge-info"><x-icon name="clock" :size="13" />Menunggu persetujuan kembali</span>
@else
    @php $sisa = \App\Support\Aturan::sisaHari($p->tanggal_jatuh_tempo); @endphp
    @if ($sisa <= 0)
        <span class="badge badge-pending"><x-icon name="clock" :size="13" />Jatuh tempo hari ini</span>
    @else
        <span class="muted small">Sisa {{ $sisa }} hari</span>
    @endif
@endif
