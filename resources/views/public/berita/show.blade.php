@php
    $authorName = $news->author?->name ?? 'Redaksi Kampus';
    $authorInitials = collect(explode(' ', $authorName))->filter()->take(2)->map(fn ($w) => mb_substr($w, 0, 1))->implode('');
    $paragraphs = collect(preg_split('/\R{2,}/', trim((string) $news->body)))
        ->map(fn (string $p): string => trim($p))
        ->filter();
@endphp

<x-layouts.public :title="$news->title" :meta-description="$news->excerpt">
    <article class="py-10 sm:py-14">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            {{-- Breadcrumb --}}
            <nav aria-label="Breadcrumb" class="mb-6 flex flex-wrap items-center gap-1.5 text-xs font-medium text-on-surface-variant">
                <a href="{{ route('home') }}" class="transition-colors hover:text-accent-dark">Beranda</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('news.index') }}" class="transition-colors hover:text-accent-dark">Berita</a>
                <span aria-hidden="true">/</span>
                <span class="font-semibold text-primary">Detail</span>
            </nav>

            {{-- Judul & Metadata --}}
            <header>
                <x-badge class="mb-3">Berita Kampus</x-badge>
                <h1 class="text-2xl font-extrabold leading-tight tracking-tight text-primary sm:text-4xl">
                    {{ $news->title }}
                </h1>

                <div class="mt-5 flex flex-wrap items-center gap-4 border-y border-outline-variant py-4 text-sm text-on-surface-variant">
                    <div class="flex items-center gap-2.5">
                        <span class="flex h-9 w-9 items-center justify-center rounded-full bg-primary text-xs font-bold text-accent-bright">
                            {{ $authorInitials }}
                        </span>
                        <span class="font-semibold text-primary">{{ $authorName }}</span>
                    </div>

                    <span class="inline-flex items-center gap-1.5">
                        <svg class="h-4 w-4 text-accent-dark" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2" />
                            <line x1="16" y1="2" x2="16" y2="6" />
                            <line x1="8" y1="2" x2="8" y2="6" />
                            <line x1="3" y1="10" x2="21" y2="10" />
                        </svg>
                        <time datetime="{{ $news->published_at?->toDateString() }}">
                            {{ $news->published_at?->translatedFormat('d F Y') ?? $news->created_at?->translatedFormat('d F Y') }}
                        </time>
                    </span>
                </div>
            </header>

            {{-- Thumbnail --}}
            <div class="mt-8 overflow-hidden rounded-2xl border border-outline-variant bg-primary">
                @if ($news->thumbnail)
                    <img src="{{ image_url($news->thumbnail) }}" alt="{{ $news->title }}" class="aspect-video w-full object-cover">
                @else
                    <div class="bg-tech-grid flex aspect-[16/7] w-full items-center justify-center bg-gradient-to-br from-primary via-primary-soft to-accent-dark/80 p-8">
                        <span class="flex h-16 w-16 items-center justify-center rounded-2xl bg-accent/15 text-accent-bright ring-1 ring-accent/35">
                            <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M4 22h16a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v16a2 2 0 0 1-2 2Zm0 0a2 2 0 0 1-2-2v-9c0-1.1.9-2 2-2h2" />
                                <path d="M18 14h-8" />
                                <path d="M15 18h-5" />
                                <path d="M10 6h8v4h-8V6Z" />
                            </svg>
                        </span>
                    </div>
                @endif
            </div>

            @if ($news->excerpt)
                <p class="mt-8 rounded-xl border-l-4 border-accent bg-accent-container/45 px-5 py-4 text-base font-medium leading-relaxed text-primary">
                    {{ $news->excerpt }}
                </p>
            @endif

            {{-- Isi Berita --}}
            <div class="mt-8 space-y-5 text-[15px] leading-[1.8] text-on-surface-variant sm:text-base">
                @foreach ($paragraphs as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach
            </div>

            {{-- Navigasi Kembali --}}
            <div class="mt-12 border-t border-outline-variant pt-6">
                <a href="{{ route('news.index') }}" class="inline-flex min-h-[44px] w-full items-center justify-center gap-2 rounded-xl border border-primary/20 bg-surface-card px-5 text-sm font-semibold text-primary transition-colors hover:border-accent hover:text-accent-dark sm:w-auto">
                    ← Kembali ke Daftar Berita
                </a>
            </div>
        </div>
    </article>
</x-layouts.public>
