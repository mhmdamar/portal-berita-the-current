<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | The Current</title>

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
                    THE CURRENT / MEMBER ACCESS
                </span>

                <h1>
                    Stay Informed.
                    <span>Stay Ahead.</span>
                </h1>

                <p>
                    Selamat datang kembali di The Current.
                    Temukan berita terkini, perspektif baru,
                    dan informasi yang membantu Anda
                    memahami dunia hari ini.
                </p>

                <div class="showcase-decoration">
                    <span>01</span>
                    <div></div>
                    <span>NEWS · INSIGHTS · PERSPECTIVES</span>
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
                    <span class="form-kicker">MEMBER SIGN IN</span>
                    <h2>Selamat Datang.</h2>
                    <p>Masuk untuk melanjutkan pengalaman membaca Anda.</p>
                </div>

                <!-- SESSION STATUS -->
                @if(session('status'))
                    <div class="auth-success">
                        {{ session('status') }}
                    </div>
                @endif

                <!-- VALIDATION ERRORS -->
                @if($errors->any())
                    <div class="auth-alert">
                        <strong>Login gagal.</strong>
                        <ul>
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- LOGIN FORM -->
                <form method="POST" action="{{ route('login') }}">
                    @csrf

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
                                autofocus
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
                                placeholder="Masukkan password"
                                required
                                autocomplete="current-password"
                            >
                        </div>

                        @error('password')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-options">

                        <label class="remember-option">
                            <input
                                type="checkbox"
                                name="remember"
                                value="1"
                            >
                            <span>Ingat saya</span>
                        </label>

                        @if(Route::has('password.request'))
                            <a
                                href="{{ route('password.request') }}"
                                class="forgot-link"
                            >
                                Lupa password?
                            </a>
                        @endif

                    </div>

                    <button type="submit" class="auth-submit">
                        MASUK KE AKUN
                        <span>→</span>
                    </button>

                </form>

                <div class="auth-divider">
                    <span>ATAU</span>
                </div>

                <p class="auth-switch">
                    Belum memiliki akun?
                    <a href="{{ route('register') }}">
                        Daftar sekarang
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