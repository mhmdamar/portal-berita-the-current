<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard | The Current')</title>

    <link rel="icon" type="image/png"
          href="{{ asset('images/logo-tc.png') }}">

    @vite([
        'resources/css/newsroom/workspace.css',
        'resources/js/app.js'
    ])

    @stack('styles')
</head>

<body class="nr-workspace">

    <!-- TOP NAVBAR -->
    <header class="nr-topbar">

        <div class="nr-topbar-left">

            <a href="#workspace-sidebar"
               class="nr-topbar-menu"
               aria-label="Menu navigasi">
                ☰
            </a>

            <a href="{{ route('home') }}" class="nr-topbar-brand">
                <img
                    src="{{ asset('images/logo-tc.png') }}"
                    alt="The Current"
                >
                <span>THE CURRENT</span>
            </a>

        </div>

        <div class="nr-topbar-right">

            <a href="{{ route('home') }}" class="nr-topbar-link">
                LIHAT SITUS
            </a>

            <a href="{{ route('profile.edit') }}"
               class="nr-topbar-account">

                <span class="nr-account-icon">
                    {{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                </span>

                <span class="nr-account-name">
                    {{ auth()->user()->name }}
                </span>
            </a>

            @if(in_array(auth()->user()->role, ['admin', 'penulis']))
                <a href="{{ route('articles.create') }}"
                   class="nr-topbar-action">
                    + TULIS ARTIKEL
                </a>
            @else
                <a href="{{ route('home') }}"
                   class="nr-topbar-action">
                    JELAJAHI BERITA
                </a>
            @endif

        </div>

    </header>

    <!-- WORKSPACE -->
    <div class="nr-workspace-layout">

        <!-- SIDEBAR -->
        <aside class="nr-sidebar" id="workspace-sidebar">

            <a href="{{ route('dashboard') }}"
               class="nr-sidebar-brand">

                <img
                    src="{{ asset('images/logo-tc.png') }}"
                    alt="The Current"
                    class="nr-sidebar-mark"
                >

                <span class="nr-sidebar-brand-text">
                    THE CURRENT
                    <small>EDITORIAL WORKSPACE</small>
                </span>

            </a>

            <!-- USER -->
            <div class="nr-sidebar-user">

                <div class="nr-sidebar-avatar">
                    {{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                </div>

                <div class="nr-sidebar-user-info">
                    <strong>{{ auth()->user()->name }}</strong>
                    <small>{{ ucfirst(auth()->user()->role) }}</small>
                </div>

            </div>

            <!-- NAVIGATION -->
            <nav class="nr-sidebar-nav">

                <span class="nr-sidebar-label">OVERVIEW</span>

                <a href="{{ route('dashboard') }}"
                   class="{{ request()->routeIs('dashboard', '*.dashboard') ? 'is-active' : '' }}">
                    <span class="nr-menu-icon">▦</span>
                    Dashboard
                </a>

                <a href="{{ route('home') }}">
                    <span class="nr-menu-icon">▤</span>
                    Lihat Berita
                </a>

                @if(auth()->user()->role === 'admin')

                    <span class="nr-sidebar-label">ADMINISTRATION</span>

                    <a href="{{ route('articles.index') }}"
                       class="{{ request()->routeIs('articles.*') ? 'is-active' : '' }}">
                        <span class="nr-menu-icon">▤</span>
                        Kelola Artikel
                    </a>

                    <a href="{{ route('admin.categories.index') }}"
                       class="{{ request()->routeIs('admin.categories.*') ? 'is-active' : '' }}">
                        <span class="nr-menu-icon">▣</span>
                        Kelola Kategori
                    </a>

                    <a href="{{ route('admin.moderation.index') }}"
                       class="{{ request()->routeIs('admin.moderation.*') ? 'is-active' : '' }}">
                        <span class="nr-menu-icon">◷</span>
                        Moderasi Artikel
                    </a>

                @elseif(auth()->user()->role === 'penulis')

                    <span class="nr-sidebar-label">CONTENT MANAGEMENT</span>

                    <a href="{{ route('articles.index') }}"
                       class="{{ request()->routeIs('articles.index', 'articles.edit') ? 'is-active' : '' }}">
                        <span class="nr-menu-icon">▤</span>
                        Artikel Saya
                    </a>

                    <a href="{{ route('articles.create') }}"
                       class="{{ request()->routeIs('articles.create') ? 'is-active' : '' }}">
                        <span class="nr-menu-icon">＋</span>
                        Tulis Artikel
                    </a>

                @endif

                <span class="nr-sidebar-label">ACCOUNT</span>

                <a href="{{ route('profile.edit') }}"
                   class="{{ request()->routeIs('profile.*') ? 'is-active' : '' }}">
                    <span class="nr-menu-icon">⚙</span>
                    Edit Profil
                </a>

            </nav>

            <!-- SIDEBAR FOOTER -->
            <div class="nr-sidebar-bottom">

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit">
                        <span>↪</span>
                        Keluar dari Akun
                    </button>
                </form>

                <p>© {{ date('Y') }} THE CURRENT</p>

            </div>

        </aside>

        <!-- MAIN CONTENT -->
        <div class="nr-workspace-main">

            <header class="nr-workspace-header">

                <div>
                    <span class="nr-eyebrow">
                        THE CURRENT / WORKSPACE
                    </span>

                    <h1>@yield('page-title', 'Dashboard')</h1>

                    <p class="nr-workspace-subtitle">
                        Kelola konten dan aktivitas editorial Anda.
                    </p>
                </div>

                <div class="nr-workspace-account">

                    <span class="nr-workspace-account-avatar">
                        {{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                    </span>

                    <div>
                        <strong>{{ auth()->user()->name }}</strong>
                        <small>{{ ucfirst(auth()->user()->role) }}</small>
                    </div>

                </div>

            </header>

            <main class="nr-workspace-content">
                @yield('content')
            </main>

        </div>

    </div>

    @stack('scripts')

</body>
</html>