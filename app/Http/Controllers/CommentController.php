<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    // Menyimpan komentar baru
    public function store(Request $request, Article $article)
    {
        // Hanya artikel yang sudah terbit
        // yang boleh menerima komentar
        abort_unless(
            $article->status === 'published'
            && $article->published_at !== null
            && $article->published_at->lte(now()),
            404
        );

        $validated = $request->validate([
            'content' => [
                'required',
                'string',
                'min:2',
                'max:1000',
            ],
        ]);

        $article->comments()->create([
            'user_id' => $request->user()->id,
            'content' => $validated['content'],
        ]);

        return redirect()
            ->route('news.show', $article->slug)
            ->with('success', 'Komentar berhasil dikirim.');
    }

    // Menghapus komentar
    public function destroy(Request $request, Comment $comment)
    {
        $user = $request->user();

        // Hanya pemilik komentar atau Admin
        // yang boleh menghapus komentar
        abort_unless(
            $comment->user_id === $user->id
            || $user->role === 'admin',
            403
        );

        $slug = $comment->article->slug;

        $comment->delete();

        return redirect()
            ->route('news.show', $slug)
            ->with('success', 'Komentar berhasil dihapus.');
    }
}