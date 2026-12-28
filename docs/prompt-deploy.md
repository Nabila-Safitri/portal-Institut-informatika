Siapkan project untuk deploy ke Vercel. Jangan baca atau tampilkan isi .env.
1. Buat api/index.php yang me-require ../public/index.php.
2. Buat vercel.json: framework null, buildCommand "npm run build", outputDirectory "public", functions api/index.php dengan runtime vercel-php@0.9.0, rewrites semua path ke /api/index.php.
3. Buat .vercelignore berisi /vendor, /node_modules, .env, .env.backup.
4. Di bootstrap/app.php tambahkan $middleware->trustProxies(at: '*').
5. Hapus /public/build dari .gitignore.
6. Di config/filesystems.php, disk s3, set throw true.
Jalankan npm run build dan php artisan test.
Simpan prompt ini ke docs/prompt-deploy.md.
