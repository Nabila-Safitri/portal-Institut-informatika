@props([
    'title',
    'subtitle' => null,
    'breadcrumbs' => [],
])

<section class="relative overflow-hidden border-b border-primary-soft bg-primary text-on-primary">
    <div class="bg-tech-grid pointer-events-none absolute inset-0 opacity-60"></div>
    <div class="pointer-events-none absolute -top-24 right-0 h-72 w-72 rounded-full bg-accent/15 blur-3xl"></div>

    <div class="relative mx-auto max-w-7xl px-4 py-10 sm:px-6 sm:py-12 lg:px-8">
        @if (! empty($breadcrumbs))
            <nav aria-label="Breadcrumb" class="mb-4 flex flex-wrap items-center gap-1.5 text-xs font-medium text-slate-300">
                @foreach ($breadcrumbs as $crumb)
                    @if (! $loop->first)
                        <span class="text-slate-500" aria-hidden="true">/</span>
                    @endif
                    @if (! empty($crumb['url']) && ! $loop->last)
                        <a href="{{ $crumb['url'] }}" class="transition-colors hover:text-accent-bright">{{ $crumb['label'] }}</a>
                    @else
                        <span class="text-accent-bright">{{ $crumb['label'] }}</span>
                    @endif
                @endforeach
            </nav>
        @endif

        <h1 class="text-2xl font-extrabold tracking-tight text-white sm:text-4xl">
            {{ $title }}
        </h1>

        @if ($subtitle)
            <p class="mt-3 max-w-2xl text-sm leading-relaxed text-slate-300 sm:text-base">
                {{ $subtitle }}
            </p>
        @endif
    </div>
</section>
