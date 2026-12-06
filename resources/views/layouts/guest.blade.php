<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    @include('partials.head')
    <title>@yield('title', 'Beranda') - Perpus FT Untirta</title>
</head>
<body>
<header class="g-nav">
    <div class="g-nav-inner">
        <a class="g-brand" href="{{ route('home') }}"><span class="logo"><x-icon name="book" :size="22" /></span><span>Perpus FT Untirta</span></a>
        <nav class="g-links" aria-label="Menu">
            <a href="{{ route('home') }}">Beranda</a>
            <a href="{{ route('home') }}#fitur">Fitur</a>
            <a href="{{ route('home') }}#alur">Alur</a>
        </nav>
        <div class="g-actions">
            <button class="icon-btn" id="tema-toggle" type="button" aria-label="Ganti tema" style="background:transparent;border-color:rgba(255,255,255,.3);color:#fff">
                <x-icon name="moon" class="ic-moon" :size="20" /><x-icon name="sun" class="ic-sun" :size="20" />
            </button>
            <a class="btn btn-ghost btn-sm" href="{{ route('login') }}">Masuk</a>
            <a class="btn btn-sm" href="{{ route('register') }}">Daftar</a>
        </div>
    </div>
</header>

@yield('content')

@include('partials.toasts')
<script src="{{ asset('js/app.js') }}?v={{ @filemtime(public_path('js/app.js')) }}" defer></script>
</body>
</html>
