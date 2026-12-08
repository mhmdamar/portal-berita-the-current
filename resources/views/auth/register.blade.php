<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register | The Current</title>

    <link rel="icon" type="image/png"
          href="{{ asset('images/logo-tc.png') }}">

    @vite([
        'resources/css/app.css',
        'resources/css/auth.css',
        'resources/js/app.js'
    ])
</head>

<body class="auth-body">

    <main class="auth-wrapper">

        <!-- LEFT PANEL -->
        <section class="auth-showcase">

            <a href="{{ route('home') }}" class="auth-brand">
                <img
                    src="{{ asset('images/logo-tc.png') }}"
                    alt="The Current"
                    class="auth-brand-logo"
                >

                <span class="auth-brand-name">
                    THE CURRENT
                    <small>INDEPENDENT DIGITAL JOURNAL</small>
                </span>
            </a>

            <div class="showcase-content">

                <span class="showcase-label">
                    THE CURRENT / JOIN OUR COMMUNITY
                </span>

                <h1>
                    Discover More.
                    <span>Know More.</span>
                </h1>

                <p>
                    Bergabunglah dengan The Current
                    untuk mendapatkan akses ke berbagai
                    berita, informasi terkini, dan
                    perspektif yang lebih luas.
                </p>

                <div class="showcase-decoration">
                    <span>02</span>
                    <div></div>
                    <span>CREATE YOUR ACCOUNT</span>
                </div>

            </div>

            <div class="showcase-footer">
                © {{ date('Y') }} THE CURRENT.
                ALL RIGHTS RESERVED.
            </div>

        </section>

        <!-- RIGHT PANEL -->
        <section class="auth-form-section">

            <div class="auth-form-container">

                <a href="{{ route('home') }}" class="mobile-brand">
                    <img
                        src="{{ asset('images/logo-tc.png') }}"
                        alt="The Current"
                        class="auth-brand-logo"
                    >
                    <span>THE CURRENT</span>
                </a>

                <div class="auth-heading">
                    <span class="form-kicker">BECOME A MEMBER</span>
                    <h2>Bergabung Bersama Kami.</h2>
                    <p>Buat akun untuk mulai menjelajahi The Current.</p>
                </div>

                <!-- VALIDATION ERRORS -->
                @if($errors->any())
                    <div class="auth-alert">
                        <strong>Pendaftaran gagal.</strong>
                        <ul>
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- REGISTER FORM -->
                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <div class="form-group">
                        <label for="name">NAMA LENGKAP</label>

                        <div class="input-wrapper">
                            <input
                                type="text"
                                id="name"
                                name="name"
                                value="{{ old('name') }}"
                                placeholder="Masukkan nama lengkap"
                                required
                                autofocus
                                autocomplete="name"
                            >
                        </div>

                        @error('name')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="email">ALAMAT EMAIL</label>

                        <div class="input-wrapper">
                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email') }}"
                                placeholder="nama@email.com"
                                required
                                autocomplete="username"
                            >
                        </div>

                        @error('email')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password">PASSWORD</label>

                        <div class="input-wrapper">
                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Buat password"
                                required
                                autocomplete="new-password"
                            >
                        </div>

                        @error('password')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation">
                            KONFIRMASI PASSWORD
                        </label>

                        <div class="input-wrapper">
                            <input
                                type="password"
                                id="password_confirmation"
                                name="password_confirmation"
                                placeholder="Ulangi password"
                                required
                                autocomplete="new-password"
                            >
                        </div>

                        @error('password_confirmation')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" class="auth-submit">
                        BUAT AKUN SEKARANG
                        <span>→</span>
                    </button>

                </form>

                <div class="auth-divider">
                    <span>ATAU</span>
                </div>

                <p class="auth-switch">
                    Sudah memiliki akun?
                    <a href="{{ route('login') }}">
                        Masuk di sini
                    </a>
                </p>

                <a href="{{ route('home') }}" class="back-home">
                    ← Kembali ke halaman utama
                </a>

            </div>

        </section>

    </main>

</body>
</html>