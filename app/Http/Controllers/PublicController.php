<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use App\Models\Article;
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

        $articles = Article::with(['author', 'category'])
            ->published()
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

        return view('public.articles.index', compact('articles', 'search'));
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
}
