@props(['siteName' => 'Institut Informatika'])

@php
    $navItems = [
        ['label' => 'Beranda', 'route' => 'home', 'active' => request()->routeIs('home')],
        ['label' => 'Visi-Misi', 'route' => 'vision-mission', 'active' => request()->routeIs('vision-mission')],
        ['label' => 'Program Studi', 'route' => 'study-programs.index', 'active' => request()->routeIs('study-programs.*')],
        ['label' => 'Fasilitas', 'route' => 'facilities.index', 'active' => request()->routeIs('facilities.*')],
        ['label' => 'Berita', 'route' => 'news.index', 'active' => request()->routeIs('news.*')],
        ['label' => 'Pengumuman', 'route' => 'announcements.index', 'active' => request()->routeIs('announcements.*')],
        ['label' => 'Portofolio', 'route' => 'portfolio.index', 'active' => request()->routeIs('portfolio.*')],
    ];

    $adminRoute = auth()->check() ? 'admin.dashboard' : 'login';
    $adminLabel = auth()->check() ? 'Dashboard' : 'Masuk Admin';
@endphp

<header
    x-data="{ open: false }"
    @keydown.escape.window="open = false"
    class="sticky top-0 z-40 border-b border-outline-variant bg-surface-card/95 backdrop-blur"
>
    <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
        {{-- Logo & Nama Kampus --}}
        <a href="{{ route('home') }}" class="flex min-w-0 items-center gap-3 focus:outline-none">
            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-primary text-accent">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <polyline points="4 17 10 11 4 5" />
                    <line x1="12" y1="19" x2="20" y2="19" />
                </svg>
            </span>
            <span class="min-w-0">
                <span class="block truncate font-serif text-sm font-bold leading-tight text-primary sm:text-base">{{ $siteName }}</span>
                <span class="block truncate text-[11px] font-medium text-on-surface-variant">Portal Akademik &amp; Inovasi</span>
            </span>
        </a>

        {{-- Navigasi Desktop --}}
        <nav aria-label="Navigasi utama" class="hidden items-center gap-1 lg:flex">
            @foreach ($navItems as $item)
                <a
                    href="{{ route($item['route']) }}"
                    @class([
                        'rounded-lg px-3 py-2 text-sm font-semibold whitespace-nowrap transition-colors',
                        'bg-accent-container text-on-accent-container' => $item['active'],
                        'text-on-surface-variant hover:bg-surface-muted hover:text-primary' => ! $item['active'],
                    ])
                >
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        <a
            href="{{ route($adminRoute) }}"
            class="hidden shrink-0 items-center rounded-lg bg-primary px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-primary-soft lg:inline-flex"
        >
            {{ $adminLabel }}
        </a>

        {{-- Tombol Menu Mobile --}}
        <button
            type="button"
            @click="open = ! open"
            :aria-expanded="open.toString()"
            aria-label="Toggle menu navigasi"
            class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg border border-outline-variant text-primary transition-colors hover:bg-surface-muted lg:hidden"
        >
            <svg x-show="! open" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <line x1="4" y1="6" x2="20" y2="6" />
                <line x1="4" y1="12" x2="20" y2="12" />
                <line x1="4" y1="18" x2="20" y2="18" />
            </svg>
            <svg x-cloak x-show="open" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <line x1="18" y1="6" x2="6" y2="18" />
                <line x1="6" y1="6" x2="18" y2="18" />
            </svg>
        </button>
    </div>

    {{-- Drawer Navigasi Mobile --}}
    <div
        x-cloak
        x-show="open"
        x-transition:enter="transition ease-out duration-150"
        x-transition:enter-start="opacity-0 -translate-y-1"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-100"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-1"
        class="border-t border-outline-variant bg-surface-card lg:hidden"
    >
        <nav aria-label="Navigasi mobile" class="mx-auto flex max-w-7xl flex-col gap-1 px-4 py-3 sm:px-6">
            @foreach ($navItems as $item)
                <a
                    href="{{ route($item['route']) }}"
                    @click="open = false"
                    @class([
                        'flex min-h-[44px] items-center rounded-lg px-3 py-2.5 text-sm font-semibold transition-colors',
                        'bg-accent-container text-on-accent-container' => $item['active'],
                        'text-on-surface-variant hover:bg-surface-muted hover:text-primary' => ! $item['active'],
                    ])
                >
                    {{ $item['label'] }}
                </a>
            @endforeach
            <a
                href="{{ route($adminRoute) }}"
                @click="open = false"
                class="flex min-h-[44px] items-center rounded-lg bg-primary px-3 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-primary-soft"
            >
                {{ $adminLabel }}
            </a>
        </nav>
    </div>
</header>
