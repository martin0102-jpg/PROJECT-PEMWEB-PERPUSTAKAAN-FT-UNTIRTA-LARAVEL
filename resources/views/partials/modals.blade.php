{{-- Dialog konfirmasi (dipakai form dengan atribut data-confirm) --}}
<div class="modal" id="modal-konfirmasi" role="dialog" aria-modal="true" aria-labelledby="kf-judul">
    <div class="modal-box">
        <div class="modal-body">
            <div class="modal-ico"><x-icon name="alert-triangle" :size="26" /></div>
            <h2 id="kf-judul">Konfirmasi</h2>
            <p id="kf-pesan" class="muted"></p>
        </div>
        <div class="modal-foot">
            <button type="button" class="btn btn-ghost" id="kf-batal">Batal</button>
            <button type="button" class="btn" id="kf-ya">Ya, lanjutkan</button>
        </div>
    </div>
</div>

{{-- Palet perintah (Ctrl+K) --}}
<div class="modal palette" id="modal-palet" role="dialog" aria-modal="true" aria-label="Cari cepat">
    <div class="modal-box">
        <input id="pal-input" class="pal-input" placeholder="Ketik untuk melompat ke halaman..." autocomplete="off">
        <ul class="pal-list" id="pal-list"></ul>
    </div>
</div>
