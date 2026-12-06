@props(['p'])
@php
    $sk = $p->pengembalian?->status;
    $langkah2 = $p->status === 'approved' ? 'done' : ($p->status === 'rejected' ? 'bad' : 'now');
    $langkah3 = $sk === 'approved' ? 'done' : (($p->status === 'approved') ? 'now' : '');
@endphp
<div>
    <div class="stepper" aria-label="Tahapan peminjaman">
        <span class="step-dot done"><x-icon name="check" :size="14" /></span>
        <span class="step-line {{ $p->status === 'approved' ? 'done' : '' }}"></span>
        <span class="step-dot {{ $langkah2 }}">@if ($langkah2 === 'done')<x-icon name="check" :size="14" />@elseif ($langkah2 === 'bad')<x-icon name="x" :size="14" />@else 2 @endif</span>
        <span class="step-line {{ $sk === 'approved' ? 'done' : '' }}"></span>
        <span class="step-dot {{ $langkah3 }}">@if ($langkah3 === 'done')<x-icon name="check" :size="14" />@else 3 @endif</span>
    </div>
    <div class="step-labels"><span>Diajukan</span><span>{{ $p->status === 'rejected' ? 'Ditolak' : 'Disetujui' }}</span><span>Dikembalikan</span></div>
</div>
