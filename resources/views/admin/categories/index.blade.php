<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Kelola Kategori | THE CURRENT</title>

    <link rel="icon" type="image/png"
          href="{{ asset('images/logo-tc.png') }}">

    @vite(['resources/css/categories.css'])
</head>

<body>

    <!-- HEADER -->
    <header class="category-header">
        <div class="category-header-inner">

            <a href="{{ route('admin.dashboard') }}"
               class="category-brand">

                <img
                    src="{{ asset('images/logo-tc.png') }}"
                    alt="The Current"
                    class="category-brand-logo"
                >

                <span>THE CURRENT</span>
            </a>

            <a href="{{ route('admin.dashboard') }}"
               class="back-dashboard">
                ← Kembali ke Dashboard
            </a>

        </div>
    </header>

    <main class="category-container">

        <!-- BREADCRUMB -->
        <nav class="breadcrumb">
            <a href="{{ route('admin.dashboard') }}">
                Dashboard
            </a>
            <span>/</span>
            <span>Kelola Kategori</span>
        </nav>

        <!-- PAGE HEADING -->
        <section class="category-heading">

            <div>
                <span class="eyebrow">
                    THE CURRENT / CATEGORY MANAGEMENT
                </span>

                <h1>Manajemen Kategori</h1>

                <p>
                    Kelola kategori berita agar artikel
                    lebih terorganisir dan mudah ditemukan.
                </p>
            </div>

            <a href="{{ route('admin.categories.create') }}"
               class="btn-add">
                <span>＋</span>
                Tambah Kategori
            </a>

        </section>

        <!-- SUCCESS MESSAGE -->
        @if(session('success'))
            <div class="success-alert" role="status">
                <span>✓</span>
                {{ session('success') }}
            </div>
        @endif

        <!-- SUMMARY -->
        <section class="category-summary">

            <div class="summary-card">

                <div class="summary-icon">▣</div>

                <div>
                    <span>Total Kategori</span>
                    <strong>
                        {{ $categories->total() }}
                    </strong>
                </div>

            </div>

            <div class="summary-info">
                <strong>Pengelolaan Kategori</strong>

                <p>
                    Tambahkan dan kelola kategori sesuai kebutuhan
                    agar seluruh artikel The Current
                    tersusun dengan rapi.
                </p>
            </div>

        </section>

        <!-- TABLE -->
        <section class="category-table-card">

            <div class="table-heading">

                <div>
                    <span class="table-kicker">
                        EDITORIAL DIRECTORY
                    </span>

                    <h2>Daftar Kategori Berita</h2>

                    <p>
                        Seluruh kategori yang tersedia
                        dalam sistem The Current.
                    </p>
                </div>

                <span class="category-count">
                    {{ $categories->total() }} Kategori
                </span>

            </div>

            <div class="table-responsive">

                <table class="category-table">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Kategori</th>
                            <th>Slug</th>
                            <th>Deskripsi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($categories as $category)

                            <tr>

                                <td class="number-cell">
                                    {{ $categories->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    <div class="category-name">

                                        <span class="category-name-icon">
                                            ▣
                                        </span>

                                        <strong>
                                            {{ $category->name }}
                                        </strong>

                                    </div>
                                </td>

                                <td>
                                    <span class="slug-badge">
                                        {{ $category->slug }}
                                    </span>
                                </td>

                                <td class="description-cell">
                                    {{ $category->description ?: 'Tidak ada deskripsi' }}
                                </td>

                                <td>
                                    <div class="action-buttons">

                                        <a href="{{ route('admin.categories.edit', $category) }}"
                                           class="btn-edit">
                                            Edit
                                        </a>

                                        <form
                                            action="{{ route('admin.categories.destroy', $category) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="btn-delete">
                                                Hapus
                                            </button>

                                        </form>

                                    </div>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="5">

                                    <div class="empty-state">

                                        <div class="empty-icon">
                                            ▣
                                        </div>

                                        <h3>Belum Ada Kategori</h3>

                                        <p>
                                            Buat kategori pertama untuk mulai
                                            mengelompokkan artikel berita.
                                        </p>

                                        <a href="{{ route('admin.categories.create') }}"
                                           class="btn-add">
                                            ＋ Tambah Kategori
                                        </a>

                                    </div>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <!-- PAGINATION -->
            <div class="table-footer">
                {{ $categories->links() }}
            </div>

        </section>

        <!-- FOOTER -->
        <footer class="category-footer">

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