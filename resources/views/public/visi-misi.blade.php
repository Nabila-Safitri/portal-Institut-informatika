@php
    $visionText = $settings['vision_text'] ?? 'Menjadi institut teknologi informasi terkemuka yang unggul dalam riset terapan dan inovasi digital.';
    $leaderName = $settings['welcome_leader_name'] ?? 'Pimpinan Institut Informatika';
    $leaderRole = $settings['welcome_leader_role'] ?? 'Rektor';
    $welcomeParagraphs = collect(preg_split('/\R{2,}/', trim((string) ($settings['welcome_body'] ?? ''))))
        ->map(fn (string $p): string => trim($p))
        ->filter();
@endphp

<x-layouts.public title="Visi & Misi">
    <x-page-header
        title="Visi & Misi"
        subtitle="Arah pengembangan akademik, riset terapan, dan kontribusi Institut Informatika bagi ekosistem digital."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Visi & Misi'],
        ]"
    />

    <section class="py-12 sm:py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-8 lg:grid-cols-12">
                <div class="rounded-2xl border border-outline-variant border-l-4 border-l-accent bg-surface-card p-6 shadow-sm sm:p-8 lg:col-span-5">
                    <x-badge class="mb-3">Visi Institusi</x-badge>
                    <h2 class="text-xl font-extrabold text-primary sm:text-2xl">Tujuan Jangka Panjang</h2>
                    <p class="mt-4 text-base leading-relaxed text-on-surface-variant">
                        {{ $visionText }}
                    </p>
                </div>

                <div class="rounded-2xl border border-outline-variant bg-surface-card p-6 shadow-sm sm:p-8 lg:col-span-7">
                    <x-badge variant="primary-soft" class="mb-3">Misi Institusi</x-badge>
                    <h2 class="text-xl font-extrabold text-primary sm:text-2xl">Langkah Strategis</h2>
                    @if ($missionItems->isNotEmpty())
                        <ol class="mt-5 space-y-4">
                            @foreach ($missionItems as $index => $mission)
                                <li class="flex items-start gap-4 rounded-xl border border-outline-variant bg-surface p-4">
                                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-primary font-mono text-xs font-bold text-accent-bright">
                                        {{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}
                                    </span>
                                    <span class="text-sm leading-relaxed text-on-surface sm:text-base">{{ $mission }}</span>
                                </li>
                            @endforeach
                        </ol>
                    @else
                        <p class="mt-4 text-sm text-on-surface-variant">Poin misi belum diatur.</p>
                    @endif
                </div>
            </div>

            @if ($welcomeParagraphs->isNotEmpty())
                <div class="mt-10 rounded-2xl border border-outline-variant bg-surface-card p-6 sm:p-8">
                    <x-badge class="mb-3">Komitmen Pimpinan</x-badge>
                    <h2 class="text-xl font-bold text-primary">{{ $settings['welcome_title'] ?? 'Sambutan Pimpinan' }}</h2>
                    <div class="mt-4 max-w-4xl space-y-4 text-sm leading-relaxed text-on-surface-variant sm:text-base">
                        @foreach ($welcomeParagraphs as $paragraph)
                            <p>{{ $paragraph }}</p>
                        @endforeach
                    </div>
                    <p class="mt-5 text-sm font-bold text-primary">{{ $leaderName }} <span class="font-normal text-on-surface-variant">— {{ $leaderRole }}</span></p>
                </div>
            @endif
        </div>
    </section>
</x-layouts.public>
