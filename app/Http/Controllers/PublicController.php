<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use App\Models\Article;
use App\Models\ArticleDailyView;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function home(): View
    {
        $featuredArticles = Article::with(['author', 'category'])
            ->published()
            ->featured()
            ->latest('published_at')
            ->take(3)
            ->get();

        $latestArticles = Article::with(['author', 'category'])
            ->published()
            ->latest('published_at')
            ->take(6)
            ->get();

        $upcomingAgendas = Agenda::upcoming()
            ->take(4)
            ->get();

        $featuredEditors = User::featuredEditors()
            ->orderBy('name')
            ->get();

        return view('public.home', compact(
            'featuredArticles',
            'latestArticles',
            'upcomingAgendas',
            'featuredEditors',
        ));
    }

    public function articles(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $categorySlug = trim((string) $request->query('kategori', ''));
        $selectedCategory = $categorySlug !== ''
            ? Category::where('slug', $categorySlug)->first()
            : null;

        $articles = Article::with(['author', 'category'])
            ->published()
            ->when($selectedCategory, fn ($query) => $query->where('category_id', $selectedCategory->id))
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($subQuery) use ($search): void {
                    $subQuery->where('title', 'like', "%{$search}%")
                        ->orWhere('excerpt', 'like', "%{$search}%")
                        ->orWhere('body', 'like', "%{$search}%");
                });
            })
            ->latest('published_at')
            ->paginate(9)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('public.articles.index', compact(
            'articles',
            'search',
            'categories',
            'selectedCategory'
        ));
    }

    public function category(Category $category): View
    {
        $articles = $category->articles()
            ->with(['author', 'category'])
            ->published()
            ->latest('published_at')
            ->paginate(9);

        return view('public.categories.show', compact('category', 'articles'));
    }

    public function showArticle(Request $request, Article $article): View
    {
        if ($article->status !== 'published' || ! $article->published_at || $article->published_at->isFuture()) {
            abort(404);
        }

        $article->load(['author', 'category']);

        // Hindari penghitungan ganda dalam satu sesi browser yang sama
        $sessionKey = "viewed_article_{$article->id}";
        if (! $request->session()->has($sessionKey)) {
            $article->increment('views_count');

            $dailyView = ArticleDailyView::firstOrCreate(
                [
                    'article_id' => $article->id,
                    'view_date' => now()->toDateString(),
                ],
                ['views_count' => 0]
            );
            $dailyView->increment('views_count');

            $request->session()->put($sessionKey, true);
        }

        $relatedArticles = Article::with(['author', 'category'])
            ->published()
            ->where('category_id', $article->category_id)
            ->where('id', '!=', $article->id)
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('public.articles.show', compact('article', 'relatedArticles'));
    }

    public function agendas(): View
    {
        $upcomingAgendas = Agenda::upcoming()->get();
        $completedAgendas = Agenda::completed()->get();

        return view('public.agendas.index', compact('upcomingAgendas', 'completedAgendas'));
    }

    public function gallery(Request $request): View
    {
        $categorySlug = trim((string) $request->query('kategori', ''));
        $selectedCategory = $categorySlug !== ''
            ? Category::where('slug', $categorySlug)->first()
            : null;

        $photos = Article::with('category')
            ->published()
            ->whereNotNull('cover_image')
            ->where('cover_image', '!=', '')
            ->when($selectedCategory, fn ($query) => $query->where('category_id', $selectedCategory->id))
            ->latest('published_at')
            ->paginate(12)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('public.gallery.index', compact('photos', 'categories', 'selectedCategory'));
    }

    public function about(): View
    {
        $categories = Category::withCount(['articles' => fn ($q) => $q->published()])
            ->orderBy('name')
            ->get();

        $team = User::orderByRaw("CASE WHEN role = 'admin' THEN 0 ELSE 1 END")
            ->orderByDesc('is_featured_editor')
            ->orderBy('name')
            ->get();

        return view('public.about', compact('categories', 'team'));
    }
}
