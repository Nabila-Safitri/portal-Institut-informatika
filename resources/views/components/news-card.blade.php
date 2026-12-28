@props(['news'])

<article class="group flex h-full flex-col overflow-hidden rounded-2xl border border-outline-variant bg-surface-card transition-all duration-200 hover:-translate-y-0.5 hover:border-accent/50 hover:shadow-lg hover:shadow-primary/5">
    <a href="{{ route('news.show', $news) }}" class="relative block aspect-video overflow-hidden bg-primary">
        @if ($news->thumbnail)
            <img
                src="{{ image_url($news->thumbnail) }}"
                alt="{{ $news->title }}"
                class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105"
                loading="lazy"
            >
        @else
            <div class="bg-tech-grid flex h-full w-full items-center justify-center bg-gradient-to-br from-primary via-primary-soft to-accent-dark/80 p-6">
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-accent/15 text-accent-bright ring-1 ring-accent/35">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M4 22h16a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v16a2 2 0 0 1-2 2Zm0 0a2 2 0 0 1-2-2v-9c0-1.1.9-2 2-2h2" />
                        <path d="M18 14h-8" />
                        <path d="M15 18h-5" />
                        <path d="M10 6h8v4h-8V6Z" />
                    </svg>
                </div>
            </div>
        @endif
    </a>

    <div class="flex flex-1 flex-col p-5">
        <div class="flex items-center gap-2 text-xs font-medium text-on-surface-variant">
            <svg class="h-3.5 w-3.5 text-accent-dark" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect x="3" y="4" width="18" height="18" rx="2" ry="2" />
                <line x1="16" y1="2" x2="16" y2="6" />
                <line x1="8" y1="2" x2="8" y2="6" />
                <line x1="3" y1="10" x2="21" y2="10" />
            </svg>
            <time datetime="{{ $news->published_at?->toDateString() }}">
                {{ $news->published_at?->translatedFormat('d M Y') ?? $news->created_at?->translatedFormat('d M Y') }}
            </time>
        </div>

        <h3 class="mt-2.5 line-clamp-2 text-base font-bold leading-snug text-primary transition-colors group-hover:text-accent-dark">
            <a href="{{ route('news.show', $news) }}">{{ $news->title }}</a>
        </h3>

        @if ($news->excerpt)
            <p class="mt-2 line-clamp-3 text-sm leading-relaxed text-on-surface-variant">
                {{ $news->excerpt }}
            </p>
        @endif

        <div class="mt-auto pt-4">
            <a href="{{ route('news.show', $news) }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-accent-dark transition-colors hover:text-primary">
                Baca Selengkapnya
                <svg class="h-4 w-4 transition-transform group-hover:translate-x-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <line x1="5" y1="12" x2="19" y2="12" />
                    <polyline points="12 5 19 12 12 19" />
                </svg>
            </a>
        </div>
    </div>
</article>
