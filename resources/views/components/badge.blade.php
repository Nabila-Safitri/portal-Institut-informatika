@props([
    'variant' => 'accent',
    'mono' => false,
])

@php
    $styles = match ($variant) {
        'primary' => 'bg-primary text-white',
        'primary-soft' => 'bg-primary-container text-on-primary-container',
        'pinned' => 'bg-accent text-on-accent',
        'success' => 'bg-teal-50 text-success ring-1 ring-teal-200',
        'muted' => 'bg-surface-muted text-on-surface-variant ring-1 ring-outline-variant',
        'dark-accent' => 'bg-accent/15 text-accent-bright ring-1 ring-accent/30',
        default => 'bg-accent-container text-on-accent-container',
    };
@endphp

<span {{ $attributes->class([
    'inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 text-xs font-semibold leading-5',
    'font-mono' => $mono,
    $styles,
]) }}>
    {{ $slot }}
</span>
