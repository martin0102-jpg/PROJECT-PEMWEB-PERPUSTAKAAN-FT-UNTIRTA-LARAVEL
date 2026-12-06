@props(['href' => '#', 'icon', 'label', 'value', 'tone' => ''])
<a href="{{ $href }}" class="stat reveal">
    <span class="stat-ico {{ $tone }}"><x-icon :name="$icon" :size="24" /></span>
    <span><b data-count="{{ $value }}">0</b><span class="l">{{ $label }}</span></span>
</a>
