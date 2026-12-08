<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Moderasi Artikel | THE CURRENT</title>

    <link rel="icon" type="image/png"
          href="{{ asset('images/logo-tc.png') }}">

    @vite(['resources/css/moderation.css'])
</head>

<body class="moderation-page">

    <!-- HEADER -->
    <header class="moderation-header">
        <div class="header-container">

            <a href="{{ route('admin.dashboard') }}" class="brand">
                <img
                    src="{{ asset('images/logo-tc.png') }}"
                    alt="THE CURRENT"
                    class="brand-logo"
                >
                <span>THE CURRENT</span>
            </a>

            <div class="header-right">
                <span class="header-role">ADMINISTRATOR</span>

                <a href="{{ route('admin.dashboard') }}" class="header-back">
                    ← Dashboard
                </a>
            </div>

        </div>
    </header>

    <main class="main-container">

        <!-- BREADCRUMB -->
        <nav class="breadcrumb">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            <span>/</span>
            <strong>Moderasi Artikel</strong>
        </nav>

        <!-- PAGE HEADING -->
        <section class="page-heading">

            <div>
                <span class="eyebrow">
                    THE CURRENT / EDITORIAL CONTROL
                </span>

                <h1>Moderasi Artikel</h1>

                <p>
                    Tinjau dan evaluasi artikel yang dikirimkan
                    penulis sebelum diterbitkan kepada pembaca.
                </p>
            </div>

            <div class="admin-badge">
                <span class="admin-dot"></span>
                Administrator
            </div>

        </section>

        <!-- SUCCESS NOTIFICATION -->
        @if(session('success'))
            <div class="alert-success" role="status">
                <span class="alert-icon">✓</span>
                {{ session('success') }}
            </div>
        @endif

        <!-- SUMMARY -->
        <section class="summary-grid">

            <div class="summary-card">

                <div class="summary-icon">◷</div>

                <div>
                    <span>Menunggu Moderasi</span>
                    <strong>{{ $articles->total() }}</strong>
                    <small>Artikel dalam antrean saat ini</small>
                </div>

            </div>

            <div class="summary-info">

                <span class="info-icon">✦</span>

                <div>
                    <span class="info-kicker">EDITORIAL REVIEW</span>

                    <h3>Panel Persetujuan Artikel</h3>

                    <p>
                        Pastikan setiap artikel telah diperiksa
                        sebelum dipublikasikan. Artikel yang disetujui
                        akan tersedia untuk dibaca pengunjung.
                    </p>
                </div>

            </div>

        </section>

        <!-- TABLE -->
        <section class="table-card">

            <div class="table-heading">

                <div>
                    <span class="table-kicker">
                        CONTENT REVIEW QUEUE
                    </span>

                    <h2>Daftar Artikel Menunggu Persetujuan</h2>

                    <p>
                        Periksa artikel dan tentukan keputusan editorial.
                    </p>
                </div>

                <span class="table-count">
                    {{ $articles->total() }} Artikel
                </span>

            </div>

            <div class="table-responsive">

                <table class="moderation-table">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Informasi Artikel</th>
                            <th>Penulis</th>
                            <th>Kategori</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($articles as $article)

                            <tr>

                                <!-- NUMBER -->
                                <td class="number-cell">
                                    {{ $articles->firstItem() + $loop->index }}
                                </td>

                                <!-- ARTICLE -->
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
                                                    alt="THE CURRENT"
                                                    class="fallback-image"
                                                >
                                            @endif

                                        </div>

                                        <div class="article-details">

                                            <strong>
                                                {{ $article->title }}
                                            </strong>

                                            <small>
                                                Dikirim:
                                                {{ $article->created_at->format('d M Y') }}
                                            </small>

                                        </div>

                                    </div>
                                </td>

                                <!-- AUTHOR -->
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

                                <!-- CATEGORY -->
                                <td>
                                    <span class="category-badge">
                                        {{ $article->category->name ?? '-' }}
                                    </span>
                                </td>

                                <!-- STATUS -->
                                <td>

                                    @if($article->status === 'pending')

                                        <span class="status-badge pending">
                                            <span class="status-dot"></span>
                                            Pending
                                        </span>

                                    @elseif($article->status === 'published')

                                        <span class="status-badge published">
                                            <span class="status-dot"></span>
                                            Published
                                        </span>

                                    @else

                                        <span class="status-badge draft">
                                            <span class="status-dot"></span>
                                            {{ ucfirst($article->status) }}
                                        </span>

                                    @endif

                                </td>

                                <!-- ACTIONS -->
                                <td>

                                    <div class="action-buttons">

                                        <form
                                            action="{{ route('admin.moderation.approve', $article) }}"
                                            method="POST"
                                            onsubmit="return confirm('Setujui artikel ini untuk diterbitkan?')"
                                        >

                                            @csrf
                                            @method('PATCH')

                                            <button
                                                type="submit"
                                                class="btn-approve"
                                            >
                                                ✓ Setujui
                                            </button>

                                        </form>

                                        <form
                                            action="{{ route('admin.moderation.reject', $article) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menolak artikel ini?')"
                                        >

                                            @csrf
                                            @method('PATCH')

                                            <button
                                                type="submit"
                                                class="btn-reject"
                                            >
                                                × Tolak
                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="6">

                                    <div class="empty-state">

                                        <div class="empty-icon">✓</div>

                                        <span class="empty-kicker">
                                            REVIEW COMPLETED
                                        </span>

                                        <h3>Semua Artikel Sudah Ditinjau</h3>

                                        <p>
                                            Saat ini tidak ada artikel
                                            yang menunggu moderasi.
                                            Semua antrean pemeriksaan telah selesai.
                                        </p>

                                        <a
                                            href="{{ route('admin.dashboard') }}"
                                            class="btn-back"
                                        >
                                            ← Kembali ke Dashboard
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
                © {{ date('Y') }} THE CURRENT. ALL RIGHTS RESERVED.
            </span>

            <span>
                EDITORIAL MODERATION SYSTEM
            </span>

        </footer>

    </main>

</body>
</html>