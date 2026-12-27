Baca AGENTS.md, docs/PRD.md, dan design/.
Kerjakan login, logout, dan panel admin: dashboard, CRUD berita, pengumuman, proyek mahasiswa, tag, program studi, fasilitas, pengaturan, dan user.
Role admin akses semua; editor hanya berita, pengumuman, proyek, dan tag, selain itu 403.
Validasi server, paginasi, slug unik, upload gambar maksimal 2MB lewat disk default.
Buat minimal 5 feature test, termasuk editor ditolak 403 di manajemen user. Pastikan test memakai database terpisah, bukan portal_informatika.
Jalankan php artisan test dan npm run build, perbaiki error, lalu jelaskan file yang dibuat dan akun login contoh.
Jangan tampilkan isi .env.
Simpan prompt ini ke docs/prompt-admin.md. 
