@php
    $heroTitle = $settings['hero_title'] ?? 'Membangun Talenta Digital dan Inovasi Masa Depan';
    $heroSubtitle = $settings['hero_subtitle'] ?? 'Institut Informatika mencetak lulusan unggul di bidang rekayasa perangkat lunak, kecerdasan buatan, keamanan siber, dan sains data.';
    $heroCtaLabel = $settings['hero_cta_label'] ?? 'Lihat Portofolio';
    $rawHeroCtaUrl = $settings['hero_cta_url'] ?? route('portfolio.index');
    $heroCtaScheme = parse_url($rawHeroCtaUrl, PHP_URL_SCHEME);
    $heroCtaUrl = (str_starts_with($rawHeroCtaUrl, '/') || in_array(strtolower((string) $heroCtaScheme), ['http', 'https'], true))
        ? $rawHeroCtaUrl
        : route('portfolio.index');
    $heroImage = $settings['hero_image'] ?? null;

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
    <section class="relative overflow-hidden border-b border-primary-soft bg-primary text-on-primary">
        <div class="bg-tech-grid pointer-events-none absolute inset-0 opacity-70"></div>
        <div class="pointer-events-none absolute -top-24 right-0 h-96 w-96 rounded-full bg-accent/15 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-24 left-0 h-72 w-72 rounded-full bg-blue-500/10 blur-3xl"></div>

        <div class="relative mx-auto max-w-7xl px-4 py-14 sm:px-6 sm:py-20 lg:px-8 lg:py-24">
            <div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-12 lg:gap-12">
                <div class="lg:col-span-7">
                    <x-badge variant="dark-accent" class="mb-5 px-3 py-1">
                        <span class="h-1.5 w-1.5 rounded-full bg-accent-bright"></span>
                        Kampus Teknologi &amp; Inovasi
                    </x-badge>

                    <h1 class="text-3xl font-extrabold leading-tight tracking-tight text-white sm:text-4xl lg:text-5xl">
                        {{ $heroTitle }}
                    </h1>

                    <p class="mt-5 max-w-2xl text-base leading-relaxed text-slate-300 sm:text-lg">
                        {{ $heroSubtitle }}
                    </p>

                    <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:items-center">
                        <a
                            href="{{ $heroCtaUrl }}"
                            class="inline-flex min-h-[48px] items-center justify-center gap-2 rounded-xl bg-accent px-6 text-sm font-bold text-on-accent transition-colors hover:bg-accent-bright"
                        >
                            {{ $heroCtaLabel }}
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <line x1="5" y1="12" x2="19" y2="12" />
                                <polyline points="12 5 19 12 12 19" />
                            </svg>
                        </a>
                        <a
                            href="{{ route('study-programs.index') }}"
                            class="inline-flex min-h-[48px] items-center justify-center gap-2 rounded-xl border border-slate-500/70 bg-primary-soft/50 px-6 text-sm font-semibold text-white transition-colors hover:border-accent-bright hover:text-accent-bright"
                        >
                            Lihat Program Studi
                        </a>
                    </div>
                </div>

                {{-- Visual Showcase Card --}}
                <div class="lg:col-span-5">
                    @if ($heroImage)
                        <div class="overflow-hidden rounded-2xl border border-accent/30 bg-primary-soft p-2 shadow-2xl shadow-black/30">
                            <img src="{{ image_url($heroImage) }}" alt="{{ $heroTitle }}" class="aspect-[4/3] w-full rounded-xl object-cover">
                        </div>
                    @else
                        <div class="relative overflow-hidden rounded-2xl border border-accent/30 bg-primary-soft/75 p-6 shadow-2xl shadow-black/30 backdrop-blur sm:p-7">
                            <div class="bg-tech-dots pointer-events-none absolute inset-0 opacity-40"></div>
                            <div class="relative space-y-5">
                                <div class="flex items-center justify-between">
                                    <span class="font-mono text-xs font-semibold text-accent-bright">institut-informatika // portal</span>
                                    <span class="flex gap-1.5" aria-hidden="true">
                                        <span class="h-2.5 w-2.5 rounded-full bg-accent/80"></span>
                                        <span class="h-2.5 w-2.5 rounded-full bg-slate-500"></span>
                                        <span class="h-2.5 w-2.5 rounded-full bg-slate-600"></span>
                                    </span>
                                </div>

                                <div class="grid grid-cols-2 gap-3">
                                    <div class="rounded-xl border border-primary-soft bg-primary/80 p-4">
                                        <p class="font-serif text-2xl font-bold text-accent-bright">{{ $studyPrograms->count() }}+</p>
                                        <p class="mt-1 text-xs font-medium text-slate-300">Program Studi Aktif</p>
                                    </div>
                                    <div class="rounded-xl border border-primary-soft bg-primary/80 p-4">
                                        <p class="font-serif text-2xl font-bold text-white">{{ $facilities->count() }}+</p>
                                        <p class="mt-1 text-xs font-medium text-slate-300">Fasilitas &amp; Lab</p>
                                    </div>
                                    <div class="rounded-xl border border-primary-soft bg-primary/80 p-4">
                                        <p class="font-serif text-2xl font-bold text-white">{{ $latestNews->count() > 0 ? 'Aktif' : '—' }}</p>
                                        <p class="mt-1 text-xs font-medium text-slate-300">Riset &amp; Publikasi</p>
                                    </div>
                                    <div class="rounded-xl border border-accent/40 bg-accent/10 p-4">
                                        <p class="font-serif text-2xl font-bold text-accent-bright">{{ $featuredProjects->count() }}+</p>
                                        <p class="mt-1 text-xs font-medium text-slate-200">Karya Unggulan</p>
                                    </div>
                                </div>

                                <div class="flex flex-wrap gap-2 pt-1">
                                    <x-badge variant="dark-accent" :mono="true">AI &amp; ML</x-badge>
                                    <x-badge variant="dark-accent" :mono="true">Web</x-badge>
                                    <x-badge variant="dark-accent" :mono="true">IoT</x-badge>
                                    <x-badge variant="dark-accent" :mono="true">Cybersecurity</x-badge>
                                </div>
                            </div>
                        </div>
                    @endif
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
