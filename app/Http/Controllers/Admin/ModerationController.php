<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;

class ModerationController extends Controller
{
    // Menampilkan artikel yang menunggu persetujuan
    public function index()
    {
        $articles = Article::with(['user', 'category'])
            ->where('status', 'pending')
            ->latest()
            ->paginate(10);

        return view('admin.moderation.index', compact('articles'));
    }

    // Menyetujui artikel
    public function approve(Article $article)
    {
        abort_unless($article->status === 'pending', 409);

        $article->update([
            'status' => 'published',
            'published_at' => now(),
        ]);

        return redirect()->route('admin.moderation.index')
            ->with('success', 'Artikel berhasil diterbitkan.');
    }

    // Menolak artikel
    public function reject(Article $article)
    {
        abort_unless($article->status === 'pending', 409);

        $article->update([
            'status' => 'draft',
            'published_at' => null,
        ]);

        return redirect()->route('admin.moderation.index')
            ->with('success', 'Artikel ditolak dan dikembalikan ke draft.');
    }
}