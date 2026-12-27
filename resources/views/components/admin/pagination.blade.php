@props(['items', 'emptyMessage' => 'Belum ada data.'])

@if ($items->isEmpty())
    <div class="rounded-md border border-dashed border-outline bg-surface-card p-8 text-center text-sm text-on-surface-variant">
        {{ $emptyMessage }}
    </div>
@else
    <div class="mt-5 flex flex-wrap items-center justify-between gap-3 text-sm text-on-surface-variant">
        <span>Menampilkan {{ $items->firstItem() }}–{{ $items->lastItem() }} dari {{ $items->total() }} data</span>
    </div>
    <div class="mt-3">
        {{ $items->links() }}
    </div>
@endif
