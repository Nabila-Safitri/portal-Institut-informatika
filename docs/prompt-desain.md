# Prompt Desain Google Stitch — Portal Institut Informatika

Panduan prompt siap pakai untuk **Google Stitch** berdasarkan [PRD.md](PRD.md) (versi 1.1). Seluruh halaman menggunakan gaya **modern teknologi**, palet **biru tua dan cyan**, bahasa antarmuka **Indonesia**, serta tersedia dalam versi **Desktop (1366px)** dan **Mobile (360px)**.

> **Tips penggunaan di Google Stitch:**
> 1. Awali setiap sesi dengan menempelkan blok **Design System Global** agar konsistensi warna, tipografi, dan komponen terjaga antar halaman.
> 2. Generate versi **Desktop** dan **Mobile** secara berpasangan untuk tiap halaman menggunakan prompt di bawah ini.

---

## Design System Global (Tempelkan sebagai Konteks Bersama)

```text
Sistem desain untuk "Portal Resmi Institut Informatika" (kampus teknologi modern di Indonesia).
Bahasa seluruh teks UI: Bahasa Indonesia.

Gaya visual:
- Modern teknologi, profesional, bersih, tajam, terpercaya, dan akademis.
- Grid geometris presisi, ruang kosong (whitespace) lega, sudut kartu rounded-xl (12px–16px), border halus 1px, bayangan tipis dan elegan.
- Aksen dekoratif halus bertema komputasi (pola grid titik/garis sirkuit tipis transparan pada bagian hero gelap dan panel login).

Palet warna:
- Primary / Biru Tua: #0B1B3B (header gelap, hero, sidebar admin, footer)
- Primary Soft / Navy Slate: #0F274F (permukaan kartu gelap, hover tombol navy)
- Accent / Cyan: #06B6D4 (tombol CTA utama, badge aktif, garis aksen, ikon)
- Accent Bright: #22D3EE (sorotan/hover di atas latar biru tua)
- Accent Tint: #ECFEFF (latar chip tag, badge info, sorotan ringan)
- Background halaman: #F8FAFC (light slate bersih)
- Surface kartu: #FFFFFF dengan border #E2E8F0
- Teks utama: #0F172A, teks sekunder: #475569
- Semantik: Sukses #10B981, Peringatan/Draft #F59E0B, Bahaya/Hapus #EF4444

Tipografi:
- Utama: Plus Jakarta Sans (atau Inter) — heading tegas semibold/bold, body 15px–16px nyaman dibaca
- Monospace aksen: JetBrains Mono untuk badge tahun/angkatan, kode jenjang (S1/D4), atau slug URL

Konsistensi aturan produk:
- Tidak ada kolom/teks NIM pada portofolio.
- Program Studi dan Fasilitas hanya berupa halaman daftar (tanpa tombol detail per item).
- Detail Portofolio tidak menampilkan bagian rekomendasi proyek terkait.
- Responsif rapi tanpa overflow horizontal pada Desktop 1366px dan Mobile 360px.
```

---

## 1. Halaman Beranda (`/`)

