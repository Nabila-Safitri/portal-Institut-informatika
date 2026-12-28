@php
    $paragraphs = collect(preg_split('/\R{2,}/', trim((string) $project->description)))
        ->map(fn (string $p): string => trim($p))
        ->filter();

    $safeExternalUrl = static function (?string $url): ?string {
        if (! $url) {
            return null;
        }
        $scheme = parse_url($url, PHP_URL_SCHEME);
        return in_array(strtolower((string) $scheme), ['http', 'https'], true) ? $url : null;
    };

    $demoUrl = $safeExternalUrl($project->demo_url);
    $repoUrl = $safeExternalUrl($project->repo_url);
@endphp

<x-layouts.public :title="$project->title" :meta-description="$project->summary">
    <section class="py-10 sm:py-14">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            {{-- Breadcrumb --}}
            <nav aria-label="Breadcrumb" class="mb-6 flex flex-wrap items-center gap-1.5 text-xs font-medium text-on-surface-variant">
                <a href="{{ route('home') }}" class="transition-colors hover:text-accent-dark">Beranda</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('portfolio.index') }}" class="transition-colors hover:text-accent-dark">Portofolio</a>
                <span aria-hidden="true">/</span>
                <span class="font-semibold text-primary">Detail Proyek</span>
            </nav>

            <div class="grid grid-cols-1 gap-8 lg:grid-cols-12">
                {{-- Konten Utama Kiri --}}
                <div class="min-w-0 lg:col-span-8">
                    <div class="overflow-hidden rounded-2xl border border-outline-variant bg-primary">
                        @if ($project->thumbnail)
                            <img src="{{ image_url($project->thumbnail) }}" alt="{{ $project->title }}" class="aspect-video w-full object-cover">
                        @else
                            <div class="bg-tech-grid flex aspect-[16/9] w-full flex-col items-center justify-center bg-gradient-to-br from-[#07152f] via-primary-soft to-[#0b4f6c] p-8 text-center">
                                <span class="flex h-16 w-16 items-center justify-center rounded-2xl bg-accent/15 text-accent-bright ring-1 ring-accent/35">
                                    <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <polyline points="16 18 22 12 16 6" />
                                        <polyline points="8 6 2 12 8 18" />
                                    </svg>
                                </span>
                                @if ($project->student_year)
                                    <span class="mt-4 rounded-full bg-primary/70 px-3 py-1 font-mono text-xs font-semibold text-accent-bright ring-1 ring-accent/30">
                                        Tahun {{ $project->student_year }}
                                    </span>
                                @endif
                            </div>
                        @endif
                    </div>

                    <div class="mt-6">
                        <h1 class="text-2xl font-extrabold leading-tight tracking-tight text-primary sm:text-4xl">
                            {{ $project->title }}
                        </h1>

                        @if ($project->tags->isNotEmpty())
                            <div class="mt-4 flex flex-wrap gap-2">
                                @foreach ($project->tags as $tag)
                                    <a
                                        href="{{ route('portfolio.index', ['tag' => $tag->slug]) }}"
                                        class="inline-flex items-center rounded-full bg-accent-container px-3 py-1 text-xs font-semibold text-on-accent-container transition-colors hover:bg-accent hover:text-on-accent"
                                    >
                                        {{ $tag->name }}
                                    </a>
                                @endforeach
                            </div>
                        @endif

                        @if ($project->summary)
                            <p class="mt-6 rounded-xl border-l-4 border-accent bg-accent-container/45 px-5 py-4 text-base font-medium leading-relaxed text-primary">
                                {{ $project->summary }}
                            </p>
                        @endif
                    </div>

                    {{-- Deskripsi Lengkap --}}
                    <div class="mt-8 rounded-2xl border border-outline-variant bg-surface-card p-6 sm:p-8">
                        <h2 class="text-xl font-bold text-primary">Deskripsi Proyek</h2>
                        <div class="mt-4 space-y-4 text-[15px] leading-[1.8] text-on-surface-variant sm:text-base">
                            @foreach ($paragraphs as $paragraph)
                                <p>{{ $paragraph }}</p>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Sidebar Informasi Proyek --}}
                <aside class="lg:col-span-4">
                    <div class="rounded-2xl border border-outline-variant bg-surface-card p-6 shadow-sm lg:sticky lg:top-24">
                        <h2 class="text-lg font-bold text-primary">Informasi Proyek</h2>

                        <dl class="mt-5 divide-y divide-outline-variant text-sm">
                            <div class="py-3 first:pt-0">
                                <dt class="text-xs font-semibold uppercase tracking-wide text-on-surface-variant">Nama Mahasiswa / Tim</dt>
                                <dd class="mt-1 font-semibold text-primary">{{ $project->student_name }}</dd>
                            </div>

                            @if ($project->student_year)
                                <div class="py-3">
                                    <dt class="text-xs font-semibold uppercase tracking-wide text-on-surface-variant">Angkatan / Tahun</dt>
                                    <dd class="mt-1">
                                        <x-badge variant="primary-soft" :mono="true">{{ $project->student_year }}</x-badge>
                                    </dd>
                                </div>
                            @endif

                            @if ($project->studyProgram)
                                <div class="py-3">
                                    <dt class="text-xs font-semibold uppercase tracking-wide text-on-surface-variant">Program Studi</dt>
                                    <dd class="mt-1 font-semibold text-primary">
                                        {{ $project->studyProgram->degree }} {{ $project->studyProgram->name }}
                                    </dd>
                                </div>
                            @endif

                            <div class="py-3 last:pb-0">
                                <dt class="text-xs font-semibold uppercase tracking-wide text-on-surface-variant">Tanggal Terbit</dt>
                                <dd class="mt-1 font-medium text-primary">
                                    {{ $project->published_at?->translatedFormat('d F Y') ?? $project->created_at?->translatedFormat('d F Y') }}
                                </dd>
                            </div>
                        </dl>

                        <div class="mt-6 space-y-3">
                            @if ($demoUrl)
                                <a
                                    href="{{ $demoUrl }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-flex min-h-[46px] w-full items-center justify-center gap-2 rounded-xl bg-accent px-5 text-sm font-bold text-on-accent transition-colors hover:bg-accent-bright"
                                >
                                    Lihat Demo Langsung
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6" />
                                        <polyline points="15 3 21 3 21 9" />
                                        <line x1="10" y1="14" x2="21" y2="3" />
                                    </svg>
                                </a>
                            @endif

                            @if ($repoUrl)
                                <a
                                    href="{{ $repoUrl }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-flex min-h-[46px] w-full items-center justify-center gap-2 rounded-xl border border-primary bg-surface-card px-5 text-sm font-bold text-primary transition-colors hover:bg-primary hover:text-white"
                                >
                                    Lihat Repository
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <polyline points="16 18 22 12 16 6" />
                                        <polyline points="8 6 2 12 8 18" />
                                    </svg>
                                </a>
                            @endif

                            <a
                                href="{{ route('portfolio.index') }}"
                                class="inline-flex min-h-[44px] w-full items-center justify-center gap-2 rounded-xl border border-outline-variant bg-surface px-5 text-sm font-semibold text-on-surface-variant transition-colors hover:border-accent hover:text-primary"
                            >
                                ← Kembali ke Portofolio
                            </a>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>
</x-layouts.public>
