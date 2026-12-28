<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ isset($title) ? $title.' — ' : '' }}{{ $siteSettings['site_name'] ?? 'Institut Informatika' }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo.svg') }}">
    <meta name="description" content="{{ $metaDescription ?? ($siteSettings['site_tagline'] ?? 'Portal resmi Institut Informatika: informasi akademik, berita, pengumuman, program studi, fasilitas, dan portofolio proyek mahasiswa.') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-surface text-on-surface">
    <x-navbar :site-name="$siteSettings['site_name'] ?? 'Institut Informatika'" />

    <main class="flex-1">
        {{ $slot }}
    </main>

    <x-footer :settings="$siteSettings" />
</body>
</html>
