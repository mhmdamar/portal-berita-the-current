<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Request;

class PublicArticleController extends Controller
{
    // Halaman utama Portal Berita
    public function index(Request $request)
    {
        // Mengambil seluruh kategori
        $categories = Category::orderBy('name')->get();

        // Query artikel yang sudah diterbitkan
        $query = Article::with(['user', 'category'])
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());

        // Filter berdasarkan pencarian berita
        if ($request->filled('search')) {

            $search = trim($request->input('search'));

            $query->where(function ($q) use ($search) {

                $q->where('title', 'like', '%' . $search . '%')
                  ->orWhere('content', 'like', '%' . $search . '%');

            });
        }

        // Filter berdasarkan kategori
        if ($request->filled('category')) {

            $query->whereHas('category', function ($categoryQuery) use ($request) {

                $categoryQuery->where(
                    'slug',
                    $request->category
                );

            });
        }

        // Mengurutkan artikel terbaru dan pagination
        $articles = $query
            ->orderByDesc('published_at')
            ->paginate(9)
            ->withQueryString();

        return view('news.index', compact(
            'articles',
            'categories'
        ));
    }


    // Detail artikel dan komentar
    public function show(string $slug)
    {
        $article = Article::with([
            'user',
            'category',
        ])
            ->where('slug', $slug)
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->firstOrFail();

        // Mengambil komentar artikel
        $comments = $article->comments()
            ->with('user')
            ->latest()
            ->paginate(10);

        return view('news.show', compact(
            'article',
            'comments'
        ));
    }
}