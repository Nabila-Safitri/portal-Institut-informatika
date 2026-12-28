<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Admin — Institut Informatika</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo.svg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-surface text-on-surface">
    <div class="min-h-screen grid grid-cols-1 lg:grid-cols-12">
        <aside class="lg:col-span-5 bg-primary text-on-primary p-8 lg:p-14 flex flex-col justify-between gap-10">
            <div class="space-y-10">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-3 self-start">
                    <span class="flex shrink-0 items-center justify-center rounded-md bg-white p-1.5">
                        <img src="{{ asset('images/logo.svg') }}"
                            alt=""
                            class="h-9 w-auto">
                    </span>
                    <span class="flex flex-col">
                        <span class="font-serif font-bold leading-tight">Institut Informatika</span>
                        <span class="text-xs text-primary-container">Portal Akademik &amp; Riset</span>
                    </span>
                </a>

                <div class="space-y-4">
                    <span class="inline-flex px-3 py-1 rounded-full bg-primary-soft text-accent text-xs font-semibold">Panel Pengelola Portal</span>
                    <h1 class="text-3xl font-extrabold leading-tight text-balance">Kelola Konten Akademik dan Publikasi Kampus</h1>
                    <p class="text-primary-container leading-relaxed">Masuk ke sistem administrasi untuk memperbarui berita kampus, pengumuman resmi, dan kurasi portofolio proyek mahasiswa.</p>
                </div>

                <div class="bg-primary-soft rounded-lg p-5 border border-white/10 text-sm">
                    <p class="font-semibold text-accent-bright">Akses Terbatas Pengelola</p>
                    <p class="mt-1 text-primary-container">Gunakan akun admin atau editor yang telah terdaftar pada sistem.</p>
                </div>
            </div>

            <div class="pt-5 border-t border-primary-soft flex flex-wrap items-center justify-between gap-3 text-sm">
                <a href="{{ route('home') }}" class="text-accent hover:underline">Kembali ke Beranda</a>
                <span class="text-primary-container">&copy; 2026 Institut Informatika</span>
            </div>
        </aside>

        <main class="lg:col-span-7 flex items-center justify-center p-6 lg:p-12">
            <div class="w-full max-w-md bg-surface-card rounded-2xl border border-outline-variant shadow-sm p-6 sm:p-8 space-y-6">
                <header>
                    <h2 class="text-2xl font-bold text-primary">Masuk Admin</h2>
                    <p class="mt-1 text-sm text-on-surface-variant">Masukkan email institusi dan kata sandi akun pengelola Anda.</p>
                </header>

                @if ($errors->any())
                    <div role="alert" class="rounded-md border border-error/30 bg-red-50 p-4 text-sm text-red-900">
                        <p class="font-semibold">Gagal Masuk</p>
                        <ul class="mt-1 list-disc list-inside space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (session('status'))
                    <div role="status" class="rounded-md border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-900">{{ session('status') }}</div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="space-y-4" x-data="{ show: false }">
                    @csrf

                    <div>
                        <label for="email" class="block text-sm font-semibold mb-1.5">Email Institusi</label>
                        <input id="email" name="email" type="email" autocomplete="email" required autofocus value="{{ old('email') }}"
                               class="w-full rounded-md border border-outline-variant bg-surface px-3.5 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-accent">
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-semibold mb-1.5">Kata Sandi</label>
                        <div class="relative">
                            <input id="password" name="password" :type="show ? 'text' : 'password'" autocomplete="current-password" required
                                   class="w-full rounded-md border border-outline-variant bg-surface px-3.5 py-3 pr-14 text-sm focus:outline-none focus:ring-2 focus:ring-accent">
                            <button type="button" x-on:click="show = !show" class="absolute right-2 top-1/2 -translate-y-1/2 px-2 py-1 text-xs text-on-surface-variant hover:text-primary">Lihat</button>
                        </div>
                    </div>

                    <label class="flex items-center gap-2 text-sm text-on-surface-variant">
                        <input type="checkbox" name="remember" class="rounded border-outline text-primary focus:ring-accent">
                        <span>Ingat saya</span>
                    </label>

                    <button type="submit" class="w-full rounded-md bg-primary text-on-primary py-3.5 text-sm font-semibold hover:bg-primary-soft transition-colors focus:outline-none focus:ring-2 focus:ring-accent">
                        Masuk
                    </button>
                </form>
            </div>
        </main>
    </div>
</body>
</html>
