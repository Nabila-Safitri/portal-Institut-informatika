Buatkan docs/PRD.md berbahasa Indonesia untuk portal Institut Informatika. Jangan ubah file lain.
Stack: Laravel 13, Blade, Tailwind, Alpine.js, MySQL lokal, PostgreSQL Supabase, Vercel.
Fitur publik: hero, sambutan, berita, pengumuman, visi-misi, program studi, fasilitas, footer.
Modul khusus: portofolio proyek mahasiswa dengan tag (daftar, detail, filter tag, pencarian).
Fitur admin: login, CRUD semua konten termasuk student_projects dan tags, manajemen user.
Role: admin (semua modul), editor (hanya berita, pengumuman, portofolio).
Tabel: users, news, announcements, study_programs, facilities, settings, student_projects, tags, student_project_tag.
Syarat: validasi server, paginasi, slug unik, minimal 5 feature test (termasuk editor ditolak 403 di manajemen user), rapi di 360px dan 1366px.
Sertakan hak akses, struktur data, dan kriteria selesai.
Simpan juga prompt ini apa adanya ke docs/prompt-prd.md.
