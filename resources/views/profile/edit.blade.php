<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Pengaturan Profil | THE CURRENT</title>

    <link rel="icon" type="image/png"
          href="{{ asset('images/logo-tc.png') }}">

    @vite([
        'resources/css/app.css',
        'resources/css/profile.css',
        'resources/js/app.js'
    ])
</head>

<body class="profile-page">

    <!-- HEADER -->
    <header class="profile-header">
        <div class="profile-header-inner">

            <a href="{{ route('dashboard') }}" class="profile-brand">

                <img
                    src="{{ asset('images/logo-tc.png') }}"
                    alt="THE CURRENT"
                    class="profile-logo"
                >

                <span>THE CURRENT</span>

            </a>

            <a href="{{ route('dashboard') }}" class="profile-back">
                ← Kembali ke Dashboard
            </a>

        </div>
    </header>

    <main class="profile-container">

        <!-- BREADCRUMB -->
        <nav class="profile-breadcrumb">

            <a href="{{ route('dashboard') }}">
                Dashboard
            </a>

            <span>/</span>

            <strong>Pengaturan Profil</strong>

        </nav>

        <!-- PAGE HEADING -->
        <section class="profile-heading">

            <div>

                <span class="profile-eyebrow">
                    THE CURRENT / ACCOUNT SETTINGS
                </span>

                <h1>Pengaturan Profil</h1>

                <p>
                    Kelola informasi pribadi, keamanan password,
                    dan pengaturan akun THE CURRENT Anda.
                </p>

            </div>

            <span class="profile-role">
                <span class="role-dot"></span>
                {{ ucfirst(auth()->user()->role) }}
            </span>

        </section>

        <!-- USER PROFILE CARD -->
        <section class="profile-user-card">

            <div class="profile-avatar">
                {{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
            </div>

            <div class="profile-user-info">

                <span class="profile-user-label">
                    ACTIVE ACCOUNT
                </span>

                <h2>{{ auth()->user()->name }}</h2>

                <p>{{ auth()->user()->email }}</p>

            </div>

            <span class="profile-account-status">
                <span class="active-dot"></span>
                Aktif
            </span>

        </section>

        <!-- PROFILE SETTINGS -->
        <div class="profile-settings-grid">

            <!-- MAIN SETTINGS -->
            <div class="profile-settings-main">

                <!-- UPDATE PROFILE -->
                <section
                    class="settings-card"
                    id="informasi-profil"
                >

                    <div class="settings-card-header">

                        <span class="settings-icon">
                            ♙
                        </span>

                        <div>

                            <span class="settings-kicker">
                                PERSONAL INFORMATION
                            </span>

                            <h2>Informasi Profil</h2>

                            <p>
                                Perbarui nama dan alamat email akun.
                            </p>

                        </div>

                    </div>

                    <div class="settings-card-body">

                        @include(
                            'profile.partials.update-profile-information-form'
                        )

                    </div>

                </section>

                <!-- UPDATE PASSWORD -->
                <section
                    class="settings-card"
                    id="ubah-password"
                >

                    <div class="settings-card-header">

                        <span class="settings-icon">
                            ⚿
                        </span>

                        <div>

                            <span class="settings-kicker">
                                ACCOUNT SECURITY
                            </span>

                            <h2>Ubah Password</h2>

                            <p>
                                Perbarui password untuk menjaga
                                keamanan akun.
                            </p>

                        </div>

                    </div>

                    <div class="settings-card-body">

                        @include(
                            'profile.partials.update-password-form'
                        )

                    </div>

                </section>

                <!-- DELETE ACCOUNT -->
                <section
                    class="settings-card danger-card"
                    id="hapus-akun"
                >

                    <div class="settings-card-header">

                        <span class="settings-icon danger-icon">
                            ×
                        </span>

                        <div>

                            <span class="settings-kicker danger-kicker">
                                DANGER ZONE
                            </span>

                            <h2>Hapus Akun</h2>

                            <p>
                                Penghapusan akun bersifat permanen.
                            </p>

                        </div>

                    </div>

                    <div class="settings-card-body">

                        @include(
                            'profile.partials.delete-user-form'
                        )

                    </div>

                </section>

            </div>

            <!-- RIGHT SIDEBAR -->
            <aside class="profile-sidebar">

                <!-- SETTINGS NAVIGATION -->
                <section class="profile-side-card">

                    <span class="side-kicker">
                        QUICK NAVIGATION
                    </span>

                    <h3>Pengaturan Akun</h3>

                    <a href="#informasi-profil">

                        <span>♙</span>

                        Informasi Profil

                        <b>→</b>

                    </a>

                    <a href="#ubah-password">

                        <span>⚿</span>

                        Ubah Password

                        <b>→</b>

                    </a>

                    <a href="#hapus-akun">

                        <span>×</span>

                        Hapus Akun

                        <b>→</b>

                    </a>

                </section>

                <!-- SECURITY NOTE -->
                <section class="profile-help-card">

                    <span class="help-symbol">✦</span>

                    <span class="help-kicker">
                        SECURITY REMINDER
                    </span>

                    <h3>Keamanan Akun</h3>

                    <p>
                        Gunakan password yang kuat dan unik.
                        Jangan membagikan informasi login
                        kepada orang lain untuk menjaga
                        keamanan akun THE CURRENT.
                    </p>

                </section>

            </aside>

        </div>

        <!-- FOOTER -->
        <footer class="profile-footer">

            <span>
                © {{ date('Y') }} THE CURRENT.
                ALL RIGHTS RESERVED.
            </span>

            <span>
                ACCOUNT MANAGEMENT SYSTEM
            </span>

        </footer>

    </main>

</body>
</html>