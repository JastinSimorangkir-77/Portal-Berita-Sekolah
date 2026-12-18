<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Agenda;
use App\Models\Article;
use App\Models\ArticleDailyView;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $days = in_array((int) $request->query('days'), [7, 14, 30], true)
            ? (int) $request->query('days')
            : 14;

        // Panel 1: Sekilas
        $articleQuery = Article::query();
        if ($user->isEditor()) {
            $articleQuery->where('user_id', $user->id);
        }

        $summary = [
            'total_articles' => (clone $articleQuery)->count(),
            'published_articles' => (clone $articleQuery)->where('status', 'published')->count(),
            'draft_articles' => (clone $articleQuery)->where('status', 'draft')->count(),
            'upcoming_agendas' => Agenda::upcoming()->count(),
            'total_categories' => Category::count(),
        ];

        // Data Grafik 1: Pembaca per Berita Terbit (semua berita published, terbaru di awal)
        $publishedArticles = (clone $articleQuery)
            ->where('status', 'published')
            ->latest('published_at')
            ->latest('id')
            ->get(['title', 'views_count']);

        $articleChart = [
            'labels' => $publishedArticles->map(fn (Article $a) => Str::limit($a->title, 24))->values()->all(),
            'fullTitles' => $publishedArticles->pluck('title')->values()->all(),
            'values' => $publishedArticles->pluck('views_count')->values()->all(),
        ];

        // Data Grafik 2: Total Pembaca per Hari (7 / 14 / 30 hari terakhir)
        $startDate = now()->subDays($days - 1)->startOfDay();
        $dailyTotals = ArticleDailyView::query()
            ->where('view_date', '>=', $startDate->toDateString())
            ->when($user->isEditor(), function ($query) use ($user): void {
                $query->whereHas('article', fn ($q) => $q->where('user_id', $user->id));
            })
            ->selectRaw('view_date, SUM(views_count) as total_views')
            ->groupBy('view_date')
            ->pluck('total_views', 'view_date')
            ->mapWithKeys(fn ($val, $date) => [substr((string) $date, 0, 10) => (int) $val]);

        $dailyLabels = [];
        $dailyValues = [];
        for ($i = $days - 1; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $dateKey = $date->toDateString();
            $dailyLabels[] = $date->translatedFormat('d M');
            $dailyValues[] = $dailyTotals->get($dateKey, 0);
        }

        $dailyChart = [
            'labels' => $dailyLabels,
            'values' => $dailyValues,
        ];

        // Panel 2: Aktivitas terbaru
        $recentActivities = ActivityLog::with('user')
            ->latest('created_at')
            ->take(8)
            ->get();

        // Panel 3: Draf Cepat
        $categories = Category::orderBy('name')->get();

        return view('admin.dashboard', compact(
            'summary',
            'days',
            'articleChart',
            'dailyChart',
            'recentActivities',
            'categories'
        ));
    }

    public function quickDraft(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'category_id' => ['required', 'exists:categories,id'],
            'body' => ['required', 'string'],
        ], [
            'title.required' => 'Judul draf wajib diisi.',
            'category_id.required' => 'Kategori rubrik wajib dipilih.',
            'body.required' => 'Isi draf tidak boleh kosong.',
        ]);

        $baseSlug = Str::slug($validated['title']) ?: 'draf-berita';
        $slug = $baseSlug;
        $counter = 2;
        while (Article::where('slug', $slug)->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        Article::create([
            'user_id' => $request->user()->id,
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'slug' => $slug,
            'excerpt' => Str::limit(strip_tags($validated['body']), 160),
            'body' => $validated['body'],
            'status' => 'draft',
            'is_featured' => false,
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Draf cepat berhasil disimpan.');
    }
}
