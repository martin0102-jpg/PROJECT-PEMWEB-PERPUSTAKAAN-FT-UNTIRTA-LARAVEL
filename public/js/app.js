// ===== Interaksi Perpus FT Untirta (JavaScript murni, tanpa library) =====
(function () {
  'use strict';
  var d = document, root = d.documentElement;
  var gerakKurang = window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches;
  function $(s, c) { return (c || d).querySelector(s); }
  function $$(s, c) { return Array.prototype.slice.call((c || d).querySelectorAll(s)); }
  function icon(path) { return '<svg class="icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' + path + '</svg>'; }
  var IC = {
    success: '<polyline points="20 6 9 17 4 12"/>',
    error: '<circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/>',
    warning: '<path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/>',
    info: '<circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/>',
    eye: '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>',
    eyeOff: '<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/>',
    link: '<polyline points="9 18 15 12 9 6"/>'
  };

  // 1. Tema terang/gelap (disimpan di localStorage)
  var tema = $('#tema-toggle');
  if (tema) tema.addEventListener('click', function () {
    var t = root.dataset.theme === 'dark' ? 'light' : 'dark';
    root.dataset.theme = t;
    try { localStorage.setItem('tema', t); } catch (e) {}
  });

  // 2. Sidebar (HP) dan menu pengguna
  var sb = $('#sidebar'), ov = $('#overlay'), burger = $('#burger');
  function sidebar(buka) { if (!sb) return; sb.classList.toggle('buka', buka); ov.classList.toggle('buka', buka); }
  if (burger) burger.addEventListener('click', function () { sidebar(!sb.classList.contains('buka')); });
  if (ov) ov.addEventListener('click', function () { sidebar(false); });
  var ub = $('#user-btn'), um = $('#user-menu');
  function tutupUser() { if (um) { um.classList.remove('buka'); ub.setAttribute('aria-expanded', 'false'); } }
  if (ub && um) {
    ub.addEventListener('click', function (e) { e.stopPropagation(); ub.setAttribute('aria-expanded', um.classList.toggle('buka')); });
    d.addEventListener('click', function (e) { if (!um.contains(e.target)) tutupUser(); });
  }

  // 3. Toast notifikasi (pesan dari server dan fungsi window.toast)
  var wadah = $('#toasts');
  function tutupToast(t) { t.classList.add('out'); setTimeout(function () { t.remove(); }, 350); }
  function pasangToast(t) {
    var x = $('.t-x', t); if (x) x.addEventListener('click', function () { tutupToast(t); });
    if (t.dataset.sticky !== '1') setTimeout(function () { if (t.isConnected) tutupToast(t); }, 6000);
    else { var bar = $('.t-bar', t); if (bar) bar.remove(); }
  }
  $$('.toast').forEach(pasangToast);
  window.toast = function (pesan, jenis) {
    if (!wadah) return;
    jenis = jenis || 'info';
    var t = d.createElement('div'); t.className = 'toast ' + jenis; t.setAttribute('role', 'status');
    t.innerHTML = '<span class="t-ico">' + icon(IC[jenis] || IC.info) + '</span><div class="t-msg"></div><button type="button" class="t-x" aria-label="Tutup">&times;</button><span class="t-bar"></span>';
    $('.t-msg', t).textContent = pesan; wadah.appendChild(t); pasangToast(t);
  };

  // 4. Dialog konfirmasi (pengganti confirm() bawaan browser)
  var mk = $('#modal-konfirmasi'), formTertunda = null;
  function bukaKonfirmasi(f) {
    $('#kf-judul').textContent = f.dataset.confirmTitle || 'Konfirmasi';
    $('#kf-pesan').textContent = f.dataset.confirm;
    var ya = $('#kf-ya'); ya.textContent = f.dataset.confirmYes || 'Ya, lanjutkan';
    ya.className = 'btn ' + (f.dataset.confirmDanger ? 'btn-danger' : '');
    formTertunda = f; mk.classList.add('buka'); ya.focus();
  }
  function tutupKonfirmasi() { if (mk) mk.classList.remove('buka'); formTertunda = null; }
  if (mk) {
    $('#kf-batal').addEventListener('click', tutupKonfirmasi);
    mk.addEventListener('click', function (e) { if (e.target === mk) tutupKonfirmasi(); });
    $('#kf-ya').addEventListener('click', function () {
      var f = formTertunda; tutupKonfirmasi();
      if (f) { f.dataset.confirmed = '1'; if (f.requestSubmit) f.requestSubmit(); else f.submit(); }
    });
  }
  d.addEventListener('submit', function (e) {
    var f = e.target;
    if (f.dataset && f.dataset.confirm && f.dataset.confirmed !== '1') { e.preventDefault(); bukaKonfirmasi(f); }
  }, true);

  // 5. Cegah klik ganda: tombol kirim dinonaktifkan + spinner
  d.addEventListener('submit', function (e) {
    if (e.defaultPrevented) return;
    var f = e.target; if (f.dataset && f.dataset.confirmed) delete f.dataset.confirmed;
    if (f.hasAttribute('data-no-loading')) return;
    var b = e.submitter || $('button[type=submit]', f);
    if (b) setTimeout(function () { b.disabled = true; b.classList.add('loading'); }, 0);
  });
  window.addEventListener('pageshow', function () { $$('button.loading').forEach(function (b) { b.disabled = false; b.classList.remove('loading'); }); });

  // 6. Efek riak pada tombol
  d.addEventListener('pointerdown', function (e) {
    var b = e.target.closest ? e.target.closest('.btn') : null;
    if (!b || gerakKurang || b.disabled) return;
    var r = b.getBoundingClientRect(), s = Math.max(r.width, r.height), el = d.createElement('span');
    el.className = 'ripple'; el.style.cssText = 'width:' + s + 'px;height:' + s + 'px;left:' + (e.clientX - r.left - s / 2) + 'px;top:' + (e.clientY - r.top - s / 2) + 'px';
    b.appendChild(el); setTimeout(function () { el.remove(); }, 650);
  });

  // 7. Muncul saat di-scroll, hitung naik, progress, grafik, podium
  function animasi(el) {
    if (el.dataset.count !== undefined) {
      var n = parseInt(el.dataset.count, 10) || 0, mulai = null;
      if (gerakKurang || n === 0) { el.textContent = n.toLocaleString('id-ID'); }
      else (function langkah(t) {
        if (mulai === null) mulai = t; var p = Math.min((t - mulai) / 1000, 1), e = 1 - Math.pow(1 - p, 3);
        el.textContent = Math.round(n * e).toLocaleString('id-ID'); if (p < 1) requestAnimationFrame(langkah);
      })(performance.now());
    }
    if (el.dataset.h !== undefined) setTimeout(function () { el.style[el.dataset.prop || 'height'] = el.dataset.h; }, parseInt(el.dataset.delay || '0', 10));
    if (el.dataset.progress !== undefined) setTimeout(function () { el.style.width = el.dataset.progress + '%'; }, 150);
  }
  var animEls = $$('[data-count],[data-h],[data-progress],.reveal');
  if ('IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (es) {
      es.forEach(function (en) { if (en.isIntersecting) { var el = en.target; el.classList.add('tampil'); animasi(el); io.unobserve(el); } });
    }, { threshold: .15 });
    animEls.forEach(function (el) { io.observe(el); });
  } else animEls.forEach(function (el) { el.classList.add('tampil'); animasi(el); });

  // 8. Label tabel otomatis (tabel menjadi kartu di layar kecil)
  $$('table.tbl').forEach(function (t) {
    var h = $$('thead th', t).map(function (th) { return th.textContent.trim(); });
    $$('tbody tr', t).forEach(function (tr) { $$('td', tr).forEach(function (td, i) { if (h[i] && !td.hasAttribute('colspan')) td.setAttribute('data-label', h[i]); }); });
  });

  // 9. Pilihan (select) yang langsung mengirim form
  $$('select[data-auto-submit]').forEach(function (s) { s.addEventListener('change', function () { s.form.submit(); }); });

  // 10. Password: tombol lihat/sembunyi dan indikator kekuatan
  $$('input[type=password]').forEach(function (inp) {
    var w = d.createElement('div'); w.className = 'pw'; inp.parentNode.insertBefore(w, inp); w.appendChild(inp);
    var b = d.createElement('button'); b.type = 'button'; b.className = 'pw-toggle'; b.setAttribute('aria-label', 'Lihat password'); b.innerHTML = icon(IC.eye);
    b.addEventListener('click', function () { var t = inp.type === 'password'; inp.type = t ? 'text' : 'password'; b.innerHTML = icon(t ? IC.eyeOff : IC.eye); });
    w.appendChild(b);
    if (inp.hasAttribute('data-strength')) {
      var m = d.createElement('div'); m.className = 'strength'; m.innerHTML = '<i></i>';
      var l = d.createElement('div'); l.className = 'strength-label'; w.parentNode.appendChild(m); w.parentNode.appendChild(l);
      inp.addEventListener('input', function () {
        var v = inp.value, s = 0; if (v.length >= 6) s++; if (v.length >= 10) s++; if (/[a-z]/.test(v) && /[A-Z]/.test(v)) s++; if (/\d/.test(v)) s++; if (/[^A-Za-z0-9]/.test(v)) s++;
        var info = [['0%', 'transparent', ''], ['25%', '#C2362B', 'Lemah'], ['45%', '#E58A1F', 'Cukup'], ['70%', '#E9B011', 'Baik'], ['88%', '#5BB369', 'Kuat'], ['100%', '#12805C', 'Sangat kuat']][v ? Math.max(1, s) : 0];
        var i = $('i', m); i.style.width = info[0]; i.style.background = info[1]; l.textContent = info[2] ? 'Kekuatan password: ' + info[2] : '';
      });
    }
  });

  // 11. Cari langsung + filter "tersedia saja" pada katalog
  var cari = $('input[data-filter]');
  function terapkanFilter() {
    var sel = cari ? cari.dataset.filter : null; if (!sel) return;
    var q = cari.value.toLowerCase(), tersedia = $('[data-toggle-tersedia].aktif'), n = 0;
    $$(sel).forEach(function (el) {
      var ok = el.textContent.toLowerCase().indexOf(q) > -1 && (!tersedia || el.dataset.stok !== '0');
      el.style.display = ok ? '' : 'none'; if (ok) n++;
    });
    var kosong = $('#hasil-kosong'); if (kosong) kosong.style.display = n ? 'none' : '';
  }
  if (cari) cari.addEventListener('input', terapkanFilter);
  $$('[data-toggle-tersedia]').forEach(function (c) { c.addEventListener('click', function () { c.classList.toggle('aktif'); terapkanFilter(); }); });

  // 12. Detail buku (modal) dengan tombol Pinjam
  var mb = $('#modal-buku');
  function bukaBuku(c) {
    var ds = c.dataset, cover = $('#bk-cover');
    cover.innerHTML = ds.cover ? '<img src="' + ds.cover + '" alt="">' : (ds.inisial || '?');
    $('#bk-judul').textContent = ds.judul; $('#bk-penulis').textContent = ds.penulis;
    $('#bk-meta').textContent = [ds.penerbit, ds.tahun, ds.isbn ? 'ISBN ' + ds.isbn : ''].filter(Boolean).join(' \u00B7 ');
    var stok = parseInt(ds.stok, 10), tag = $('#bk-stok');
    tag.className = 'badge ' + (stok > 0 ? 'badge-ok' : 'badge-bad'); tag.textContent = stok > 0 ? 'Stok tersedia: ' + stok : 'Stok habis';
    $('#bk-id').value = ds.id; $('#bk-pinjam').disabled = stok < 1; mb.classList.add('buka');
  }
  if (mb) {
    $$('[data-book]').forEach(function (c) {
      c.addEventListener('click', function () { bukaBuku(c); });
      c.addEventListener('keydown', function (e) { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); bukaBuku(c); } });
    });
    $$('[data-tutup-buku]').forEach(function (x) { x.addEventListener('click', function () { mb.classList.remove('buka'); }); });
    mb.addEventListener('click', function (e) { if (e.target === mb) mb.classList.remove('buka'); });
  }

  // 13. Unggah cover: seret-lepas dan pratinjau
  $$('.dropzone').forEach(function (z) {
    var f = $('input[type=file]', z), teks = $('.dz-teks', z);
    ['dragenter', 'dragover'].forEach(function (ev) { z.addEventListener(ev, function () { z.classList.add('drag'); }); });
    ['dragleave', 'drop'].forEach(function (ev) { z.addEventListener(ev, function () { z.classList.remove('drag'); }); });
    f.addEventListener('change', function () {
      var file = f.files[0]; if (!file) return;
      if (file.size > 2 * 1024 * 1024) { window.toast('Ukuran cover maksimal 2 MB.', 'error'); f.value = ''; return; }
      var img = $('.dz-preview', z) || d.createElement('img'); img.className = 'dz-preview'; img.alt = 'Pratinjau cover';
      img.src = URL.createObjectURL(file); if (!img.parentNode) z.insertBefore(img, z.firstChild);
      if (teks) teks.textContent = file.name;
    });
  });

  // 14. Palet perintah (Ctrl+K atau /): lompat cepat ke halaman mana pun
  var mp = $('#modal-palet');
  if (mp) {
    var pi = $('#pal-input'), pl = $('#pal-list'), sel = 0, items = [];
    var tautan = $$('[data-nav]').map(function (a) { return { t: a.dataset.nav, h: a.getAttribute('href') }; });
    function gambar() {
      var q = pi.value.toLowerCase(); items = tautan.filter(function (x) { return x.t.toLowerCase().indexOf(q) > -1; });
      sel = Math.min(sel, Math.max(items.length - 1, 0));
      pl.innerHTML = items.length ? items.map(function (x, i) { return '<li><a href="' + x.h + '" class="' + (i === sel ? 'sel' : '') + '">' + icon(IC.link) + x.t + '</a></li>'; }).join('') : '<li class="empty small">Tidak ada hasil</li>';
    }
    function palet(buka) { mp.classList.toggle('buka', buka); if (buka) { pi.value = ''; sel = 0; gambar(); pi.focus(); } }
    var pb = $('#palette-btn'); if (pb) pb.addEventListener('click', function () { palet(true); });
    mp.addEventListener('click', function (e) { if (e.target === mp) palet(false); });
    pi.addEventListener('input', function () { sel = 0; gambar(); });
    pi.addEventListener('keydown', function (e) {
      if (e.key === 'ArrowDown') { e.preventDefault(); sel = Math.min(sel + 1, items.length - 1); gambar(); }
      else if (e.key === 'ArrowUp') { e.preventDefault(); sel = Math.max(sel - 1, 0); gambar(); }
      else if (e.key === 'Enter' && items[sel]) { location.href = items[sel].h; }
    });
    d.addEventListener('keydown', function (e) {
      var tag = (e.target.tagName || '').toLowerCase(), mengetik = tag === 'input' || tag === 'textarea' || tag === 'select';
      if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') { e.preventDefault(); palet(!mp.classList.contains('buka')); }
      else if (e.key === '/' && !mengetik) { e.preventDefault(); palet(true); }
    });
  }

  // 15. Esc menutup dialog dan sidebar
  d.addEventListener('keydown', function (e) {
    if (e.key !== 'Escape') return;
    $$('.modal.buka').forEach(function (m) { m.classList.remove('buka'); }); formTertunda = null; sidebar(false); tutupUser();
  });

  // 16. Konfeti untuk pengunjung terbaik (sekali per sesi per bulan)
  var kf = $('[data-confetti]');
  if (kf && !gerakKurang) {
    var kunci = 'konfeti-' + kf.dataset.confetti, sudah = false;
    try { sudah = sessionStorage.getItem(kunci); sessionStorage.setItem(kunci, '1'); } catch (e) {}
    if (!sudah) {
      var cv = d.createElement('canvas'); cv.className = 'confetti'; d.body.appendChild(cv);
      var cx = cv.getContext('2d'), W = cv.width = innerWidth, H = cv.height = innerHeight, warna = ['#FFC72C', '#0B2E59', '#ffffff', '#1b5da6', '#FFD95E'];
      var p = Array.from({ length: 130 }, function () { return { x: W / 2 + (Math.random() - .5) * 200, y: H * .35, vx: (Math.random() - .5) * 14, vy: Math.random() * -12 - 3, s: Math.random() * 8 + 4, c: warna[(Math.random() * warna.length) | 0], r: Math.random() * 6 }; });
      var t0 = performance.now();
      (function gerak(t) {
        cx.clearRect(0, 0, W, H);
        p.forEach(function (q) { q.vy += .35; q.x += q.vx; q.y += q.vy; q.r += .2; cx.save(); cx.translate(q.x, q.y); cx.rotate(q.r); cx.fillStyle = q.c; cx.fillRect(-q.s / 2, -q.s / 2, q.s, q.s * .6); cx.restore(); });
        if (t - t0 < 2800) requestAnimationFrame(gerak); else cv.remove();
      })(t0);
    }
  }
})();
