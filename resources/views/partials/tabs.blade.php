<div class="tabs" role="tablist">
    <a class="tab {{ $aktif === null ? 'aktif' : '' }}" href="{{ request()->fullUrlWithQuery(['status' => null, 'page' => null]) }}">Semua</a>
    @foreach ($tabs as $nilai => [$label, $jumlah])
        <a class="tab {{ $aktif === $nilai ? 'aktif' : '' }}" href="{{ request()->fullUrlWithQuery(['status' => $nilai, 'page' => null]) }}">{{ $label }}<span class="count">{{ $jumlah }}</span></a>
    @endforeach
</div>
