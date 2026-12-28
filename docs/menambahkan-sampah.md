Tambah menu Sampah untuk Portofolio Proyek.
Jangan baca atau tampilkan isi .env.
1. Pakai SoftDeletes pada StudentProject dengan
migration baru (kolom deleted_at). Jangan ubah
migration lama.
2. Saat dihapus, gambar dan relasi tag jangan
ikut dihapus.
3. Buat halaman admin "Sampah": daftar proyek
terhapus, tombol Pulihkan, dan Hapus Permanen
dengan konfirmasi di halaman.
4. Hapus Permanen baru menghapus gambar dan
relasi tag.
5. Admin boleh semua; editor hanya lihat dan
pulihkan.
6. Proyek di sampah tidak boleh tampil di halaman
publik. Slug unik harus ikut memeriksa data di
sampah.
7. Tambah feature test hapus dan pulihkan.
Pastikan test memakai SQLite in-memory.
Jangan jalankan migrate:fresh.
Jalankan php artisan migrate, npm run build, dan
php artisan test.
Simpan prompt ini ke docs/menambahkan-sampah.md.
