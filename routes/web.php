<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\PublicArticleController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ModerationController;

// Halaman utama Portal Berita
Route::get('/', [
    PublicArticleController::class, 'index'
])->name('home');

// Halaman detail berita
Route::get('/berita/{slug}', [
    PublicArticleController::class, 'show'
])->name('news.show');

// Semua route yang membutuhkan login
Route::middleware(['auth'])->group(function () {

    // Dashboard berdasarkan role
    Route::get('/dashboard', [
        DashboardController::class, 'index'
    ])->name('dashboard');

    // Dashboard Admin
    Route::get('/admin/dashboard', [
        DashboardController::class, 'admin'
    ])->middleware('role:admin')
      ->name('admin.dashboard');

    // Dashboard Penulis
    Route::get('/penulis/dashboard', [
        DashboardController::class, 'penulis'
    ])->middleware('role:penulis')
      ->name('penulis.dashboard');

    // Dashboard Pembaca
    Route::get('/pembaca/dashboard', [
        DashboardController::class, 'pembaca'
    ])->middleware('role:pembaca')
      ->name('pembaca.dashboard');

    // Profile Laravel Breeze
    Route::get('/profile', [
        ProfileController::class, 'edit'
    ])->name('profile.edit');

    Route::patch('/profile', [
        ProfileController::class, 'update'
    ])->name('profile.update');

    Route::delete('/profile', [
        ProfileController::class, 'destroy'
    ])->name('profile.destroy');

    // Menambahkan komentar
    Route::post('/articles/{article}/comments', [
        CommentController::class, 'store'
    ])->name('comments.store');

    // Menghapus komentar
    Route::delete('/comments/{comment}', [
        CommentController::class, 'destroy'
    ])->name('comments.destroy');

    // CRUD Artikel untuk Admin dan Penulis
    Route::middleware('role:admin,penulis')
        ->group(function () {

            Route::resource(
                'articles',
                ArticleController::class
            )->except(['show']);

        });

    // Fitur khusus Admin
    Route::middleware('role:admin')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {

            // CRUD Kategori
            Route::resource(
                'categories',
                CategoryController::class
            )->except(['show']);

            // Daftar artikel menunggu moderasi
            Route::get('/moderation', [
                ModerationController::class, 'index'
            ])->name('moderation.index');

            // Menyetujui artikel
            Route::patch('/moderation/{article}/approve', [
                ModerationController::class, 'approve'
            ])->name('moderation.approve');

            // Menolak artikel
            Route::patch('/moderation/{article}/reject', [
                ModerationController::class, 'reject'
            ])->name('moderation.reject');

        });

});

// Route Login, Register, dan Logout
require __DIR__.'/auth.php';