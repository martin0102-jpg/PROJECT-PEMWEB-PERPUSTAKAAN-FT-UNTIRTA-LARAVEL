@php
    $u = auth()->user();
    if ($u->isAdmin()) {
        $menu = [
            ['Dashboard', 'admin.dashboard', 'admin.dashboard', 'home', 0],
            ['Buku', 'admin.buku.index', 'admin.buku.*', 'book', 0],
            ['Mahasiswa', 'admin.mahasiswa.index', 'admin.mahasiswa.*', 'users', 0],
            ['Kunjungan', 'admin.kunjungan.index', 'admin.kunjungan.*', 'check-square', $navCount['kunjungan'] ?? 0],
            ['Peminjaman', 'admin.peminjaman.index', 'admin.peminjaman.*', 'arrow-down', $navCount['peminjaman'] ?? 0],
            ['Pengembalian', 'admin.pengembalian.index', 'admin.pengembalian.*', 'arrow-up', $navCount['pengembalian'] ?? 0],
            ['Peringkat', 'peringkat', 'peringkat', 'award', 0],
        ];
    } else {
        $menu = [
            ['Dashboard', 'mahasiswa.dashboard', 'mahasiswa.dashboard', 'home', 0],
            ['Buku', 'mahasiswa.buku.index', 'mahasiswa.buku.*', 'book', 0],
            ['Kunjungan', 'mahasiswa.kunjungan.index', 'mahasiswa.kunjungan.*', 'check-square', 0],
            ['Peminjaman', 'mahasiswa.peminjaman.index', 'mahasiswa.peminjaman.*', 'arrow-down', 0],
            ['Pengembalian', 'mahasiswa.pengembalian.index', 'mahasiswa.pengembalian.*', 'arrow-up', 0],
            ['Peringkat', 'peringkat', 'peringkat', 'award', 0],
        ];
    }
@endphp
<div class="sb-label">{{ $u->isAdmin() ? 'Petugas' : 'Mahasiswa' }}</div>
@foreach ($menu as [$label, $rute, $pola, $ikon, $jumlah])
    <a href="{{ route($rute) }}" data-nav="{{ $label }}" class="sb-link {{ request()->routeIs($pola) ? 'aktif' : '' }}">
        <x-icon :name="$ikon" :size="20" />{{ $label }}
        @if ($jumlah > 0)<span class="dot">{{ $jumlah }}</span>@endif
    </a>
@endforeach
<div class="sb-label">Akun</div>
<a href="{{ route('akun.edit') }}" data-nav="Akun dan ganti password" class="sb-link {{ request()->routeIs('akun.*') ? 'aktif' : '' }}"><x-icon name="key" :size="20" />Akun saya</a>
