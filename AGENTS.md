# AGENTS.md — Panduan Pengembangan Portal Institut Informatika

Sumber kebenaran spesifikasi produk ada di [docs/PRD.md](docs/PRD.md) (versi 1.1). Baca dokumen tersebut sebelum membuat perubahan fitur atau skema database.

## 1. Tech Stack

- **Backend:** PHP `^8.3`, Laravel `^13.17`
- **Frontend:** Blade SSR, Tailwind CSS v4 (`@tailwindcss/vite`), Vite `^8.0.0`, Alpine.js (tambahkan via npm saat implementasi untuk menu mobile, toast flash message, konfirmasi hapus, dan generator slug klien)
- **Database:**
  - Lokal: **MySQL** (testing cepat dapat memakai SQLite/MySQL sesuai `phpunit.xml` & `.env`)
  - Produksi: **PostgreSQL (Supabase)** dengan connection pooler dan `sslmode=require`
- **Deployment:** **Vercel** (serverless PHP runtime; filesystem read-only kecuali `/tmp`)
- **Testing & Quality:** Pest `^5.5` (`pest-plugin-laravel`), Laravel Pint (`^1.27`)

## 2. Struktur Folder

```text
app/
├── Http/
│   ├── Controllers/
│   │   ├── Auth/              # Login & Logout
│   │   ├── Public/            # Beranda, Visi-Misi, Berita, Pengumuman, Prodi, Fasilitas, Portofolio
│   │   └── Admin/             # Dashboard & CRUD semua resource + Settings + Users
│   ├── Middleware/            # EnsureRole / role checking
│   └── Requests/              # Form Request validasi server berbahasa Indonesia
├── Models/                    # User, News, Announcement, StudyProgram, Facility, Setting, StudentProject, Tag
└── Providers/
database/
├── factories/                 # Factory model untuk seeder & feature test
├── migrations/                # 9 tabel inti + tabel bawaan Laravel (sessions, cache, jobs)
└── seeders/                   # Akun admin/editor, settings default, data contoh realistis
resources/
├── css/app.css                # Tailwind CSS v4 (@import "tailwindcss"; @theme ...)
├── js/app.js                  # Entrypoint Vite + Alpine.js
└── views/
    ├── layouts/               # Layout publik & layout admin
    ├── components/            # Komponen Blade reusable (navbar, footer, card, badge, flash, pagination)
    ├── auth/                  # Halaman login
    ├── public/                # Beranda, visi-misi, berita, pengumuman, program-studi, fasilitas, portofolio
    └── admin/                 # Dashboard & CRUD (index, create, edit, _form)
routes/
└── web.php                    # Route publik, auth, dan grup /admin/* dengan middleware role
tests/
└── Feature/                   # Minimal 5 feature test sesuai PRD
docs/
├── PRD.md                     # Spesifikasi produk v1.1
└── prompt-desain.md           # Prompt Google Stitch (desktop & mobile)
```

> Catatan: Folder `Public/`, `Admin/`, `Auth/`, `Requests/`, `Middleware/`, dan sub-view di atas adalah konvensi target implementasi di atas struktur dasar Laravel 13 yang sudah ada.

## 3. Konvensi Kode

### PHP & Laravel
- Ikuti standar PSR-12 dan rapikan kode dengan Laravel Pint (`vendor/bin/pint`).
- Gunakan type-hint parameter dan return type pada controller, model, request, dan helper.
- Validasi seluruh input di server menggunakan **Form Request** (atau `$request->validate()`) dengan pesan kesalahan berbahasa Indonesia.
- Normalisasi slug dengan `Str::slug()` sebelum validasi dan gunakan `Rule::unique(...)->ignore($model->id)` saat pembaruan.
- Gunakan *eager loading* (`with('tags')`, `with('studyProgram')`, `withCount('studentProjects')`) untuk mencegah N+1 query.
- Terapkan paginasi server-side (`paginate()`) di seluruh halaman daftar publik (berita, pengumuman, portofolio) dan tabel admin; wajib pakai `withQueryString()` pada filter/pencarian `/portofolio`.
- Gunakan route model binding berbasis `slug` pada halaman detail publik (`news`, `announcements`, `student_projects`).

### Database (Kompatibilitas MySQL Lokal ↔ PostgreSQL Supabase)
- **9 tabel wajib:** `users`, `news`, `announcements`, `study_programs`, `facilities`, `settings`, `student_projects`, `tags`, `student_project_tag`.
- Jangan gunakan kolom `ENUM` native database; gunakan `string` dan validasi nilainya di aplikasi (`role`: `admin`|`editor`; `status`: `draft`|`published`).
- Gunakan `LOWER(kolom) LIKE LOWER(?)` atau helper berbasis driver (`ilike` di `pgsql`, `like` di `mysql`) untuk pencarian *case-insensitive*.
- Gunakan `boolean` Laravel (`true`/`false`), `timestamp()->nullable()`, serta API Schema Builder standar untuk foreign key, index, dan unique constraint.
- **Batasan revisi PRD v1.1 yang wajib dipatuhi:**
  - Tidak ada kolom `nim` dan pencarian portofolio **hanya** pada `title`, `summary`, dan `student_name`.
  - Tidak ada halaman detail `/program-studi/{slug}` maupun `/fasilitas/{slug}` (keduanya cukup halaman daftar `/program-studi` dan `/fasilitas`).
  - Tidak ada bagian rekomendasi proyek terkait di halaman detail portofolio (`/portofolio/{slug}`).