### Desktop (1366px)
```text
Desain halaman Beranda desktop (lebar 1366px) untuk "Portal Institut Informatika" menggunakan sistem desain biru tua (#0B1B3B) dan cyan (#06B6D4) bergaya modern teknologi, berbahasa Indonesia.

Struktur dari atas ke bawah:
1. Header sticky satu baris (latar putih/biru tua transparan bersih): logo ikon geometris cyan + teks "Institut Informatika", menu navigasi (Beranda, Visi-Misi, Program Studi, Fasilitas, Berita, Pengumuman, Portofolio), dan tombol ringkas "Masuk Admin".
2. Hero Section (latar gradien biru tua #0B1B3B ke #0F274F dengan aksen grid teknologi cyan tipis): layout 2 kolom — kiri berisi badge kecil "Kampus Teknologi & Inovasi", judul besar tegas, subjudul singkat, dua tombol CTA ("Lihat Portofolio" cyan solid dan "Program Studi" outline cyan/putih); kanan berisi ilustrasi/foto mahasiswa & laboratorium teknologi berbingkai modern.
3. Sambutan Pimpinan: layout 2 kolom bersih di latar putih — foto pimpinan (rounded-2xl dengan aksen border cyan), kutipan/isi sambutan, nama dan jabatan pimpinan.
4. Visi & Misi: kartu visi beraksen kiri cyan (#06B6D4) berdampingan dengan daftar poin misi bernomor rapi + tautan "Selengkapnya".
5. Program Studi: grid 3–4 kartu ringkas (badge jenjang S1/D4 monospace, ikon/foto, nama prodi, ringkasan 2 baris) dengan tombol tunggal bagian kanan atas "Lihat Semua Program Studi" (tanpa tombol detail di tiap kartu).
6. Fasilitas Unggulan: grid 3 kartu foto (aspect 16:10) menampilkan laboratorium komputer, ruang AI/riset, dan studio jaringan beserta deskripsi singkat + tombol "Lihat Semua Fasilitas".
7. Berita Terbaru (3 kartu dengan thumbnail, tanggal, judul, ringkasan, "Baca Selengkapnya") & Pengumuman Terbaru (daftar vertikal rapi di samping atau tepat di bawah dengan badge "Penting" cyan untuk item disematkan).
8. Sorotan Portofolio Mahasiswa (latar biru tua #0B1B3B agar kontras): grid 3 kartu proyek unggulan berisi thumbnail, judul, nama mahasiswa/tim, tahun, badge tag cyan tipis (AI, Web, IoT), dan tombol "Jelajahi Semua Portofolio".
9. Footer biru tua gelap: profil singkat kampus, alamat, email, telepon, tautan cepat, ikon media sosial (Instagram, YouTube, LinkedIn), dan teks hak cipta Institut Informatika.
```

### Mobile (360px)
```text
Desain halaman Beranda mobile (lebar 360px) untuk "Portal Institut Informatika" bergaya modern teknologi dengan warna biru tua (#0B1B3B) dan cyan (#06B6D4), berbahasa Indonesia, tanpa overflow horizontal.

Struktur vertikal rapi satu kolom:
1. Top navbar kompak: logo + nama singkat "Institut Informatika" di kiri, tombol hamburger menu di kanan (dropdown bersih saat dibuka).
2. Hero Section kompak berlatar biru tua: badge kecil, judul tegas ukuran proporsional mobile, subjudul singkat, dua tombol CTA full-width bertumpuk ("Lihat Portofolio" cyan solid, "Program Studi" outline putih), diikuti gambar kampus/teknologi di bawahnya.
3. Sambutan Pimpinan: foto bulat/rounded di atas, nama & jabatan, kutipan sambutan ringkas.
4. Visi & Misi: kartu bertumpuk (Visi di atas, poin Misi bernomor di bawah).
5. Program Studi & Fasilitas: kartu vertikal satu kolom dengan gambar aspect 16:10 dan tombol "Lihat Semua" (tanpa tautan detail per item).
6. Berita Terbaru & Pengumuman Terbaru: daftar kartu kompak mudah disentuh (min touch target 44px) dengan badge "Penting" untuk pengumuman tersemat.
7. Sorotan Portofolio Mahasiswa: latar biru tua dengan kartu proyek satu kolom, badge tag rapi wrap, dan CTA full-width "Jelajahi Portofolio".
8. Footer bertumpuk bersih dengan ikon kontak, tautan cepat ringkas, media sosial, dan hak cipta.
```

---

## 2. Daftar Berita (`/berita`)

### Desktop (1366px)
```text
Desain halaman Daftar Berita desktop (1366px) untuk "Portal Institut Informatika", gaya modern teknologi, palet biru tua (#0B1B3B) dan cyan (#06B6D4), bahasa Indonesia.

Komponen:
1. Header & Footer konsisten dengan halaman beranda.
2. Page Banner kompak berlatar biru tua dengan breadcrumb ("Beranda / Berita"), judul "Berita & Kegiatan", dan deskripsi singkat.
3. Grid 3 kolom kartu berita (9 item per halaman): tiap kartu memuat thumbnail aspect 16:9, tanggal publikasi dengan ikon kalender, judul berita tebal 2 baris, ringkasan 2–3 baris, dan tautan "Baca Selengkapnya →" berwarna cyan.
4. Komponen paginasi modern terpusat di bawah grid (tombol Sebelumnya, nomor halaman dengan halaman aktif biru tua/aksen cyan, Berikutnya).
```

