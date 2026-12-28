@props([
    'project',
    'dark' => false,
])

@php
    $visibleTags = $project->tags->take(3);
    $extraTagCount = max(0, $project->tags->count() - 3);
@endphp

<article @class([
    'group flex h-full flex-col overflow-hidden rounded-2xl border transition-all duration-200 hover:-translate-y-0.5',
    'border-primary-soft bg-primary-soft/55 text-white hover:border-accent/60' => $dark,
    'border-outline-variant bg-surface-card text-on-surface hover:border-accent/50 hover:shadow-lg hover:shadow-primary/5' => ! $dark,
])>
    <a href="{{ route('portfolio.show', $project) }}" class="relative block aspect-[16/10] overflow-hidden bg-primary">
        @if ($project->thumbnail)
            <img
                src="{{ image_url($project->thumbnail) }}"
                alt="{{ $project->title }}"
                class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105"
                loading="lazy"
            >
        @else
            <div class="bg-tech-grid relative flex h-full w-full flex-col items-center justify-center bg-gradient-to-br from-[#07152f] via-primary-soft to-[#0b4f6c] p-6">
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-accent/15 text-accent-bright ring-1 ring-accent/35">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <polyline points="16 18 22 12 16 6" />
                        <polyline points="8 6 2 12 8 18" />
                    </svg>
                </div>
                @if ($project->student_year)
                    <span class="mt-3 rounded-full bg-primary/70 px-2.5 py-0.5 font-mono text-[11px] font-semibold text-accent-bright ring-1 ring-accent/30">
                        {{ $project->student_year }}
                    </span>
                @endif
            </div>
        @endif

        @if ($project->is_featured && ! $dark)
            <span class="absolute left-3 top-3 rounded-full bg-primary/90 px-2.5 py-1 text-[11px] font-semibold text-accent-bright backdrop-blur">
                Unggulan
            </span>
        @endif
    </a>

    <div class="flex flex-1 flex-col p-5">
        <div class="flex items-start justify-between gap-2">
            <p @class([
                'line-clamp-1 text-xs font-medium',
                'text-slate-300' => $dark,
                'text-on-surface-variant' => ! $dark,
            ])>
                {{ $project->student_name }}
            </p>
            @if ($project->student_year)
                <x-badge :variant="$dark ? 'dark-accent' : 'primary-soft'" :mono="true" class="shrink-0">
                    {{ $project->student_year }}
                </x-badge>
            @endif
        </div>

        <h3 @class([
            'mt-2 line-clamp-2 text-base font-bold leading-snug transition-colors',
            'text-white group-hover:text-accent-bright' => $dark,
            'text-primary group-hover:text-accent-dark' => ! $dark,
        ])>
            <a href="{{ route('portfolio.show', $project) }}">{{ $project->title }}</a>
        </h3>

        @if ($project->summary)
            <p @class([
                'mt-2 line-clamp-2 text-sm leading-relaxed',
                'text-slate-300' => $dark,
                'text-on-surface-variant' => ! $dark,
            ])>
                {{ $project->summary }}
            </p>
        @endif

        @if ($visibleTags->isNotEmpty())
            <div class="mt-4 flex flex-wrap gap-1.5">
                @foreach ($visibleTags as $tag)
                    <a
                        href="{{ route('portfolio.index', ['tag' => $tag->slug]) }}"
                        @class([
                            'inline-flex items-center rounded-full px-2.5 py-0.5 text-[11px] font-semibold transition-colors',
                            'bg-accent/15 text-accent-bright ring-1 ring-accent/30 hover:bg-accent/25' => $dark,
                            'bg-accent-container text-on-accent-container hover:bg-accent hover:text-on-accent' => ! $dark,
                        ])
                    >
                        {{ $tag->name }}
                    </a>
                @endforeach
                @if ($extraTagCount > 0)
                    <x-badge :variant="$dark ? 'dark-accent' : 'muted'">+{{ $extraTagCount }}</x-badge>
                @endif
            </div>
        @endif

        <div class="mt-auto pt-4">
            <a
                href="{{ route('portfolio.show', $project) }}"
                @class([
                    'inline-flex items-center gap-1.5 text-sm font-semibold transition-colors',
                    'text-accent-bright hover:text-white' => $dark,
                    'text-accent-dark hover:text-primary' => ! $dark,
                ])
            >
                Lihat Detail
                <svg class="h-4 w-4 transition-transform group-hover:translate-x-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <line x1="5" y1="12" x2="19" y2="12" />
                    <polyline points="12 5 19 12 12 19" />
                </svg>
            </a>
        </div>
    </div>
</article>