### Blade, Tailwind CSS & Alpine.js
- Gunakan layout dan komponen Blade agar UI konsisten dan tidak duplikatif.
- Pakai Alpine.js untuk interaksi ringan: navigasi mobile, dismiss *flash message*, modal konfirmasi hapus, dan auto-slug.
- Pastikan antarmuka rapi tanpa *horizontal scroll* di lebar **360px** (mobile) dan **1366px** (desktop). Bungkus tabel admin dengan `overflow-x-auto`.
- Gunakan palet modern teknologi **biru tua** (`#0B1B3B` / `#0F274F`) dan **cyan** (`#06B6D4` / `#22D3EE`) sesuai `docs/prompt-desain.md`.

### Alur Kerja & Scope
- Batasi perubahan hanya pada file yang relevan dengan tugas yang diminta.
- Jangan menghapus migrasi bawaan Laravel (`users`, `cache`, `jobs`); tambahkan kolom baru (`role`) lewat migrasi tambahan.

## 4. Aturan Keamanan

1. **Jangan pernah commit `.env`**, credential database Supabase, `APP_KEY`, token API, atau file dump sensitif. Gunakan `.env.example` sebagai template dan atur secret produksi melalui Environment Variables Vercel.
2. **RBAC wajib di sisi server** (middleware `auth`, `role:admin`, atau Policy/Gate) — bukan sekadar menyembunyikan tombol/menu di Blade:
   - Guest ke `/admin/*` → redirect `302` ke `/login`.
   - `editor` hanya boleh mengakses: Dashboard, `news`, `announcements`, `student_projects`, dan `tags`.
   - `editor` mengakses `study_programs`, `facilities`, `settings`, atau `users` → wajib **`403 Forbidden`**.
   - `admin` dapat mengakses seluruh modul.
3. **Autentikasi & Sesi:** Gunakan hashing password Laravel, *rate limiting* pada `POST /login`, regenerasi ID sesi setelah login sukses, dan invalidate sesi saat logout.
4. **Manajemen User:** Cegah `admin` menghapus akunnya sendiri atau menurunkan perannya sendiri jika menjadi satu-satunya admin aktif.
5. **Proteksi Input & Output:**
   - Wajib CSRF token pada seluruh form `POST`/`PUT`/`PATCH`/`DELETE`.
   - Gunakan `{{ ... }}` di Blade untuk mencegah XSS; sanitasi HTML apabila suatu saat mendukung rich text.
   - Validasi URL (`demo_url`, `repo_url`, `attachment_url`) hanya skema `http`/`https`.
   - Validasi upload gambar: hanya `jpg`, `jpeg`, `png`, `webp` dengan ukuran maksimal `2 MB`.
6. **Penyimpanan Produksi (Vercel):** Jangan mengandalkan `storage/app/public` lokal di lingkungan serverless; gunakan object storage eksternal (mis. Supabase Storage) atau URL gambar terkelola, serta `SESSION_DRIVER`/`CACHE_STORE` yang persisten.

## 5. Perintah Penting

```powershell
# Menjalankan semua test
php artisan test
composer test

# Menjalankan Pest secara langsung / filter test tertentu
vendor/bin/pest
vendor/bin/pest --filter="editor"

# Cek / rapikan gaya kode PHP (Laravel Pint)
vendor/bin/pint --test
vendor/bin/pint

# Migrasi & seeder ulang (lokal)
php artisan migrate:fresh --seed

# Development & build frontend
npm run dev
npm run build
```

## 6. Definisi Selesai (Definition of Done)

Sebuah implementasi penuh dinyatakan selesai apabila:

- [ ] Migrasi 9 tabel (`users`, `news`, `announcements`, `study_programs`, `facilities`, `settings`, `student_projects`, `tags`, `student_project_tag`) berjalan bersih di MySQL lokal dan kompatibel dengan PostgreSQL Supabase.
- [ ] Seluruh halaman publik tampil dinamis dari DB: hero, sambutan, visi-misi, berita (daftar & detail), pengumuman (daftar & detail), program studi (daftar saja), fasilitas (daftar saja), dan footer.
- [ ] Modul portofolio mahasiswa lengkap: daftar terpaginasi, detail via slug unik, filter tag (`?tag=`), pencarian (`?q=` pada `title`, `summary`, `student_name`), kombinasi filter + pencarian + paginasi (`withQueryString()`), serta empty state — tanpa `nim` dan tanpa rekomendasi proyek terkait.
- [ ] Autentikasi admin (login/logout, rate limit, regenerasi sesi, CSRF) dan seluruh CRUD admin (`news`, `announcements`, `study_programs`, `facilities`, `settings`, `student_projects`, `tags`, `users`) berfungsi.
- [ ] RBAC ditegakkan di server (`admin` semua modul; `editor` hanya berita, pengumuman, portofolio & tag, serta `403` pada manajemen user, prodi, fasilitas, dan pengaturan).
- [ ] Validasi server berbahasa Indonesia, slug unik di DB + server, dan paginasi aktif di semua daftar publik & tabel admin.
- [ ] Tampilan rapi tanpa overflow horizontal pada **360px** dan **1366px**.
- [ ] Minimal **5 feature test** (termasuk `editor` ditolak `403` pada `/admin/users`) tersedia dan lulus pada `php artisan test`.
- [ ] `npm run build` dan `vendor/bin/pint --test` berjalan tanpa error; `.env` tidak pernah di-commit.