### Mobile (360px)
```text
Desain halaman Daftar Berita mobile (360px) untuk "Portal Institut Informatika", warna biru tua (#0B1B3B) dan cyan (#06B6D4), bahasa Indonesia, tanpa overflow horizontal.

Komponen:
1. Top navbar hamburger & banner halaman ringkas dengan breadcrumb "Beranda / Berita" dan judul "Berita & Kegiatan".
2. Daftar kartu berita 1 kolom: thumbnail 16:9 di atas, tanggal, judul jelas, ringkasan 2 baris, tautan "Baca Selengkapnya →".
3. Paginasi kompak mobile-friendly ("← Sebelumnya | Hal 1 dari 3 | Berikutnya →").
4. Footer ringkas satu kolom.
```

---

## 3. Detail Berita (`/berita/{slug}`)

### Desktop (1366px)
```text
Desain halaman Detail Berita desktop (1366px) untuk "Portal Institut Informatika", gaya modern teknologi, biru tua (#0B1B3B) dan cyan (#06B6D4), bahasa Indonesia.

Komponen:
1. Header & Footer konsisten dengan beranda.
2. Area artikel terpusat nyaman dibaca (lebar konten ~760px–820px) di dalam kontainer max-w-7xl:
   - Breadcrumb ("Beranda / Berita / Detail").
   - Judul berita besar tegas.
   - Baris metadata: nama penulis dengan avatar inisial, tanggal terbit, dan estimasi ringkas opsional.
   - Gambar thumbnail utama lebar penuh kolom artikel (rounded-2xl, aspect 16:9).
   - Tipografi isi artikel yang lega (paragraf, subjudul beraksen garis cyan, daftar poin, blockquote).
   - Bagian bawah artikel: tombol "← Kembali ke Daftar Berita" bergaya outline biru tua/cyan.
```

### Mobile (360px)
```text
Desain halaman Detail Berita mobile (360px) untuk "Portal Institut Informatika", biru tua (#0B1B3B) dan cyan (#06B6D4), bahasa Indonesia, tanpa overflow horizontal.

Komponen:
1. Top navbar hamburger.
2. Breadcrumb singkat, judul artikel tegas terbaca nyaman, metadata penulis & tanggal.
3. Thumbnail 16:9 full-width rounded-xl.
4. Isi artikel dengan ukuran huruf 15px, line-height 1.7, subjudul rapi.
5. Tombol full-width "← Kembali ke Daftar Berita" dan footer kompak.
```

---

## 4. Daftar Portofolio dengan Filter Tag (`/portofolio`)

### Desktop (1366px)
```text
Desain halaman Daftar Portofolio Proyek Mahasiswa desktop (1366px) untuk "Portal Institut Informatika", gaya modern teknologi, biru tua (#0B1B3B) dan cyan (#06B6D4), bahasa Indonesia.

Komponen:
1. Header & Footer konsisten dengan beranda.
2. Hero banner kompak biru tua dengan pola grid teknologi cyan tipis: breadcrumb ("Beranda / Portofolio"), judul "Portofolio Proyek Mahasiswa", dan subjudul singkat.
3. Panel Filter & Pencarian elegan (kartu putih melayang sedikit di tepi bawah banner):
   - Baris atas: input pencarian lebar dengan ikon kaca pembesar, placeholder "Cari judul, ringkasan, atau nama mahasiswa..." (tanpa NIM), tombol "Cari" cyan solid, dan tautan "Reset Filter" saat filter aktif.
   - Baris bawah: deretan chip filter tag horizontal yang bisa di-wrap: "Semua" (aktif: biru tua #0B1B3B teks putih/aksen cyan), "AI & Machine Learning", "Web Development", "Mobile App", "IoT", "Cybersecurity", "Data Science", "UI/UX".
4. Informasi jumlah hasil ("Menampilkan 1–9 dari 24 proyek").
5. Grid 3 kolom kartu proyek: tiap kartu berisi thumbnail aspect 16:10, judul proyek tegas, nama mahasiswa/tim + badge tahun monospace (tanpa NIM), ringkasan 2 baris, deretan badge tag kecil cyan lembut (#ECFEFF teks #0E7490, maks 3 tag + indikator "+2"), dan tautan "Lihat Detail →".
6. Paginasi terpusat di bawah grid (mempertahankan filter & pencarian).
7. Sertakan juga satu varian visual kecil/state "Empty State" (ikon folder kosong cyan, teks "Tidak ada proyek yang sesuai dengan filter Anda", tombol "Reset Filter").
```

