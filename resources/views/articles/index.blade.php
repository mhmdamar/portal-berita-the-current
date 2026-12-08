<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Manajemen Artikel | THE CURRENT</title>

    <link rel="icon" type="image/png"
          href="{{ asset('images/logo-tc.png') }}">

    @vite(['resources/css/articles.css'])
</head>

<body>

<div class="article-page">

    <!-- HEADER -->
    <header class="page-header">
        <div class="header-container">

            <a href="{{ route('dashboard') }}" class="brand">
                <img
                    src="{{ asset('images/logo-tc.png') }}"
                    alt="The Current"
                    class="brand-logo-image"
                >

                <span>THE CURRENT</span>
            </a>

            <a href="{{ route('dashboard') }}" class="header-back">
                ← Kembali ke Dashboard
            </a>

        </div>
    </header>

    <main class="main-container">

        <!-- PAGE HEADING -->
        <section class="page-heading">

            <div>
                <span class="eyebrow">
                    THE CURRENT / CONTENT MANAGEMENT
                </span>

                <h1>Manajemen Artikel</h1>

                <p>
                    Kelola, perbarui, dan pantau status
                    seluruh artikel berita melalui ruang editorial.
                </p>
            </div>

            <a href="{{ route('articles.create') }}"
               class="btn btn-primary">
                <span>＋</span>
                Tambah Artikel
            </a>

        </section>

        <!-- NOTIFICATION -->
        @if(session('success'))
            <div class="alert-success" role="status">
                <span>✓</span>
                {{ session('success') }}
            </div>
        @endif

        <!-- SUMMARY -->
        <section class="summary-grid">

            <div class="summary-card">
                <div class="summary-icon">▤</div>

                <div>
                    <span>Total Artikel</span>
                    <strong>{{ $articles->total() }}</strong>
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-icon">◷</div>

                <div>
                    <span>Menunggu Moderasi</span>
                    <strong>
                        {{ $articles->getCollection()->where('status', 'pending')->count() }}
                    </strong>
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-icon">✓</div>

                <div>
                    <span>Artikel Diterbitkan</span>
                    <strong>
                        {{ $articles->getCollection()->where('status', 'published')->count() }}
                    </strong>
                </div>
            </div>

        </section>

        <!-- TABLE CARD -->
        <section class="table-card">

            <div class="table-heading">
                <div>
                    <span class="table-kicker">
                        EDITORIAL DIRECTORY
                    </span>

                    <h2>Daftar Artikel</h2>

                    <p>
                        Berikut daftar artikel yang dapat Anda kelola.
                    </p>
                </div>

                <span class="table-count">
                    {{ $articles->total() }} Artikel
                </span>
            </div>

            <div class="table-responsive">

                <table class="article-table">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Artikel</th>
                            <th>Kategori</th>
                            <th>Penulis</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($articles as $article)

                            <tr>
                                <td class="number-cell">
                                    {{ $articles->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    <div class="article-info">

                                        <div class="article-thumbnail">
                                            @if($article->image)
                                                <img
                                                    src="{{ asset('storage/' . $article->image) }}"
                                                    alt="{{ $article->title }}"
                                                >
                                            @else
                                                <img
                                                    src="{{ asset('images/logo-tc.png') }}"
                                                    alt="The Current"
                                                    class="fallback-logo"
                                                >
                                            @endif
                                        </div>

                                        <div class="article-info-text">
                                            <strong>{{ $article->title }}</strong>

                                            <small>
                                                {{ $article->created_at->format('d M Y') }}
                                            </small>
                                        </div>

                                    </div>
                                </td>

                                <td>
                                    <span class="category-label">
                                        {{ $article->category->name ?? '-' }}
                                    </span>
                                </td>

                                <td>
                                    <div class="author-info">

                                        <span class="author-avatar">
                                            {{ strtoupper(mb_substr($article->user->name ?? 'T', 0, 1)) }}
                                        </span>

                                        <span>
                                            {{ $article->user->name ?? '-' }}
                                        </span>

                                    </div>
                                </td>

                                <td>
                                    @if($article->status === 'published')
                                        <span class="status-badge published">
                                            <span class="status-dot"></span>
                                            Published
                                        </span>
                                    @elseif($article->status === 'pending')
                                        <span class="status-badge pending">
                                            <span class="status-dot"></span>
                                            Pending
                                        </span>
                                    @else
                                        <span class="status-badge draft">
                                            <span class="status-dot"></span>
                                            Draft
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <div class="action-buttons">

                                        <a href="{{ route('articles.edit', $article) }}"
                                           class="btn-edit">
                                            Edit
                                        </a>

                                        <form
                                            method="POST"
                                            action="{{ route('articles.destroy', $article) }}"
                                            onsubmit="return confirm('Yakin ingin menghapus artikel ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn-delete">
                                                Hapus
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="6">

                                    <div class="empty-state">
                                        <div class="empty-icon">▤</div>

                                        <h3>Belum Ada Artikel</h3>

                                        <p>
                                            Mulai buat artikel pertama Anda
                                            untuk ditampilkan di sini.
                                        </p>

                                        <a href="{{ route('articles.create') }}"
                                           class="btn btn-primary">
                                            ＋ Tambah Artikel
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
                {{ $articles->links() }}
            </div>

        </section>

        <!-- FOOTER -->
        <footer class="page-footer">
            <span>
                © {{ date('Y') }} THE CURRENT.
                ALL RIGHTS RESERVED.
            </span>

            <span>
                EDITORIAL MANAGEMENT SYSTEM
            </span>
        </footer>

    </main>

</div>

</body>
</html>