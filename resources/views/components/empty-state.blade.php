@props([
    'title' => 'Data belum tersedia',
    'message' => 'Belum ada data yang dapat ditampilkan saat ini.',
])

<div class="flex flex-col items-center justify-center rounded-2xl border border-dashed border-outline bg-surface-card px-6 py-14 text-center">
    <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-accent-container text-on-accent-container">
        <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z" />
            <line x1="9" y1="14" x2="15" y2="14" />
        </svg>
    </span>
    <h3 class="mt-4 text-lg font-bold text-primary">{{ $title }}</h3>
    <p class="mt-1.5 max-w-md text-sm text-on-surface-variant">{{ $message }}</p>

    @if ($slot->isNotEmpty())
        <div class="mt-6">
            {{ $slot }}
        </div>
    @endif
</div>
