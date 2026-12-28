<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ isset($title) ? $title.' — ' : '' }}Panel Admin · Institut Informatika</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo.svg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-surface text-on-surface" x-data="{ sidebar: false }">
    <div class="min-h-screen flex">
        <div x-show="sidebar" x-cloak x-on:click="sidebar = false" class="fixed inset-0 z-30 bg-primary/60 lg:hidden"></div>

        <aside x-cloak :class="sidebar ? 'translate-x-0' : '-translate-x-full'" class="fixed inset-y-0 left-0 z-40 w-64 bg-primary text-on-primary flex flex-col transition-transform duration-200 lg:static lg:translate-x-0 lg:shrink-0">
            <div class="p-5 flex items-center gap-3 border-b border-primary-soft">
                <div class="shrink-0 rounded-xl bg-white p-1.5">
                    <img src="{{ asset('images/logo.svg') }}" alt="" class="h-9 w-auto">
                </div>
                <div class="min-w-0">
                    <p class="font-serif font-bold leading-tight truncate">Institut Informatika</p>
                    <p class="text-xs text-primary-container">Panel Admin</p>
                </div>
            </div>

            <nav aria-label="Menu Admin" class="flex-1 overflow-y-auto p-4 flex flex-col gap-1 text-sm">
                @php
                    $isAdmin = auth()->user()->isAdmin();
                    $menu = [
                        ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'pattern' => 'admin.dashboard', 'icon' => 'dashboard'],
                        ['label' => 'Berita', 'route' => 'admin.news.index', 'pattern' => 'admin.news.*', 'icon' => 'newspaper'],
                        ['label' => 'Pengumuman', 'route' => 'admin.announcements.index', 'pattern' => 'admin.announcements.*', 'icon' => 'campaign'],
                        ['label' => 'Proyek Mahasiswa', 'route' => 'admin.student-projects.index', 'pattern' => 'admin.student-projects.*', 'except' => 'admin.student-projects.trash*', 'icon' => 'folder_special'],
                        ['label' => 'Sampah Proyek', 'route' => 'admin.student-projects.trash', 'pattern' => 'admin.student-projects.trash*', 'icon' => 'trash'],
                        ['label' => 'Tag Portofolio', 'route' => 'admin.tags.index', 'pattern' => 'admin.tags.*', 'icon' => 'sell'],
                    ];
                    if ($isAdmin) {
                        $menu = array_merge($menu, [
                            ['label' => 'Program Studi', 'route' => 'admin.study-programs.index', 'pattern' => 'admin.study-programs.*', 'icon' => 'school'],
                            ['label' => 'Fasilitas', 'route' => 'admin.facilities.index', 'pattern' => 'admin.facilities.*', 'icon' => 'apartment'],
                            ['label' => 'Pengaturan Situs', 'route' => 'admin.settings.edit', 'pattern' => 'admin.settings.*', 'icon' => 'settings'],
                            ['label' => 'Manajemen User', 'route' => 'admin.users.index', 'pattern' => 'admin.users.*', 'icon' => 'group'],
                        ]);
                    }
                @endphp

                @foreach ($menu as $item)
                    @php
                        $isActive = request()->routeIs($item['pattern'])
                            && (! isset($item['except']) || ! request()->routeIs($item['except']));
                    @endphp
                    <a href="{{ route($item['route']) }}"
                       @if ($isActive) aria-current="page" @endif
                       class="flex items-center gap-3 px-3 py-2.5 rounded-md transition-colors {{ $isActive ? 'bg-accent text-on-accent font-semibold' : 'text-on-primary hover:bg-primary-soft' }}">
                        <span class="w-5 text-center" aria-hidden="true"><x-icon :name="$item['icon']" class="h-5 w-5" /></span>
                        <span class="truncate">{{ $item['label'] }}</span>
                    </a>
                @endforeach
            </nav>

            <div class="p-4 border-t border-primary-soft text-xs space-y-3">
                <p class="truncate">{{ auth()->user()->name }} <span class="text-primary-container">({{ ucfirst(auth()->user()->role) }})</span></p>
                <a href="{{ route('home') }}" class="block hover:text-accent-bright">Lihat Situs Publik ↗</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left px-3 py-2 rounded-md bg-primary-soft hover:bg-accent hover:text-on-accent transition-colors">Keluar</button>
                </form>
            </div>
        </aside>

        <div class="flex-1 min-w-0 flex flex-col">
            <header class="bg-surface-card border-b border-outline-variant px-4 lg:px-8 py-3 flex items-center justify-between gap-3">
                <button type="button" x-on:click="sidebar = true" class="lg:hidden px-3 py-2 rounded-md border border-outline text-sm inline-flex items-center gap-1.5" aria-label="Buka menu"><x-icon name="menu" class="h-4 w-4" /> Menu</button>
                <p class="text-sm font-semibold truncate hidden lg:block">Panel Pengelolaan Konten</p>
                <div class="flex items-center gap-2 text-sm">
                    <span class="px-2.5 py-1 rounded-full bg-accent-container text-on-accent-container text-xs font-semibold">{{ ucfirst(auth()->user()->role) }}</span>
                </div>
            </header>

            <main class="flex-1 p-4 lg:p-8 max-w-7xl w-full mx-auto">
                <x-admin.flash />

                @if (isset($title))
                    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
                        <h1 class="text-2xl font-bold text-primary">{{ $title }}</h1>
                        {{ $headerActions ?? '' }}
                    </div>
                @endif

                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>
