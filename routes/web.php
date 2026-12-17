<?php

use App\Http\Controllers\Admin\AgendaController as AdminAgendaController;
use App\Http\Controllers\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EditorController as AdminEditorController;
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

// Portal Publik
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/berita', [PublicController::class, 'articles'])->name('articles.index');
Route::get('/berita/{article:slug}', [PublicController::class, 'showArticle'])->name('articles.show');
Route::get('/kategori/{category:slug}', [PublicController::class, 'category'])->name('categories.show');
Route::get('/agenda', [PublicController::class, 'agendas'])->name('agendas.index');
Route::get('/galeri', [PublicController::class, 'gallery'])->name('gallery.index');
Route::get('/tentang', [PublicController::class, 'about'])->name('about');

// SEO
Route::get('/sitemap.xml', [SitemapController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SitemapController::class, 'robots'])->name('robots');

// CMS /admin
Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::middleware('guest')->group(function (): void {
        Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    });

    Route::middleware('auth')->group(function (): void {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::post('/quick-draft', [DashboardController::class, 'quickDraft'])->name('quick-draft');

        Route::resource('articles', AdminArticleController::class)->except(['show']);
        Route::resource('galeri', AdminGalleryController::class)->except(['show']);

        Route::middleware('role:admin')->group(function (): void {
            Route::patch('/articles/{article}/toggle-featured', [AdminArticleController::class, 'toggleFeatured'])
                ->name('articles.toggle-featured');

            Route::post('/categories/quick-store', [AdminCategoryController::class, 'quickStore'])
                ->name('categories.quick-store');
            Route::resource('categories', AdminCategoryController::class)->except(['show']);
            Route::resource('agendas', AdminAgendaController::class)->except(['show']);
            Route::resource('editors', AdminEditorController::class)->except(['show']);
            Route::patch('/editors/{editor}/toggle-featured', [AdminEditorController::class, 'toggleFeatured'])
                ->name('editors.toggle-featured');

            Route::get('/settings', [AdminSettingController::class, 'edit'])->name('settings.edit');
            Route::put('/settings', [AdminSettingController::class, 'update'])->name('settings.update');
        });
    });
});
