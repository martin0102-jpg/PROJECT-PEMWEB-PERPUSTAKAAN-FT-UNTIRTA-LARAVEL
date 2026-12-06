<div class="toasts" id="toasts" aria-live="polite">
    @foreach (['sukses' => ['success', 'check'], 'error' => ['error', 'x'], 'penting' => ['warning', 'alert-triangle'], 'info' => ['info', 'info']] as $kunci => [$tipe, $ikon])
        @if (session($kunci))
            <div class="toast {{ $tipe }}" role="status" data-sticky="{{ $kunci === 'penting' ? '1' : '0' }}">
                <span class="t-ico"><x-icon :name="$ikon" :size="20" /></span>
                <div class="t-msg">{{ session($kunci) }}</div>
                <button type="button" class="t-x" aria-label="Tutup">&times;</button>
                <span class="t-bar"></span>
            </div>
        @endif
    @endforeach
</div>
