# Product Requirements Document (PRD) — Portal Institut Informatika

| Atribut | Nilai |
| --- | --- |
| **Nama Produk** | Portal Resmi Institut Informatika |
| **Versi Dokumen** | 1.1 |
| **Status** | Draft Siap Implementasi |
| **Bahasa** | Indonesia |
| **Terakhir Diperbarui** | 27 Desember 2026 |

---

## 1. Ringkasan & Tujuan Produk

### 1.1 Latar Belakang
Institut Informatika membutuhkan portal web resmi yang modern, cepat, responsif, dan mudah dikelola sebagai pusat informasi akademik bagi calon mahasiswa, mahasiswa aktif, dosen, mitra industri, dan masyarakat umum. Selain informasi institusi (profil, visi-misi, berita, pengumuman, program studi, dan fasilitas), portal ini menonjolkan **Portofolio Proyek Mahasiswa** lengkap dengan sistem tag, filter, dan pencarian.

### 1.2 Tujuan Produk
1. Menyediakan wajah digital resmi Institut Informatika yang informatif dan rapi pada layar ponsel (**360px**) maupun desktop (**1366px**).
2. Mempublikasikan karya dan proyek mahasiswa secara terstruktur melalui modul portofolio bertag.
3. Menyediakan panel admin berbasis peran (`admin` dan `editor`) untuk mengelola seluruh konten secara aman dan tervalidasi.
4. Memastikan arsitektur kompatibel untuk pengembangan lokal (**MySQL**) dan produksi (**PostgreSQL Supabase** di atas **Vercel**).

### 1.3 Ruang Lingkup
**Termasuk (In-Scope):**
- Halaman publik: hero, sambutan pimpinan, berita, pengumuman, visi-misi, program studi, fasilitas, dan footer.
- Modul khusus: portofolio proyek mahasiswa (daftar, detail, filter tag, pencarian, paginasi).
- Panel admin: login/logout, dashboard ringkas, CRUD seluruh konten (`news`, `announcements`, `study_programs`, `facilities`, `settings`, `student_projects`, `tags`), dan manajemen user (`users`).
- Kontrol akses berbasis role (`admin` dan `editor`).
- Validasi server-side, paginasi, slug unik, dan minimal 5 feature test otomatis.

**Tidak Termasuk (Out-of-Scope) pada Rilis 1.0:**
- Portal akademik/SIAKAD (KRS, KHS, absensi, pembayaran UKT).
- Registrasi mandiri publik atau pengumpulan proyek langsung oleh mahasiswa tanpa melalui admin/editor.
- Fitur komentar publik, newsletter email otomatis, dan multi-bahasa (i18n).

---

## 2. Arsitektur & Tech Stack

### 2.1 Daftar Teknologi
| Lapisan | Teknologi | Catatan Implementasi |
| --- | --- | --- |
| Backend Framework | **Laravel 13** (`^13.17`) | Berbasis PHP `^8.3` sesuai `composer.json` repositori |
| Templating | **Blade** | SSR dengan layout & komponen Blade yang reusable |
| Styling | **Tailwind CSS v4** | Terkonfigurasi melalui `@tailwindcss/vite` (`^4.0.0`) dan Vite `^8.0.0` |
| Interaktivitas UI | **Alpine.js** | Perlu dipasang saat implementasi (dropdown menu mobile, konfirmasi hapus, modal, toast) |
| Database Lokal | **MySQL** | Pengembangan dan pengujian fitur lokal |
| Database Produksi | **PostgreSQL (Supabase)** | Gunakan *connection pooler* dan SSL (`sslmode=require`) |
| Hosting / Deployment | **Vercel** | Serverless PHP runtime untuk aplikasi web + asset ter-build |
| Testing | **Pest (`^5.5`)** / PHPUnit | Pest & `pest-plugin-laravel` sudah terpasang di repositori |

### 2.2 Catatan Arsitektur Lintas Lingkungan (MySQL ↔ PostgreSQL ↔ Vercel)
1. **Kompatibilitas Query & Migrasi:**
   - Hindari tipe kolom `ENUM` native database pada migrasi; gunakan `string` dengan validasi aplikasi agar migrasi identik di MySQL dan PostgreSQL.
   - Untuk pencarian *case-insensitive*, gunakan `LOWER(kolom) LIKE LOWER(?)` atau helper query berbasis driver (`ilike` pada `pgsql`, `like` pada `mysql`).
   - Pastikan seluruh foreign key, index, dan unique constraint menggunakan API Laravel Schema Builder standar.
   - Gunakan tipe `boolean` Laravel (`true`/`false`) dan `timestamp` nullable untuk tanggal publikasi.
