<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\PublicArticleController;
use App\Http\Controllers\CommentController;

Route::get('/', [PublicArticleController::class, 'index'])->name('public.index');


Route::get('/artikel/{slug}', [PublicArticleController::class, 'show'])->name('public.show'); 

Route::get('/dashboard', function () {
    $totalArticles = auth()->user()->articles()->count();
    $totalCategories = auth()->user()->categories()->count();
    $totalPublished = auth()->user()->articles()->where('status', 'published')->count();
    $latestArticles = auth()->user()->articles()->latest()->take(5)->get();
    $recentComments = \App\Models\Comment::whereIn('article_id', auth()->user()->articles()->pluck('id'))->latest()->take(5)->get();

    return view('dashboard', compact('totalArticles', 'totalCategories', 'totalPublished', 'latestArticles', 'recentComments'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::resource('categories', CategoryController::class);
      Route::resource('articles', ArticleController::class);
      Route::post('/artikel/{article}/comments', [CommentController::class, 'store'])->name('comments.store');
});

require __DIR__.'/auth.php';
