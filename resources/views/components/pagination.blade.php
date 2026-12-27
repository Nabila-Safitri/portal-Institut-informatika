@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Paginasi" class="flex flex-col items-center justify-between gap-4 sm:flex-row">
        <p class="text-xs font-medium text-on-surface-variant">
            Menampilkan
            <span class="font-semibold text-primary">{{ $paginator->firstItem() }}</span>
            –
            <span class="font-semibold text-primary">{{ $paginator->lastItem() }}</span>
            dari
            <span class="font-semibold text-primary">{{ $paginator->total() }}</span>
            data
        </p>

        <div class="flex flex-wrap items-center justify-center gap-1.5">
            {{-- Sebelumnya --}}
            @if ($paginator->onFirstPage())
                <span class="inline-flex min-h-[40px] cursor-not-allowed items-center rounded-lg border border-outline-variant bg-surface px-3 text-sm font-semibold text-slate-400">
                    ← Sebelumnya
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="inline-flex min-h-[40px] items-center rounded-lg border border-outline-variant bg-surface-card px-3 text-sm font-semibold text-primary transition-colors hover:border-accent hover:text-accent-dark">
                    ← Sebelumnya
                </a>
            @endif

            {{-- Nomor halaman (desktop) --}}
            <div class="hidden items-center gap-1.5 sm:flex">
                @foreach ($elements as $element)
                    @if (is_string($element))
                        <span class="px-2 text-sm text-on-surface-variant">{{ $element }}</span>
                    @endif

                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <span aria-current="page" class="inline-flex h-10 w-10 items-center justify-center rounded-lg bg-primary text-sm font-bold text-white ring-2 ring-accent/40">
                                    {{ $page }}
                                </span>
                            @else
                                <a href="{{ $url }}" class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-outline-variant bg-surface-card text-sm font-semibold text-primary transition-colors hover:border-accent hover:text-accent-dark">
                                    {{ $page }}
                                </a>
                            @endif
                        @endforeach
                    @endif
                @endforeach
            </div>

            {{-- Indikator halaman (mobile) --}}
            <span class="inline-flex min-h-[40px] items-center rounded-lg border border-outline-variant bg-surface-card px-3 text-xs font-semibold text-primary sm:hidden">
                Hal {{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}
            </span>

            {{-- Berikutnya --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="inline-flex min-h-[40px] items-center rounded-lg border border-outline-variant bg-surface-card px-3 text-sm font-semibold text-primary transition-colors hover:border-accent hover:text-accent-dark">
                    Berikutnya →
                </a>
            @else
                <span class="inline-flex min-h-[40px] cursor-not-allowed items-center rounded-lg border border-outline-variant bg-surface px-3 text-sm font-semibold text-slate-400">
                    Berikutnya →
                </span>
            @endif
        </div>
    </nav>
@endif
