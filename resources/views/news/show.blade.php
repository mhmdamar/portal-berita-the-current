@extends('layouts.newsroom-public')

@section('title', $article->title . ' | Portal Berita')

@push('styles')
    @vite(['resources/css/newsroom/article.css'])
@endpush

@section('content')

<main class="article-page nr-container">

    {{-- BREADCRUMB --}}
    <nav class="article-breadcrumb">
        <a href="{{ route('home') }}">BERANDA</a>
        <span>/</span>
        <span>{{ strtoupper($article->category?->name ?? 'BERITA') }}</span>
        <span>/</span>
        <span class="breadcrumb-current">ARTIKEL</span>
    </nav>

    {{-- ARTICLE HEADER --}}
    <header class="article-header">

        <div class="article-category">
            {{ strtoupper($article->category?->name ?? 'BERITA') }}
        </div>

        <h1 class="article-title">
            {{ $article->title }}
        </h1>

        <p class="article-subtitle">
            {{ \Illuminate\Support\Str::limit(
                trim(preg_replace('/\s+/u', ' ', strip_tags($article->content))),
                180
            ) }}
        </p>

        <div class="article-information">

            <div class="article-author">

                <div class="author-avatar">
                    {{ strtoupper(mb_substr($article->user?->name ?? 'R', 0, 1)) }}
                </div>

                <div>
                    <span class="author-label">DITULIS OLEH</span>

                    <strong>
                        {{ $article->user?->name ?? 'Redaksi' }}
                    </strong>
                </div>

            </div>

            <div class="article-date">
                <span>DITERBITKAN</span>

                <strong>
                    {{ $article->published_at?->locale('id')->translatedFormat('d F Y') ?? '-' }}
                </strong>
            </div>

            <div class="article-category-info">
                <span>KATEGORI</span>

                <strong>
                    {{ $article->category?->name ?? 'Umum' }}
                </strong>
            </div>

        </div>

    </header>

    {{-- FEATURED IMAGE --}}
    @if($article->image)

        <figure class="article-cover">

            <img
                src="{{ asset('storage/' . $article->image) }}"
                alt="{{ $article->title }}">

            <figcaption>
                PORTAL BERITA — DOKUMENTASI ARTIKEL
            </figcaption>

        </figure>

    @endif

    {{-- ARTICLE CONTENT --}}
    <div class="article-layout">

        <article class="article-main-content">

            <div class="article-content">

                {!! clean($article->content) !!}

            </div>

            {{-- ARTICLE FOOTER --}}
            <div class="article-end">
                <span class="article-end-line"></span>
                <span>AKHIR ARTIKEL</span>
                <span class="article-end-line"></span>
            </div>

            <div class="article-author-footer">

                <div class="author-avatar author-avatar-large">
                    {{ strtoupper(mb_substr($article->user?->name ?? 'R', 0, 1)) }}
                </div>

                <div>
                    <span>DITULIS OLEH</span>

                    <h3>
                        {{ $article->user?->name ?? 'Redaksi' }}
                    </h3>

                    <p>Penulis Portal Berita Mahasiswa</p>
                </div>

            </div>

        </article>

        {{-- EDITORIAL SIDEBAR --}}
        <aside class="article-sidebar">

            <div class="article-sidebar-box">

                <span class="article-sidebar-label">
                    THE NEWSROOM
                </span>

                <h3>
                    Terus ikuti informasi dan cerita terbaru.
                </h3>

                <p>
                    Temukan berbagai berita dan perspektif menarik
                    dari Portal Berita Mahasiswa.
                </p>

                <a href="{{ route('home') }}">
                    JELAJAHI BERITA <span>↗</span>
                </a>

            </div>

            <div class="article-sidebar-note">

                <span>THE CURRENT</span>

                <p>Stories worth reading.</p>

            </div>

        </aside>

    </div>

    {{-- COMMENTS SECTION --}}
    <section class="article-comments" id="komentar">

        <div class="comments-heading">

            <div>
                <span class="article-category">
                    READER DISCUSSION
                </span>

                <h2>Komentar Pembaca</h2>

                <p>
                    Bagikan pendapat dan tanggapan kamu mengenai artikel ini.
                </p>
            </div>

            <div class="comments-total">
                {{ $comments->total() }}
                <span>KOMENTAR</span>
            </div>

        </div>

        {{-- SUCCESS MESSAGE --}}
        @if(session('success'))

            <div class="comment-success">
                {{ session('success') }}
            </div>

        @endif

        {{-- ERROR MESSAGE --}}
        @if($errors->any())

            <div class="comment-error">

                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach

            </div>

        @endif

        {{-- COMMENT FORM --}}
        <div class="comment-form-wrapper">

            @auth

                <form
                    action="{{ route('comments.store', $article) }}"
                    method="POST"
                    class="comment-form">

                    @csrf

                    <div class="comment-form-heading">

                        <div class="author-avatar">
                            {{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                        </div>

                        <div>
                            <strong>{{ auth()->user()->name }}</strong>
                            <span>Tambahkan komentar kamu</span>
                        </div>

                    </div>

                    <textarea
                        name="content"
                        rows="4"
                        maxlength="1000"
                        placeholder="Apa pendapat kamu mengenai artikel ini?"
                        required>{{ old('content') }}</textarea>

                    <div class="comment-form-bottom">

                        <span>Maksimal 1000 karakter</span>

                        <button type="submit">
                            KIRIM KOMENTAR <span>↗</span>
                        </button>

                    </div>

                </form>

            @else

                <div class="comment-login">

                    <div>
                        <strong>Ingin ikut berdiskusi?</strong>

                        <p>
                            Silakan masuk ke akun kamu untuk memberikan komentar.
                        </p>
                    </div>

                    <a href="{{ route('login') }}">
                        MASUK SEKARANG ↗
                    </a>

                </div>

            @endauth

        </div>

        {{-- COMMENT LIST --}}
        <div class="comment-list">

            <div class="comment-list-heading">
                <h3>Diskusi Pembaca</h3>

                <span>
                    {{ $comments->total() }} komentar
                </span>
            </div>

            @forelse($comments as $comment)

                <article class="comment-item">

                    <div class="comment-avatar">
                        {{ strtoupper(mb_substr($comment->user?->name ?? 'P', 0, 1)) }}
                    </div>

                    <div class="comment-detail">

                        <div class="comment-detail-header">

                            <div>
                                <strong>
                                    {{ $comment->user?->name ?? 'Pengguna' }}
                                </strong>

                                <span>
                                    {{ $comment->created_at->locale('id')->translatedFormat('d F Y, H:i') }}
                                </span>
                            </div>

                            @auth

                                @if(
                                    auth()->id() === $comment->user_id
                                    || auth()->user()->role === 'admin'
                                )

                                    <form
                                        action="{{ route('comments.destroy', $comment) }}"
                                        method="POST">

                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="comment-delete"
                                            onclick="return confirm('Hapus komentar ini?')">

                                            Hapus

                                        </button>

                                    </form>

                                @endif

                            @endauth

                        </div>

                        <p>{{ $comment->content }}</p>

                    </div>

                </article>

            @empty

                <div class="comment-empty">

                    <h3>Belum Ada Diskusi</h3>

                    <p>
                        Jadilah pembaca pertama yang memberikan komentar
                        pada artikel ini.
                    </p>

                </div>

            @endforelse

        </div>

        {{-- COMMENT PAGINATION --}}
        <div class="comment-pagination">
            {{ $comments->links() }}
        </div>

    </section>

    {{-- BACK TO HOMEPAGE --}}
    <div class="article-back">

        <a href="{{ route('home') }}">
            ← KEMBALI KE BERANDA
        </a>

    </div>

</main>

@endsection