### Mobile (360px)
```text
Desain halaman Daftar Portofolio Proyek Mahasiswa mobile (360px) untuk "Portal Institut Informatika", biru tua (#0B1B3B) dan cyan (#06B6D4), bahasa Indonesia, tanpa overflow horizontal.

Komponen:
1. Top navbar hamburger & banner biru tua kompak berjudul "Portofolio Proyek Mahasiswa".
2. Kotak pencarian full-width dengan placeholder "Cari judul atau nama mahasiswa..." (tanpa NIM) dan tombol ikon/teks "Cari" cyan.
3. Filter tag berbentuk deretan chip yang dapat digeser horizontal rapi (scrollable chip row di dalam kontainer, tanpa membuat halaman scroll ke samping) dengan chip "Semua" aktif dan tombol kecil "Reset".
4. Kartu proyek 1 kolom: thumbnail 16:10, judul, nama mahasiswa/tim & badge tahun (tanpa NIM), ringkasan singkat, tag wrap rapi, dan tombol/tautan "Lihat Detail →".
5. Paginasi mobile-friendly & footer ringkas.
```

---

## 5. Detail Portofolio (`/portofolio/{slug}`)

### Desktop (1366px)
```text
Desain halaman Detail Portofolio Proyek Mahasiswa desktop (1366px) untuk "Portal Institut Informatika", gaya modern teknologi, biru tua (#0B1B3B) dan cyan (#06B6D4), bahasa Indonesia.

PENTING: Jangan tampilkan kolom/info NIM dan jangan tampilkan bagian rekomendasi proyek terkait.

Komponen:
1. Header & Footer konsisten dengan beranda.
2. Breadcrumb ("Beranda / Portofolio / Detail Proyek").
3. Layout 2 kolom (8 kolom konten utama kiri + 4 kolom sidebar info proyek kanan):
   - Kiri: gambar utama proyek besar (rounded-2xl, aspect 16:9), judul proyek besar, ringkasan singkat beraksen cyan, badge tag yang dapat diklik, dan bagian "Deskripsi Proyek" (latar belakang, fitur utama, teknologi yang digunakan).
   - Kanan (kartu info proyek sticky): label "Informasi Proyek", Nama Mahasiswa/Tim, Angkatan/Tahun (badge monospace), Program Studi (mis. S1 Teknik Informatika), status/tanggal terbit, tombol utama full-width "Lihat Demo Langsung" (cyan solid dengan ikon eksternal), tombol sekunder full-width "Lihat Repository GitHub" (outline biru tua), dan tautan "← Kembali ke Portofolio".
4. Tidak ada section "Proyek Terkait" atau rekomendasi di bagian bawah.
```

### Mobile (360px)
```text
Desain halaman Detail Portofolio Proyek Mahasiswa mobile (360px) untuk "Portal Institut Informatika", biru tua (#0B1B3B) dan cyan (#06B6D4), bahasa Indonesia, tanpa overflow horizontal.

PENTING: Jangan tampilkan NIM dan jangan tampilkan rekomendasi proyek terkait.

Komponen:
1. Top navbar hamburger & breadcrumb ringkas.
2. Gambar utama proyek 16:9 rounded-xl.
3. Judul proyek tegas, deretan badge tag cyan lembut yang wrap rapi, dan ringkasan singkat.
4. Kartu "Informasi Proyek" (Nama Mahasiswa/Tim, Angkatan/Tahun, Program Studi) dengan tombol aksi full-width bertumpuk ("Lihat Demo Langsung" cyan solid dan "Lihat Repository" outline biru tua).
5. Bagian "Deskripsi Proyek" nyaman dibaca.
6. Tombol full-width "← Kembali ke Portofolio" dan footer kompak (tanpa bagian proyek terkait).
```

---

## 6. Halaman Login Admin (`/login`)

