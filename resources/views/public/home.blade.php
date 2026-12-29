@php
    $heroTitle = $settings['hero_title'] ?? 'Membangun Talenta Digital dan Inovasi Masa Depan';
    $heroSubtitle = $settings['hero_subtitle'] ?? 'Institut Informatika mencetak lulusan unggul di bidang rekayasa perangkat lunak, kecerdasan buatan, keamanan siber, dan sains data.';
    $heroCtaLabel = $settings['hero_cta_label'] ?? 'Lihat Portofolio';
    $rawHeroCtaUrl = $settings['hero_cta_url'] ?? route('portfolio.index');
    $heroCtaScheme = parse_url($rawHeroCtaUrl, PHP_URL_SCHEME);
    $heroCtaUrl = (str_starts_with($rawHeroCtaUrl, '/') || in_array(strtolower((string) $heroCtaScheme), ['http', 'https'], true))
        ? $rawHeroCtaUrl
        : route('portfolio.index');
    $heroTitleParts = explode('Inovasi Masa Depan', (string) $heroTitle, 2);

    $welcomeTitle = $settings['welcome_title'] ?? 'Sambutan Pimpinan';
    $leaderName = $settings['welcome_leader_name'] ?? 'Pimpinan Institut Informatika';
    $leaderRole = $settings['welcome_leader_role'] ?? 'Rektor';
    $leaderPhoto = $settings['welcome_leader_photo'] ?? null;
    $welcomeParagraphs = collect(preg_split('/\R{2,}/', trim((string) ($settings['welcome_body'] ?? ''))))
        ->map(fn (string $p): string => trim($p))
        ->filter();
    $leaderInitials = collect(preg_split('/[\s,]+/', trim((string) $leaderName)))
        ->filter()
        ->reject(fn (string $word): bool => str_contains($word, '.'))
        ->take(2)
        ->map(fn (string $word): string => mb_strtoupper(mb_substr($word, 0, 1)))
        ->implode('');

    $visionText = $settings['vision_text'] ?? 'Menjadi institut teknologi informasi unggul dalam riset terapan dan inovasi digital.';
@endphp

