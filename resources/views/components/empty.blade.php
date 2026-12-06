@props(['title' => 'Belum ada data', 'text' => ''])
<div {{ $attributes->merge(['class' => 'empty']) }}>
    <svg width="120" height="96" viewBox="0 0 120 96" fill="none" aria-hidden="true">
        <rect x="14" y="52" width="92" height="16" rx="4" fill="#FFC72C"/>
        <rect x="24" y="34" width="80" height="16" rx="4" fill="#134880"/>
        <rect x="10" y="18" width="84" height="14" rx="4" fill="#0B2E59"/>
        <circle cx="98" cy="14" r="8" fill="#FFC72C" opacity=".5"/>
        <rect x="30" y="58" width="36" height="4" rx="2" fill="#0B2E59" opacity=".3"/>
    </svg>
    <h3>{{ $title }}</h3>
    @if ($text)<p class="small">{{ $text }}</p>@endif
    {{ $slot }}
</div>
