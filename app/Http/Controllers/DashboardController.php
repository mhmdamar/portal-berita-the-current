<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use App\Models\Comment;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        return match ($request->user()->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'penulis' => redirect()->route('penulis.dashboard'),
            'pembaca' => redirect()->route('pembaca.dashboard'),
            default => abort(403),
        };
    }

    public function admin()
    {
        return view('dashboard-role', [
            'judul' => 'Dashboard Admin',
            'role' => 'admin',
            'stats' => [
                'Total Artikel' => Article::count(),
                'Menunggu Moderasi' => Article::where('status', 'pending')->count(),
                'Kategori' => Category::count(),
                'Pengguna' => User::count(),
                'Komentar' => Comment::count(),
            ],
        ]);
    }

    public function penulis()
    {
        $articles = Article::where('user_id', auth()->id());

        return view('dashboard-role', [
            'judul' => 'Dashboard Penulis',
            'role' => 'penulis',
            'stats' => [
                'Artikel Saya' => (clone $articles)->count(),
                'Menunggu Moderasi' => (clone $articles)->where('status', 'pending')->count(),
                'Diterbitkan' => (clone $articles)->where('status', 'published')->count(),
            ],
        ]);
    }

    public function pembaca()
    {
        return view('dashboard-role', [
            'judul' => 'Dashboard Pembaca',
            'role' => 'pembaca',
            'stats' => [
                'Komentar Saya' => Comment::where('user_id', auth()->id())->count(),
                'Berita Terbit' => Article::where('status', 'published')
                    ->whereNotNull('published_at')
                    ->where('published_at', '<=', now())
                    ->count(),
            ],
        ]);
    }
}