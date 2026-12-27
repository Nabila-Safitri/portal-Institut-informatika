@props(['action', 'label' => 'Hapus', 'name' => 'data ini'])

<form method="POST" action="{{ $action }}" x-data="{ confirmDelete: false }" x-on:submit.prevent="confirmDelete ? $el.submit() : confirmDelete = true">
    @csrf
    @method('DELETE')
    <button type="submit" x-text="confirmDelete ? 'Yakin hapus?' : '{{ $label }}'"
            class="px-3 py-1.5 rounded-md text-xs font-semibold border transition-colors"
            :class="confirmDelete ? 'bg-error text-white border-error' : 'border-outline text-error hover:bg-red-50'">
        {{ $label }}
    </button>
</form>
