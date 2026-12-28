<x-layouts.public title="Program Studi">
    <x-page-header
        title="Program Studi"
        subtitle="Pilihan program pendidikan tinggi bidang informatika yang dirancang selaras dengan perkembangan industri teknologi."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Program Studi'],
        ]"
    />

    <section class="py-12 sm:py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @if ($studyPrograms->isNotEmpty())
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                    @foreach ($studyPrograms as $program)
                        <article class="flex h-full flex-col overflow-hidden rounded-2xl border border-outline-variant bg-surface-card transition-colors hover:border-accent/50">
                            @if ($program->image)
                                <div class="aspect-[16/9] overflow-hidden bg-primary">
                                    <img src="{{ image_url($program->image) }}" alt="{{ $program->name }}" class="h-full w-full object-cover" loading="lazy">
                                </div>
                            @else
                                <div class="bg-tech-grid flex items-center justify-between bg-gradient-to-r from-primary via-primary-soft to-accent-dark/80 px-6 py-5">
                                    <x-badge variant="dark-accent" :mono="true">{{ $program->degree }}</x-badge>
                                    @if ($program->accreditation)
                                        <span class="rounded-full bg-white/10 px-3 py-1 text-xs font-semibold text-white ring-1 ring-white/20">
                                            Akreditasi {{ $program->accreditation }}
                                        </span>
                                    @endif
                                </div>
                            @endif

                            <div class="flex flex-1 flex-col p-6">
                                @if ($program->image)
                                    <div class="mb-3 flex flex-wrap items-center gap-2">
                                        <x-badge variant="primary" :mono="true">{{ $program->degree }}</x-badge>
                                        @if ($program->accreditation)
                                            <x-badge variant="success">Akreditasi {{ $program->accreditation }}</x-badge>
                                        @endif
                                    </div>
                                @endif

                                <h2 class="text-xl font-bold text-primary">{{ $program->name }}</h2>

                                @if ($program->summary)
                                    <p class="mt-2.5 text-sm font-medium leading-relaxed text-on-surface">
                                        {{ $program->summary }}
                                    </p>
                                @endif

                                <p class="mt-3 text-sm leading-relaxed text-on-surface-variant">
                                    {{ $program->description }}
                                </p>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <x-empty-state title="Program studi belum tersedia" message="Belum ada data program studi aktif yang dapat ditampilkan." />
            @endif
        </div>
    </section>
</x-layouts.public>
