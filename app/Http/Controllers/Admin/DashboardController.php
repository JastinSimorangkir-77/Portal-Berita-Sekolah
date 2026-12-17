<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Agenda;
use App\Models\Article;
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

        // Panel 2: Aktivitas terbaru
        $recentActivities = ActivityLog::with('user')
            ->latest('created_at')
            ->take(8)
            ->get();

        // Panel 3: Draf Cepat (butuh daftar kategori)
        $categories = Category::orderBy('name')->get();

        return view('admin.dashboard', compact('summary', 'recentActivities', 'categories'));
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