### Desktop (1366px)
```text
Desain halaman Login Admin desktop (1366px) untuk "Portal Institut Informatika", gaya modern teknologi, biru tua (#0B1B3B) dan cyan (#06B6D4), bahasa Indonesia.

Layout split-screen modern:
- Panel kiri (~45%, latar biru tua #0B1B3B dengan pola grid/sirkuit cyan halus): logo Institut Informatika, judul besar "Panel Pengelolaan Portal", deskripsi singkat akses khusus Admin & Editor untuk mengelola konten berita, pengumuman, portofolio mahasiswa, dan data kampus.
- Panel kanan (~55%, latar #F8FAFC dengan kartu form putih bersih rounded-2xl, border halus): judul "Masuk ke Panel Admin", subjudul singkat, input "Email" (dengan ikon email), input "Password" (dengan ikon kunci & toggle tampil/sembunyikan password), contoh kotak pesan error validasi server berwarna merah lembut (opsional halus untuk referensi state error), tombol utama full-width "Masuk" berwarna biru tua dengan hover/aksen cyan, serta tautan kecil "← Kembali ke Halaman Publik".
```

### Mobile (360px)
```text
Desain halaman Login Admin mobile (360px) untuk "Portal Institut Informatika", biru tua (#0B1B3B) dan cyan (#06B6D4), bahasa Indonesia, tanpa overflow horizontal.

Komponen:
- Latar gradasi biru tua gelap #0B1B3B di bagian atas dengan logo + teks "Institut Informatika" dan label "Panel Admin & Editor".
- Kartu putih rounded-2xl menonjol di tengah: judul "Masuk", input "Email" full-width, input "Password" full-width dengan tombol intip password, area pesan error validasi server, tombol full-width "Masuk" cyan solid (#06B6D4 teks biru tua/putih kontras tinggi), dan tautan "← Kembali ke Beranda".
```

---

## 7. Dashboard Admin (`/admin`)

### Desktop (1366px)
```text
Desain halaman Dashboard Admin desktop (1366px) untuk "Portal Institut Informatika", gaya modern teknologi bersih, palet biru tua (#0B1B3B) dan cyan (#06B6D4), bahasa Indonesia.

Layout:
1. Sidebar kiri tetap (lebar 260px, latar biru tua #0B1B3B): logo "Institut Informatika" + sublabel "Admin Panel", grup menu terstruktur:
   - Dashboard (item aktif beraksen garis/latar cyan lembut)
   - Konten: Berita, Pengumuman
   - Portofolio: Proyek Mahasiswa, Tag
   - Akademik & Situs (khusus Admin): Program Studi, Fasilitas, Pengaturan Situs
   - Sistem (khusus Admin): Manajemen User
   - Tombol bawah: "Lihat Situs Publik" & "Keluar".
2. Topbar putih bersih: judul halaman "Dashboard", search/info singkat, dan profil user aktif di kanan (avatar inisial, nama, badge role "Admin" cyan / "Editor" biru lembut).
3. Konten utama (latar #F8FAFC):
   - Baris sapaan singkat + tombol aksi cepat ("+ Tambah Proyek", "+ Tambah Berita").
   - Grid 4 kartu KPI/statistik bersih dengan ikon dalam kotak cyan lembut: Total Berita, Total Pengumuman, Proyek Mahasiswa, Total Tag (dan baris kedua kecil atau kartu ringkas untuk Program Studi, Fasilitas, Pengguna aktif).
   - Area bawah 2 kolom:
     - Kiri: tabel "Portofolio Terbaru" (kolom: Judul, Mahasiswa, Status badge Terbit/Draft, Tanggal, Aksi Edit) dibungkus rapi.
     - Kanan: kartu "Berita & Pengumuman Terbaru" ringkas dengan status dan tautan kelola.
```

### Mobile (360px)
```text
Desain halaman Dashboard Admin mobile (360px) untuk "Portal Institut Informatika", biru tua (#0B1B3B) dan cyan (#06B6D4), bahasa Indonesia, tanpa overflow horizontal.

Komponen:
1. Topbar kompak biru tua/putih: tombol menu drawer sidebar di kiri, teks "Dashboard" di tengah, avatar role user di kanan (saat dibuka, sidebar tampil sebagai drawer slide-in biru tua).
2. Toast flash message contoh ("Data berhasil disimpan" dapat ditutup) di bawah topbar.
3. Grid 2x2 kartu statistik kompak (Berita, Pengumuman, Portofolio, Tag).
4. Tombol aksi cepat full-width/sejajar ("+ Berita", "+ Portofolio").
5. Daftar kartu ringkas "Konten Terbaru" (bukan tabel lebar yang meluber) dengan badge status Terbit/Draft dan tombol Edit cepat.
```

