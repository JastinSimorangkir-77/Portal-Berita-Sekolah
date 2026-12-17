<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\Agenda;
use App\Models\Article;
use App\Models\ArticleDailyView;
use App\Models\Category;
use App\Models\Gallery;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'username' => 'admin26',
            'name' => 'Raka Pratama',
            'email' => 'admin@bm3press.sch.id',
            'password' => '26admin',
            'role' => 'admin',
            'bio' => 'Pemimpin Redaksi BM3 Press dan pembina jurnalistik SMK Bina Mandiri Multimedia.',
            'is_featured_editor' => true,
        ]);

        $editor = User::create([
            'username' => '26editor',
            'name' => 'Nadia Kusuma',
            'email' => 'nadia@bm3press.sch.id',
            'password' => 'editor26',
            'role' => 'editor',
            'bio' => 'Redaktur pelaksana liputan kegiatan siswa, prestasi kejuruan, dan rubrik opini.',
            'is_featured_editor' => true,
        ]);

        $editorRpl = User::create([
            'username' => 'dimas_rpl',
            'name' => 'Dimas Saputra',
            'email' => 'dimas@bm3press.sch.id',
            'password' => 'editor26',
            'role' => 'editor',
            'bio' => 'Jurnalis siswa jurusan Rekayasa Perangkat Lunak dan pengulas teknologi kreatif.',
            'is_featured_editor' => true,
        ]);

        $editorMm = User::create([
            'username' => 'siti_mm',
            'name' => 'Siti Rahmawati',
            'email' => 'siti@bm3press.sch.id',
            'password' => 'editor26',
            'role' => 'editor',
            'bio' => 'Pewarta foto dan penulis rubrik seni visual serta produksi multimedia.',
            'is_featured_editor' => true,
        ]);

        $categories = collect([
            [
                'name' => 'Berita Sekolah',
                'slug' => 'berita-sekolah',
                'description' => 'Kabar utama, kebijakan akademik, dan kegiatan resmi di lingkungan SMK Bina Mandiri Multimedia.',
            ],
            [
                'name' => 'Prestasi',
                'slug' => 'prestasi',
                'description' => 'Capaian siswa dan guru dalam kompetisi kejuruan, LKS, serta kejuaraan tingkat daerah hingga nasional.',
            ],
            [
                'name' => 'RPL & Multimedia',
                'slug' => 'rpl-multimedia',
                'description' => 'Karya siswa, praktik industri, inovasi perangkat lunak, dan produksi desain multimedia.',
            ],
            [
                'name' => 'Opini',
                'slug' => 'opini',
                'description' => 'Gagasan, esai, dan refleksi pelajar serta pendidik mengenai literasi digital dan vokasi.',
            ],
            [
                'name' => 'Kegiatan OSIS',
                'slug' => 'kegiatan-osis',
                'description' => 'Liputan program kerja OSIS, ekstrakurikuler, dan dinamika organisasi siswa.',
            ],
        ])->mapWithKeys(fn (array $data) => [
            $data['slug'] => Category::create($data),
        ]);

        $articles = [
            [
                'user_id' => $admin->id,
                'category_id' => $categories['prestasi']->id,
                'title' => 'Tim Web Technologies SMK Bina Mandiri Multimedia Raih Juara 1 LKS Tingkat Kabupaten',
                'cover_image' => 'covers/lks-web.jpg',
                'excerpt' => 'Delegasi jurusan RPL berhasil menyisihkan 18 sekolah menengah kejuruan lewat aplikasi layanan publik berbasis web responsif.',
                'body' => "Prestasi membanggakan kembali ditorehkan siswa SMK Bina Mandiri Multimedia dalam ajang Lomba Kompetensi Siswa (LKS) tingkat Kabupaten yang berlangsung selama dua hari di aula dinas pendidikan setempat.\n\nPada cabang Web Technologies, peserta dituntut merancang antarmuka modern sekaligus membangun backend yang aman dalam waktu terbatas. Juri menilai ketepatan arsitektur kode, aksesibilitas, serta ketahanan sistem saat diuji langsung.\n\nPembina jurusan RPL menyampaikan bahwa hasil ini merupakan buah latihan intensif selama tiga bulan terakhir di laboratorium komputer sekolah. Ke depan, tim akan mempersiapkan diri menuju seleksi tingkat provinsi dengan memperdalam optimasi performa dan pengujian otomatis.",
                'status' => 'published',
                'is_featured' => true,
                'views_count' => 342,
                'published_at' => now()->subDays(1),
            ],
            [
                'user_id' => $editorMm->id,
                'category_id' => $categories['rpl-multimedia']->id,
                'title' => 'Pameran Karya Visual & Film Pendek Angkatan XII Digelar di Gedung Serbaguna',
                'cover_image' => 'covers/pameran-mm.jpg',
                'excerpt' => 'Puluhan poster kampanye sosial, animasi 2D, hingga film pendek dokumenter karya siswa Multimedia dipamerkan untuk umum dan mitra industri.',
                'body' => "Suasana Gedung Serbaguna SMK Bina Mandiri Multimedia tampak ramai oleh pengunjung sejak pagi hari. Pameran Karya Visual tahun ini menampilkan lebih dari empat puluh karya tugas akhir siswa kelas XII kompetensi keahlian Multimedia.\n\nSetiap stan menampilkan proses kreatif mulai dari sketsa konsep, papan cerita, hingga produk akhir yang siap tayang. Beberapa mitra studio kreatif yang hadir turut memberikan umpan balik langsung mengenai standar industri penyiaran dan desain.\n\nKetua panitia pameran menuturkan bahwa kegiatan ini bertujuan melatih kepercayaan diri siswa dalam mempresentasikan portofolio mereka sebelum memasuki dunia kerja maupun jenjang perguruan tinggi.",
                'status' => 'published',
                'is_featured' => true,
                'views_count' => 218,
                'published_at' => now()->subDays(2),
            ],
            [
                'user_id' => $editor->id,
                'category_id' => $categories['berita-sekolah']->id,
                'title' => 'Uji Kompetensi Keahlian Tahun Ajaran Ini Libatkan Asesor dari Lima Mitra Industri',
                'cover_image' => 'covers/ukk-industri.jpg',
                'excerpt' => 'Pelaksanaan UKK difokuskan pada studi kasus nyata industri guna memastikan lulusan siap menghadapi tantangan kerja modern.',
                'body' => "SMK Bina Mandiri Multimedia resmi memulai rangkaian Uji Kompetensi Keahlian (UKK) bagi siswa tingkat akhir. Tahun ini, sekolah menggandeng lima perusahaan teknologi dan rumah produksi sebagai penguji eksternal.\n\nPara siswa diuji secara individu untuk menyelesaikan proyek sesuai standar operasional industri, mulai dari perancangan basis data, pengembangan aplikasi web, hingga penyuntingan video komersial.\n\nKepala sekolah menegaskan bahwa kehadiran asesor eksternal menjadi tolok ukur objektif atas mutu pembelajaran praktik di sekolah selama tiga tahun.",
                'status' => 'published',
                'is_featured' => true,
                'views_count' => 195,
                'published_at' => now()->subDays(4),
            ],
            [
                'user_id' => $editorRpl->id,
                'category_id' => $categories['rpl-multimedia']->id,
                'title' => 'Kunjungan Industri Kelas XI RPL ke Studio Pengembangan Perangkat Lunak di Jakarta',
                'cover_image' => 'covers/lks-web.jpg',
                'excerpt' => 'Siswa diajak melihat langsung alur kerja tim produk, tinjauan kode, dan kolaborasi lintas divisi di perusahaan teknologi.',
                'body' => "Sebanyak 72 siswa kelas XI Rekayasa Perangkat Lunak mengikuti agenda kunjungan industri ke salah satu perusahaan pengembang perangkat lunak di Jakarta Selatan.\n\nDalam sesi diskusi, para insinyur perangkat lunak berbagi pengalaman mengenai pentingnya kemampuan komunikasi, pengelolaan versi kode menggunakan Git, serta pemahaman dasar pengujian aplikasi sebelum dirilis.\n\nKegiatan ditutup dengan sesi tanya jawab interaktif mengenai peluang program Praktik Kerja Lapangan (PKL) pada semester mendatang.",
                'status' => 'published',
                'is_featured' => false,
                'views_count' => 164,
                'published_at' => now()->subDays(6),
            ],
            [
                'user_id' => $editor->id,
                'category_id' => $categories['kegiatan-osis']->id,
                'title' => 'OSIS BM3 Luncurkan Program Jumat Literasi & Pojok Baca Digital di Perpustakaan',
                'cover_image' => 'covers/kampus-bm3.jpg',
                'excerpt' => 'Inisiatif baru pengurus OSIS untuk menumbuhkan budaya membaca berita sehat dan resensi buku di kalangan pelajar.',
                'body' => "Pengurus OSIS SMK Bina Mandiri Multimedia meresmikan program Jumat Literasi yang berlangsung setiap pekan sebelum jam pelajaran pertama dimulai.\n\nSelain menyediakan sudut baca cetak di perpustakaan, tim OSIS bersama redaksi BM3 Press menyusun kurasi artikel pilihan dan panduan memilah informasi di media sosial.\n\nPembina OSIS berharap kebiasaan membaca dan menulis ringkasan ini dapat meningkatkan daya kritis siswa dalam menyikapi arus informasi digital.",
                'status' => 'published',
                'is_featured' => false,
                'views_count' => 129,
                'published_at' => now()->subDays(8),
            ],
            [
                'user_id' => $admin->id,
                'category_id' => $categories['opini']->id,
                'title' => 'Menjaga Etika Jurnalistik Pelajar di Tengah Arus Informasi Cepat Media Sosial',
                'cover_image' => 'covers/ukk-industri.jpg',
                'excerpt' => 'Kecepatan menyebarkan kabar tidak boleh mengalahkan ketelitian verifikasi fakta, bahkan dalam lingkup pers sekolah.',
                'body' => "Di era media sosial, siapa pun dapat mengunggah informasi dalam hitungan detik. Namun, bagi jurnalis sekolah, prinsip dasar verifikasi tetap menjadi fondasi yang tidak bisa ditawar.\n\nMenulis berita untuk komunitas sekolah berarti ikut menjaga kepercayaan pembaca—mulai dari siswa, guru, hingga orang tua. Setiap kutipan perlu dipastikan sumbernya, dan setiap judul harus mencerminkan isi berita secara jujur.\n\nMelalui BM3 Press, tim redaksi berupaya membiasakan budaya cek ulang fakta sebelum naskah diterbitkan agar pers sekolah menjadi ruang belajar yang sehat dan bertanggung jawab.",
                'status' => 'published',
                'is_featured' => false,
                'views_count' => 151,
                'published_at' => now()->subDays(10),
            ],
            [
                'user_id' => $editorMm->id,
                'category_id' => $categories['prestasi']->id,
                'title' => 'Dua Siswa Multimedia Lolos Seleksi Festival Film Pelajar Tingkat Provinsi',
                'cover_image' => 'covers/pameran-mm.jpg',
                'excerpt' => 'Film dokumenter berdurasi tujuh menit tentang perajin bambu lokal berhasil mencuri perhatian dewan juri.',
                'body' => "Kabar gembira datang dari ekstrakurikuler sinematografi SMK Bina Mandiri Multimedia. Karya film dokumenter berjudul 'Anyam Waktu' resmi lolos kurasi Festival Film Pelajar tingkat Provinsi.\n\nProses pengambilan gambar dilakukan selama akhir pekan dengan peralatan kamera sekolah serta tata suara sederhana. Tim produksi membagi peran secara rapi antara penyutradaraan, sinematografi, dan penyuntingan.\n\nPenayangan perdana versi festival dijadwalkan berlangsung akhir bulan ini di pusat kebudayaan provinsi.",
                'status' => 'published',
                'is_featured' => false,
                'views_count' => 187,
                'published_at' => now()->subDays(12),
            ],
            [
                'user_id' => $editor->id,
                'category_id' => $categories['berita-sekolah']->id,
                'title' => 'Persiapan Penerimaan Murid Baru dan Open House Jurusan Dibuka Mulai Bulan Depan',
                'cover_image' => 'covers/kampus-bm3.jpg',
                'excerpt' => 'Calon peserta didik dapat mengenal fasilitas studio multimedia, lab pemrograman, serta berkonsultasi langsung dengan guru kejuruan.',
                'body' => "Panitia Penerimaan Murid Baru SMK Bina Mandiri Multimedia menyiapkan rangkaian kegiatan Open House bagi siswa SMP sederajat dan orang tua.\n\nPengunjung akan diajak berkeliling melihat laboratorium komputer RPL, studio fotografi, ruang rekaman audio, serta pameran proyek siswa aktif.\n\nInformasi jadwal lengkap pendaftaran dan persyaratan berkas akan diumumkan secara berkala melalui portal resmi BM3 Press dan papan pengumuman sekolah.",
                'status' => 'published',
                'is_featured' => false,
                'views_count' => 274,
                'published_at' => now()->subDays(14),
            ],
            [
                'user_id' => $editor->id,
                'category_id' => $categories['kegiatan-osis']->id,
                'title' => 'Draf Liputan: Persiapan Pekan Olahraga dan Seni Antar Kelas Semester Genap',
                'cover_image' => 'covers/kampus-bm3.jpg',
                'excerpt' => 'Catatan awal rapat koordinasi panitia PORSENI terkait cabang lomba desain poster digital, futsal, dan akustik.',
                'body' => "Panitia gabungan OSIS dan MPK mulai menyusun jadwal pertandingan serta regulasi lomba untuk Pekan Olahraga dan Seni (PORSENI) semester genap.\n\nNaskah ini masih menunggu konfirmasi jadwal resmi lapangan dari bagian kesiswaan sebelum diterbitkan.",
                'status' => 'draft',
                'is_featured' => false,
                'views_count' => 0,
                'published_at' => null,
            ],
            [
                'user_id' => $editorRpl->id,
                'category_id' => $categories['rpl-multimedia']->id,
                'title' => 'Draf Artikel: Catatan Teknis Migrasi Sistem Presensi QR di Lingkungan Sekolah',
                'cover_image' => 'covers/lks-web.jpg',
                'excerpt' => 'Rangkuman uji coba sistem presensi berbasis web hasil kolaborasi guru produktif dan tim pengembang siswa.',
                'body' => "Uji coba tahap pertama sistem presensi QR berjalan di dua kelas percontohan. Tim pengembang masih mengumpulkan masukan terkait kecepatan pemindaian saat jam masuk pagi.",
                'status' => 'draft',
                'is_featured' => false,
                'views_count' => 0,
                'published_at' => null,
            ],
        ];

        foreach ($articles as $item) {
            $created = Article::create([
                ...$item,
                'slug' => Str::slug($item['title']),
            ]);

            if ($created->status === 'published') {
                $remaining = $created->views_count;
                for ($daysAgo = 13; $daysAgo >= 0; $daysAgo--) {
                    $daily = $daysAgo === 0
                        ? $remaining
                        : min($remaining, (int) round($created->views_count * (0.04 + (($daysAgo + $created->id) % 5) * 0.02)));

                    if ($daily > 0) {
                        ArticleDailyView::create([
                            'article_id' => $created->id,
                            'view_date' => now()->subDays($daysAgo)->toDateString(),
                            'views_count' => $daily,
                        ]);
                        $remaining -= $daily;
                    }
                }
            }
        }

        $agendas = [
            [
                'title' => 'Rapat Pleno Persiapan Uji Kompetensi Keahlian (UKK)',
                'description' => 'Koordinasi teknis antara kepala program keahlian, guru produktif, dan tim sarana prasarana.',
                'event_date' => now()->addDays(3)->toDateString(),
                'event_time' => '09:00 - 11:30 WIB',
                'location' => 'Ruang Rapat Utama Lantai 2',
                'status' => 'upcoming',
            ],
            [
                'title' => 'Workshop Jurnalistik & Fotografi Editorial Bersama Pewarta Lokal',
                'description' => 'Pelatihan penulisan berita straight news dan teknik foto jurnalistik untuk anggota BM3 Press.',
                'event_date' => now()->addDays(7)->toDateString(),
                'event_time' => '13:00 - 15:30 WIB',
                'location' => 'Studio Multimedia SMK BM3',
                'status' => 'upcoming',
            ],
            [
                'title' => 'Open House Jurusan RPL & Multimedia untuk Siswa SMP',
                'description' => 'Tur laboratorium, demo proyek aplikasi web, dan sesi konsultasi peminatan kejuruan.',
                'event_date' => now()->addDays(14)->toDateString(),
                'event_time' => '08:00 - 14:00 WIB',
                'location' => 'Aula Serbaguna & Lab Komputer',
                'status' => 'upcoming',
            ],
            [
                'title' => 'Pembekalan Praktik Kerja Lapangan (PKL) Kelas XI',
                'description' => 'Penyampaian tata tertib industri, penyusunan jurnal harian, dan pembagian pembimbing.',
                'event_date' => now()->addDays(21)->toDateString(),
                'event_time' => '08:30 - 12:00 WIB',
                'location' => 'Lapangan Upacara & Aula',
                'status' => 'upcoming',
            ],
            [
                'title' => 'Pameran Karya Visual & Pemutaran Film Pendek Angkatan XII',
                'description' => 'Pameran terbuka tugas akhir siswa kompetensi keahlian Multimedia.',
                'event_date' => now()->subDays(5)->toDateString(),
                'event_time' => '08:00 - 16:00 WIB',
                'location' => 'Gedung Serbaguna SMK BM3',
                'status' => 'completed',
            ],
            [
                'title' => 'Seleksi Lomba Kompetensi Siswa (LKS) Tingkat Kabupaten',
                'description' => 'Kompetisi cabang Web Technologies dan Graphic Design Technology.',
                'event_date' => now()->subDays(12)->toDateString(),
                'event_time' => '07:30 - 16:00 WIB',
                'location' => 'Aula Dinas Pendidikan Kabupaten',
                'status' => 'completed',
            ],
            [
                'title' => 'Pelantikan Pengurus OSIS & Redaksi BM3 Press Masa Bakti 2026/2027',
                'description' => 'Serah terima jabatan pengurus baru dan pengucapan ikrar organisasi siswa.',
                'event_date' => now()->subDays(25)->toDateString(),
                'event_time' => '07:15 - 09:00 WIB',
                'location' => 'Lapangan Utama SMK Bina Mandiri Multimedia',
                'status' => 'completed',
            ],
        ];

        foreach ($agendas as $agenda) {
            Agenda::create($agenda);
        }

        $settings = [
            'site_name' => 'BM3 Press',
            'site_tagline' => 'Portal Berita & Agenda Resmi SMK Bina Mandiri Multimedia',
            'site_description' => 'Media informasi, liputan kegiatan, prestasi siswa, dan jadwal agenda resmi SMK Bina Mandiri Multimedia.',
            'contact_email' => 'redaksi@bm3press.sch.id',
            'contact_address' => 'Jl. Raya Cileungsi - Jonggol KM. 3, Kab. Bogor, Jawa Barat',
            'social_twitter' => 'https://twitter.com/bm3press',
            'social_facebook' => 'https://facebook.com/bm3press',
            'social_instagram' => 'https://instagram.com/bm3press',
        ];

        foreach ($settings as $key => $value) {
            Setting::create(['key' => $key, 'value' => $value]);
        }

        $galleries = [
            [
                'user_id' => $admin->id,
                'image_path' => 'galleries/galeri-1.jpg',
                'description' => 'Latihan intensif tim Web Technologies jurusan RPL menjelang seleksi LKS tingkat Kabupaten.',
                'published_at' => now()->subDays(1)->toDateString(),
            ],
            [
                'user_id' => $editorMm->id,
                'image_path' => 'galleries/galeri-2.jpg',
                'description' => 'Suasana pameran karya desain grafis, fotografi, dan film pendek siswa kelas XII Multimedia.',
                'published_at' => now()->subDays(3)->toDateString(),
            ],
            [
                'user_id' => $editor->id,
                'image_path' => 'galleries/galeri-3.jpg',
                'description' => 'Pelaksanaan Uji Kompetensi Keahlian (UKK) bersama asesor eksternal dari mitra industri.',
                'published_at' => now()->subDays(5)->toDateString(),
            ],
            [
                'user_id' => $admin->id,
                'image_path' => 'galleries/galeri-4.jpg',
                'description' => 'Suasana pagi di lingkungan gedung utama SMK Bina Mandiri Multimedia.',
                'published_at' => now()->subDays(8)->toDateString(),
            ],
        ];

        foreach ($galleries as $gallery) {
            Gallery::create($gallery);
        }

        ActivityLog::create([
            'user_id' => $admin->id,
            'action' => 'created',
            'description' => 'Menyiapkan data awal portal redaksi BM3 Press',
            'created_at' => now()->subHours(5),
        ]);

        ActivityLog::create([
            'user_id' => $editor->id,
            'action' => 'updated',
            'description' => 'Menyunting draf liputan PORSENI semester genap',
            'created_at' => now()->subHours(2),
        ]);

        ActivityLog::create([
            'user_id' => $admin->id,
            'action' => 'created',
            'description' => 'Menerbitkan berita: Tim Web Technologies SMK Bina Mandiri Multimedia Raih Juara 1 LKS Tingkat Kabupaten',
            'created_at' => now()->subHour(),
        ]);
    }
}
