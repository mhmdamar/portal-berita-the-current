<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $judul }} | The Current</title>

    <link rel="icon" type="image/png"
          href="{{ asset('images/logo-tc.png') }}">

    @vite(['resources/css/dashboard.css'])
</head>

<body class="dashboard-body">

<div class="dashboard-layout">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <a href="{{ route('home') }}" class="sidebar-brand">
            <img
                src="{{ asset('images/logo-tc.png') }}"
                alt="The Current"
                class="sidebar-logo-image"
            >

            <span class="sidebar-brand-text">
                THE CURRENT
                <small>EDITORIAL WORKSPACE</small>
            </span>
        </a>

        <div class="sidebar-divider"></div>

        <!-- PROFILE -->
        <div class="sidebar-profile">
            <div class="profile-avatar">
                {{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
            </div>

            <div class="profile-info">
                <strong>{{ auth()->user()->name }}</strong>
                <span>{{ ucfirst($role) }}</span>
            </div>
        </div>

        <div class="sidebar-label">MENU UTAMA</div>

        <!-- NAVIGATION -->
        <nav class="sidebar-menu">

            <a href="{{ route('dashboard') }}"
               class="menu-item active">
                <span class="menu-icon">▦</span>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('home') }}" class="menu-item">
                <span class="menu-icon">▤</span>
                <span>Lihat Berita</span>
            </a>

            @if($role === 'admin')

                <div class="sidebar-label">ADMINISTRASI</div>

                <a href="{{ route('admin.categories.index') }}"
                   class="menu-item">
                    <span class="menu-icon">▣</span>
                    <span>Kelola Kategori</span>
                </a>

                <a href="{{ route('articles.index') }}"
                   class="menu-item">
                    <span class="menu-icon">▤</span>
                    <span>Kelola Artikel</span>
                </a>

                <a href="{{ route('admin.moderation.index') }}"
                   class="menu-item">
                    <span class="menu-icon">◷</span>
                    <span>Moderasi Artikel</span>
                </a>

            @elseif($role === 'penulis')

                <div class="sidebar-label">MANAJEMEN KONTEN</div>

                <a href="{{ route('articles.index') }}"
                   class="menu-item">
                    <span class="menu-icon">▤</span>
                    <span>Artikel Saya</span>
                </a>

                <a href="{{ route('articles.create') }}"
                   class="menu-item">
                    <span class="menu-icon">＋</span>
                    <span>Tulis Artikel</span>
                </a>

            @elseif($role === 'pembaca')

                <div class="sidebar-label">AKTIVITAS</div>

                <a href="{{ route('home') }}" class="menu-item">
                    <span class="menu-icon">◉</span>
                    <span>Jelajahi Berita</span>
                </a>

            @endif

            <div class="sidebar-label">PENGATURAN</div>

            <a href="{{ route('profile.edit') }}"
               class="menu-item">
                <span class="menu-icon">⚙</span>
                <span>Edit Profil</span>
            </a>

        </nav>

        <!-- SIDEBAR BOTTOM -->
        <div class="sidebar-bottom">

            <div class="sidebar-help">
                <span class="help-icon">✦</span>
                <strong>THE CURRENT</strong>
                <p>
                    Independent digital journalism.
                    Informasi dan perspektif untuk semua.
                </p>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button type="submit" class="logout-button">
                    <span>↪</span>
                    Keluar dari Akun
                </button>
            </form>

        </div>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="dashboard-main">

        <!-- TOP HEADER -->
        <header class="dashboard-header">

            <div>
                <span class="header-label">
                    THE CURRENT / WORKSPACE
                </span>

                <h2>{{ $judul }}</h2>
            </div>

            <div class="header-right">

                <div class="header-date">
                    <span>◷</span>
                    {{ now()->format('d M Y') }}
                </div>

                <a href="{{ route('profile.edit') }}"
                   class="header-user">

                    <div class="header-avatar">
                        {{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                    </div>

                    <div>
                        <strong>{{ auth()->user()->name }}</strong>
                        <span>{{ ucfirst($role) }}</span>
                    </div>

                </a>

            </div>

        </header>

        <!-- DASHBOARD CONTENT -->
        <div class="dashboard-content">

            <!-- WELCOME BANNER -->
            <section class="welcome-banner">

                <div class="welcome-text">

                    <span class="welcome-label">
                        THE CURRENT · EDITORIAL WORKSPACE
                    </span>

                    <h1>
                        Selamat Datang,
                        {{ auth()->user()->name }}.
                    </h1>

                    <p>
                        @if($role === 'admin')
                            Kelola seluruh aktivitas editorial
                            The Current melalui dashboard administrator.
                            Pantau artikel, kategori, dan proses moderasi
                            dalam satu tempat.

                        @elseif($role === 'penulis')
                            Selamat datang di ruang editorial The Current.
                            Kelola tulisan Anda, buat artikel baru,
                            dan bagikan informasi berkualitas.

                        @else
                            Temukan berita terbaru, informasi menarik,
                            dan berbagai perspektif melalui The Current.
                        @endif
                    </p>

                    <div class="welcome-meta">
                        <span>NEWS</span>
                        <span class="welcome-dot"></span>
                        <span>INSIGHTS</span>
                        <span class="welcome-dot"></span>
                        <span>PERSPECTIVES</span>
                    </div>

                </div>

                <div class="welcome-decoration">
                    <img
                        src="{{ asset('images/logo-tc.png') }}"
                        alt=""
                        class="welcome-logo"
                    >
                </div>

            </section>

            <!-- STATISTICS -->
            <section class="statistics-section">

                <div class="content-heading">
                    <div>
                        <span class="section-kicker">
                            WORKSPACE OVERVIEW
                        </span>

                        <h3>Ringkasan Aktivitas</h3>
                    </div>

                    <span class="role-badge">
                        {{ ucfirst($role) }}
                    </span>
                </div>

                <div class="statistics-grid">

                    @php
                        $icons = [
                            'Total Artikel' => '▤',
                            'Menunggu Moderasi' => '◷',
                            'Kategori' => '▣',
                            'Pengguna' => '♙',
                            'Komentar' => '▧',
                            'Artikel Saya' => '▤',
                            'Diterbitkan' => '✓',
                            'Komentar Saya' => '▧',
                            'Berita Terbit' => '▤',
                        ];
                    @endphp

                    @foreach($stats as $label => $value)

                        <article class="stat-card">

                            <div class="stat-card-top">

                                <span class="stat-icon">
                                    {{ $icons[$label] ?? '▦' }}
                                </span>

                                <span class="stat-indicator">
                                    STATISTIK
                                </span>

                            </div>

                            <h2>{{ number_format($value) }}</h2>

                            <p>{{ $label }}</p>

                            <div class="stat-card-line"></div>

                        </article>

                    @endforeach

                </div>

            </section>

            <!-- QUICK MENU -->
            <section class="quick-menu-section">

                <div class="content-heading">
                    <div>
                        <span class="section-kicker">
                            QUICK NAVIGATION
                        </span>

                        <h3>Akses Cepat</h3>
                    </div>
                </div>

                <div class="quick-menu-grid">

                    <a href="{{ route('home') }}"
                       class="quick-card">

                        <span class="quick-icon">▤</span>

                        <div>
                            <strong>Lihat Berita</strong>
                            <p>Jelajahi berita terbaru The Current.</p>
                        </div>

                        <span class="quick-arrow">→</span>

                    </a>

                    @if($role === 'admin')

                        <a href="{{ route('admin.categories.index') }}"
                           class="quick-card">

                            <span class="quick-icon">▣</span>

                            <div>
                                <strong>Kelola Kategori</strong>
                                <p>Atur kategori dan pengelompokan berita.</p>
                            </div>

                            <span class="quick-arrow">→</span>
                        </a>

                        <a href="{{ route('articles.index') }}"
                           class="quick-card">

                            <span class="quick-icon">▤</span>

                            <div>
                                <strong>Kelola Artikel</strong>
                                <p>Kelola seluruh artikel dalam sistem.</p>
                            </div>

                            <span class="quick-arrow">→</span>
                        </a>

                        <a href="{{ route('admin.moderation.index') }}"
                           class="quick-card">

                            <span class="quick-icon">◷</span>

                            <div>
                                <strong>Moderasi Artikel</strong>
                                <p>Periksa dan moderasi artikel penulis.</p>
                            </div>

                            <span class="quick-arrow">→</span>
                        </a>

                    @elseif($role === 'penulis')

                        <a href="{{ route('articles.index') }}"
                           class="quick-card">

                            <span class="quick-icon">▤</span>

                            <div>
                                <strong>Artikel Saya</strong>
                                <p>Kelola artikel yang telah Anda tulis.</p>
                            </div>

                            <span class="quick-arrow">→</span>
                        </a>

                        <a href="{{ route('articles.create') }}"
                           class="quick-card">

                            <span class="quick-icon">＋</span>

                            <div>
                                <strong>Tulis Artikel</strong>
                                <p>Mulai menulis dan bagikan berita baru.</p>
                            </div>

                            <span class="quick-arrow">→</span>
                        </a>

                    @elseif($role === 'pembaca')

                        <a href="{{ route('home') }}"
                           class="quick-card">

                            <span class="quick-icon">◉</span>

                            <div>
                                <strong>Jelajahi Berita</strong>
                                <p>Baca berbagai berita dan informasi.</p>
                            </div>

                            <span class="quick-arrow">→</span>
                        </a>

                    @endif

                    <a href="{{ route('profile.edit') }}"
                       class="quick-card">

                        <span class="quick-icon">⚙</span>

                        <div>
                            <strong>Edit Profil</strong>
                            <p>Perbarui informasi dan pengaturan akun.</p>
                        </div>

                        <span class="quick-arrow">→</span>
                    </a>

                </div>

            </section>

            <!-- FOOTER -->
            <footer class="dashboard-footer">

                <span>
                    © {{ date('Y') }} THE CURRENT.
                    ALL RIGHTS RESERVED.
                </span>

                <span>
                    EDITORIAL MANAGEMENT SYSTEM
                </span>

            </footer>

        </div>

    </main>

</div>

</body>
</html>