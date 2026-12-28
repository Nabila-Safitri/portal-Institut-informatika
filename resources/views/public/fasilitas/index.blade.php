<x-layouts.public title="Fasilitas Kampus">
    <x-page-header
        title="Fasilitas & Laboratorium"
        subtitle="Sarana pembelajaran, laboratorium riset, dan ruang kolaborasi modern bagi sivitas akademika Institut Informatika."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Fasilitas'],
        ]"
    />

    <section class="py-12 sm:py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @if ($facilities->isNotEmpty())
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                    @foreach ($facilities as $facility)
                        <article class="flex h-full flex-col overflow-hidden rounded-2xl border border-outline-variant bg-surface-card transition-colors hover:border-accent/50">
                            <div class="aspect-[16/10] overflow-hidden bg-primary">
                                @if ($facility->image)
                                    <img src="{{ image_url($facility->image) }}" alt="{{ $facility->name }}" class="h-full w-full object-cover" loading="lazy">
                                @else
                                    <div class="bg-tech-grid flex h-full w-full flex-col items-center justify-center bg-gradient-to-br from-primary via-primary-soft to-accent-dark/80 p-8 text-center">
                                        <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-accent/15 text-accent-bright ring-1 ring-accent/35">
                                            <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <rect x="2" y="3" width="20" height="14" rx="2" ry="2" />
                                                <line x1="8" y1="21" x2="16" y2="21" />
                                                <line x1="12" y1="17" x2="12" y2="21" />
                                            </svg>
                                        </span>
                                    </div>
                                @endif
                            </div>

                            <div class="flex flex-1 flex-col p-6">
                                <h2 class="text-xl font-bold text-primary">{{ $facility->name }}</h2>

                                @if ($facility->summary)
                                    <p class="mt-2.5 text-sm font-medium leading-relaxed text-on-surface">
                                        {{ $facility->summary }}
                                    </p>
                                @endif

                                <p class="mt-3 text-sm leading-relaxed text-on-surface-variant">
                                    {{ $facility->description }}
                                </p>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <x-empty-state title="Fasilitas belum tersedia" message="Belum ada data fasilitas aktif yang dapat ditampilkan." />
            @endif
        </div>
    </section>
</x-layouts.public>
