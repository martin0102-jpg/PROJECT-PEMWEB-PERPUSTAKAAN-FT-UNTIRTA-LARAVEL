@props(['status'])
@php
    $peta = ['pending' => ['Menunggu', 'clock'], 'verified' => ['Terverifikasi', 'check'], 'approved' => ['Disetujui', 'check'], 'rejected' => ['Ditolak', 'x']];
    [$label, $ikon] = $peta[$status] ?? [$status, 'info'];
@endphp
<span class="badge badge-{{ $status }}"><x-icon :name="$ikon" :size="13" />{{ $label }}</span>
