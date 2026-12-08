<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Edit Artikel | THE CURRENT</title>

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

                <h1>Edit Artikel</h1>

                <p>
                    Perbarui informasi dan konten artikel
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

            <a href="{{ route('dashboard') }}">
                Dashboard
            </a>

            <span>/</span>

            <a href="{{ route('articles.index') }}">
                Artikel
            </a>

            <span>/</span>

            <strong>Edit Artikel</strong>

        </nav>

        <!-- VALIDATION -->
        @if($errors->any())
            <div class="editor-alert" role="alert">

                <strong>
                    Artikel gagal diperbarui.
                    Periksa kembali data berikut:
                </strong>

                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>

            </div>
        @endif

        <!-- EDIT FORM -->
        <form
            action="{{ route('articles.update', $article) }}"
            method="POST"
            enctype="multipart/form-data"
            class="editor-layout"
        >

            @csrf
            @method('PUT')

            <!-- MAIN EDITOR -->
            <div class="editor-main">

                <section class="editor-card">

                    <div class="card-heading">

                        <div class="card-heading-icon">✎</div>

                        <div>
                            <span class="card-kicker">
                                ARTICLE EDITOR
                            </span>

                            <h2>Informasi Artikel</h2>

                            <p>
                                Perbarui judul dan isi artikel berita.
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
                                value="{{ old('title', $article->title) }}"
                                placeholder="Masukkan judul artikel"
                                maxlength="255"
                                required
                            >

                            <small>
                                Gunakan judul yang jelas dan
                                menggambarkan isi artikel.
                            </small>

                            @error('title')
                                <p class="field-error">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>

                        <!-- CONTENT -->
                        <div class="editor-field">

                            <label for="editor">
                                Isi Artikel
                                <span class="required">*</span>
                            </label>

                            <p class="field-description">
                                Gunakan toolbar untuk mengatur
                                format teks, subjudul, dan daftar.
                            </p>

                            <!-- QUILL EDITOR -->
                            <div id="editor"></div>

                            <!-- HIDDEN CONTENT -->
                            <input
                                type="hidden"
                                id="content"
                                name="content"
                                value="{{ old('content', $article->content) }}"
                            >

                            @error('content')
                                <p class="field-error">
                                    {{ $message }}
                                </p>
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
                            Pastikan setiap perubahan tetap menjaga
                            keakuratan informasi dan kualitas artikel.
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

                            <p>Perbarui kategori artikel.</p>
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
                                        @selected(
                                            old('category_id', $article->category_id)
                                            == $category->id
                                        )
                                    >
                                        {{ $category->name }}
                                    </option>

                                @endforeach

                            </select>

                            @error('category_id')
                                <p class="field-error">
                                    {{ $message }}
                                </p>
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

                            <p>Kelola gambar artikel.</p>
                        </div>

                    </div>

                    <div class="card-body">

                        <!-- CURRENT IMAGE -->
                        <div class="editor-field">

                            <label>Gambar Saat Ini</label>

                            @if($article->image)

                                <img
                                    src="{{ asset('storage/' . $article->image) }}"
                                    alt="{{ $article->title }}"
                                    class="current-article-image"
                                >

                            @else

                                <div class="no-image">
                                    <span>▧</span>
                                    <p>Belum ada gambar artikel.</p>
                                </div>

                            @endif

                        </div>

                        <!-- NEW IMAGE -->
                        <div class="editor-field">

                            <label for="image">
                                Ganti Gambar
                            </label>

                            <label for="image" class="upload-area">

                                <span class="upload-icon">↑</span>

                                <strong>Pilih Gambar Baru</strong>

                                <small>
                                    JPG, JPEG, PNG, atau WEBP
                                </small>

                            </label>

                            <input
                                type="file"
                                id="image"
                                name="image"
                                accept=".jpg,.jpeg,.png,.webp"
                                class="file-input"
                            >

                            <p class="upload-note">
                                Kosongkan jika tidak ingin
                                mengganti gambar. Maksimal 2 MB.
                            </p>

                            @error('image')
                                <p class="field-error">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>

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

                            <h2>Status Artikel</h2>

                            <p>Informasi penerbitan artikel.</p>
                        </div>

                    </div>

                    <div class="card-body">

                        <span class="publication-status
                            {{ $article->status === 'published'
                                ? 'admin-status'
                                : 'pending-status' }}">

                            ● {{ ucfirst($article->status) }}

                        </span>

                        <p class="publication-description">

                            @if(auth()->user()->role === 'admin')

                                Perubahan artikel oleh Admin
                                dapat langsung diterbitkan
                                sesuai pengaturan sistem.

                            @else

                                Artikel yang sudah diterbitkan
                                dan diedit oleh Penulis akan
                                kembali menunggu persetujuan Admin.

                            @endif

                        </p>

                        <button type="submit" class="btn-submit">
                            <span>✓</span>
                            Simpan Perubahan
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