---

## 8. Form CRUD Admin (Contoh Utama: Form Proyek Mahasiswa `/admin/student-projects/create` & Pola Umum)

### Desktop (1366px)
```text
Desain halaman Form CRUD Admin desktop (1366px) untuk "Tambah Portofolio Proyek Mahasiswa" pada "Portal Institut Informatika", konsisten dengan layout Dashboard Admin (sidebar biru tua #0B1B3B, topbar putih, aksen cyan #06B6D4), bahasa Indonesia.

Komponen:
1. Sidebar & Topbar sama seperti Dashboard Admin (menu "Proyek Mahasiswa" aktif).
2. Breadcrumb ("Dashboard / Proyek Mahasiswa / Tambah Proyek") dan judul halaman tegas.
3. Area flash/ringkasan validasi opsional di atas form (contoh gaya error border merah & teks bantuan bahasa Indonesia di bawah input).
4. Form layout 2 kolom (8 kolom kiri + 4 kolom kanan):
   - Kartu Utama Kiri:
     - "Judul Proyek" (wajib)
     - "Slug URL" (otomatis terisi dari judul, font monospace, prefix "/portofolio/", teks bantu "Harus unik")
     - 2 kolom sejajar: "Nama Mahasiswa / Tim" (wajib) dan "Angkatan / Tahun" (tanpa field NIM)
     - "Ringkasan Singkat" (textarea 3 baris)
     - "Deskripsi Lengkap" (textarea tinggi dengan ruang nyaman)
     - 2 kolom sejajar: "URL Demo Langsung (opsional)" dan "URL Repository GitHub (opsional)"
   - Kartu Pengaturan Kanan:
     - "Status Publikasi" (radio/select: Draft atau Terbit)
     - "Tanggal Terbit" (input tanggal/waktu)
     - "Program Studi" (dropdown opsional)
     - "Tag Proyek" (multi-select checkbox chip interaktif: AI, Web, Mobile, IoT, Cybersecurity, Data Science)
     - Toggle switch "Jadikan Proyek Unggulan (tampil di Beranda)"
     - "Gambar Thumbnail" (area drag-and-drop/upload dengan pratinjau gambar & catatan "JPG/PNG/WEBP, maks. 2 MB")
5. Footer action bar sticky/rapi di bawah form: tombol sekunder "Batal", tombol utama "Simpan Proyek" berwarna cyan solid / biru tua tegas. (Catatan: sertakan pula variasi visual kecil modal konfirmasi hapus berbahasa Indonesia dengan tombol "Batal" dan "Ya, Hapus" merah untuk referensi aksi hapus di tabel index).
```

### Mobile (360px)
```text
Desain halaman Form CRUD Admin mobile (360px) untuk "Tambah Portofolio Proyek Mahasiswa" pada "Portal Institut Informatika", biru tua (#0B1B3B) dan cyan (#06B6D4), bahasa Indonesia, tanpa overflow horizontal.

Komponen:
1. Topbar admin dengan tombol drawer sidebar, breadcrumb singkat, dan judul "Tambah Proyek".
2. Form satu kolom vertikal dalam kartu putih rapi:
   - Judul Proyek
   - Slug URL (monospace, keterangan otomatis & unik)
   - Nama Mahasiswa / Tim
   - Angkatan / Tahun (tanpa field NIM)
   - Program Studi (select)
   - Ringkasan Singkat & Deskripsi Lengkap
   - URL Demo & URL Repository (opsional)
   - Area Upload Thumbnail kompak dengan pratinjau
   - Multi-select Tag berbentuk chip yang mudah disentuh & wrap rapi
   - Toggle "Proyek Unggulan", Status Publikasi (Draft/Terbit), Tanggal Terbit
   - Contoh pesan error validasi server berwarna merah di bawah satu field.
3. Bar tombol aksi sticky di bagian bawah: "Batal" (kiri) dan "Simpan Proyek" cyan solid (kanan) mudah dijangkau ibu jari.
```