2. **Catatan Deployment Vercel & Supabase:**
   - Filesystem serverless Vercel bersifat *ephemeral/read-only* (kecuali `/tmp`). Jangan mengandalkan `storage/app/public` lokal untuk unggahan produksi; gunakan object storage eksternal (misalnya **Supabase Storage** / S3-compatible) atau URL gambar terkelola, serta konfigurasikan `CACHE_STORE`/`SESSION_DRIVER` yang persisten (misalnya `database` atau `cookie` terenkripsi).
   - Atur `APP_URL`, `APP_KEY`, `DB_CONNECTION=pgsql`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`, dan `DB_SSLMODE=require` melalui Environment Variables Vercel.
   - Kompilasi aset Tailwind CSS, Alpine.js, dan Vite (`npm run build`) pada tahap build deployment.
   - Aset statis dan konfigurasi `vercel.json` / entrypoint PHP ditambahkan pada tahap implementasi, bukan pada dokumen ini.

---

## 3. Pengguna, Role, dan Hak Akses (RBAC)

### 3.1 Definisi Role
| Role | Nilai Kolom `users.role` | Deskripsi |
| --- | --- | --- |
| **Pengunjung Publik** | *(tanpa login / guest)* | Mengakses seluruh halaman publik dan modul portofolio yang berstatus terbit (`published`). |
| **Editor** | `editor` | Staf konten yang hanya berhak mengelola **berita**, **pengumuman**, dan **portofolio** (termasuk **tags** sebagai taksonomi portofolio). |
| **Admin** | `admin` | Administrator penuh yang memiliki akses ke **seluruh modul** termasuk profil/pengaturan situs, program studi, fasilitas, dan manajemen user. |

### 3.2 Matriks Hak Akses
Keterangan: **C** = Create, **R** = Read, **U** = Update, **D** = Delete, **—** = Ditolak (`403 Forbidden` untuk user login, redirect `302` ke `/login` untuk guest).

| Modul / Resource | Guest (Publik) | Editor (`editor`) | Admin (`admin`) |
| --- | :---: | :---: | :---: |
| Halaman publik (beranda, profil, visi-misi) | R | R | R |
| Berita publik (terbit) | R | R | R |
| Pengumuman publik (terbit) | R | R | R |
| Program studi & fasilitas publik (aktif) | R | R | R |
| Portofolio mahasiswa publik (terbit, filter tag, cari) | R | R | R |
| Admin Dashboard | — | R (ringkasan modul izin) | R (semua statistik) |
| CRUD `news` (Berita) | — | C, R, U, D | C, R, U, D |
| CRUD `announcements` (Pengumuman) | — | C, R, U, D | C, R, U, D |
| CRUD `student_projects` (Portofolio) | — | C, R, U, D | C, R, U, D |
| CRUD `tags` (Tag Portofolio)* | — | C, R, U, D | C, R, U, D |
| CRUD `study_programs` (Program Studi) | — | — (`403`) | C, R, U, D |
| CRUD `facilities` (Fasilitas) | — | — (`403`) | C, R, U, D |
| Kelola `settings` (Hero, Sambutan, Visi-Misi, Footer) | — | — (`403`) | R, U |
| Manajemen `users` | — | — (`403`) | C, R, U, D |

> *Catatan `tags`:* Tag merupakan bagian tak terpisahkan dari modul portofolio (`student_projects`), sehingga role `editor` diizinkan mengelola `tags` agar dapat menambahkan/merapikan tag saat mengelola proyek mahasiswa. Apabila kebijakan kampus ingin membatasi penghapusan tag khusus `admin`, cukup cabut izin `D` pada `TagPolicy`.

### 3.3 Aturan Keamanan & Otorisasi
- Semua route `/admin/*` wajib dilindungi middleware `auth` (mengarahkan guest ke `/login`).
- Pengecekan role wajib dilakukan di sisi server (middleware `role:admin` / Policy / Gate), **bukan** sekadar menyembunyikan menu di Blade.
- Jika user dengan role `editor` mencoba mengakses route `study_programs`, `facilities`, `settings`, atau `users` secara langsung melalui URL maupun HTTP request, server wajib mengembalikan status **`403 Forbidden`**.
- Menu navigasi sidebar admin menyesuaikan role sehingga `editor` hanya melihat tautan Dashboard, Berita, Pengumuman, Portofolio, dan Tag.
- Pengaman manajemen user: `admin` yang sedang login tidak boleh menghapus akunnya sendiri atau menurunkan role akunnya sendiri jika menjadi satu-satunya admin aktif.

---

## 4. Spesifikasi Fitur Publik

### 4.1 Navigasi & Tata Letak Global
- Header sticky/bersih dengan logo & nama **Institut Informatika**, tautan: Beranda, Profil (Visi-Misi), Program Studi, Fasilitas, Berita, Pengumuman, Portofolio, dan tautan Login Admin (halus di header atau footer).
- Pada layar **360px**, navigasi berubah menjadi tombol hamburger berbasis **Alpine.js** tanpa overflow horizontal.
- Pada layar **1366px**, seluruh item navigasi tampil sejajar dan seimbang dalam satu baris di dalam kontainer terpusat.

### 4.2 Halaman Beranda (`/`)
1. **Hero Section**: Judul utama, subjudul/tagline, gambar latar/ilustrasi (opsional), dan tombol ajakan (CTA) ke Program Studi dan Portofolio. Seluruh teks diambil dari tabel `settings`.
2. **Sambutan Pimpinan**: Foto, nama, jabatan (misalnya Rektor/Direktur), dan kutipan/isi sambutan dari tabel `settings`.
3. **Visi & Misi**: Ringkasan visi dan poin-poin misi Institut Informatika dari tabel `settings` (tampil juga di halaman khusus `/visi-misi` atau anchor `#visi-misi`).
4. **Program Studi**: Kartu ringkas daftar program studi aktif (`study_programs`) dengan jenjang, nama, ringkasan, dan tautan ke halaman daftar (`/program-studi`).
5. **Fasilitas**: Grid/kartu fasilitas unggulan (`facilities`) dengan foto, nama, deskripsi singkat, dan tautan ke halaman daftar (`/fasilitas`).
6. **Berita Terbaru**: Menampilkan 3–6 berita terbaru berstatus terbit (`published`) dengan tautan ke daftar berita lengkap.
7. **Pengumuman Terbaru**: Menampilkan 3–5 pengumuman terbaru/prioritas berstatus terbit (`published`) dengan tautan ke daftar pengumuman lengkap.
8. **Sorotan Portofolio Mahasiswa**: Pratinjau proyek unggulan (`is_featured = true` atau terbaru) beserta tag dan tautan ke `/portofolio`.
9. **Footer**: Deskripsi singkat kampus, alamat, email, telepon, tautan cepat, media sosial, dan hak cipta (dikonfigurasi dari tabel `settings`).

### 4.3 Halaman Daftar & Detail Konten Publik
- **Berita (`/berita`, `/berita/{slug}`)**
  - Hanya menampilkan data dengan `status = 'published'`.
  - Daftar terurut dari `published_at` terbaru dengan paginasi (9 atau 10 item per halaman).
  - Halaman detail menampilkan judul, thumbnail, tanggal terbit, penulis, dan isi lengkap. Mengembalikan `404` jika slug tidak ditemukan atau belum terbit.
- **Pengumuman (`/pengumuman`, `/pengumuman/{slug}`)**
  - Hanya menampilkan data dengan `status = 'published'`.
  - Mendukung penanda pengumuman penting (`is_pinned`) agar tampil lebih atas.
  - Paginasi pada daftar dan halaman detail berbasis `slug` unik.
- **Visi-Misi (`/visi-misi`)**
  - Menampilkan teks visi, daftar misi, dan profil singkat kampus dari `settings`.
- **Program Studi (`/program-studi`)** *(halaman daftar saja, tanpa halaman detail)*
  - Menampilkan seluruh program studi aktif terurut berdasarkan `sort_order`, lengkap dengan gambar, jenjang, akreditasi (opsional), ringkasan, dan deskripsi.
- **Fasilitas (`/fasilitas`)** *(halaman daftar saja, tanpa halaman detail)*
  - Menampilkan seluruh fasilitas aktif terurut berdasarkan `sort_order`, lengkap dengan gambar, ringkasan, dan deskripsi.

---

## 5. Modul Khusus: Portofolio Proyek Mahasiswa

### 5.1 Halaman Daftar Portofolio (`/portofolio`)
- Menampilkan hanya proyek dengan `status = 'published'` menggunakan *eager loading* relasi `tags` (menghindari masalah N+1 query).
- **Paginasi**: 9 atau 12 proyek per halaman, menggunakan `withQueryString()` agar filter tag dan kata kunci pencarian tetap bertahan saat berpindah halaman.
- **Kartu Proyek**: Thumbnail, judul proyek, nama mahasiswa/tim, tahun/angkatan, ringkasan singkat, daftar badge tag (maksimal beberapa badge di kartu + indikator sisa bila banyak), dan tautan ke detail.
- **Filter Tag**:
  - Daftar chip/tombol semua tag yang tersedia (atau dropdown pada mobile jika terlalu banyak) dan opsi **Semua**.
  - Filter menggunakan query parameter `?tag={slug-tag}`.
  - Tag aktif disorot secara visual.
  - Klik badge tag pada kartu atau halaman detail mengarah ke `/portofolio?tag={slug-tag}`.
- **Pencarian**:
  - Input pencarian menggunakan query parameter `?q={kata_kunci}` (method `GET`).
  - Mencari secara *case-insensitive* pada `title`, `summary`, dan `student_name`.
  - Filter tag dan pencarian dapat dipakai bersamaan (`/portofolio?tag=ai&q=deteksi`).
- **Empty State & Reset**: Jika tidak ada proyek yang cocok, tampilkan pesan ramah dan tombol **Reset Filter**.

### 5.2 Halaman Detail Portofolio (`/portofolio/{slug}`)
- Menampilkan judul, gambar utama/thumbnail, nama mahasiswa/tim, angkatan/tahun, program studi terkait (opsional), kategori/daftar badge tag yang dapat diklik, ringkasan, deskripsi lengkap, tautan demo langsung (jika diisi), tautan repository/GitHub (jika diisi), dan tombol kembali ke daftar portofolio.
- Mengembalikan `404` jika slug tidak ditemukan atau berstatus `draft`.

---

## 6. Spesifikasi Fitur Admin (`/admin`)

### 6.1 Autentikasi & Dashboard
- **Login (`/login`)**: Form email & password, validasi server-side, rate limiting untuk mencegah brute-force, pesan error umum yang aman, regenerasi ID sesi setelah login berhasil.
- **Logout (`POST /logout`)**: Menghapus sesi dan token CSRF, lalu redirect ke `/login` atau `/`.
- **Dashboard (`/admin`)**: Menampilkan kartu ringkasan jumlah konten (sesuai hak akses role), pintasan tambah data baru, dan daftar aktivitas/konten terbaru.

### 6.2 Modul CRUD Konten
Seluruh modul CRUD admin memiliki pola UI dan perilaku yang konsisten:
- Tabel daftar dengan **paginasi** (10–15 data per halaman), pencarian sederhana, dan badge status.
- Form tambah & ubah dengan **validasi server-side** (menampilkan error per field dan mempertahankan input `old()`).
- Pembuatan **slug otomatis** dari judul/nama (dapat dibantu Alpine.js di sisi klien) namun tetap **dinormalisasi dan divalidasi unik di sisi server**.
- Umpan balik *flash message* sukses/gagal yang dapat ditutup (Alpine.js).
- Dialog/konfirmasi sebelum menghapus data (Alpine.js).

Rincian per modul:
1. **Berita (`/admin/news`)** — *Admin & Editor*: judul, slug unik, ringkasan, isi, thumbnail (opsional), status (`draft`/`published`), tanggal terbit (`published_at`). Penulis otomatis mengarah ke user pembuat.
2. **Pengumuman (`/admin/announcements`)** — *Admin & Editor*: judul, slug unik, isi, lampiran/URL (opsional), status (`draft`/`published`), pin/prioritas (`is_pinned`), tanggal terbit (`published_at`).
3. **Portofolio Proyek Mahasiswa (`/admin/student-projects`)** — *Admin & Editor*: judul, slug unik, nama mahasiswa/tim, angkatan/tahun, program studi terkait (opsional), ringkasan, deskripsi lengkap, thumbnail (opsional), URL demo (opsional), URL repository (opsional), pilihan **multiple tags** (`student_project_tag`), flag unggulan (`is_featured`), status (`draft`/`published`), tanggal terbit (`published_at`).
4. **Tags (`/admin/tags`)** — *Admin & Editor*: nama tag, slug unik. Menampilkan jumlah proyek yang memakai tag tersebut. Saat tag dihapus, relasi di `student_project_tag` ikut terhapus otomatis (`cascade`).
5. **Program Studi (`/admin/study-programs`)** — *Admin saja*: nama, slug unik, kode/jenjang (mis. S1, D3, D4), akreditasi (opsional), ringkasan, deskripsi lengkap, thumbnail/ikon (opsional), urutan tampil (`sort_order`), status aktif (`is_active`).
6. **Fasilitas (`/admin/facilities`)** — *Admin saja*: nama, slug unik, ringkasan, deskripsi, gambar (opsional), urutan tampil (`sort_order`), status aktif (`is_active`).
7. **Pengaturan Situs (`/admin/settings`)** — *Admin saja*: pengelolaan nilai berbasis `key`/`group` untuk hero, sambutan pimpinan, visi & misi, kontak, alamat, media sosial, dan teks footer.
8. **Manajemen User (`/admin/users`)** — *Admin saja*: daftar user (paginasi), tambah user (nama, email unik, password minimal 8 karakter + konfirmasi, role `admin`/`editor`), ubah user (password opsional saat edit), hapus user (mencegah hapus diri sendiri).

---

## 7. Struktur Data & Skema Database

### 7.1 Diagram Relasi (ERD)
```mermaid
erDiagram
    users ||--o{ news : "menulis (author_id)"
    users ||--o{ announcements : "membuat (author_id)"
    users ||--o{ student_projects : "menginput (created_by)"
    study_programs ||--o{ student_projects : "menaungi (study_program_id)"
    student_projects ||--o{ student_project_tag : "memiliki"
    tags ||--o{ student_project_tag : "digunakan_di"

    users {
        bigint id PK
        string name
        string email UK
        string password
        string role
        timestamp email_verified_at
        timestamps created_updated
    }

    news {
        bigint id PK
        bigint author_id FK
        string title
        string slug UK
        text excerpt
        longText body
        string thumbnail
        string status
        timestamp published_at
        timestamps created_updated
    }

    announcements {
        bigint id PK
        bigint author_id FK
        string title
        string slug UK
        longText body
        string attachment_url
        boolean is_pinned
        string status
        timestamp published_at
        timestamps created_updated
    }

    study_programs {
        bigint id PK
        string name
        string slug UK
        string degree
        string accreditation
        text summary
        longText description
        string image
        integer sort_order
        boolean is_active
        timestamps created_updated
    }

    facilities {
        bigint id PK
        string name
        string slug UK
        text summary
        longText description
        string image
        integer sort_order
        boolean is_active
        timestamps created_updated
    }

    settings {
        bigint id PK
        string key UK
        string group
        text value
        string type
        timestamps created_updated
    }

    student_projects {
        bigint id PK
        bigint study_program_id FK
        bigint created_by FK
        string title
        string slug UK
        string student_name
        string student_year
        text summary
        longText description
        string thumbnail
        string demo_url
        string repo_url
        boolean is_featured
        string status
        timestamp published_at
        timestamps created_updated
    }

    tags {
        bigint id PK
        string name
        string slug UK
        timestamps created_updated
    }

    student_project_tag {
        bigint student_project_id PK, FK
        bigint tag_id PK, FK
    }
```

### 7.2 Detail 9 Tabel Wajib

#### 1. `users`
*(Menyesuaikan migrasi bawaan Laravel 13 yang sudah ada dengan penambahan kolom `role`.)*
| Kolom | Tipe | Null | Default | Constraint / Index | Keterangan |
| --- | --- | :---: | --- | --- | --- |
| `id` | `bigIncrements` | No | auto | PK | Primary key |
| `name` | `string(255)` | No | — | — | Nama lengkap user |
| `email` | `string(255)` | No | — | UNIQUE | Email login |
| `email_verified_at` | `timestamp` | Yes | `null` | — | Bawaan Laravel |
| `password` | `string(255)` | No | — | — | Hash bcrypt/argon2 |
| `role` | `string(20)` | No | `'editor'` | INDEX | Nilai diizinkan: `admin`, `editor` |
| `remember_token` | `string(100)` | Yes | `null` | — | Bawaan Laravel |
| `created_at` / `updated_at` | `timestamp` | Yes | `null` | — | Timestamps |

#### 2. `news`
| Kolom | Tipe | Null | Default | Constraint / Index | Keterangan |
| --- | --- | :---: | --- | --- | --- |
| `id` | `bigIncrements` | No | auto | PK | Primary key |
| `author_id` | `foreignId` | Yes | `null` | FK → `users.id` (`nullOnDelete`) | Pembuat berita |
| `title` | `string(255)` | No | — | — | Judul berita |
| `slug` | `string(255)` | No | — | UNIQUE | Slug URL unik |
| `excerpt` | `text` | Yes | `null` | — | Ringkasan kartu |
| `body` | `longText` | No | — | — | Isi berita lengkap |
| `thumbnail` | `string(255)` | Yes | `null` | — | Path/URL gambar |
| `status` | `string(20)` | No | `'draft'` | INDEX | `draft` / `published` |
| `published_at` | `timestamp` | Yes | `null` | INDEX | Waktu publikasi |
| `created_at` / `updated_at` | `timestamp` | Yes | `null` | — | Timestamps |

#### 3. `announcements`
| Kolom | Tipe | Null | Default | Constraint / Index | Keterangan |
| --- | --- | :---: | --- | --- | --- |
| `id` | `bigIncrements` | No | auto | PK | Primary key |
| `author_id` | `foreignId` | Yes | `null` | FK → `users.id` (`nullOnDelete`) | Pembuat pengumuman |
| `title` | `string(255)` | No | — | — | Judul pengumuman |
| `slug` | `string(255)` | No | — | UNIQUE | Slug URL unik |
| `body` | `longText` | No | — | — | Isi pengumuman |
| `attachment_url` | `string(500)` | Yes | `null` | — | Tautan dokumen/lampiran opsional |
| `is_pinned` | `boolean` | No | `false` | INDEX | Prioritas tampil di atas |
| `status` | `string(20)` | No | `'draft'` | INDEX | `draft` / `published` |
| `published_at` | `timestamp` | Yes | `null` | INDEX | Waktu publikasi |
| `created_at` / `updated_at` | `timestamp` | Yes | `null` | — | Timestamps |

#### 4. `study_programs`
| Kolom | Tipe | Null | Default | Constraint / Index | Keterangan |
| --- | --- | :---: | --- | --- | --- |
| `id` | `bigIncrements` | No | auto | PK | Primary key |
| `name` | `string(255)` | No | — | — | Nama program studi |
| `slug` | `string(255)` | No | — | UNIQUE | Slug URL unik |
| `degree` | `string(20)` | No | `'S1'` | — | Jenjang (D3, D4, S1, S2) |
| `accreditation` | `string(50)` | Yes | `null` | — | Contoh: Unggul, Baik Sekali |
| `summary` | `text` | Yes | `null` | — | Deskripsi singkat untuk kartu |
| `description` | `longText` | No | — | — | Profil lengkap prodi |
| `image` | `string(255)` | Yes | `null` | — | Path/URL gambar |
| `sort_order` | `integer` | No | `0` | INDEX | Urutan tampilan |
| `is_active` | `boolean` | No | `true` | INDEX | Status aktif publik |
| `created_at` / `updated_at` | `timestamp` | Yes | `null` | — | Timestamps |

#### 5. `facilities`
| Kolom | Tipe | Null | Default | Constraint / Index | Keterangan |
| --- | --- | :---: | --- | --- | --- |
| `id` | `bigIncrements` | No | auto | PK | Primary key |
| `name` | `string(255)` | No | — | — | Nama fasilitas |
| `slug` | `string(255)` | No | — | UNIQUE | Slug URL unik |
| `summary` | `text` | Yes | `null` | — | Ringkasan kartu |
| `description` | `longText` | No | — | — | Deskripsi lengkap |
| `image` | `string(255)` | Yes | `null` | — | Path/URL foto fasilitas |
| `sort_order` | `integer` | No | `0` | INDEX | Urutan tampilan |
| `is_active` | `boolean` | No | `true` | INDEX | Status aktif publik |
| `created_at` / `updated_at` | `timestamp` | Yes | `null` | — | Timestamps |

#### 6. `settings`
| Kolom | Tipe | Null | Default | Constraint / Index | Keterangan |
| --- | --- | :---: | --- | --- | --- |
| `id` | `bigIncrements` | No | auto | PK | Primary key |
| `key` | `string(100)` | No | — | UNIQUE | Identifier unik pengaturan |
| `group` | `string(50)` | No | `'general'` | INDEX | Kelompok: `hero`, `welcome`, `vision_mission`, `footer`, `general` |
| `value` | `text` | Yes | `null` | — | Isi/nilai pengaturan |
| `type` | `string(20)` | No | `'text'` | — | `text`, `textarea`, `image`, `url` |
| `created_at` / `updated_at` | `timestamp` | Yes | `null` | — | Timestamps |

Contoh kunci awal (`key`) yang disiapkan oleh seeder:
- `hero`: `hero_title`, `hero_subtitle`, `hero_image`, `hero_cta_label`, `hero_cta_url`
- `welcome`: `welcome_title`, `welcome_leader_name`, `welcome_leader_role`, `welcome_leader_photo`, `welcome_body`
- `vision_mission`: `vision_text`, `mission_items` (baris per poin atau JSON sederhana)
- `footer`: `site_name`, `site_tagline`, `campus_address`, `campus_email`, `campus_phone`, `social_instagram`, `social_youtube`, `social_linkedin`, `footer_copyright`

#### 7. `student_projects`
| Kolom | Tipe | Null | Default | Constraint / Index | Keterangan |
| --- | --- | :---: | --- | --- | --- |
| `id` | `bigIncrements` | No | auto | PK | Primary key |
| `study_program_id` | `foreignId` | Yes | `null` | FK → `study_programs.id` (`nullOnDelete`) | Prodi asal mahasiswa (opsional) |
| `created_by` | `foreignId` | Yes | `null` | FK → `users.id` (`nullOnDelete`) | Admin/editor penginput |
| `title` | `string(255)` | No | — | — | Judul proyek |
| `slug` | `string(255)` | No | — | UNIQUE | Slug URL unik |
| `student_name` | `string(255)` | No | — | — | Nama mahasiswa atau tim |
| `student_year` | `string(20)` | Yes | `null` | INDEX | Angkatan / tahun proyek |
| `summary` | `text` | Yes | `null` | — | Ringkasan kartu portofolio |
| `description` | `longText` | No | — | — | Penjelasan teknis & hasil proyek |
| `thumbnail` | `string(255)` | Yes | `null` | — | Path/URL gambar pratinjau |
| `demo_url` | `string(500)` | Yes | `null` | — | Tautan demo proyek (opsional) |
| `repo_url` | `string(500)` | Yes | `null` | — | Tautan repository (opsional) |
| `is_featured` | `boolean` | No | `false` | INDEX | Tampil di sorotan beranda |
| `status` | `string(20)` | No | `'draft'` | INDEX | `draft` / `published` |
| `published_at` | `timestamp` | Yes | `null` | INDEX | Waktu publikasi |
| `created_at` / `updated_at` | `timestamp` | Yes | `null` | — | Timestamps |

#### 8. `tags`
| Kolom | Tipe | Null | Default | Constraint / Index | Keterangan |
| --- | --- | :---: | --- | --- | --- |
| `id` | `bigIncrements` | No | auto | PK | Primary key |
| `name` | `string(100)` | No | — | UNIQUE | Label tag (mis. AI, Web, IoT) |
| `slug` | `string(120)` | No | — | UNIQUE | Slug URL untuk filter `?tag=` |
| `created_at` / `updated_at` | `timestamp` | Yes | `null` | — | Timestamps |

#### 9. `student_project_tag` (Pivot)
| Kolom | Tipe | Null | Default | Constraint / Index | Keterangan |
| --- | --- | :---: | --- | --- | --- |
| `student_project_id` | `foreignId` | No | — | PK gabungan, FK → `student_projects.id` (`cascadeOnDelete`) | Referensi proyek |
| `tag_id` | `foreignId` | No | — | PK gabungan, FK → `tags.id` (`cascadeOnDelete`) | Referensi tag |

### 7.3 Kebutuhan Seeder Awal
- 1 akun `admin` dan 1 akun `editor` default (kredensial wajib dari env/config aman untuk produksi).
- Nilai default tabel `settings` untuk hero, sambutan, visi-misi, dan footer.
- Data contoh realistis berbahasa Indonesia: program studi, fasilitas, berita, pengumuman, tag, dan portofolio proyek mahasiswa (cukup untuk menguji paginasi, filter tag, dan pencarian).

---

## 8. Rancangan Rute (Routing)

| Area | Method & URI | Middleware | Keterangan |
| --- | --- | --- | --- |
| Publik | `GET /` | `web` | Beranda (hero, sambutan, visi-misi, prodi, fasilitas, berita, pengumuman, portofolio unggulan, footer) |
| Publik | `GET /visi-misi` | `web` | Halaman visi & misi |
| Publik | `GET /berita` | `web` | Daftar berita (paginasi) |
| Publik | `GET /berita/{slug}` | `web` | Detail berita |
| Publik | `GET /pengumuman` | `web` | Daftar pengumuman (paginasi) |
| Publik | `GET /pengumuman/{slug}` | `web` | Detail pengumuman |
| Publik | `GET /program-studi` | `web` | Daftar program studi |
| Publik | `GET /fasilitas` | `web` | Daftar fasilitas |
| Publik | `GET /portofolio` | `web` | Daftar portofolio mahasiswa (paginasi, `?tag=`, `?q=`) |
| Publik | `GET /portofolio/{slug}` | `web` | Detail portofolio mahasiswa |
| Auth | `GET /login`, `POST /login` | `guest` | Login admin/editor |
| Auth | `POST /logout` | `auth` | Logout |
| Admin | `GET /admin` | `auth`, `role:admin,editor` | Dashboard ringkas |
| Admin | Resource `/admin/news` | `auth`, `role:admin,editor` | CRUD berita |
| Admin | Resource `/admin/announcements` | `auth`, `role:admin,editor` | CRUD pengumuman |
| Admin | Resource `/admin/student-projects` | `auth`, `role:admin,editor` | CRUD portofolio proyek mahasiswa |
| Admin | Resource `/admin/tags` | `auth`, `role:admin,editor` | CRUD tag portofolio |
| Admin | Resource `/admin/study-programs` | `auth`, `role:admin` | CRUD program studi |
| Admin | Resource `/admin/facilities` | `auth`, `role:admin` | CRUD fasilitas |
| Admin | `GET /admin/settings`, `PUT /admin/settings` | `auth`, `role:admin` | Kelola pengaturan situs |
| Admin | Resource `/admin/users` | `auth`, `role:admin` | Manajemen user |

---

## 9. Persyaratan Non-Fungsional

1. **Validasi Server-Side**
   - Semua form publik (bila ada) maupun form admin wajib menggunakan Laravel Form Request atau `$request->validate()` dengan pesan error berbahasa Indonesia.
   - Validasi format URL untuk `demo_url`, `repo_url`, dan `attachment_url` (menggunakan rule `url` serta hanya mengizinkan skema `http`/`https`).
   - Validasi file upload gambar: tipe `jpg, jpeg, png, webp` dan ukuran maksimal `2 MB`.
   - Validasi `role` hanya menerima nilai `admin` atau `editor`; `status` hanya `draft` atau `published`.
2. **Slug Unik**
   - Setiap entitas ber-slug (`news`, `announcements`, `study_programs`, `facilities`, `student_projects`, `tags`) memiliki constraint `UNIQUE` di database **dan** validasi `Rule::unique(...)` di server (`->ignore($model->id)` saat pembaruan).
   - Slug dinormalisasi dengan `Str::slug()` sebelum validasi/simpan.
3. **Paginasi**
   - Seluruh halaman daftar publik (berita, pengumuman, portofolio) dan seluruh tabel daftar admin wajib menggunakan paginasi server-side (`paginate()`).
   - Filter dan pencarian pada `/portofolio` wajib mempertahankan parameter query saat berpindah halaman (`withQueryString()`).
4. **Responsivitas UI (`360px` & `1366px`)**
   - **360px (mobile):** Tidak ada horizontal scroll pada halaman utama, portofolio, maupun form/tabel admin (tabel admin menggunakan wrapper `overflow-x-auto`). Teks mudah dibaca, tombol memiliki area sentuh nyaman, gambar proporsional (`aspect-*`, `object-cover`).
   - **1366px (desktop):** Layout grid rapi dengan lebar maksimum kontainer yang nyaman dibaca (`max-w-7xl mx-auto`), proporsi spacing konsisten, navigasi satu baris.
5. **Keamanan & Performa**
   - Proteksi CSRF di seluruh form `POST`/`PUT`/`PATCH`/`DELETE`.
   - Gunakan Blade `{{ ... }}` untuk mencegah XSS; bila merender rich text HTML di masa depan, wajib disanitasi terlebih dahulu.
   - Hindari N+1 query dengan `with('tags')`, `with('studyProgram')`, dan `withCount('studentProjects')`.

---

## 10. Rencana Pengujian (Feature Test)

Aplikasi wajib memiliki **minimal 5 feature test** otomatis yang lulus dijalankan melalui `php artisan test` (menggunakan Pest/PHPUnit).

| No | Skenario Pengujian | Ekspektasi Hasil |
| :---: | --- | --- |
| 1 | **Otorisasi Editor ke Manajemen User (Wajib)** | User ber-role `editor` mengakses `GET /admin/users` (serta aksi store/update/delete) mendapat HTTP **`403 Forbidden`**. |
| 2 | **Autentikasi & Redirect Guest** | Pengunjung tanpa login yang mengakses `/admin` atau `/admin/news` diarahkan (`302`) ke `/login`; login dengan kredensial valid berhasil masuk ke `/admin`. |
| 3 | **Otorisasi Editor ke Modul Admin-Only** | User ber-role `editor` ditolak **`403 Forbidden`** saat mengakses `/admin/study-programs`, `/admin/facilities`, atau `/admin/settings`, sementara `admin` mendapat **`200 OK`**. |
| 4 | **CRUD & Validasi Server + Slug Unik** | User ber-role `admin`/`editor` berhasil membuat dan memperbarui berita atau proyek mahasiswa beserta tag; input tidak valid atau `slug` duplikat menghasilkan error validasi sesi (`302` dengan session errors). |
| 5 | **Portofolio Publik: Daftar, Detail, Filter Tag, Pencarian, Paginasi** | `GET /portofolio` hanya menampilkan proyek `published` dengan paginasi; `?tag=` memfilter berdasarkan tag; `?q=` memfilter secara *case-insensitive* pada `title`, `summary`, dan `student_name`; `GET /portofolio/{slug}` menampilkan detail proyek (`200 OK`), dan proyek `draft` mengembalikan `404`. |
| 6 *(Opsional)* | **Halaman Publik Utama** | `GET /`, `/berita`, `/pengumuman`, `/visi-misi`, `/program-studi`, dan `/fasilitas` mengembalikan `200 OK` dengan data terbit yang sesuai. |

---

## 11. Kriteria Selesai (Definition of Done)

Proyek dinyatakan selesai dan siap serah terima apabila seluruh kriteria berikut terpenuhi:

- [ ] Seluruh migrasi untuk 9 tabel (`users`, `news`, `announcements`, `study_programs`, `facilities`, `settings`, `student_projects`, `tags`, `student_project_tag`) berjalan sukses di **MySQL lokal** dan kompatibel dengan **PostgreSQL Supabase** (`php artisan migrate:fresh --seed`).
- [ ] Seluruh halaman publik tampil utuh dan dinamis dari database: **hero, sambutan, visi-misi, berita (daftar & detail), pengumuman (daftar & detail), program studi (halaman daftar saja), fasilitas (halaman daftar saja), dan footer**.
- [ ] Modul **portofolio proyek mahasiswa** berfungsi penuh: daftar terpaginasi, detail via slug unik, filter berdasarkan tag, pencarian kata kunci (`title`, `summary`, `student_name`), kombinasi filter + pencarian + paginasi, serta empty state.
- [ ] Sistem autentikasi admin (login/logout) berfungsi dengan regenerasi sesi dan proteksi CSRF.
- [ ] Seluruh CRUD admin (`news`, `announcements`, `study_programs`, `facilities`, `settings`, `student_projects`, `tags`, dan `users`) berfungsi penuh.
- [ ] Kontrol akses RBAC ditegakkan di sisi server: `admin` dapat mengakses semua modul; `editor` hanya dapat mengakses berita, pengumuman, portofolio (dan tag), serta menerima `403` untuk manajemen user, program studi, fasilitas, dan pengaturan situs.
- [ ] Validasi server-side aktif pada semua form dengan pesan kesalahan yang jelas dalam bahasa Indonesia.
- [ ] Constraint slug unik aktif di level database dan validasi server pada seluruh tabel ber-slug.
- [ ] Seluruh halaman daftar publik dan tabel admin menggunakan paginasi server-side.
- [ ] Tampilan diverifikasi rapi tanpa overflow horizontal pada lebar layar **360px** dan **1366px**.
- [ ] Minimal **5 feature test** (termasuk pengujian `editor` ditolak `403` pada manajemen user) tersedia dan seluruhnya lulus pada `php artisan test`.
- [ ] Build frontend produksi (`npm run build`) selesai tanpa error dan panduan variabel lingkungan untuk **PostgreSQL Supabase** serta **Vercel** telah terdokumentasi untuk proses deployment.
