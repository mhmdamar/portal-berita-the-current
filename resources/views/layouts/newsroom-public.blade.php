<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Portal Berita')</title>

    <link rel="icon" type="image/png" href="{{ asset('images/logo-tc.png') }}?v=2">
    <link rel="shortcut icon" href="{{ asset('images/logo-tc.png') }}?v=2">

    @vite(['resources/css/newsroom/public.css'])

    @stack('styles')
</head>

<body class="nr-public">

    <!-- HEADER -->
    
<header class="nr-public-header">
    <div class="nr-container nr-public-nav">

        {{-- BAGIAN KIRI --}}
        <div class="nr-nav-left">
            <a href="{{ route('home') }}" class="nr-nav-menu">
                <span>☰</span>
                <span>MENU</span>
            </a>

            <a href="{{ route('home') }}" class="nr-nav-brand">
                <img
                    src="{{ asset('images/logo-tc.png') }}"
                    alt="The Current"
                    class="current-navbar-logo"
                >
            </a>
        </div>

        {{-- BAGIAN KANAN --}}
        <div class="nr-nav-right">

            
<form action="{{ route('home') }}" method="GET" class="nr-search-form" role="search">
    <input
        type="search"
        name="search"
        class="nr-search-input"
        placeholder="Cari berita prabowo"
        aria-label="Cari berita"
        value="{{ request('search') }}"
    >

    <button type="submit" class="nr-search-button" aria-label="Cari berita">
        <svg xmlns="http://www.w3.org/2000/svg"
             width="20" height="20"
             viewBox="0 0 24 24"
             fill="none"
             stroke="currentColor"
             stroke-width="2.2"
             stroke-linecap="round"
             stroke-linejoin="round">
            <circle cx="11" cy="11" r="7"></circle>
            <path d="m20 20-4-4"></path>
        </svg>
    </button>
</form>

            @auth
                <a href="{{ route('dashboard') }}" class="nr-nav-login">
                    DASHBOARD
                </a>
            @else
                <a href="{{ route('login') }}" class="nr-nav-login">
                    LOG IN
                </a>
            @endauth

            <a href="{{ route('home') }}" class="nr-nav-subscribe">
                BACA BERITA
            </a>

            @guest
                <a href="{{ route('register') }}" class="nr-nav-icon" title="Daftar akun">
                    ♙
                </a>
            @endguest

        </div>
    </div>
</header>

    <!-- KONTEN HALAMAN -->
    <main id="main-content">
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer class="nr-public-footer">
        <div class="nr-container nr-footer-inner">

            <div>
                <strong>THE CURRENT</strong>

                <p>
                    Informasi, wawasan, dan cerita
                    untuk pembaca.
                </p>
            </div>

            <div class="nr-footer-right">
                <a href="{{ route('home') }}">
                    Beranda
                </a>

                <span>
                    © {{ date('Y') }} The Current 
                </span>
            </div>

        </div>
    </footer>

    @stack('scripts')

</body>
</html>