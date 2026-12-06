@extends('layouts.guest')
@section('title', 'Beranda')

@section('content')
<section class="hero">
    <span class="blob b1"></span><span class="blob b2"></span><span class="blob b3"></span>
    <div class="hero-inner">
        <div>
            <span class="chip-top"><x-icon name="book" :size="16" /> Perpustakaan Fakultas Teknik</span>
            <h1>Pinjam buku tanpa antre di <em>Perpus FT Untirta</em></h1>
            <p>Lihat stok buku, isi kunjungan, ajukan pinjam dan kembali, semuanya dari satu portal yang cepat dan mudah dipakai.</p>
            <div class="hero-actions">
                <a class="btn btn-lg" href="{{ route('login') }}">Masuk sekarang <x-icon name="arrow-right" :size="18" /></a>
                <a class="btn btn-lg btn-ghost" href="{{ route('register') }}">Daftar akun</a>
            </div>
        </div>
        <div class="hero-visual" aria-hidden="true">
            <div class="float-card fc1"><span class="stat-ico"><x-icon name="book" :size="22" /></span><div><b>Atomic Habits</b><small>Stok tersedia: 6</small></div></div>
            <div class="float-card fc2"><span class="stat-ico ok"><x-icon name="check" :size="22" /></span><div><b>Peminjaman disetujui</b><small>Jatuh tempo 7 hari</small></div></div>
            <div class="float-card fc3"><span class="stat-ico info"><x-icon name="award" :size="22" /></span><div><b>Pengunjung terbaik</b><small>Peringkat bulan ini</small></div></div>
        </div>
    </div>
</section>

<div class="stats-strip reveal">
    <div><b data-count="{{ $jumlahBuku }}">0</b><span>Judul buku</span></div>
    <div><b data-count="{{ $jumlahMahasiswa }}">0</b><span>Mahasiswa terdaftar</span></div>
    <div><b data-count="{{ $jumlahKunjungan }}">0</b><span>Kunjungan terverifikasi</span></div>
</div>

<section class="section" id="fitur">
    <div class="section-head reveal">
        <span class="eyebrow">Fitur</span>
        <h2>Semua kebutuhan perpustakaan ada di sini</h2>
        <p>Dirancang agar mahasiswa dan petugas bekerja lebih cepat dan lebih rapi.</p>
    </div>
    <div class="grid-3">
        @php
            $fitur = [
                ['book', 'Katalog bergambar', 'Cari buku, lihat cover, dan cek stok secara langsung sebelum datang.'],
                ['check-square', 'Kunjungan online', 'Catat kunjungan dengan satu klik. NIM dan tanggal terisi otomatis.'],
                ['arrow-down', 'Pinjam dan kembalikan', 'Ajukan peminjaman dan pengembalian, lalu pantau statusnya kapan saja.'],
                ['clock', 'Jatuh tempo transparan', 'Sisa waktu pinjam dan denda keterlambatan terlihat jelas.'],
                ['award', 'Peringkat pengunjung', 'Pengunjung paling rajin tiap bulan mendapat apresiasi.'],
                ['shield', 'Aman dan terjaga', 'Password terenkripsi, akses dibatasi per peran, dan data selalu konsisten.'],
            ];
        @endphp
        @foreach ($fitur as $i => [$ikon, $judul, $isi])
            <div class="feature reveal" style="--i: {{ $i }}">
                <span class="stat-ico"><x-icon :name="$ikon" :size="26" /></span>
                <h3>{{ $judul }}</h3>
                <p>{{ $isi }}</p>
            </div>
        @endforeach
    </div>
</section>

<section class="section" id="alur">
    <div class="section-head reveal">
        <span class="eyebrow">Alur</span>
        <h2>Cara menggunakan</h2>
        <p>Hanya empat langkah sederhana.</p>
    </div>
    <div class="steps">
        @foreach ([['Daftar dan masuk', 'Buat akun dengan NIM, lalu masuk.'], ['Isi kunjungan', 'Petugas memverifikasi kunjungan Anda.'], ['Ajukan pinjam', 'Pilih buku, tunggu persetujuan petugas.'], ['Kembalikan', 'Ajukan pengembalian setelah selesai membaca.']] as $i => [$judul, $isi])
            <div class="step reveal" style="--i: {{ $i }}"><div class="no">{{ $i + 1 }}</div><h3>{{ $judul }}</h3><p>{{ $isi }}</p></div>
        @endforeach
    </div>
</section>

@if ($bukuTerbaru->isNotEmpty())
<section class="section">
    <div class="section-head reveal">
        <span class="eyebrow">Koleksi</span>
        <h2>Buku terbaru</h2>
        <p>{{ $jumlahBuku }} judul buku tersedia untuk dipinjam.</p>
    </div>
    <div class="book-grid">
        @foreach ($bukuTerbaru as $i => $b)
            <div class="book-card reveal" style="--i: {{ $i }}; cursor: default">
                <div class="cover">
                    @if ($b->gambar_url)<img src="{{ $b->gambar_url }}" alt="Cover {{ $b->judul }}" loading="lazy">@else{{ $b->inisial() }}@endif
                    <span class="stok-tag badge {{ $b->stok > 0 ? 'badge-ok' : 'badge-bad' }}">{{ $b->stok > 0 ? 'Stok '.$b->stok : 'Habis' }}</span>
                </div>
                <div class="book-info"><h3>{{ $b->judul }}</h3><span class="pen">{{ $b->penulis }} &middot; {{ $b->tahun }}</span></div>
            </div>
        @endforeach
    </div>
</section>
@endif

<section class="cta reveal">
    <div class="cta-box">
        <div><h2>Siap meminjam buku?</h2><p>Buat akun gratis dan mulai dalam hitungan menit.</p></div>
        <a class="btn btn-lg" href="{{ route('register') }}">Daftar sekarang <x-icon name="arrow-right" :size="18" /></a>
    </div>
</section>

<footer class="g-footer">
    <div class="g-footer-in">
        <div><h4>Perpus FT Untirta</h4><p>Portal perpustakaan Fakultas Teknik: lihat buku, isi kunjungan, pinjam, dan kembalikan dengan mudah.</p></div>
        <div><h4>Menu</h4><a href="{{ route('login') }}">Masuk</a><a href="{{ route('register') }}">Daftar akun</a></div>
        <div><h4>Informasi</h4><a href="#fitur">Fitur</a><a href="#alur">Alur penggunaan</a></div>
    </div>
    <div class="copy">&copy; {{ date('Y') }} Perpus FT Untirta &middot; Project Pemrograman Website (Laravel)</div>
</footer>
@endsection
