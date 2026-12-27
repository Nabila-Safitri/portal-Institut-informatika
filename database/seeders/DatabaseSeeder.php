<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\News;
use App\Models\StudentProject;
use App\Models\StudyProgram;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Akun default: 1 admin & 1 editor
        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@informatika.ac.id'],
            [
                'name' => 'Administrator Utama',
                'password' => env('SEED_ADMIN_PASSWORD', 'password'),
                'role' => User::ROLE_ADMIN,
                'email_verified_at' => now(),
            ]
        );

        $editor = User::query()->updateOrCreate(
            ['email' => 'editor@informatika.ac.id'],
            [
                'name' => 'Editor Konten',
                'password' => env('SEED_EDITOR_PASSWORD', 'password'),
                'role' => User::ROLE_EDITOR,
                'email_verified_at' => now(),
            ]
        );

        // 2. Pengaturan situs default
        $this->call(SettingSeeder::class);

        // 3. Program studi
        $studyProgramsData = [
            [
                'name' => 'Teknik Informatika',
                'degree' => 'S1',
                'accreditation' => 'Unggul',
                'summary' => 'Mempelajari rekayasa perangkat lunak, algoritma, sistem terdistribusi, dan kecerdasan buatan.',
                'description' => 'Program Studi S1 Teknik Informatika dirancang untuk menghasilkan insinyur perangkat lunak dan peneliti komputasi yang mampu merancang sistem cerdas, aplikasi berskala besar, serta infrastruktur modern berbasis cloud.',
                'sort_order' => 1,
            ],
            [
                'name' => 'Sistem Informasi',
                'degree' => 'S1',
                'accreditation' => 'Unggul',
                'summary' => 'Menjembatani strategi bisnis organisasi dengan implementasi teknologi informasi yang tepat guna.',
                'description' => 'Program Studi S1 Sistem Informasi membekali mahasiswa dengan kemampuan analisis proses bisnis, tata kelola TI, manajemen basis data, dan pengembangan sistem informasi enterprise.',
                'sort_order' => 2,
            ],
            [
                'name' => 'Rekayasa Perangkat Lunak',
                'degree' => 'D4',
                'accreditation' => 'Baik Sekali',
                'summary' => 'Pendidikan vokasi terapan yang berfokus pada pengembangan aplikasi web, mobile, dan praktik DevOps.',
                'description' => 'Program Sarjana Terapan Rekayasa Perangkat Lunak menekankan porsi praktik intensif untuk membangun produk digital siap pakai dengan standar kualitas pengujian otomatis dan arsitektur modern.',
                'sort_order' => 3,
            ],
            [
                'name' => 'Sains Data',
                'degree' => 'S1',
                'accreditation' => 'Baik Sekali',
                'summary' => 'Mengolah data berskala besar melalui statistika komputasi, machine learning, dan visualisasi analitik.',
                'description' => 'Program Studi S1 Sains Data mempersiapkan lulusan yang mahir membangun model prediktif, rekayasa pipeline data, serta menyajikan wawasan berbasis data bagi pengambilan keputusan strategis.',
                'sort_order' => 4,
            ],
        ];

        $studyPrograms = collect();
        foreach ($studyProgramsData as $data) {
            $slug = Str::slug($data['degree'].' '.$data['name']);
            $studyPrograms->put(
                $data['name'],
                StudyProgram::query()->updateOrCreate(
                    ['slug' => $slug],
                    array_merge($data, ['slug' => $slug, 'is_active' => true])
                )
            );
        }

        // 4. Fasilitas
        $facilitiesData = [
            [
                'name' => 'Laboratorium Komputasi Cerdas & AI',
                'summary' => 'Cluster GPU modern untuk pelatihan model deep learning, visi komputer, dan pemrosesan bahasa alami.',
                'description' => 'Laboratorium ini dilengkapi workstation berkinerja tinggi dan server GPU untuk mendukung praktikum mata kuliah kecerdasan buatan, riset skripsi, dan pengembangan proyek inovasi mahasiswa.',
                'sort_order' => 1,
            ],
            [
                'name' => 'Laboratorium Jaringan & Keamanan Siber',
                'summary' => 'Lingkungan simulasi jaringan enterprise, pengujian penetrasi, dan operasi pertahanan siber.',
                'description' => 'Mahasiswa berlatih konfigurasi router, firewall, segmentasi jaringan, serta skenario respons insiden keamanan siber dalam ruang sandbox terisolasi.',
                'sort_order' => 2,
            ],
            [
                'name' => 'Studio Rekayasa Perangkat Lunak',
                'summary' => 'Ruang kolaborasi tim agile untuk merancang, menguji, dan meluncurkan aplikasi web dan mobile.',
                'description' => 'Studio ini menyediakan papan kolaborasi, perangkat pengujian lintas gawai, serta mentor industri untuk memfasilitasi pengembangan proyek berbasis tim.',
                'sort_order' => 3,
            ],
            [
                'name' => 'Perpustakaan Digital & Ruang Kolaborasi',
                'summary' => 'Akses koleksi buku komputasi, jurnal ilmiah internasional, dan ruang diskusi modern.',
                'description' => 'Menghadirkan layanan referensi daring terintegrasi, ruang baca tenang, dan area diskusi kelompok yang nyaman untuk mendukung aktivitas riset sivitas akademika.',
                'sort_order' => 4,
            ],
        ];

        foreach ($facilitiesData as $data) {
            $slug = Str::slug($data['name']);
            Facility::query()->updateOrCreate(
                ['slug' => $slug],
                array_merge($data, ['slug' => $slug, 'is_active' => true])
            );
        }

        // 5. Tags portofolio
        $tagNames = [
            'AI & Machine Learning',
            'Web Development',
            'Mobile App',
            'IoT',
            'Cybersecurity',
            'Data Science',
            'UI/UX',
        ];

        $tags = collect();
        foreach ($tagNames as $name) {
            $slug = Str::slug($name);
            $tags->put(
                $name,
                Tag::query()->updateOrCreate(
                    ['slug' => $slug],
                    ['name' => $name, 'slug' => $slug]
                )
            );
        }

        // 6. Berita (9 terbit + 1 draft)
        $newsData = [
            [
                'title' => 'Tim Mahasiswa Institut Informatika Raih Juara 1 Hackathon Nasional 2026',
                'excerpt' => 'Inovasi sistem deteksi dini banjir berbasis IoT dan machine learning membawa tim mahasiswa meraih penghargaan tertinggi.',
                'body' => "Tim mahasiswa dari Institut Informatika berhasil meraih Juara 1 pada ajang Hackathon Nasional 2026 yang diikuti oleh lebih dari 180 tim perguruan tinggi se-Indonesia.\n\nSolusi yang diajukan menggabungkan sensor tinggi muka air berbasis IoT dengan model prediksi curah hujan real-time untuk memberikan peringatan dini kepada warga.\n\nKeberhasilan ini membuktikan kualitas pembelajaran berbasis proyek dan bimbingan intensif dosen di lingkungan kampus.",
                'status' => News::STATUS_PUBLISHED,
                'days_ago' => 2,
                'author' => $editor,
            ],
            [
                'title' => 'Institut Informatika Resmikan Laboratorium Komputasi Cerdas Generasi Baru',
                'excerpt' => 'Fasilitas baru dilengkapi perangkat GPU server terkini untuk memperkuat riset AI dan pengolahan big data.',
                'body' => "Dalam rangka mendukung akselerasi riset kecerdasan buatan, Institut Informatika resmi mengoperasikan Laboratorium Komputasi Cerdas generasi baru.\n\nFasilitas ini terbuka bagi mahasiswa dan dosen untuk menjalankan eksperimen visi komputer, pemrosesan bahasa alami, serta analitik data berskala besar.",
                'status' => News::STATUS_PUBLISHED,
                'days_ago' => 5,
                'author' => $admin,
            ],
            [
                'title' => 'Kuliah Umum Bersama Praktisi Cloud: Membangun Arsitektur Serverless Modern',
                'excerpt' => 'Ratusan mahasiswa mengikuti diskusi teknis mengenai optimasi performa, keamanan, dan efisiensi biaya layanan cloud.',
                'body' => "Program Studi Teknik Informatika menyelenggarakan kuliah umum bertema arsitektur serverless modern bersama praktisi industri teknologi.\n\nPeserta mendapatkan studi kasus nyata seputar deployment aplikasi web modern, pengelolaan koneksi basis data terkelola, serta strategi pemantauan layanan produksi.",
                'status' => News::STATUS_PUBLISHED,
                'days_ago' => 8,
                'author' => $editor,
            ],
            [
                'title' => 'Kerja Sama Riset Keamanan Siber Bersama Konsorsium Industri Digital',
                'excerpt' => 'Kolaborasi tiga tahun ini mencakup program magang tersertifikasi, riset bersama, dan penyelarasan kurikulum.',
                'body' => "Institut Informatika menandatangani nota kesepahaman dengan konsorsium industri digital untuk memperkuat ekosistem keamanan siber nasional.\n\nRuang lingkup kerja sama meliputi penyelenggaraan bootcamp keamanan aplikasi, simulasi respons insiden, dan penyediaan proyek akhir berbasis tantangan nyata industri.",
                'status' => News::STATUS_PUBLISHED,
                'days_ago' => 12,
                'author' => $admin,
            ],
            [
                'title' => 'Pameran Portofolio Akhir Semester Menampilkan 45 Karya Digital Mahasiswa',
                'excerpt' => 'Berbagai produk aplikasi web, mobile, dan perangkat IoT dipamerkan langsung kepada mitra industri dan publik.',
                'body' => "Pameran Portofolio Akhir Semester sukses digelar di aula utama dengan menampilkan 45 proyek unggulan mahasiswa dari seluruh program studi.\n\nPara pengunjung dan perwakilan perusahaan teknologi dapat mencoba langsung demo aplikasi serta berdiskusi teknis dengan tim pengembang mahasiswa.",
                'status' => News::STATUS_PUBLISHED,
                'days_ago' => 16,
                'author' => $editor,
            ],
            [
                'title' => 'Workshop Desain Antarmuka Berbasis Riset Pengguna untuk Mahasiswa Baru',
                'excerpt' => 'Pelatihan intensif selama dua hari memperkenalkan prinsip aksesibilitas, prototyping, dan pengujian usabilitas.',
                'body' => "Himpunan mahasiswa bersama dosen pengampu menyelenggarakan workshop UI/UX untuk membekali mahasiswa dengan dasar perancangan produk digital yang ramah pengguna.\n\nPeserta mempraktikkan pembuatan wireframe responsif, sistem komponen desain, serta evaluasi kenyamanan navigasi pada layar ponsel.",
                'status' => News::STATUS_PUBLISHED,
                'days_ago' => 20,
                'author' => $editor,
            ],
            [
                'title' => 'Dosen Sains Data Publikasikan Studi Analitik Transportasi Perkotaan',
                'excerpt' => 'Penelitian ini menganalisis pola kemacetan untuk membantu perencanaan rute transportasi publik yang lebih efisien.',
                'body' => "Tim peneliti dari Program Studi Sains Data mempublikasikan hasil studi terkait pemodelan prediksi kepadatan lalu lintas perkotaan di jurnal internasional bereputasi.\n\nTemuan ini diharapkan dapat menjadi rujukan bagi pemerintah daerah dalam merancang layanan mobilitas publik yang lebih tepat sasaran.",
                'status' => News::STATUS_PUBLISHED,
                'days_ago' => 25,
                'author' => $admin,
            ],
            [
                'title' => 'Program Inkubasi Startup Kampus Membuka Batch Ke-5',
                'excerpt' => 'Mahasiswa dengan prototipe produk digital inovatif berkesempatan mendapatkan pendampingan dan akses jejaring investor.',
                'body' => "Pusat Inovasi dan Kewirausahaan Institut Informatika resmi membuka pendaftaran inkubasi startup batch ke-5 bagi tim mahasiswa dan alumni muda.\n\nTim terpilih akan memperoleh sesi mentoring bisnis, validasi pasar, dan ruang kerja kolaboratif selama enam bulan penuh.",
                'status' => News::STATUS_PUBLISHED,
                'days_ago' => 30,
                'author' => $editor,
            ],
            [
                'title' => 'Sertifikasi Kompetensi Rekayasa Perangkat Lunak Diikuti 120 Peserta',
                'excerpt' => 'Pelaksanaan uji kompetensi nasional berjalan lancar dengan tingkat kelulusan mencapai lebih dari 94 persen.',
                'body' => "Sebanyak 120 mahasiswa tingkat akhir mengikuti uji sertifikasi kompetensi bidang pengembangan perangkat lunak yang diselenggarakan di Studio RPL.\n\nSertifikasi ini menjadi bekal penting untuk meningkatkan daya saing lulusan saat memasuki dunia kerja profesional.",
                'status' => News::STATUS_PUBLISHED,
                'days_ago' => 36,
                'author' => $admin,
            ],
            [
                'title' => 'Rencana Pengembangan Pusat Riset Robotika dan Sistem Otonom',
                'excerpt' => 'Draf berita internal terkait rencana ekspansi fasilitas riset lintas disiplin pada tahun akademik mendatang.',
                'body' => "Institut Informatika tengah menyusun kajian teknis pengembangan Pusat Riset Robotika dan Sistem Otonom guna melengkapi laboratorium yang sudah ada.\n\nArtikel ini masih berstatus draf dan menunggu persetujuan final sebelum dipublikasikan ke halaman utama.",
                'status' => News::STATUS_DRAFT,
                'days_ago' => null,
                'author' => $editor,
            ],
        ];

        foreach ($newsData as $item) {
            $slug = Str::slug($item['title']);
            News::query()->updateOrCreate(
                ['slug' => $slug],
                [
                    'author_id' => $item['author']->id,
                    'title' => $item['title'],
                    'slug' => $slug,
                    'excerpt' => $item['excerpt'],
                    'body' => $item['body'],
                    'thumbnail' => null,
                    'status' => $item['status'],
                    'published_at' => $item['days_ago'] !== null ? now()->subDays($item['days_ago']) : null,
                ]
            );
        }

        // 7. Pengumuman (5 terbit, 2 disematkan + 1 draft)
        $announcementsData = [
            [
                'title' => 'Jadwal Pengisian KRS Semester Genap 2026/2027',
                'body' => "Pengisian Kartu Rencana Studi (KRS) Semester Genap Tahun Akademik 2026/2027 dibuka mulai 12 Januari hingga 20 Januari 2027.\n\nMahasiswa diharapkan berkonsultasi dengan dosen pembimbing akademik sebelum melakukan pengesahan mata kuliah.",
                'attachment_url' => 'https://informatika.ac.id/dokumen/jadwal-krs-genap-2026.pdf',
                'is_pinned' => true,
                'status' => Announcement::STATUS_PUBLISHED,
                'days_ago' => 1,
                'author' => $admin,
            ],
            [
                'title' => 'Pendaftaran Beasiswa Prestasi Teknologi Semester Genap',
                'body' => "Institut Informatika membuka pendaftaran Beasiswa Prestasi Teknologi bagi mahasiswa aktif dengan pencapaian akademik maupun non-akademik di bidang informatika.\n\nBatas akhir pengumpulan berkas adalah 31 Januari 2027 melalui bagian kemahasiswaan.",
                'attachment_url' => 'https://informatika.ac.id/dokumen/panduan-beasiswa-2027.pdf',
                'is_pinned' => true,
                'status' => Announcement::STATUS_PUBLISHED,
                'days_ago' => 3,
                'author' => $admin,
            ],
            [
                'title' => 'Pemeliharaan Terjadwal Jaringan Wi-Fi Kampus Akhir Pekan Ini',
                'body' => "Tim infrastruktur TI akan melaksanakan pemeliharaan perangkat jaringan pada hari Sabtu pukul 22.00 hingga Minggu pukul 04.00 WIB.\n\nSelama periode tersebut koneksi internet di area laboratorium dan ruang baca mungkin mengalami gangguan sementara.",
                'attachment_url' => null,
                'is_pinned' => false,
                'status' => Announcement::STATUS_PUBLISHED,
                'days_ago' => 6,
                'author' => $editor,
            ],
            [
                'title' => 'Panggilan Pengumpulan Karya untuk Pameran Portofolio Mahasiswa 2027',
                'body' => 'Mahasiswa yang ingin menampilkan proyek mata kuliah, riset, atau karya mandiri pada Pameran Portofolio 2027 dipersilakan menghubungi koordinator program studi masing-masing paling lambat 15 Februari 2027.',
                'attachment_url' => null,
                'is_pinned' => false,
                'status' => Announcement::STATUS_PUBLISHED,
                'days_ago' => 10,
                'author' => $editor,
            ],
            [
                'title' => 'Perubahan Jam Layanan Perpustakaan Digital Selama Masa Libur Semester',
                'body' => 'Layanan fisik perpustakaan beroperasi pukul 08.30 hingga 15.00 WIB selama masa jeda semester. Akses repositori jurnal dan e-book tetap tersedia selama 24 jam penuh.',
                'attachment_url' => null,
                'is_pinned' => false,
                'status' => Announcement::STATUS_PUBLISHED,
                'days_ago' => 14,
                'author' => $editor,
            ],
            [
                'title' => 'Draf Jadwal Seminar Proposal Tugas Akhir Gelombang 2',
                'body' => 'Pengumuman sementara mengenai pembagian ruangan dan jadwal penguji seminar proposal gelombang 2. Menunggu konfirmasi dari seluruh ketua program studi.',
                'attachment_url' => null,
                'is_pinned' => false,
                'status' => Announcement::STATUS_DRAFT,
                'days_ago' => null,
                'author' => $editor,
            ],
        ];

        foreach ($announcementsData as $item) {
            $slug = Str::slug($item['title']);
            Announcement::query()->updateOrCreate(
                ['slug' => $slug],
                [
                    'author_id' => $item['author']->id,
                    'title' => $item['title'],
                    'slug' => $slug,
                    'body' => $item['body'],
                    'attachment_url' => $item['attachment_url'],
                    'is_pinned' => $item['is_pinned'],
                    'status' => $item['status'],
                    'published_at' => $item['days_ago'] !== null ? now()->subDays($item['days_ago']) : null,
                ]
            );
        }

        // 8. Portofolio proyek mahasiswa (11 terbit, 3 unggulan + 1 draft; tanpa NIM)
        $projectsData = [
            [
                'title' => 'SiagaBanjir: Deteksi Dini Genangan Berbasis IoT dan AI',
                'student_name' => 'Raka Pratama, Nadia Putri, Dimas Saputra',
                'student_year' => '2026',
                'program' => 'Teknik Informatika',
                'summary' => 'Sistem pemantauan tinggi muka air real-time dengan prediksi risiko genangan berbasis machine learning.',
                'description' => "SiagaBanjir menggabungkan node sensor ultrasonik hemat daya dengan dasbor analitik berbasis web untuk memantau titik rawan banjir.\n\nData curah hujan dan tinggi muka air diproses menggunakan model deret waktu untuk mengirim notifikasi peringatan dini secara otomatis kepada warga dan relawan.",
                'demo_url' => 'https://siagabanjir.demo.informatika.ac.id',
                'repo_url' => 'https://github.com/institut-informatika/siagabanjir',
                'is_featured' => true,
                'status' => StudentProject::STATUS_PUBLISHED,
                'days_ago' => 4,
                'tags' => ['IoT', 'AI & Machine Learning', 'Web Development'],
            ],
            [
                'title' => 'TaniCerdas: Aplikasi Klasifikasi Penyakit Daun Padi',
                'student_name' => 'Siti Rahma Aulia',
                'student_year' => '2026',
                'program' => 'Sains Data',
                'summary' => 'Aplikasi mobile yang membantu petani mengenali penyakit tanaman padi hanya dari foto daun.',
                'description' => "TaniCerdas memanfaatkan model convolutional neural network ringan yang dapat berjalan secara offline di ponsel Android kelas menengah.\n\nSelain hasil klasifikasi penyakit, aplikasi menampilkan panduan penanganan awal serta riwayat pemantauan lahan.",
                'demo_url' => 'https://tanicerdas.demo.informatika.ac.id',
                'repo_url' => 'https://github.com/institut-informatika/tanicerdas',
                'is_featured' => true,
                'status' => StudentProject::STATUS_PUBLISHED,
                'days_ago' => 7,
                'tags' => ['AI & Machine Learning', 'Mobile App', 'Data Science'],
            ],
            [
                'title' => 'JagaWeb: Pemindai Kerentanan Dasar untuk Aplikasi Kampus',
                'student_name' => 'Bagas Kurniawan, Fauzan Hakim',
                'student_year' => '2025',
                'program' => 'Teknik Informatika',
                'summary' => 'Platform audit otomatis konfigurasi header keamanan, sertifikat TLS, dan potensi celah OWASP.',
                'description' => "JagaWeb dirancang untuk membantu tim pengembang internal melakukan pemeriksaan keamanan awal sebelum merilis aplikasi ke lingkungan produksi.\n\nLaporan pemindaian disusun ringkas beserta rekomendasi mitigasi teknis yang mudah dipahami.",
                'demo_url' => 'https://jagaweb.demo.informatika.ac.id',
                'repo_url' => 'https://github.com/institut-informatika/jagaweb',
                'is_featured' => true,
                'status' => StudentProject::STATUS_PUBLISHED,
                'days_ago' => 11,
                'tags' => ['Cybersecurity', 'Web Development'],
            ],
            [
                'title' => 'RuangBaca: Platform Katalog dan Rekomendasi Buku Kampus',
                'student_name' => 'Alya Maharani',
                'student_year' => '2025',
                'program' => 'Sistem Informasi',
                'summary' => 'Aplikasi web perpustakaan dengan pencarian cepat, status ketersediaan real-time, dan daftar baca pribadi.',
                'description' => "RuangBaca menyederhanakan proses penelusuran koleksi buku cetak dan jurnal digital bagi mahasiswa melalui antarmuka yang bersih dan responsif.\n\nPustakawan juga dibekali panel pengelolaan peminjaman serta statistik buku terpopuler setiap semester.",
                'demo_url' => 'https://ruangbaca.demo.informatika.ac.id',
                'repo_url' => 'https://github.com/institut-informatika/ruangbaca',
                'is_featured' => false,
                'status' => StudentProject::STATUS_PUBLISHED,
                'days_ago' => 15,
                'tags' => ['Web Development', 'UI/UX'],
            ],
            [
                'title' => 'EnergiLokal: Dasbor Pemantauan Konsumsi Listrik Gedung',
                'student_name' => 'Fajar Nugroho, Intan Permata',
                'student_year' => '2025',
                'program' => 'Rekayasa Perangkat Lunak',
                'summary' => 'Visualisasi pemakaian daya tiap lantai laboratorium untuk mendukung program efisiensi energi kampus.',
                'description' => "Proyek ini membaca data arus dan tegangan dari panel listrik menggunakan mikrokontroler lalu mengirimkannya ke basis data deret waktu.\n\nPengelola gedung dapat memantau beban puncak harian dan mengidentifikasi anomali konsumsi daya secara cepat.",
                'demo_url' => null,
                'repo_url' => 'https://github.com/institut-informatika/energilokal',
                'is_featured' => false,
                'status' => StudentProject::STATUS_PUBLISHED,
                'days_ago' => 19,
                'tags' => ['IoT', 'Data Science', 'Web Development'],
            ],
            [
                'title' => 'TemanJalan: Navigasiku Ramah Pejalan Kaki dan Kursi Roda',
                'student_name' => 'Rina Kartika, Yoga Pratama',
                'student_year' => '2026',
                'program' => 'Sistem Informasi',
                'summary' => 'Aplikasi mobile pemetaan jalur ramah disabilitas lengkap dengan laporan kondisi trotoar dari komunitas.',
                'description' => "TemanJalan membantu pengguna menemukan rute aman dengan mempertimbangkan ketersediaan ramp, kondisi permukaan jalur, dan penyeberangan.\n\nDesain antarmuka dirancang kontras tinggi agar tetap nyaman digunakan di luar ruangan.",
                'demo_url' => 'https://temanjalan.demo.informatika.ac.id',
                'repo_url' => null,
                'is_featured' => false,
                'status' => StudentProject::STATUS_PUBLISHED,
                'days_ago' => 23,
                'tags' => ['Mobile App', 'UI/UX'],
            ],
            [
                'title' => 'PetaSuara: Analisis Sentimen Layanan Publik Kota',
                'student_name' => 'Dinda Lestari',
                'student_year' => '2025',
                'program' => 'Sains Data',
                'summary' => 'Pipeline pemrosesan teks berbahasa Indonesia untuk memetakan keluhan dan apresiasi warga.',
                'description' => "PetaSuara mengklasifikasikan ulasan publik ke dalam kategori transportasi, kesehatan, kebersihan, dan administrasi menggunakan model NLP.\n\nHasil analisis ditampilkan dalam bentuk peta panas dan grafik tren mingguan.",
                'demo_url' => 'https://petasuara.demo.informatika.ac.id',
                'repo_url' => 'https://github.com/institut-informatika/petasuara',
                'is_featured' => false,
                'status' => StudentProject::STATUS_PUBLISHED,
                'days_ago' => 28,
                'tags' => ['Data Science', 'AI & Machine Learning'],
            ],
            [
                'title' => 'KlinikKu: Sistem Antrean dan Rekam Medis Ringkas UMKM Klinik',
                'student_name' => 'Arif Budiman, Tania Wulandari',
                'student_year' => '2024',
                'program' => 'Rekayasa Perangkat Lunak',
                'summary' => 'Aplikasi web manajemen pendaftaran pasien, antrean poli, dan ringkasan kunjungan yang aman.',
                'description' => "KlinikKu membantu klinik pratama mengurangi waktu tunggu pasien dan merapikan pencatatan riwayat kunjungan dengan kontrol akses berbasis peran.\n\nAntarmuka dirancang sederhana agar mudah dioperasikan oleh staf administrasi dan tenaga medis.",
                'demo_url' => 'https://klinikku.demo.informatika.ac.id',
                'repo_url' => 'https://github.com/institut-informatika/klinikku',
                'is_featured' => false,
                'status' => StudentProject::STATUS_PUBLISHED,
                'days_ago' => 33,
                'tags' => ['Web Development', 'Cybersecurity'],
            ],
            [
                'title' => 'DesignKit ID: Pustaka Komponen UI Aksesibel untuk Portal Kampus',
                'student_name' => 'Nabila Azzahra',
                'student_year' => '2026',
                'program' => 'Rekayasa Perangkat Lunak',
                'summary' => 'Sistem desain dan dokumentasi komponen antarmuka modern yang ramah keyboard dan screen reader.',
                'description' => "DesignKit ID menyatukan panduan tipografi, palet warna kontras tinggi, komponen formulir, serta pola navigasi responsif.\n\nProyek ini mempermudah tim mahasiswa membangun aplikasi web kampus yang konsisten secara visual.",
                'demo_url' => 'https://designkit.demo.informatika.ac.id',
                'repo_url' => 'https://github.com/institut-informatika/designkit-id',
                'is_featured' => false,
                'status' => StudentProject::STATUS_PUBLISHED,
                'days_ago' => 39,
                'tags' => ['UI/UX', 'Web Development'],
            ],
            [
                'title' => 'DeteksiPhish: Ekstensi Peramban Anti-Phishing Berbasis Heuristik',
                'student_name' => 'Ilham Ramadhan',
                'student_year' => '2025',
                'program' => 'Teknik Informatika',
                'summary' => 'Peringatan dini saat pengguna mengunjungi tautan mencurigakan yang meniru situs akademik dan perbankan.',
                'description' => 'DeteksiPhish memeriksa struktur URL, kemiripan domain, serta indikator formulir sensitif langsung di sisi peramban tanpa mengirim riwayat penjelajahan pengguna ke server luar.',
                'demo_url' => null,
                'repo_url' => 'https://github.com/institut-informatika/deteksiphish',
                'is_featured' => false,
                'status' => StudentProject::STATUS_PUBLISHED,
                'days_ago' => 44,
                'tags' => ['Cybersecurity', 'AI & Machine Learning'],
            ],
            [
                'title' => 'KawalStok: Aplikasi Manajemen Inventaris Koperasi Mahasiswa',
                'student_name' => 'Rizky Maulana, Putri Handayani',
                'student_year' => '2024',
                'program' => 'Sistem Informasi',
                'summary' => 'Pencatatan stok barang masuk-keluar, laporan penjualan harian, dan pengingat restok otomatis.',
                'description' => "KawalStok menggantikan pencatatan manual spreadsheet pada koperasi mahasiswa dengan aplikasi mobile dan dasbor web terintegrasi.\n\nPengurus dapat melacak pergerakan produk terlaris dan mengekspor laporan bulanan dengan cepat.",
                'demo_url' => 'https://kawalstok.demo.informatika.ac.id',
                'repo_url' => 'https://github.com/institut-informatika/kawalstok',
                'is_featured' => false,
                'status' => StudentProject::STATUS_PUBLISHED,
                'days_ago' => 50,
                'tags' => ['Mobile App', 'Web Development'],
            ],
            [
                'title' => 'LabReserve: Prototipe Pemesanan Ruang Laboratorium Terpadu',
                'student_name' => 'Kevin Gunawan',
                'student_year' => '2026',
                'program' => 'Sistem Informasi',
                'summary' => 'Draf sistem penjadwalan pemakaian laboratorium agar tidak terjadi bentrok jadwal praktikum.',
                'description' => 'Proyek ini masih dalam tahap pengembangan awal dan belum dirilis ke publik. Mencakup kalender pemesanan, persetujuan laboran, dan riwayat penggunaan perangkat.',
                'demo_url' => null,
                'repo_url' => null,
                'is_featured' => false,
                'status' => StudentProject::STATUS_DRAFT,
                'days_ago' => null,
                'tags' => ['Web Development', 'UI/UX'],
            ],
        ];

        foreach ($projectsData as $item) {
            $slug = Str::slug($item['title']);
            $program = $studyPrograms->get($item['program']);

            $project = StudentProject::query()->updateOrCreate(
                ['slug' => $slug],
                [
                    'study_program_id' => $program?->id,
                    'created_by' => $editor->id,
                    'title' => $item['title'],
                    'slug' => $slug,
                    'student_name' => $item['student_name'],
                    'student_year' => $item['student_year'],
                    'summary' => $item['summary'],
                    'description' => $item['description'],
                    'thumbnail' => null,
                    'demo_url' => $item['demo_url'],
                    'repo_url' => $item['repo_url'],
                    'is_featured' => $item['is_featured'],
                    'status' => $item['status'],
                    'published_at' => $item['days_ago'] !== null ? now()->subDays($item['days_ago']) : null,
                ]
            );

            $tagIds = collect($item['tags'])
                ->map(fn (string $tagName) => $tags->get($tagName)?->id)
                ->filter()
                ->values()
                ->all();

            $project->tags()->sync($tagIds);
        }
    }
}
