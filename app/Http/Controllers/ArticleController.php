<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ArticleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
public function index()
{
    $articles = auth()->user()->articles()->latest()->get();

    return view('articles.index', compact('articles'));
}

    /**
     * Show the form for creating a new resource.
     */
public function create()
{
    $categories = auth()->user()->categories;

    return view('articles.create', compact('categories'));
}

    /**
     * Store a newly created resource in storage.
     */
public function store(Request $request)
{
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'content' => 'required|string',
        'category_id' => 'required|exists:categories,id',
        'thumbnail' => 'nullable|image|max:2048',
        'status' => 'required|in:draft,published',
    ]);

    if ($request->hasFile('thumbnail')) {
        $validated['thumbnail'] = $request->file('thumbnail')->store('thumbnails', 'public');
    }

    $validated['slug'] = Str::slug($validated['title']);
    $validated['user_id'] = auth()->id();

    Article::create($validated);

    return redirect()->route('articles.index');
}

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
public function edit(string $id)
{
    $article = Article::findOrFail($id);

    if ($article->user_id !== auth()->id()) {
        abort(403);
    }

    $categories = auth()->user()->categories;

    return view('articles.edit', compact('article', 'categories'));
}
    /**
     * Update the specified resource in storage.
     */
public function update(Request $request, string $id)
{
    $article = Article::findOrFail($id);

    if ($article->user_id !== auth()->id()) {
        abort(403);
    }

    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'content' => 'required|string',
        'category_id' => 'required|exists:categories,id',
        'thumbnail' => 'nullable|image|max:2048',
        'status' => 'required|in:draft,published',
    ]);

    if ($request->hasFile('thumbnail')) {
        if ($article->thumbnail) {
            Storage::disk('public')->delete($article->thumbnail);
        }

        $validated['thumbnail'] = $request->file('thumbnail')->store('thumbnails', 'public');
    }

    $validated['slug'] = Str::slug($validated['title']);

    $article->update($validated);

    return redirect()->route('articles.index');
}

    /**
     * Remove the specified resource from storage.
     */
public function destroy(string $id)
{
    $article = Article::findOrFail($id);

    if ($article->user_id !== auth()->id()) {
        abort(403);
    }

    if ($article->thumbnail) {
        Storage::disk('public')->delete($article->thumbnail);
    }

    $article->delete();

    return redirect()->route('articles.index');
}
}
