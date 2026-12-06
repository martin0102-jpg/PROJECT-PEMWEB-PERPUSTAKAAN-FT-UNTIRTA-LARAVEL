<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    @include('partials.head')
    <title>@yield('title', 'Dashboard') - Perpus FT Untirta</title>
</head>
<body>
<div class="shell">
    <aside class="sidebar" id="sidebar" aria-label="Menu utama">
        <a class="sb-brand" href="{{ route('dashboard') }}">
            <span class="logo"><x-icon name="book" :size="22" /></span><span>Perpus FT Untirta</span>
        </a>
        <nav class="sb-nav">@include('partials.nav')</nav>
        <div class="sb-foot">Tekan <span class="kbd">Ctrl</span> + <span class="kbd">K</span> untuk pindah halaman dengan cepat.</div>
    </aside>
    <div class="overlay" id="overlay"></div>

    <div class="main">
        <header class="topbar">
            <div class="tb-left">
                <button class="icon-btn burger" id="burger" type="button" aria-label="Buka menu"><x-icon name="menu" :size="22" /></button>
                <button class="palette-btn" id="palette-btn" type="button"><x-icon name="search" :size="18" /><span class="t">Cari halaman</span> <span class="kbd">Ctrl K</span></button>
            </div>
            <div class="tb-right">
                <button class="icon-btn" id="tema-toggle" type="button" aria-label="Ganti tema terang atau gelap">
                    <x-icon name="moon" class="ic-moon" :size="20" /><x-icon name="sun" class="ic-sun" :size="20" />
                </button>
                <div class="user">
                    <button class="user-chip" id="user-btn" type="button" aria-haspopup="true" aria-expanded="false">
                        <span class="avatar">{{ auth()->user()->inisial() }}</span>
                        <span class="small"><b>{{ \Illuminate\Support\Str::limit(auth()->user()->nama, 18) }}</b></span>
                    </button>
                    <div class="dropdown" id="user-menu">
                        <div class="info"><b>{{ auth()->user()->nama }}</b>{{ auth()->user()->username }} &middot; {{ auth()->user()->role }}</div>
                        <a href="{{ route('akun.edit') }}"><x-icon name="key" :size="18" />Akun dan ganti password</a>
                        <form method="POST" action="{{ route('logout') }}" data-no-loading>
                            @csrf
                            <button type="submit"><x-icon name="log-out" :size="18" />Keluar</button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <main class="content" id="konten">@yield('content')</main>
        <footer class="footer-app">&copy; {{ date('Y') }} Perpus FT Untirta &middot; Dibuat dengan Laravel</footer>
    </div>
</div>

@include('partials.toasts')
@include('partials.modals')
@stack('modals')
<script src="{{ asset('js/app.js') }}?v={{ @filemtime(public_path('js/app.js')) }}" defer></script>
</body>
</html>
