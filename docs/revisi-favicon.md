Tambah favicon web: hanya favicon.
Jangan baca atau tampilkan isi .env.
1. Pakai public/images/logo.svg.
2. Cari semua file di resources/views yang punya
tag <head>.
3. Tambahkan di bawah <title>:
<link rel="icon" type="image/svg+xml"
href="{{ asset('images/logo.svg') }}">
4. Jika sudah ada <link rel="icon">, ganti,
jangan digandakan.
Logo di navbar, footer, dan halaman lain sudah
diganti manual, jangan diubah. Layout dan isi
juga jangan diubah.
Jalankan npm run build dan php artisan test.
Simpan prompt ini ke docs/revisi-favicon.md.
