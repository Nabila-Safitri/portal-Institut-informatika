@php
    $hasActiveFilter = $search !== '' || $activeTagSlug !== '';
@endphp

<x-layouts.public title="Portofolio Proyek Mahasiswa">
    <x-page-header
        title="Portofolio Proyek Mahasiswa"
        subtitle="Jelajahi karya digital, aplikasi, riset terapan, dan inovasi teknologi hasil pengembangan mahasiswa Institut Informatika."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Portofolio'],
        ]"
    />

    <section class="pb-16 pt-6 sm:pt-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            {{-- Panel Pencarian & Filter Tag --}}
            <div class="-mt-10 rounded-2xl border border-outline-variant bg-surface-card p-4 shadow-md shadow-primary/5 sm:p-6">
                <form method="GET" action="{{ route('portfolio.index') }}" class="flex flex-col gap-3 sm:flex-row sm:items-center">
                    @if ($activeTagSlug !== '')
                        <input type="hidden" name="tag" value="{{ $activeTagSlug }}">
                    @endif

                    <div class="relative flex-1">
                        <label for="portfolio-search" class="sr-only">Cari proyek portofolio</label>
                        <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-on-surface-variant" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="8" />
                            <line x1="21" y1="21" x2="16.65" y2="16.65" />
                        </svg>
                        <input
                            id="portfolio-search"
                            type="search"
                            name="q"
                            value="{{ $search }}"
                            placeholder="Cari judul, ringkasan, atau nama mahasiswa..."
                            class="min-h-[46px] w-full rounded-xl border border-outline-variant bg-surface pl-10 pr-4 text-sm text-primary placeholder:text-slate-400 focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/25"
                        >
                    </div>

                    <div class="flex items-center gap-2">
                        <button
                            type="submit"
                            class="inline-flex min-h-[46px] flex-1 items-center justify-center rounded-xl bg-accent px-6 text-sm font-bold text-on-accent transition-colors hover:bg-accent-bright sm:flex-none"
                        >
                            Cari
                        </button>

                        @if ($hasActiveFilter)
                            <a
                                href="{{ route('portfolio.index') }}"
                                class="inline-flex min-h-[46px] items-center justify-center rounded-xl border border-outline-variant bg-surface-card px-4 text-sm font-semibold text-on-surface-variant transition-colors hover:border-primary hover:text-primary"
                            >
                                Reset
                            </a>
                        @endif
                    </div>
                </form>

                {{-- Filter Tag Chips (scrollable di mobile agar bebas horizontal scroll halaman) --}}
                @if ($tags->isNotEmpty())
                    <div class="mt-4 flex items-center gap-2 overflow-x-auto no-scrollbar pb-1 sm:flex-wrap sm:overflow-visible">
                        <a
                            href="{{ route('portfolio.index', $search !== '' ? ['q' => $search] : []) }}"
                            @class([
                                'inline-flex min-h-[36px] shrink-0 items-center rounded-full px-3.5 text-xs font-semibold transition-colors',
                                'bg-primary text-white ring-2 ring-accent/35' => $activeTagSlug === '',
                                'bg-surface-muted text-on-surface-variant hover:bg-accent-container hover:text-on-accent-container' => $activeTagSlug !== '',
                            ])
                        >
                            Semua
                        </a>

                        @foreach ($tags as $tag)
                            @php
                                $isActive = $activeTagSlug === $tag->slug;
                                $tagParams = array_filter([
                                    'tag' => $tag->slug,
                                    'q' => $search !== '' ? $search : null,
                                ]);
                            @endphp
                            <a
                                href="{{ route('portfolio.index', $tagParams) }}"
                                @class([
                                    'inline-flex min-h-[36px] shrink-0 items-center gap-1.5 rounded-full px-3.5 text-xs font-semibold transition-colors',
                                    'bg-primary text-white ring-2 ring-accent/35' => $isActive,
                                    'bg-accent-container text-on-accent-container hover:bg-accent hover:text-on-accent' => ! $isActive,
                                ])
                            >
                                <span>{{ $tag->name }}</span>
                                <span @class([
                                    'rounded-full px-1.5 py-0.5 font-mono text-[10px]',
                                    'bg-white/15 text-accent-bright' => $isActive,
                                    'bg-white/70 text-on-accent-container' => ! $isActive,
                                ])>
                                    {{ $tag->student_projects_count }}
                                </span>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Ringkasan Hasil --}}
            <div class="mt-6 flex flex-wrap items-center justify-between gap-2 text-sm text-on-surface-variant">
                <p>
                    @if ($projects->total() > 0)
                        Menampilkan <strong class="text-primary">{{ $projects->firstItem() }}–{{ $projects->lastItem() }}</strong>
                        dari <strong class="text-primary">{{ $projects->total() }}</strong> proyek
                    @else
                        Tidak ada proyek yang cocok
                    @endif
                    @if ($activeTag)
                        dengan tag <strong class="text-accent-dark">{{ $activeTag->name }}</strong>
                    @elseif ($activeTagSlug !== '')
                        dengan tag <strong class="text-accent-dark">{{ $activeTagSlug }}</strong>
                    @endif
                    @if ($search !== '')
                        untuk kata kunci <strong class="text-primary">“{{ $search }}”</strong>
                    @endif
                </p>
            </div>

            {{-- Grid Proyek / Empty State --}}
            @if ($projects->isNotEmpty())
                <div class="mt-6 grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($projects as $project)
                        <x-project-card :project="$project" />
                    @endforeach
                </div>

                @if ($projects->hasPages())
                    <div class="mt-10 border-t border-outline-variant pt-8">
                        {{ $projects->links('components.pagination') }}
                    </div>
                @endif
            @else
                <div class="mt-6">
                    <x-empty-state
                        title="Tidak ada proyek yang sesuai"
                        message="Coba gunakan kata kunci lain atau pilih tag berbeda untuk menemukan karya mahasiswa."
                    >
                        @if ($hasActiveFilter)
                            <a
                                href="{{ route('portfolio.index') }}"
                                class="inline-flex min-h-[44px] items-center justify-center rounded-xl bg-accent px-5 text-sm font-bold text-on-accent transition-colors hover:bg-accent-bright"
                            >
                                Reset Filter
                            </a>
                        @endif
                    </x-empty-state>
                </div>
            @endif
        </div>
    </section>
</x-layouts.public>
