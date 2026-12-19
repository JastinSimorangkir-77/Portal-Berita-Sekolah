# BM3 Newsroom — Portal Berita & Agenda Sekolah

**BM3 Newsroom** adalah sistem pengelolaan konten (CMS) dan portal berita digital resmi untuk **SMK Bina Mandiri Multimedia**, dibangun menggunakan **Laravel PHP**, **MySQL**, **Blade Template Engine**, **Tailwind CSS v4**, **Alpine.js**, dan **JavaScript**.

---

## 1. Fitur Utama

### A. Portal Publik
- **Homepage Editorial:** Menampilkan Berita Pilihan Redaksi, Berita Terbaru, Agenda Sekolah Mendatang, dan Daftar Editor Terpilih.
- **Navigasi & Pencarian Berita:** Halaman Semua Berita dengan pencarian kata kunci serta halaman khusus tiap Kategori Rubrik.
- **Detail Berita SEO-Ready:** Dilengkapi breadcrumb, informasi penulis & waktu terbit, gambar sampul, berita terkait, serta Structured Data JSON-LD `NewsArticle`.
- **Agenda Sekolah:** Menampilkan jadwal kegiatan mendatang dan arsip kegiatan terlaksana.
- **Navigasi Tanpa Reload Penuh:** Transisi halus antarhalaman publik menggunakan JavaScript (`Fetch API` + `History API`) dengan pengecualian ketat pada area administrasi `/admin`.
- **SEO & Aksesibilitas:** Sitemap XML dinamis (`/sitemap.xml`), `robots.txt`, meta Open Graph, `skip-to-content` link, serta navbar sticky responsif.

### B. Sistem Manajemen Konten (`/admin`)
- **Dashboard 3 Panel:** Menampilkan tepat tiga panel utama sesuai spesifikasi: **Sekilas**, **Aktivitas**, dan **Draf Cepat**.
- **Role-Based Access Control (RBAC):**
  - **Admin:** Mengakses seluruh dashboard, mengelola semua berita & menandai Berita Pilihan, mengelola kategori, agenda sekolah, akun editor, pengaturan website, serta tautan media sosial.
  - **Editor:** Membuat berita baru, mengelola draf, serta menyunting/menghapus berita miliknya sendiri (dibatasi `ArticlePolicy` dan middleware `EnsureUserHasRole`).

---

## 2. Struktur Database (6 Tabel)

1. `users` — Data akun redaksi (`admin` & `editor`), bio, dan status Editor Terpilih.
2. `categories` — Rubrik berita dengan slug unik.
3. `articles` — Konten berita (`draft`/`published`), featured flag, jumlah pembaca, serta relasi penulis & kategori.
4. `agendas` — Jadwal kegiatan sekolah beserta tanggal, jam, lokasi, dan status.
5. `settings` — Konfigurasi identitas portal dan tautan media sosial (Twitter, Facebook, Instagram).
6. `activity_logs` — Pencatatan riwayat aktivitas tim redaksi secara otomatis.

---

## 3. Akun Pengujian Resmi

| Role | Username | Password | Hak Akses |
| --- | --- | --- | --- |
| **Admin** | `admin26` | `26admin` | Akses penuh seluruh CMS & pengaturan |
| **Editor** | `26editor` | `editor26` | Menulis berita, mengelola draf & berita pribadi |

---

## 4. Panduan Instalasi & Pengujian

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
