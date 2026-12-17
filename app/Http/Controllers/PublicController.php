<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use App\Models\Article;
use App\Models\ArticleDailyView;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\Rule;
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

    public function translateArticle(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'article_id' => ['required', 'integer', 'exists:articles,id'],
            'target' => ['required', 'string', Rule::in(['en', 'ja', 'ko', 'ar', 'zh-CN'])],
        ]);

        $article = Article::published()->findOrFail($validated['article_id']);
        $target = $validated['target'];
        $cacheKey = "article_translate_{$article->id}_{$target}";

        $cached = Cache::get($cacheKey);
        if (is_array($cached)) {
            return response()->json($cached);
        }

        try {
            $paragraphs = array_values(array_filter(
                preg_split("/\r\n|\n|\r/", trim($article->body)),
                fn (string $p): bool => trim($p) !== ''
            ));

            $translatedTitle = $this->translateText($article->title, $target);
            $translatedExcerpt = $this->translateText($article->excerpt, $target);
            $translatedParagraphs = array_map(
                fn (string $paragraph): string => $this->translateText($paragraph, $target),
                $paragraphs
            );

            $result = [
                'title' => $translatedTitle,
                'excerpt' => $translatedExcerpt,
                'paragraphs' => $translatedParagraphs,
            ];

            Cache::put($cacheKey, $result, now()->addDays(7));

            return response()->json($result);
        } catch (\Throwable) {
            return response()->json([
                'message' => 'Gagal menerjemahkan artikel. Periksa koneksi internet Anda atau coba beberapa saat lagi.',
            ], 502);
        }
    }

    public function agendas(): View
    {
        $upcomingAgendas = Agenda::upcoming()->get();
        $completedAgendas = Agenda::completed()->get();

        return view('public.agendas.index', compact('upcomingAgendas', 'completedAgendas'));
    }

    private function translateText(string $text, string $targetLang): string
    {
        $clean = trim(strip_tags($text));
        if ($clean === '') {
            return '';
        }

        $response = Http::timeout(10)->get('https://translate.googleapis.com/translate_a/single', [
            'client' => 'gtx',
            'sl' => 'id',
            'tl' => $targetLang,
            'dt' => 't',
            'q' => $clean,
        ]);

        if (! $response->successful()) {
            throw new \RuntimeException('Translation API failed.');
        }

        $payload = $response->json();
        if (! is_array($payload) || ! isset($payload[0]) || ! is_array($payload[0])) {
            throw new \RuntimeException('Unexpected translation response.');
        }

        $output = '';
        foreach ($payload[0] as $segment) {
            if (isset($segment[0]) && is_string($segment[0])) {
                $output .= $segment[0];
            }
        }

        return trim($output) !== '' ? trim($output) : $clean;
    }
}
