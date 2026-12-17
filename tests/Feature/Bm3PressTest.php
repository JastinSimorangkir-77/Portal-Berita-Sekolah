<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Article;
use App\Models\ArticleDailyView;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class Bm3PressTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_public_pages_render_correctly(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('BM3 Press')
            ->assertSee('Login Redaksi')
            ->assertSee('Cari berita...');
        $this->get('/berita')->assertOk()->assertSee('Semua Berita Sekolah');
        $this->get('/berita?q=LKS')->assertOk()->assertSee('Juara 1 LKS');
        $this->get('/agenda')->assertOk()->assertSee('Mendatang')->assertSee('Terlaksana');

        $category = Category::where('slug', 'prestasi')->firstOrFail();
        $this->get('/kategori/'.$category->slug)->assertOk()->assertSee($category->name);
    }

    public function test_article_detail_increments_views_once_per_session_and_has_json_ld(): void
    {
        $article = Article::published()->firstOrFail();
        $initialViews = $article->views_count;

        $this->get(route('articles.show', $article))
            ->assertOk()
            ->assertSee('NewsArticle')
            ->assertSee($article->title);

        $this->assertSame($initialViews + 1, $article->fresh()->views_count);

        $dailyBefore = ArticleDailyView::where('article_id', $article->id)
            ->where('view_date', now()->toDateString())
            ->value('views_count');
        $this->assertNotNull($dailyBefore);

        // Request kedua dalam sesi yang sama tidak menambah views_count
        $this->get(route('articles.show', $article))->assertOk();
        $this->assertSame($initialViews + 1, $article->fresh()->views_count);
    }

    public function test_translate_article_endpoint_returns_translated_content(): void
    {
        Http::fake([
            'translate.googleapis.com/*' => Http::response([[['Translated segment', 'Teks asli']]], 200),
        ]);

        $article = Article::published()->firstOrFail();

        $this->postJson(route('articles.translate'), [
            'article_id' => $article->id,
            'target' => 'en',
        ])
            ->assertOk()
            ->assertJsonStructure(['title', 'excerpt', 'paragraphs']);
    }

    public function test_draft_article_is_not_accessible_publicly(): void
    {
        $draft = Article::where('status', 'draft')->firstOrFail();

        $this->get(route('articles.show', $draft))->assertNotFound();
    }

    public function test_seo_sitemap_and_robots_are_valid(): void
    {
        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=utf-8')
            ->assertSee('<urlset', false);

        $this->get('/robots.txt')
            ->assertOk()
            ->assertSee('Disallow: /admin')
            ->assertSee('Sitemap:');
    }

    public function test_admin_and_editor_authentication_and_rbac(): void
    {
        $this->get('/admin')->assertRedirect(route('admin.login'));

        // Login sebagai editor
        $this->post('/admin/login', [
            'username' => '26editor',
            'password' => 'editor26',
        ])->assertRedirect(route('admin.dashboard'));

        $this->get('/admin')->assertOk()->assertSee('Sekilas')->assertSee('Aktivitas')->assertSee('Draf Cepat');

        // Editor ditolak pada route khusus admin
        $this->get('/admin/categories')->assertForbidden();
        $this->get('/admin/agendas')->assertForbidden();
        $this->get('/admin/editors')->assertForbidden();
        $this->get('/admin/settings')->assertForbidden();

        // Editor tidak boleh menyunting atau menghapus artikel milik admin
        $admin = User::where('username', 'admin26')->firstOrFail();
        $adminArticle = Article::where('user_id', $admin->id)->firstOrFail();

        $this->get(route('admin.articles.edit', $adminArticle))->assertForbidden();
        $this->delete(route('admin.articles.destroy', $adminArticle))->assertForbidden();

        // Editor bisa membuat draf cepat dan tercatat di activity_logs
        $category = Category::firstOrFail();
        $this->post(route('admin.quick-draft'), [
            'title' => 'Draf Uji Coba Editor',
            'category_id' => $category->id,
            'body' => 'Isi draf uji coba dari dashboard.',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertDatabaseHas('articles', [
            'title' => 'Draf Uji Coba Editor',
            'status' => 'draft',
        ]);
        $this->assertTrue(ActivityLog::where('description', 'like', '%Draf Uji Coba Editor%')->exists());
    }

    public function test_admin_can_access_all_management_pages(): void
    {
        $this->post('/admin/login', [
            'username' => 'admin26',
            'password' => '26admin',
        ])->assertRedirect(route('admin.dashboard'));

        $this->get('/admin?days=7')
            ->assertOk()
            ->assertSee('chart-article-views')
            ->assertSee('chart-daily-views');
        $this->get('/admin/categories')->assertOk();
        $this->get('/admin/agendas')->assertOk();
        $this->get('/admin/editors')->assertOk();
        $this->get('/admin/settings')->assertOk();

        $this->postJson('/admin/categories/quick-store', [
            'name' => 'Teknologi Informasi',
        ])->assertCreated()->assertJson(['name' => 'Teknologi Informasi']);
    }
}
