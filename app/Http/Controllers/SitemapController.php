<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function sitemap(): Response
    {
        $articles = Article::published()
            ->latest('published_at')
            ->get(['slug', 'updated_at', 'published_at']);

        $categories = Category::orderBy('name')->get(['slug', 'updated_at']);

        return response()
            ->view('public.sitemap', compact('articles', 'categories'))
            ->header('Content-Type', 'application/xml; charset=utf-8');
    }

    public function robots(): Response
    {
        $lines = [
            'User-agent: *',
            'Disallow: /admin',
            'Sitemap: '.url('/sitemap.xml'),
        ];

        return response(implode("\n", $lines)."\n", 200)
            ->header('Content-Type', 'text/plain; charset=utf-8');
    }
}