<x-layouts.public title="Beranda">
    {{-- 1. Hero Section --}}
    <section class="relative overflow-hidden border-b border-primary-soft bg-primary font-hero text-on-primary">
        <div class="bg-tech-grid pointer-events-none absolute inset-0 opacity-70"></div>

        <div class="relative mx-auto max-w-7xl px-4 py-14 sm:px-6 sm:py-20 lg:px-8 lg:py-24">
            <div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-12 lg:gap-12">
                <div class="lg:col-span-7">
                    <p class="mb-4 text-xs font-semibold uppercase tracking-[0.2em] text-[#F5A416]">
                        KAMPUS TEKNOLOGI &amp; INOVASI
                    </p>

                    <h1 class="font-hero text-3xl font-extrabold leading-tight tracking-tight text-white sm:text-4xl lg:text-5xl">
                        @if (count($heroTitleParts) > 1)
                            {{ $heroTitleParts[0] }} <span class="text-[#F5A416]">Inovasi Masa Depan</span>{{ $heroTitleParts[1] }}
                        @else
                            {{ $heroTitle }}
                        @endif
                    </h1>

                    <p class="mt-5 max-w-2xl text-base leading-relaxed text-slate-300 sm:text-lg">
                        {{ $heroSubtitle }}
                    </p>

                    <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:items-center">
                        <a
                            href="{{ $heroCtaUrl }}"
                            class="inline-flex min-h-[48px] items-center justify-center gap-2 rounded-full bg-[#F5A416] px-7 text-sm font-bold text-[#0B1B3B] transition-colors hover:bg-[#FFB836]"
                        >
                            {{ $heroCtaLabel }}
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <line x1="5" y1="12" x2="19" y2="12" />
                                <polyline points="12 5 19 12 12 19" />
                            </svg>
                        </a>
                        <a
                            href="{{ route('study-programs.index') }}"
                            class="inline-flex min-h-[48px] items-center justify-center gap-2 rounded-full border border-white/40 px-7 text-sm font-semibold text-white transition-colors hover:border-[#F5A416] hover:text-[#F5A416]"
                        >
                            Lihat Program Studi
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-5">
                    <div class="rounded-2xl border border-outline-variant border-t-4 border-t-[#F5A416] bg-surface-card p-5 shadow-2xl shadow-black/30 sm:p-6">
                        <h2 class="font-hero text-xs font-bold uppercase tracking-[0.18em] text-primary">
                            PROYEK MAHASISWA TERBARU
                        </h2>

                        <div class="mt-4 divide-y divide-outline-variant">
                            @forelse ($heroProjects as $project)
                                <div class="flex gap-3 py-3.5 first:pt-0 last:pb-0">
                                    <div class="h-20 w-20 shrink-0 overflow-hidden rounded-xl bg-primary-soft">
                                        @if ($project->thumbnail)
                                            <img src="{{ image_url($project->thumbnail) }}" alt="{{ $project->title }}" class="h-full w-full object-cover" loading="lazy">
                                        @else
                                            <div class="bg-tech-grid flex h-full w-full items-center justify-center bg-primary text-[#F5A416]">
                                                <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <rect x="3" y="3" width="18" height="18" rx="2" ry="2" />
                                                    <circle cx="8.5" cy="8.5" r="1.5" />
                                                    <polyline points="21 15 16 10 5 21" />
                                                </svg>
                                            </div>
                                        @endif
                                    </div>

                                    <div class="min-w-0 flex-1">
                                        <a
                                            href="{{ route('portfolio.show', $project) }}"
                                            class="font-hero line-clamp-2 text-sm font-bold leading-snug text-primary transition-colors hover:text-[#B47408]"
                                        >
                                            {{ $project->title }}
                                        </a>
                                        <p class="mt-0.5 truncate text-xs text-on-surface-variant" title="{{ $project->student_name }}">{{ $project->student_name }}</p>

                                        @if ($project->tags->isNotEmpty())
                                            <div class="mt-2 flex flex-wrap gap-1">
                                                @foreach ($project->tags as $tag)
                                                    <a
                                                        href="{{ route('portfolio.index', ['tag' => $tag->slug]) }}"
                                                        class="rounded-full bg-accent-container px-2.5 py-0.5 text-[11px] font-semibold text-on-accent-container transition-colors hover:bg-accent hover:text-on-accent"
                                                    >
                                                        {{ $tag->name }}
                                                    </a>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @empty
                                <p class="py-4 text-sm text-on-surface-variant">Belum ada proyek</p>
                            @endforelse
                        </div>

                        <a
                            href="{{ route('portfolio.index') }}"
                            class="mt-5 inline-flex items-center gap-1.5 font-hero text-sm font-semibold text-[#A96A08] transition-colors hover:text-[#F5A416]"
                        >
                            Lihat semua proyek
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <line x1="5" y1="12" x2="19" y2="12" />
                                <polyline points="12 5 19 12 12 19" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. Sambutan Pimpinan --}}
    <section class="bg-surface-card py-14 sm:py-16 lg:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 items-center gap-8 lg:grid-cols-12 lg:gap-12">
                <div class="lg:col-span-4">
                    <div class="mx-auto max-w-xs overflow-hidden rounded-2xl border-2 border-accent/40 bg-primary shadow-md lg:max-w-none">
                        @if ($leaderPhoto)
                            <img src="{{ image_url($leaderPhoto) }}" alt="{{ $leaderName }}" class="aspect-[4/5] w-full object-cover">
                        @else
                            <div class="bg-tech-grid flex aspect-[4/3] w-full flex-col items-center justify-center bg-gradient-to-br from-primary via-primary-soft to-accent/80 p-8 text-center">
                                <span class="flex h-20 w-20 items-center justify-center rounded-full border-2 border-accent/60 bg-primary/70 text-2xl font-extrabold text-accent-bright">
                                    {{ $leaderInitials }}
                                </span>
                                <p class="mt-4 text-sm font-bold text-white">{{ $leaderName }}</p>
                                <p class="mt-0.5 text-xs font-medium text-accent-bright">{{ $leaderRole }}</p>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="lg:col-span-8">
                    <x-badge class="mb-3">Sambutan Pimpinan</x-badge>
                    <h2 class="text-2xl font-extrabold tracking-tight text-primary sm:text-3xl">
                        {{ $welcomeTitle }}
                    </h2>

                    <div class="mt-4 space-y-4 text-sm leading-relaxed text-on-surface-variant sm:text-base">
                        @forelse ($welcomeParagraphs as $paragraph)
                            <p>{{ $paragraph }}</p>
                        @empty
                            <p>Selamat datang di portal resmi Institut Informatika.</p>
                        @endforelse
                    </div>

                    <div class="mt-6 border-l-4 border-accent pl-4">
                        <p class="text-base font-bold text-primary">{{ $leaderName }}</p>
                        <p class="text-sm font-medium text-on-surface-variant">{{ $leaderRole }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 3. Visi & Misi --}}
    <section id="visi-misi" class="border-y border-outline-variant bg-surface-muted/55 py-14 sm:py-16 lg:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <x-badge class="mb-2">Arah &amp; Komitmen</x-badge>
                    <h2 class="text-2xl font-extrabold tracking-tight text-primary sm:text-3xl">Visi &amp; Misi Institusi</h2>
                </div>
                <a href="{{ route('vision-mission') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-accent-dark transition-colors hover:text-primary">
                    Selengkapnya
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <line x1="5" y1="12" x2="19" y2="12" />
                        <polyline points="12 5 19 12 12 19" />
                    </svg>
                </a>
            </div>

            <div class="mt-8 grid grid-cols-1 gap-6 lg:grid-cols-12">
                <div class="rounded-2xl border border-outline-variant border-l-4 border-l-accent bg-surface-card p-6 sm:p-8 lg:col-span-5">
                    <h3 class="text-lg font-bold text-primary">Visi Kami</h3>
                    <p class="mt-3 text-base leading-relaxed text-on-surface-variant">
                        {{ $visionText }}
                    </p>
                </div>

                <div class="rounded-2xl border border-outline-variant bg-surface-card p-6 sm:p-8 lg:col-span-7">
                    <h3 class="text-lg font-bold text-primary">Misi Utama</h3>
                    <ol class="mt-4 space-y-3">
                        @foreach ($missionItems->take(4) as $index => $mission)
                            <li class="flex items-start gap-3">
                                <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-accent-container font-mono text-xs font-bold text-on-accent-container">
                                    {{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}
                                </span>
                                <span class="text-sm leading-relaxed text-on-surface-variant sm:text-base">{{ $mission }}</span>
                            </li>
                        @endforeach
                    </ol>
                </div>
            </div>
        </div>
    </section>

    {{-- 4. Program Studi (tautan ke halaman daftar saja) --}}
    <section class="bg-surface py-14 sm:py-16 lg:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <x-badge class="mb-2">Akademik</x-badge>
                    <h2 class="text-2xl font-extrabold tracking-tight text-primary sm:text-3xl">Program Studi</h2>
                    <p class="mt-2 max-w-xl text-sm text-on-surface-variant sm:text-base">
                        Kurikulum terarah pada kebutuhan industri teknologi modern dan riset terapan.
                    </p>
                </div>
                <a href="{{ route('study-programs.index') }}" class="inline-flex min-h-[42px] items-center justify-center gap-1.5 rounded-xl border border-outline-variant bg-surface-card px-4 text-sm font-semibold text-primary transition-colors hover:border-accent hover:text-accent-dark">
                    Lihat Semua Program Studi
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <line x1="5" y1="12" x2="19" y2="12" />
                        <polyline points="12 5 19 12 12 19" />
                    </svg>
                </a>
            </div>

            @if ($studyPrograms->isNotEmpty())
                <div class="mt-8 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($studyPrograms as $program)
                        <div class="flex h-full flex-col rounded-2xl border border-outline-variant bg-surface-card p-6 transition-all hover:border-accent/50 hover:shadow-md hover:shadow-primary/5">
                            <div class="flex items-center justify-between gap-2">
                                <x-badge variant="primary" :mono="true">{{ $program->degree }}</x-badge>
                                @if ($program->accreditation)
                                    <x-badge variant="success">{{ $program->accreditation }}</x-badge>
                                @endif
                            </div>

                            <h3 class="mt-4 text-lg font-bold leading-snug text-primary">{{ $program->name }}</h3>

                            @if ($program->summary)
                                <p class="mt-2 text-sm leading-relaxed text-on-surface-variant">{{ $program->summary }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                <div class="mt-8">
                    <x-empty-state title="Program studi belum tersedia" message="Data program studi akan segera ditambahkan." />
                </div>
            @endif
        </div>
    </section>

    {{-- 5. Fasilitas (tautan ke halaman daftar saja) --}}
    <section class="border-y border-outline-variant bg-surface-muted/55 py-14 sm:py-16 lg:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <x-badge class="mb-2">Infrastruktur</x-badge>
                    <h2 class="text-2xl font-extrabold tracking-tight text-primary sm:text-3xl">Fasilitas &amp; Laboratorium</h2>
                    <p class="mt-2 max-w-xl text-sm text-on-surface-variant sm:text-base">
                        Ruang riset dan praktikum modern untuk mendukung pembelajaran berbasis proyek.
                    </p>
                </div>
                <a href="{{ route('facilities.index') }}" class="inline-flex min-h-[42px] items-center justify-center gap-1.5 rounded-xl border border-outline-variant bg-surface-card px-4 text-sm font-semibold text-primary transition-colors hover:border-accent hover:text-accent-dark">
                    Lihat Semua Fasilitas
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <line x1="5" y1="12" x2="19" y2="12" />
                        <polyline points="12 5 19 12 12 19" />
                    </svg>
                </a>
            </div>

            @if ($facilities->isNotEmpty())
                <div class="mt-8 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($facilities as $facility)
                        <div class="flex h-full flex-col overflow-hidden rounded-2xl border border-outline-variant bg-surface-card">
                            <div class="aspect-[16/10] overflow-hidden bg-primary">
                                @if ($facility->image)
                                    <img src="{{ image_url($facility->image) }}" alt="{{ $facility->name }}" class="h-full w-full object-cover" loading="lazy">
                                @else
                                    <div class="bg-tech-grid flex h-full w-full items-center justify-center bg-gradient-to-br from-primary via-primary-soft to-accent/80 p-5">
                                        <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-accent/15 text-accent-bright ring-1 ring-accent/30">
                                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <rect x="2" y="3" width="20" height="14" rx="2" ry="2" />
                                                <line x1="8" y1="21" x2="16" y2="21" />
                                                <line x1="12" y1="17" x2="12" y2="21" />
                                            </svg>
                                        </span>
                                    </div>
                                @endif
                            </div>
                            <div class="flex-1 p-5">
                                <h3 class="text-base font-bold leading-snug text-primary">{{ $facility->name }}</h3>
                                @if ($facility->summary)
                                    <p class="mt-2 line-clamp-3 text-sm leading-relaxed text-on-surface-variant">{{ $facility->summary }}</p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="mt-8">
                    <x-empty-state title="Fasilitas belum tersedia" message="Data fasilitas kampus akan segera diperbarui." />
                </div>
            @endif
        </div>
    </section>

    {{-- 6. Berita Terbaru & Pengumuman Terbaru --}}
    <section class="bg-surface py-14 sm:py-16 lg:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <x-badge class="mb-2">Kabar Kampus</x-badge>
                    <h2 class="text-2xl font-extrabold tracking-tight text-primary sm:text-3xl">Berita Terbaru</h2>
                </div>
                <a href="{{ route('news.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-accent-dark transition-colors hover:text-primary">
                    Lihat Semua Berita
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <line x1="5" y1="12" x2="19" y2="12" />
                        <polyline points="12 5 19 12 12 19" />
                    </svg>
                </a>
            </div>

            @if ($latestNews->isNotEmpty())
                <div class="mt-8 grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($latestNews as $news)
                        <x-news-card :news="$news" />
                    @endforeach
                </div>
            @else
                <div class="mt-8">
                    <x-empty-state title="Belum ada berita" message="Berita terbaru akan segera dipublikasikan." />
                </div>
            @endif

            {{-- Pengumuman Terbaru --}}
            <div class="mt-14">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <x-badge variant="primary-soft" class="mb-2">Informasi Resmi</x-badge>
                        <h2 class="text-2xl font-extrabold tracking-tight text-primary sm:text-3xl">Pengumuman Terbaru</h2>
                    </div>
                    <a href="{{ route('announcements.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-accent-dark transition-colors hover:text-primary">
                        Lihat Semua Pengumuman
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <line x1="5" y1="12" x2="19" y2="12" />
                            <polyline points="12 5 19 12 12 19" />
                        </svg>
                    </a>
                </div>

                @if ($latestAnnouncements->isNotEmpty())
                    <div class="mt-6 grid grid-cols-1 gap-4 lg:grid-cols-2">
                        @foreach ($latestAnnouncements as $announcement)
                            <x-announcement-item :announcement="$announcement" />
                        @endforeach
                    </div>
                @else
                    <div class="mt-6">
                        <x-empty-state title="Belum ada pengumuman" message="Pengumuman akademik terbaru akan ditampilkan di sini." />
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- 7. Sorotan Portofolio Mahasiswa --}}
    <section class="relative overflow-hidden border-t border-primary-soft bg-primary py-14 text-on-primary sm:py-16 lg:py-20">
        <div class="bg-tech-grid pointer-events-none absolute inset-0 opacity-50"></div>
        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <x-badge variant="dark-accent" class="mb-2">Karya Inovasi</x-badge>
                    <h2 class="text-2xl font-extrabold tracking-tight text-white sm:text-3xl">Sorotan Portofolio Mahasiswa</h2>
                    <p class="mt-2 max-w-xl text-sm text-slate-300 sm:text-base">
                        Proyek digital pilihan hasil kolaborasi mahasiswa lintas program studi.
                    </p>
                </div>
                <a href="{{ route('portfolio.index') }}" class="inline-flex min-h-[44px] items-center justify-center gap-2 rounded-xl bg-accent px-5 text-sm font-bold text-on-accent transition-colors hover:bg-accent-bright">
                    Jelajahi Semua Portofolio
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <line x1="5" y1="12" x2="19" y2="12" />
                        <polyline points="12 5 19 12 12 19" />
                    </svg>
                </a>
            </div>

            @if ($featuredProjects->isNotEmpty())
                <div class="mt-8 grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($featuredProjects as $project)
                        <x-project-card :project="$project" :dark="true" />
                    @endforeach
                </div>
            @else
                <p class="mt-8 text-sm text-slate-300">Belum ada proyek portofolio yang dipublikasikan.</p>
            @endif
        </div>
    </section>
</x-layouts.public>
