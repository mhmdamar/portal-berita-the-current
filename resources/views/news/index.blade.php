@extends('layouts.newsroom-public')

@section('title', 'Portal Berita | Informasi Terkini')

@push('styles')
    @vite(['resources/css/newsroom/home.css'])
@endpush

@section('content')

    {{-- MASTHEAD --}}
    <section class="editorial-masthead nr-container">
        <div class="masthead-top">
            <span>{{ now()->locale('id')->translatedFormat('l, d F Y') }}</span>
            <span>INDEPENDENT DIGITAL NEWSROOM</span>
            <span>EDISI HARI INI</span>
        </div>

        <div class="masthead-center">
            <span class="masthead-rule"></span>

            <div class="masthead-identity">
                <p>INFORMASI • WAWASAN • INSPIRASI</p>
                <h1>THE CURRENT</h1>
                <p>MEMBACA DUNIA DARI BERBAGAI PERSPEKTIF</p>
            </div>

            <span class="masthead-rule"></span>
        </div>

        {{-- CATEGORY NAVIGATION --}}
        <nav class="editorial-categories" aria-label="Kategori berita">
            <a href="{{ route('home') }}"
               class="{{ !request('category') ? 'active' : '' }}">
                SEMUA BERITA
            </a>

            @foreach($categories as $category)
                <a href="{{ route('home', ['category' => $category->slug]) }}"
                   class="{{ request('category') === $category->slug ? 'active' : '' }}">
                    {{ strtoupper($category->name) }}
                </a>
            @endforeach
        </nav>
    </section>

    <main class="editorial-main nr-container">

        {{-- EDITORIAL INTRO --}}
        <div class="editorial-intro">
            <div>
                <span class="editorial-label">THE DAILY EDITION</span>
                <p>Berita dan cerita yang layak untuk dibaca.</p>
            </div>

            <span class="editorial-date">
                {{ now()->locale('id')->translatedFormat('d F Y') }}
            </span>
        </div>

        {{-- FEATURED STORIES --}}
        @if(!request()->filled('category') && $articles->count() > 0)

            @php
                $featuredArticle = $articles->first();
                $sideArticles = $articles->skip(1)->take(2);
                $moreArticles = $articles->skip(3)->take(3);
            @endphp

            <section class="editorial-featured">

                {{-- MAIN STORY --}}
                <article class="lead-story">
                    <div class="story-meta">
                        <span>{{ strtoupper($featuredArticle->category?->name ?? 'BERITA') }}</span>
                        <span class="meta-divider">/</span>
                        <span>BERITA UTAMA</span>
                    </div>

                    <h2>
                        <a href="{{ route('news.show', $featuredArticle->slug) }}">
                            {{ $featuredArticle->title }}
                        </a>
                    </h2>

                    <p class="lead-excerpt">
                        {{ \Illuminate\Support\Str::limit(
                            trim(preg_replace('/\s+/u', ' ', strip_tags($featuredArticle->content))),
                            160
                        ) }}
                    </p>

                    <div class="story-byline">
                        <span>
                            Oleh {{ $featuredArticle->user?->name ?? 'Redaksi' }}
                        </span>

                        <span>
                            {{ $featuredArticle->published_at?->locale('id')->translatedFormat('d M Y') ?? '-' }}
                        </span>
                    </div>

                    <a href="{{ route('news.show', $featuredArticle->slug) }}"
                       class="lead-image">
                        @if($featuredArticle->image)
                            <img
                                src="{{ asset('storage/' . $featuredArticle->image) }}"
                                alt="{{ $featuredArticle->title }}"
                                fetchpriority="high">
                        @else
                            <div class="editorial-placeholder">
                                <span>THE CURRENT</span>
                            </div>
                        @endif
                    </a>

                    <a href="{{ route('news.show', $featuredArticle->slug) }}"
                       class="story-read-link">
                        BACA ARTIKEL <span>↗</span>
                    </a>
                </article>

                {{-- MIDDLE COLUMN --}}
                <div class="secondary-stories">

                    @foreach($sideArticles as $sideArticle)
                        <article class="secondary-story">
                            <a href="{{ route('news.show', $sideArticle->slug) }}"
                               class="secondary-image">

                                @if($sideArticle->image)
                                    <img
                                        src="{{ asset('storage/' . $sideArticle->image) }}"
                                        alt="{{ $sideArticle->title }}"
                                        loading="lazy">
                                @else
                                    <div class="editorial-placeholder">
                                        <span>THE CURRENT</span>
                                    </div>
                                @endif
                            </a>

                            <div class="story-meta">
                                <span>{{ strtoupper($sideArticle->category?->name ?? 'BERITA') }}</span>
                            </div>

                            <h3>
                                <a href="{{ route('news.show', $sideArticle->slug) }}">
                                    {{ $sideArticle->title }}
                                </a>
                            </h3>

                            <p>
                                {{ \Illuminate\Support\Str::limit(
                                    trim(strip_tags($sideArticle->content)),
                                    100
                                ) }}
                            </p>

                            <span class="story-small-date">
                                {{ $sideArticle->published_at?->format('d M Y') ?? '-' }}
                            </span>
                        </article>
                    @endforeach

                </div>

                {{-- RIGHT COLUMN --}}
                <aside class="editorial-aside">

                    <div class="aside-dark">
                        <span class="aside-eyebrow">THE NEWSROOM</span>

                        <h3>Perspektif yang Lebih Luas.</h3>

                        <p>
                            Temukan berbagai informasi dan sudut pandang
                            melalui artikel pilihan redaksi.
                        </p>

                        <a href="#berita-terbaru">
                            JELAJAHI BERITA <span>↗</span>
                        </a>
                    </div>

                    <div class="aside-latest">
                        <div class="aside-heading">
                            <h3>Pilihan Redaksi</h3>
                            <span>EDITOR'S PICKS</span>
                        </div>

                        @forelse($moreArticles as $moreArticle)
                            <article class="aside-story">
                                <span class="aside-number">
                                    {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                                </span>

                                <div>
                                    <span class="story-meta">
                                        {{ strtoupper($moreArticle->category?->name ?? 'BERITA') }}
                                    </span>

                                    <h4>
                                        <a href="{{ route('news.show', $moreArticle->slug) }}">
                                            {{ $moreArticle->title }}
                                        </a>
                                    </h4>
                                </div>
                            </article>
                        @empty
                            <p class="aside-empty">
                                Artikel pilihan lainnya akan tampil di sini.
                            </p>
                        @endforelse
                    </div>

                    <div class="aside-note">
                        <span>THE CURRENT</span>
                        <p>Stories worth reading.</p>
                    </div>

                </aside>
            </section>
        @endif

        {{-- LATEST NEWS --}}
        <section class="editorial-latest" id="berita-terbaru">

            <div class="latest-heading">
                <div>
                    <span class="editorial-label">LATEST FROM THE NEWSROOM</span>

                    <h2>
                        {{ request()->filled('category') ? 'Berita Berdasarkan Kategori' : 'Berita Terbaru' }}
                    </h2>
                </div>

                <span class="latest-count">
                    {{ $articles->total() }} ARTIKEL
                </span>
            </div>

            {{-- FILTER --}}
            <nav class="latest-filters" aria-label="Filter berita">
                <a href="{{ route('home') }}"
                   class="{{ !request('category') ? 'selected' : '' }}">
                    Semua
                </a>

                @foreach($categories as $category)
                    <a href="{{ route('home', ['category' => $category->slug]) }}"
                       class="{{ request('category') === $category->slug ? 'selected' : '' }}">
                        {{ $category->name }}
                    </a>
                @endforeach
            </nav>

            {{-- ARTICLE GRID --}}
            <div class="editorial-article-grid">

                @forelse($articles as $article)

                    <article class="editorial-article-card">

                        <a href="{{ route('news.show', $article->slug) }}"
                           class="editorial-card-image">

                            @if($article->image)
                                <img
                                    src="{{ asset('storage/' . $article->image) }}"
                                    alt="{{ $article->title }}"
                                    loading="lazy">
                            @else
                                <div class="editorial-placeholder">
                                    <span>THE CURRENT</span>
                                </div>
                            @endif
                        </a>

                        <div class="editorial-card-body">
                            <div class="story-meta">
                                <span>{{ strtoupper($article->category?->name ?? 'BERITA') }}</span>
                                <span class="meta-divider">/</span>
                                <span>{{ $article->published_at?->format('d M Y') ?? '-' }}</span>
                            </div>

                            <h3>
                                <a href="{{ route('news.show', $article->slug) }}">
                                    {{ $article->title }}
                                </a>
                            </h3>

                            <p>
                                {{ \Illuminate\Support\Str::limit(
                                    trim(strip_tags($article->content)),
                                    125
                                ) }}
                            </p>

                            <div class="card-bottom">
                                <span>
                                    Oleh {{ $article->user?->name ?? 'Redaksi' }}
                                </span>

                                <a href="{{ route('news.show', $article->slug) }}"
                                   aria-label="Baca {{ $article->title }}">
                                    ↗
                                </a>
                            </div>
                        </div>

                    </article>

                @empty

                    <div class="editorial-empty">
                        <h3>Belum Ada Berita</h3>
                        <p>
                            Belum ada artikel yang diterbitkan
                            pada kategori ini.
                        </p>

                        <a href="{{ route('home') }}"
                           class="nr-button nr-button-primary">
                            Kembali ke Beranda
                        </a>
                    </div>

                @endforelse

            </div>

            {{-- PAGINATION --}}
            <div class="tc-pagination">
                {{ $articles->onEachSide(1)->links('pagination::tailwind') }}
            </div>

        </section>

        {{-- BOTTOM SECTION --}}
        <section class="editorial-bottom">
            <span class="editorial-label">STAY INFORMED</span>

            <h2>Setiap Cerita Memiliki Perspektif.</h2>

            <p>
                Terus jelajahi berita dan informasi terbaru
                melalui The Current.
            </p>

            <a href="{{ route('home') }}">
                JELAJAHI SEMUA BERITA <span>↗</span>
            </a>
        </section>

    </main>

@endsection