<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;
use App\Models\Category;

class PublicArticleController extends Controller
{
    public function index(Request $request)
{
    $articles = Article::where('status', 'published')
        ->when($request->search, function ($query, $search) {
            $query->where('title', 'like', '%' . $search . '%');
        })
        ->when($request->category, function ($query, $category) {
            $query->where('category_id', $category);
        })
        ->latest()
        ->get();

    $categories = Category::all();

    return view('public.index', compact('articles', 'categories'));
}
public function show(string $slug)
{
    $article = Article::where('slug', $slug)
        ->where('status', 'published')
        ->firstOrFail();

    return view('public.show', compact('article'));
}
}
