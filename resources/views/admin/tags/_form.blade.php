@php
    $isEdit = $tag->exists;
    $formAction = $isEdit ? route('admin.tags.update', $tag) : route('admin.tags.store');
@endphp
<form method="POST" action="{{ $formAction }}" class="max-w-2xl space-y-5" x-data="{ slug: '{{ old('slug', $tag->slug) }}', makeSlug(value) { this.slug = value.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, ''); } }">
    @csrf
    @if ($isEdit) @method('PUT') @endif

    <div class="bg-surface-card rounded-card border border-outline-variant p-5 sm:p-6 space-y-5">
        <x-admin.field name="name" label="Nama Tag" :required="true" :value="old('name', $tag->name)" placeholder="Misal: AI & Machine Learning" x-on:input="makeSlug($event.target.value)" />
        <div>
            <label for="field-slug" class="block text-sm font-semibold mb-1.5">Slug <span class="text-error">*</span></label>
            <input id="field-slug" name="slug" x-model="slug" value="{{ old('slug', $tag->slug) }}" required
                   class="w-full rounded-md border {{ $errors->has('slug') ? 'border-error' : 'border-outline-variant' }} bg-surface px-3.5 py-2.5 text-sm font-mono focus:outline-none focus:ring-2 focus:ring-accent">
            @error('slug') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="flex flex-wrap gap-3">
        <button type="submit" class="rounded-md bg-primary text-white px-5 py-2.5 text-sm font-semibold hover:bg-primary-soft">Simpan</button>
        <a href="{{ route('admin.tags.index') }}" class="rounded-md border border-outline px-5 py-2.5 text-sm font-semibold hover:bg-surface-muted">Batal</a>
    </div>
</form>
