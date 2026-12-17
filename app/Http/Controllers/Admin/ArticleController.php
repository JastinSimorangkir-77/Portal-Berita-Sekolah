<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ArticleRequest;
use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $status = $request->query('status');

        $articles = Article::with(['author', 'category'])
            ->when($user->isEditor(), fn ($q) => $q->where('user_id', $user->id))
            ->when(in_array($status, ['draft', 'published'], true), fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.articles.index', compact('articles', 'status'));
    }

    public function create(): View
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.articles.create', compact('categories'));
    }

    public function store(ArticleRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $user = $request->user();

        $slug = $this->resolveUniqueSlug($data['slug'] ?? $data['title']);
        $coverPath = $request->hasFile('cover_image')
            ? $request->file('cover_image')->store('covers', 'public')
            : null;

        Article::create([
            'user_id' => $user->id,
            'category_id' => $data['category_id'],
            'title' => $data['title'],
            'slug' => $slug,
            'excerpt' => $data['excerpt'],
            'body' => $data['body'],
            'cover_image' => $coverPath,
            'status' => $data['status'],
            'is_featured' => $user->isAdmin() ? $request->boolean('is_featured') : false,
            'published_at' => $data['status'] === 'published' ? now() : null,
        ]);

        return redirect()->route('admin.articles.index')->with('success', 'Berita berhasil disimpan.');
    }

    public function edit(Article $article): View
    {
        Gate::authorize('update', $article);
        $categories = Category::orderBy('name')->get();

        return view('admin.articles.edit', compact('article', 'categories'));
    }

    public function update(ArticleRequest $request, Article $article): RedirectResponse
    {
        Gate::authorize('update', $article);

        $data = $request->validated();
        $user = $request->user();

        $slug = $this->resolveUniqueSlug($data['slug'] ?? $data['title'], $article->id);
        $coverPath = $article->cover_image;

        if ($request->hasFile('cover_image')) {
            if ($coverPath && ! str_starts_with($coverPath, 'http')) {
                Storage::disk('public')->delete($coverPath);
            }
            $coverPath = $request->file('cover_image')->store('covers', 'public');
        }

        $publishedAt = $article->published_at;
        if ($data['status'] === 'published' && ! $publishedAt) {
            $publishedAt = now();
        } elseif ($data['status'] === 'draft') {
            $publishedAt = null;
        }

        $article->update([
            'category_id' => $data['category_id'],
            'title' => $data['title'],
            'slug' => $slug,
            'excerpt' => $data['excerpt'],
            'body' => $data['body'],
            'cover_image' => $coverPath,
            'status' => $data['status'],
            'is_featured' => $user->isAdmin() ? $request->boolean('is_featured') : $article->is_featured,
            'published_at' => $publishedAt,
        ]);

        return redirect()->route('admin.articles.index')->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy(Article $article): RedirectResponse
    {
        Gate::authorize('delete', $article);

        if ($article->cover_image && ! str_starts_with($article->cover_image, 'http')) {
            Storage::disk('public')->delete($article->cover_image);
        }

        $article->delete();

        return redirect()->route('admin.articles.index')->with('success', 'Berita berhasil dihapus.');
    }

    public function toggleFeatured(Article $article): RedirectResponse
    {
        Gate::authorize('feature', Article::class);

        $article->update([
            'is_featured' => ! $article->is_featured,
        ]);

        $message = $article->is_featured
            ? 'Berita ditandai sebagai Berita Pilihan.'
            : 'Berita dihapus dari daftar Berita Pilihan.';

        return back()->with('success', $message);
    }

    private function resolveUniqueSlug(string $source, ?int $ignoreId = null): string
    {
        $base = Str::slug($source) ?: 'berita';
        $slug = $base;
        $counter = 2;

        while (
            Article::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
