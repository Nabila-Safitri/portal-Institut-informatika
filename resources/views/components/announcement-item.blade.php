@props(['announcement'])

<a
    href="{{ route('announcements.show', $announcement) }}"
    class="group flex flex-col gap-3 rounded-2xl border border-outline-variant bg-surface-card p-5 transition-all duration-200 hover:border-accent/50 hover:shadow-md hover:shadow-primary/5 sm:flex-row sm:items-center sm:justify-between"
>
    <div class="min-w-0 flex-1">
        <div class="flex flex-wrap items-center gap-2">
            @if ($announcement->is_pinned)
                <x-badge variant="pinned">
                    <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 17v5" />
                        <path d="M9 10.76a2 2 0 0 1-1.11 1.79l-1.78.9A2 2 0 0 0 5 15.24V16a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-.76a2 2 0 0 0-1.11-1.79l-1.78-.9A2 2 0 0 1 15 10.76V7a1 1 0 0 1 1-1 2 2 0 0 0 0-4H8a2 2 0 0 0 0 4 1 1 0 0 1 1 1z" />
                    </svg>
                    Penting
                </x-badge>
            @endif
            <span class="inline-flex items-center gap-1 text-xs font-medium text-on-surface-variant">
                <svg class="h-3.5 w-3.5 text-accent-dark" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2" />
                    <line x1="16" y1="2" x2="16" y2="6" />
                    <line x1="8" y1="2" x2="8" y2="6" />
                    <line x1="3" y1="10" x2="21" y2="10" />
                </svg>
                {{ $announcement->published_at?->translatedFormat('d M Y') ?? $announcement->created_at?->translatedFormat('d M Y') }}
            </span>
        </div>

        <h3 class="mt-2 text-base font-bold leading-snug text-primary transition-colors group-hover:text-accent-dark">
            {{ $announcement->title }}
        </h3>
    </div>

    <span class="inline-flex shrink-0 items-center gap-1 text-sm font-semibold text-accent-dark transition-transform group-hover:translate-x-0.5">
        Lihat
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <polyline points="9 18 15 12 9 6" />
        </svg>
    </span>
</a>
