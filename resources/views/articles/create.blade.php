<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Tulis Artikel | THE CURRENT</title>

    <link rel="icon" type="image/png"
          href="{{ asset('images/logo-tc.png') }}">

    @vite([
        'resources/css/app.css',
        'resources/css/article-editor.css',
        'resources/js/app.js'
    ])
</head>

<body class="article-editor-page">

    <!-- HEADER -->
    <header class="editor-header">
        <div class="editor-header-inner">

            <a href="{{ route('dashboard') }}" class="editor-brand">
                <img
                    src="{{ asset('images/logo-tc.png') }}"
                    alt="THE CURRENT"
                    class="editor-logo"
                >

                <span>THE CURRENT</span>
            </a>

            <a href="{{ route('articles.index') }}" class="header-back">
                ← Kembali ke Daftar Artikel
            </a>

        </div>
    </header>

    <main class="editor-container">

        <!-- PAGE HEADING -->
        <section class="editor-page-heading">

            <div>
                <span class="editor-eyebrow">
                    THE CURRENT / EDITORIAL WORKSPACE
                </span>

                <h1>Tulis Artikel Baru</h1>

                <p>
                    Tuangkan informasi dan gagasan menarik
                    melalui ruang editorial THE CURRENT.
                </p>
            </div>

            <div class="editor-role">
                <span class="role-dot"></span>
                {{ ucfirst(auth()->user()->role) }}
            </div>

        </section>

        <!-- BREADCRUMB -->
        <nav class="editor-breadcrumb">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <span>/</span>
            <a href="{{ route('articles.index') }}">Artikel</a>
            <span>/</span>
            <strong>Tulis Artikel</strong>
        </nav>

        <!-- VALIDATION -->
        @if($errors->any())
            <div class="editor-alert" role="alert">

                <strong>
                    Ada beberapa data yang perlu diperbaiki.
                </strong>

                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>

            </div>
        @endif

        <!-- ARTICLE FORM -->
        <form
            method="POST"
            action="{{ route('articles.store') }}"
            enctype="multipart/form-data"
            class="editor-layout"
        >

            @csrf

            <!-- MAIN EDITOR -->
            <div class="editor-main">

                <section class="editor-card">

                    <div class="card-heading">
                        <div class="card-heading-icon">✎</div>

                        <div>
                            <span class="card-kicker">
                                ARTICLE CONTENT
                            </span>

                            <h2>Informasi Artikel</h2>

                            <p>
                                Lengkapi judul dan isi artikel berita.
                            </p>
                        </div>
                    </div>

                    <div class="card-body">

                        <!-- TITLE -->
                        <div class="editor-field">

                            <label for="title">
                                Judul Artikel
                                <span class="required">*</span>
                            </label>

                            <input
                                type="text"
                                id="title"
                                name="title"
                                value="{{ old('title') }}"
                                placeholder="Tuliskan judul artikel yang menarik..."
                                maxlength="255"
                                required
                            >

                            <small>
                                Gunakan judul yang jelas, informatif,
                                dan menggambarkan isi artikel.
                            </small>

                            @error('title')
                                <p class="field-error">{{ $message }}</p>
                            @enderror

                        </div>

                        <!-- CONTENT -->
                        <div class="editor-field">

                            <label for="editor">
                                Isi Artikel
                                <span class="required">*</span>
                            </label>

                            <p class="field-description">
                                Gunakan toolbar untuk mengatur format teks,
                                membuat daftar, dan menambahkan subjudul.
                            </p>

                            <!-- QUILL EDITOR -->
                            <div id="editor"></div>

                            <!-- HIDDEN CONTENT -->
                            <input
                                type="hidden"
                                id="content"
                                name="content"
                                value="{{ old('content') }}"
                            >

                            @error('content')
                                <p class="field-error">{{ $message }}</p>
                            @enderror

                        </div>

                    </div>

                </section>

                <!-- EDITOR NOTE -->
                <div class="editor-note">
                    <span class="note-icon">✦</span>

                    <div>
                        <strong>Catatan Editorial</strong>

                        <p>
                            Pastikan artikel menggunakan informasi
                            yang jelas, akurat, dan mudah dipahami pembaca.
                        </p>
                    </div>
                </div>

            </div>

            <!-- RIGHT SIDEBAR -->
            <aside class="editor-sidebar">

                <!-- CATEGORY -->
                <section class="editor-card">

                    <div class="card-heading">
                        <div class="card-heading-icon">▣</div>

                        <div>
                            <span class="card-kicker">
                                CLASSIFICATION
                            </span>

                            <h2>Kategori Artikel</h2>

                            <p>Pilih kategori artikel.</p>
                        </div>
                    </div>

                    <div class="card-body">

                        <div class="editor-field">

                            <label for="category_id">
                                Kategori
                                <span class="required">*</span>
                            </label>

                            <select
                                id="category_id"
                                name="category_id"
                                required
                            >

                                <option value="">
                                    Pilih Kategori
                                </option>

                                @foreach($categories as $category)
                                    <option
                                        value="{{ $category->id }}"
                                        @selected(old('category_id') == $category->id)
                                    >
                                        {{ $category->name }}
                                    </option>
                                @endforeach

                            </select>

                            @error('category_id')
                                <p class="field-error">{{ $message }}</p>
                            @enderror

                        </div>

                    </div>

                </section>

                <!-- COVER IMAGE -->
                <section class="editor-card">

                    <div class="card-heading">
                        <div class="card-heading-icon">▧</div>

                        <div>
                            <span class="card-kicker">
                                ARTICLE MEDIA
                            </span>

                            <h2>Gambar Sampul</h2>

                            <p>Tambahkan gambar artikel.</p>
                        </div>
                    </div>

                    <div class="card-body">

                        <label for="image" class="upload-area">

                            <span class="upload-icon">↑</span>

                            <strong>Pilih Gambar</strong>

                            <small>
                                JPG, JPEG, atau PNG
                            </small>

                        </label>

                        <input
                            type="file"
                            id="image"
                            name="image"
                            accept="image/jpeg,image/png"
                            class="file-input"
                        >

                        <p class="upload-note">
                            Pilih gambar yang relevan dengan
                            isi berita yang ditulis.
                        </p>

                        @error('image')
                            <p class="field-error">{{ $message }}</p>
                        @enderror

                    </div>

                </section>

                <!-- PUBLICATION -->
                <section class="editor-card publication-card">

                    <div class="card-heading">
                        <div class="card-heading-icon">✓</div>

                        <div>
                            <span class="card-kicker">
                                PUBLICATION
                            </span>

                            <h2>Publikasi</h2>

                            <p>Informasi penerbitan artikel.</p>
                        </div>
                    </div>

                    <div class="card-body">

                        @if(auth()->user()->role === 'admin')

                            <div class="publication-status admin-status">
                                <span>●</span>
                                Artikel diterbitkan langsung
                            </div>

                        @else

                            <div class="publication-status pending-status">
                                <span>●</span>
                                Menunggu persetujuan Admin
                            </div>

                        @endif

                        <p class="publication-description">

                            @if(auth()->user()->role === 'admin')

                                Artikel yang Anda buat akan langsung
                                diterbitkan sesuai pengaturan sistem.

                            @else

                                Artikel akan masuk ke proses moderasi
                                sebelum ditampilkan kepada pembaca.

                            @endif

                        </p>

                        <button type="submit" class="btn-submit">
                            <span>✓</span>
                            Simpan Artikel
                        </button>

                        <a href="{{ route('articles.index') }}"
                           class="btn-cancel">
                            Batal
                        </a>

                    </div>

                </section>

            </aside>

        </form>

        <!-- FOOTER -->
        <footer class="editor-footer">

            <span>
                © {{ date('Y') }} THE CURRENT.
                ALL RIGHTS RESERVED.
            </span>

            <span>
                EDITORIAL MANAGEMENT SYSTEM
            </span>

        </footer>

    </main>

</body>
</html>