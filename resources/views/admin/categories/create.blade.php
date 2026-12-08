<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Tambah Kategori | THE CURRENT</title>

    <link rel="icon" type="image/png"
          href="{{ asset('images/logo-tc.png') }}">

    @vite(['resources/css/categories.css', 'resources/css/category-form.css'])
</head>
<body>

<header class="category-header">
    <div class="category-header-inner">
        <a href="{{ route('admin.dashboard') }}" class="category-brand">
            <img src="{{ asset('images/logo-tc.png') }}"
                 alt="The Current"
                 class="category-brand-logo">
            <span>THE CURRENT</span>
        </a>

        <a href="{{ route('admin.categories.index') }}"
           class="back-dashboard">
            ← Kembali ke Kategori
        </a>
    </div>
</header>

<main class="category-container">

    <nav class="breadcrumb">
        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
        <span>/</span>
        <a href="{{ route('admin.categories.index') }}">Kategori</a>
        <span>/</span>
        <span>Tambah Kategori</span>
    </nav>

    <section class="category-heading">
        <div>
            <span class="eyebrow">THE CURRENT / CATEGORY MANAGEMENT</span>
            <h1>Tambah Kategori</h1>
            <p>Buat kategori baru untuk mengelompokkan artikel berita.</p>
        </div>
    </section>

    <div class="editor-layout">

        <section class="editor-card">

            <div class="editor-card-header">
                <span class="editor-kicker">NEW CATEGORY</span>
                <h2>Informasi Kategori</h2>
                <p>Lengkapi informasi kategori yang ingin ditambahkan.</p>
            </div>

            @if($errors->any())
                <div class="form-alert" role="alert">
                    <strong>Periksa kembali data berikut:</strong>
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.categories.store') }}"
                  method="POST"
                  class="category-editor-form">

                @csrf

                <div class="form-group">
                    <label for="name">
                        Nama Kategori <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Contoh: Teknologi"
                        maxlength="255"
                        required
                    >

                    <small>Nama kategori yang ditampilkan pada website.</small>
                    @error('name')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="slug">Slug Kategori</label>

                    <input
                        type="text"
                        id="slug"
                        name="slug"
                        value="{{ old('slug') }}"
                        placeholder="Contoh: teknologi"
                    >

                    <small>
                        Gunakan huruf kecil dan tanda hubung.
                        Kosongkan jika sistem membuat slug otomatis.
                    </small>
                    @error('slug')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="description">Deskripsi Kategori</label>

                    <textarea
                        id="description"
                        name="description"
                        rows="5"
                        placeholder="Tuliskan deskripsi singkat kategori..."
                    >{{ old('description') }}</textarea>

                    <small>Jelaskan jenis artikel dalam kategori ini.</small>
                    @error('description')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-actions">
                    <a href="{{ route('admin.categories.index') }}"
                       class="btn-cancel">
                        Batal
                    </a>

                    <button type="submit" class="btn-save">
                        ＋ Simpan Kategori
                    </button>
                </div>

            </form>

        </section>

        <aside class="editor-aside">

            <div class="editor-info-card">
                <span class="editor-info-icon">✦</span>
                <span class="editor-kicker">EDITORIAL GUIDE</span>

                <h3>Panduan Kategori</h3>

                <p>
                    Gunakan nama kategori yang jelas agar pembaca
                    lebih mudah menemukan artikel sesuai topik.
                </p>

                <div class="editor-info-divider"></div>

                <strong>Contoh kategori</strong>
                <div class="category-examples">
                    <span>Teknologi</span>
                    <span>Pendidikan</span>
                    <span>Bisnis</span>
                    <span>Gaya Hidup</span>
                </div>
            </div>

        </aside>

    </div>

    <footer class="category-footer">
        <span>© {{ date('Y') }} THE CURRENT. ALL RIGHTS RESERVED.</span>
        <span>EDITORIAL MANAGEMENT SYSTEM</span>
    </footer>

</main>

</body>
</html>