<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Article;
use App\Models\ArticleDailyView;
use App\Models\Category;
use App\Models\Gallery;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class Bm3PressTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_public_pages_render_and_follow_search_bar_rules(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('BM3 Press')
            ->assertSee('Masuk')
            ->assertDontSee('Kembali ke Dashboard')
            ->assertDontSee('id="articles-search"', false);

        $this->get('/agenda')
            ->assertOk()
            ->assertSee('Mendatang')
            ->assertSee('Terlaksana')
            ->assertDontSee('id="articles-search"', false);

        $this->get('/galeri')
            ->assertOk()
            ->assertSee('Galeri Foto Sekolah')
            ->assertDontSee('Baca Berita Terkait')
            ->assertDontSee('id="gallery-kategori"', false)
            ->assertDontSee('id="articles-search"', false);

        $this->get('/tentang')
            ->assertOk()
            ->assertSee('Tim Redaksi')
            ->assertSee('Rubrik Liputan')
            ->assertDontSee('id="articles-search"', false);

        $this->get('/berita')
            ->assertOk()
            ->assertSee('Semua Berita Sekolah')
            ->assertSee('id="articles-search"', false)
            ->assertSee('id="filter-kategori"', false);

        $this->get('/berita?q=LKS')->assertOk()->assertSee('Juara 1 LKS');

        $category = Category::where('slug', 'prestasi')->firstOrFail();
        $this->get('/kategori/'.$category->slug)
            ->assertOk()
            ->assertSee($category->name)
            ->assertSee('id="category-search"', false);
    }

    public function test_article_detail_increments_views_once_per_session_and_has_tts_and_json_ld(): void
    {
        $article = Article::published()->firstOrFail();
        $initialViews = $article->views_count;

        $this->get(route('articles.show', $article))
            ->assertOk()
            ->assertSee('NewsArticle')
            ->assertSee('bm3AudioPlayer')
            ->assertSee('Dengarkan')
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
            ->assertSee('<urlset', false)
            ->assertSee('/galeri')
            ->assertSee('/tentang');

        $this->get('/robots.txt')
            ->assertOk()
            ->assertSee('Disallow: /admin')
            ->assertSee('Sitemap:');
    }

    public function test_back_to_dashboard_button_visibility_for_guest_admin_and_editor(): void
    {
        // Guest: tidak melihat Kembali ke Dashboard
        $this->get('/')
            ->assertOk()
            ->assertSee('Masuk')
            ->assertDontSee('Kembali ke Dashboard');

        // Admin: melihat tepat 1 tombol Kembali ke Dashboard
        $admin = User::where('username', 'admin26')->firstOrFail();
        $adminResponse = $this->actingAs($admin)->get('/')->assertOk();
        $this->assertSame(1, substr_count($adminResponse->getContent(), 'Kembali ke Dashboard'));

        // Editor: melihat tepat 1 tombol Kembali ke Dashboard
        $editor = User::where('username', '26editor')->firstOrFail();
        $editorResponse = $this->actingAs($editor)->get('/')->assertOk();
        $this->assertSame(1, substr_count($editorResponse->getContent(), 'Kembali ke Dashboard'));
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

    public function test_gallery_management_and_rbac_for_admin_and_editor(): void
    {
        Storage::fake('public');

        $admin = User::where('username', 'admin26')->firstOrFail();
        $editor = User::where('username', '26editor')->firstOrFail();

        // Admin unggah foto galeri
        $this->actingAs($admin)->post(route('admin.galeri.store'), [
            'image' => UploadedFile::fake()->image('kegiatan-admin.jpg'),
            'description' => 'Foto kegiatan upacara dari admin.',
            'published_at' => '2026-12-17',
        ])->assertRedirect(route('admin.galeri.index'));

        $adminPhoto = Gallery::where('description', 'Foto kegiatan upacara dari admin.')->firstOrFail();
        Storage::disk('public')->assertExists($adminPhoto->image_path);

        // Editor unggah foto miliknya sendiri
        $this->actingAs($editor)->post(route('admin.galeri.store'), [
            'image' => UploadedFile::fake()->image('kegiatan-editor.jpg'),
            'description' => 'Foto liputan OSIS dari editor.',
            'published_at' => '2026-12-17',
        ])->assertRedirect(route('admin.galeri.index'));

        // Editor tidak boleh edit atau hapus foto milik admin (403)
        $this->actingAs($editor)->get(route('admin.galeri.edit', $adminPhoto))->assertForbidden();
        $this->actingAs($editor)->delete(route('admin.galeri.destroy', $adminPhoto))->assertForbidden();

        // Foto yang diunggah tampil di /galeri publik
        $this->get('/galeri')
            ->assertOk()
            ->assertSee('Foto kegiatan upacara dari admin.')
            ->assertSee('Foto liputan OSIS dari editor.')
            ->assertSee('17 Desember 2026');
    }

    public function test_homepage_only_shows_featured_articles_and_editor_cannot_set_featured(): void
    {
        $nonFeatured = Article::published()->where('is_featured', false)->firstOrFail();
        $featured = Article::published()->where('is_featured', true)->firstOrFail();

        $this->get('/')
            ->assertOk()
            ->assertSee($featured->title)
            ->assertDontSee($nonFeatured->title)
            ->assertSee('Lihat Semua Berita');

        // Jika tidak ada berita pilihan, tampilkan empty state sopan
        Article::query()->update(['is_featured' => false]);
        $this->get('/')
            ->assertOk()
            ->assertSee('Belum ada berita pilihan redaksi untuk ditampilkan.');

        // Editor tidak boleh menandai berita sebagai Berita Pilihan
        $editor = User::where('username', '26editor')->firstOrFail();
        $category = Category::firstOrFail();

        $this->actingAs($editor)->post(route('admin.articles.store'), [
            'title' => 'Berita Editor Paksa Featured',
            'category_id' => $category->id,
            'excerpt' => 'Ringkasan berita editor.',
            'body' => 'Isi berita editor lengkap.',
            'status' => 'published',
            'is_featured' => '1',
        ])->assertRedirect(route('admin.articles.index'));

        $this->assertDatabaseHas('articles', [
            'title' => 'Berita Editor Paksa Featured',
            'is_featured' => false,
        ]);

        $this->actingAs($editor)
            ->patch(route('admin.articles.toggle-featured', $featured))
            ->assertForbidden();
    }

    public function test_dashboard_article_chart_updates_when_articles_added_deleted_or_status_toggled(): void
    {
        $admin = User::where('username', 'admin26')->firstOrFail();
        $category = Category::firstOrFail();
        $initialCount = Article::where('status', 'published')->count();

        // 1. Tambah berita baru status published (0 penonton) -> grafik bertambah 1
        $this->actingAs($admin)->post(route('admin.articles.store'), [
            'title' => 'Berita Baru Grafik Nol Penonton',
            'category_id' => $category->id,
            'excerpt' => 'Ringkasan berita baru.',
            'body' => 'Isi berita baru.',
            'status' => 'published',
        ])->assertRedirect(route('admin.articles.index'));

        $this->actingAs($admin)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertViewHas('articleChart', fn (array $chart) => in_array('Berita Baru Grafik Nol Penonton', $chart['fullTitles'], true))
            ->assertSee('Pembaca per Berita Terbit ('.($initialCount + 1).' Berita)');

        // 2. Ubah berita terbit menjadi draft -> grafik berkurang 1
        $newArticle = Article::where('title', 'Berita Baru Grafik Nol Penonton')->firstOrFail();
        $this->actingAs($admin)->put(route('admin.articles.update', $newArticle), [
            'title' => $newArticle->title,
            'category_id' => $category->id,
            'excerpt' => $newArticle->excerpt,
            'body' => $newArticle->body,
            'status' => 'draft',
        ])->assertRedirect(route('admin.articles.index'));

        $this->actingAs($admin)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertViewHas('articleChart', fn (array $chart) => ! in_array('Berita Baru Grafik Nol Penonton', $chart['fullTitles'], true))
            ->assertSee('Pembaca per Berita Terbit ('.$initialCount.' Berita)');

        // 3. Ubah draft menjadi published -> grafik bertambah 1 lagi
        $this->actingAs($admin)->put(route('admin.articles.update', $newArticle), [
            'title' => $newArticle->title,
            'category_id' => $category->id,
            'excerpt' => $newArticle->excerpt,
            'body' => $newArticle->body,
            'status' => 'published',
        ])->assertRedirect(route('admin.articles.index'));

        $this->actingAs($admin)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertViewHas('articleChart', fn (array $chart) => in_array('Berita Baru Grafik Nol Penonton', $chart['fullTitles'], true))
            ->assertSee('Pembaca per Berita Terbit ('.($initialCount + 1).' Berita)');

        // 4. Hapus berita -> grafik berkurang 1
        $this->actingAs($admin)->delete(route('admin.articles.destroy', $newArticle))
            ->assertRedirect(route('admin.articles.index'));

        $this->actingAs($admin)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertViewHas('articleChart', fn (array $chart) => ! in_array('Berita Baru Grafik Nol Penonton', $chart['fullTitles'], true))
            ->assertSee('Pembaca per Berita Terbit ('.$initialCount.' Berita)');
    }
}
