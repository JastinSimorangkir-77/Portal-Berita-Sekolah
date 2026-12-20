# BM3 Press => Portal Berita & Agenda Sekolah

**BM3 Press** adalah sistem pengelolaan konten (CMS) dan portal berita digital resmi untuk **SMK Bina Mandiri Multimedia**, dibangun menggunakan **Laravel PHP**, **MySQL**, **Blade Template Engine**, **Tailwind CSS v4**, **Alpine.js**, dan **JavaScript**.

---

## 1. Fitur Utama

### A. Portal Publik
- **Homepage Editorial (`/`):** Menampilkan Berita Pilihan Redaksi, Agenda Sekolah Mendatang, dan Daftar Editor Terpilih.
- **Navigasi & Pencarian Berita (`/berita` & `/kategori/{slug}`):** Halaman Semua Berita dengan pencarian kata kunci serta halaman khusus tiap Kategori Rubrik.
- **Detail Berita SEO-Ready (`/berita/{slug}`):** Dilengkapi breadcrumb, informasi penulis & waktu terbit, gambar sampul, berita terkait, serta Structured Data JSON-LD `NewsArticle`.
- **Agenda Sekolah (`/agenda`):** Menampilkan jadwal kegiatan mendatang dan arsip kegiatan terlaksana.
- **Galeri Foto (`/galeri`):** Kumpulan foto dokumentasi mandiri yang dapat dikelola langsung oleh Admin dan Editor.
- **Tentang Kami (`/tentang`):** Profil portal BM3 Press, informasi sekolah, rubrik liputan, dan daftar tim redaksi.
- **Navigasi Tanpa Reload Penuh:** Transisi halus antarhalaman publik menggunakan JavaScript (`Fetch API` + `History API`) dengan pengecualian ketat pada area administrasi `/admin`.
- **SEO & Aksesibilitas:** Sitemap XML dinamis (`/sitemap.xml`), `robots.txt`, meta Open Graph, `skip-to-content` link, serta navbar sticky responsif.

### B. Sistem Manajemen Konten (`/admin`)
- **Dashboard 3 Panel:** Menampilkan tepat tiga panel utama sesuai spesifikasi: **Sekilas**, **Aktivitas**, dan **Draf Cepat**.
- **Manajemen Galeri (`/admin/galeri`):** Admin dan Editor dapat mengunggah serta mengelola foto untuk halaman publik `/galeri`.
- **Role-Based Access Control (RBAC):**
  - **Admin:** Mengakses seluruh dashboard, mengelola semua berita & menandai Berita Pilihan (`toggle-featured`), mengelola galeri, kategori (`categories` + `quick-store`), agenda sekolah, akun editor (`editors` + `toggle-featured`), pengaturan website, serta tautan media sosial.
  - **Editor:** Membuat berita baru, mengelola draf (`quick-draft`), mengelola foto galeri, serta menyunting/menghapus berita miliknya sendiri (dibatasi `ArticlePolicy` dan middleware `EnsureUserHasRole`).

---

## 2. Struktur Database (8 Tabel Inti Aplikasi)

Selain tabel bawaan Laravel (`cache` dan `jobs`), terdapat **8 tabel inti aplikasi** (sesuai 8 model Eloquent di `app/Models`):

1. `users` — Data akun redaksi (`admin` & `editor`), bio, dan status Editor Terpilih.
2. `categories` — Rubrik berita dengan slug unik.
3. `articles` — Konten berita (`draft`/`published`), featured flag, jumlah pembaca, serta relasi penulis & kategori.
4. `agendas` — Jadwal kegiatan sekolah beserta tanggal, jam, lokasi, dan status.
5. `settings` — Konfigurasi identitas portal dan tautan media sosial (Twitter, Facebook, Instagram).
6. `activity_logs` — Pencatatan riwayat aktivitas tim redaksi secara otomatis.
7. `article_daily_views` — Pencatatan jumlah pembaca artikel per hari untuk statistik dashboard.
8. `galleries` — Data foto mandiri untuk halaman publik `/galeri`.

---

## 3. Ringkasan Route Utama

### Portal Publik & SEO
| Method | URL | Keterangan |
| --- | --- | --- |
| `GET` | `/` | Homepage Editorial |
| `GET` | `/berita` | Semua Berita & Pencarian |
| `GET` | `/berita/{article:slug}` | Detail Berita SEO-Ready |
| `GET` | `/kategori/{category:slug}` | Berita per Kategori Rubrik |
| `GET` | `/agenda` | Agenda Sekolah |
| `GET` | `/galeri` | Galeri Foto Sekolah |
| `GET` | `/tentang` | Tentang BM3 Press |
| `GET` | `/sitemap.xml` | Sitemap XML Dinamis |
| `GET` | `/robots.txt` | Aturan Crawler (`robots.txt`) |

### CMS (`/admin`)
- **Guest:** `GET/POST /admin/login`
- **Admin & Editor:** `POST /admin/logout`, `GET /admin`, `POST /admin/quick-draft`, Resource `/admin/articles`, Resource `/admin/galeri`
- **Khusus Admin (`role:admin`):** `PATCH /admin/articles/{article}/toggle-featured`, `POST /admin/categories/quick-store`, Resource `/admin/categories`, Resource `/admin/agendas`, Resource `/admin/editors`, `PATCH /admin/editors/{editor}/toggle-featured`, `GET/PUT /admin/settings`

---

## 4. Akun Pengujian Resmi

| Role | Username | Password | Hak Akses |
| --- | --- | --- | --- |
| **Admin** | `admin26` | `26admin` | Akses penuh seluruh CMS & pengaturan |
| **Editor** | `26editor` | `editor26` | Menulis berita, mengelola draf, berita pribadi & galeri |

---

## 5. Panduan Instalasi & Pengujian

```bash
# Clone repositori
git clone [https://github.com/JastinSimorangkir-77/Portal-Berita-Sekolah.git](https://github.com/JastinSimorangkir-77/Portal-Berita-Sekolah.git)
cd Portal-Berita-Sekolah

# 1. Instal dependensi PHP & Frontend
composer install
npm install && npm run build

# 2. Salin konfigurasi lingkungan & generate app key
cp .env.example .env
php artisan key:generate

# 3. Jalankan migrasi & seeder database
php artisan migrate:fresh --seed
php artisan storage:link

# 4. Jalankan pengujian otomatis (Security & Feature Test)
php artisan test

# 5. Jalankan server lokal
php artisan serve
```

---

Hak cipta © 2026 - Semua hak dilindungi.

Hak cipta © 2026 - Semua hak dilindungi.
