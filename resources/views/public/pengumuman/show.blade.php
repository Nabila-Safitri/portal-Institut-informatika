@php
    $paragraphs = collect(preg_split('/\R{2,}/', trim((string) $announcement->body)))
        ->map(fn (string $p): string => trim($p))
        ->filter();

    $attachmentScheme = $announcement->attachment_url ? parse_url($announcement->attachment_url, PHP_URL_SCHEME) : null;
    $safeAttachmentUrl = in_array(strtolower((string) $attachmentScheme), ['http', 'https'], true)
        ? $announcement->attachment_url
        : null;
@endphp

<x-layouts.public :title="$announcement->title">
    <article class="py-10 sm:py-14">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <nav aria-label="Breadcrumb" class="mb-6 flex flex-wrap items-center gap-1.5 text-xs font-medium text-on-surface-variant">
                <a href="{{ route('home') }}" class="transition-colors hover:text-accent-dark">Beranda</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('announcements.index') }}" class="transition-colors hover:text-accent-dark">Pengumuman</a>
                <span aria-hidden="true">/</span>
                <span class="font-semibold text-primary">Detail</span>
            </nav>

            <div class="rounded-2xl border border-outline-variant bg-surface-card p-6 shadow-sm sm:p-10">
                <header>
                    <div class="flex flex-wrap items-center gap-2">
                        @if ($announcement->is_pinned)
                            <x-badge variant="pinned">Penting</x-badge>
                        @endif
                        <x-badge variant="primary-soft">Pengumuman Resmi</x-badge>
                    </div>

                    <h1 class="mt-4 text-2xl font-extrabold leading-tight tracking-tight text-primary sm:text-3xl">
                        {{ $announcement->title }}
                    </h1>

                    <div class="mt-4 flex flex-wrap items-center gap-4 border-b border-outline-variant pb-5 text-sm text-on-surface-variant">
                        <span class="inline-flex items-center gap-1.5">
                            <svg class="h-4 w-4 text-accent-dark" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2" />
                                <line x1="16" y1="2" x2="16" y2="6" />
                                <line x1="8" y1="2" x2="8" y2="6" />
                                <line x1="3" y1="10" x2="21" y2="10" />
                            </svg>
                            <time datetime="{{ $announcement->published_at?->toDateString() }}">
                                {{ $announcement->published_at?->translatedFormat('d F Y') ?? $announcement->created_at?->translatedFormat('d F Y') }}
                            </time>
                        </span>
                        @if ($announcement->author)
                            <span>Oleh <strong class="text-primary">{{ $announcement->author->name }}</strong></span>
                        @endif
                    </div>
                </header>

                <div class="mt-6 space-y-4 text-[15px] leading-[1.8] text-on-surface-variant sm:text-base">
                    @foreach ($paragraphs as $paragraph)
                        <p>{{ $paragraph }}</p>
                    @endforeach
                </div>

                @if ($safeAttachmentUrl)
                    <div class="mt-8 rounded-xl border border-accent/30 bg-accent-container/40 p-5 sm:flex sm:items-center sm:justify-between sm:gap-4">
                        <div>
                            <p class="text-sm font-bold text-primary">Lampiran Dokumen</p>
                            <p class="mt-0.5 text-xs text-on-surface-variant">Unduh atau buka berkas pengumuman resmi.</p>
                        </div>
                        <a
                            href="{{ $safeAttachmentUrl }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="mt-3 inline-flex min-h-[42px] w-full items-center justify-center gap-2 rounded-xl bg-accent px-4 text-sm font-bold text-on-accent transition-colors hover:bg-accent-bright sm:mt-0 sm:w-auto"
                        >
                            Buka Lampiran
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6" />
                                <polyline points="15 3 21 3 21 9" />
                                <line x1="10" y1="14" x2="21" y2="3" />
                            </svg>
                        </a>
                    </div>
                @endif
            </div>

            <div class="mt-8">
                <a href="{{ route('announcements.index') }}" class="inline-flex min-h-[44px] w-full items-center justify-center gap-2 rounded-xl border border-primary/20 bg-surface-card px-5 text-sm font-semibold text-primary transition-colors hover:border-accent hover:text-accent-dark sm:w-auto">
                    ← Kembali ke Daftar Pengumuman
                </a>
            </div>
        </div>
    </article>
</x-layouts.public>
