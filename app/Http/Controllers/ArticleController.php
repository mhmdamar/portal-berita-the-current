<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ArticleController extends Controller
{
    // Menampilkan daftar artikel
    public function index()
    {
        $user = auth()->user();

        $query = Article::with(['category', 'user']);

        // Penulis hanya melihat artikelnya sendiri
        if ($user->role === 'penulis') {
            $query->where('user_id', $user->id);
        }

        $articles = $query->latest()->paginate(10);

        return view('articles.index', compact('articles'));
    }

    // Form tambah artikel
    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('articles.create', compact('categories'));
    }

    // Menyimpan artikel
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'content' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
        
        $validated['content'] = clean($validated['content']);
        $slug = Str::slug($validated['title']);

        $validated['slug'] = $slug . '-' . Str::lower(Str::random(6));
        $validated['user_id'] = auth()->id();

        // Artikel dari penulis menunggu moderasi
        // Artikel dari admin langsung diterbitkan
        $validated['status'] = auth()->user()->role === 'admin'
            ? 'published'
            : 'pending';

        if ($validated['status'] === 'published') {
            $validated['published_at'] = now();
        }

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('articles', 'public');
        }

        Article::create($validated);

        return redirect()->route('articles.index')
            ->with('success', 'Artikel berhasil ditambahkan.');
    }

    // Form edit artikel
    public function edit(Article $article)
    {
        $this->authorizeArticle($article);

        $categories = Category::orderBy('name')->get();

        return view('articles.edit', compact('article', 'categories'));
    }

    // Memperbarui artikel
    public function update(Request $request, Article $article)
    {
        $this->authorizeArticle($article);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'content' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($article->status === 'published' && auth()->user()->role === 'penulis') {
            $validated['status'] = 'pending';
            $validated['published_at'] = null;
        }

        if ($request->hasFile('image')) {
            if ($article->image) {
                \Illuminate\Support\Facades\Storage::disk('public')
                    ->delete($article->image);
            }

            $validated['image'] = $request->file('image')
                ->store('articles', 'public');
        }

        $article->update($validated);

        return redirect()->route('articles.index')
            ->with('success', 'Artikel berhasil diperbarui.');
    }

    // Menghapus artikel
    public function destroy(Article $article)
    {
        $this->authorizeArticle($article);

        if ($article->image) {
            \Illuminate\Support\Facades\Storage::disk('public')
                ->delete($article->image);
        }

        $article->delete();

        return redirect()->route('articles.index')
            ->with('success', 'Artikel berhasil dihapus.');
    }

    // Memeriksa hak akses artikel
    private function authorizeArticle(Article $article): void
    {
        $user = auth()->user();

        if ($user->role === 'penulis' && $article->user_id !== $user->id) {
            abort(403, 'Anda tidak memiliki akses ke artikel ini.');
        }

        if (!in_array($user->role, ['admin', 'penulis'], true)) {
            abort(403);
        }
    }
}