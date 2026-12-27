@php
    $isEdit = $announcement->exists;
    $formAction = $isEdit ? route('admin.announcements.update', $announcement) : route('admin.announcements.store');
@endphp
<form method="POST" action="{{ $formAction }}" class="max-w-4xl space-y-5" x-data="{ slug: '{{ old('slug', $announcement->slug) }}', makeSlug(value) { this.slug = value.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, ''); } }">
    @csrf
    @if ($isEdit) @method('PUT') @endif

    <div class="bg-surface-card rounded-card border border-outline-variant p-5 sm:p-6 space-y-5">
        <x-admin.field name="title" label="Judul Pengumuman" :required="true" :value="old('title', $announcement->title)" x-on:input="makeSlug($event.target.value)" />

        <div>
            <label for="field-slug" class="block text-sm font-semibold mb-1.5">Slug <span class="text-error">*</span></label>
            <input id="field-slug" name="slug" x-model="slug" value="{{ old('slug', $announcement->slug) }}" required
                   class="w-full rounded-md border {{ $errors->has('slug') ? 'border-error' : 'border-outline-variant' }} bg-surface px-3.5 py-2.5 text-sm font-mono focus:outline-none focus:ring-2 focus:ring-accent">
            @error('slug') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="field-body" class="block text-sm font-semibold mb-1.5">Isi Pengumuman <span class="text-error">*</span></label>
            <textarea id="field-body" name="body" rows="8" required
                      class="w-full rounded-md border {{ $errors->has('body') ? 'border-error' : 'border-outline-variant' }} bg-surface px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-accent">{{ old('body', $announcement->body) }}</textarea>
            @error('body') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <x-admin.field name="attachment_url" label="URL Lampiran" type="url" :value="old('attachment_url', $announcement->attachment_url)" placeholder="https://..." />
            <div>
                <label for="field-status" class="block text-sm font-semibold mb-1.5">Status <span class="text-error">*</span></label>
                <select id="field-status" name="status" required class="w-full rounded-md border border-outline-variant bg-surface px-3.5 py-2.5 text-sm">
                    <option value="draft" @selected(old('status', $announcement->status ?? 'draft') === 'draft')>Draft</option>
                    <option value="published" @selected(old('status', $announcement->status) === 'published')>Published</option>
                </select>
                @error('status') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
            </div>
        </div>

        <x-admin.field name="published_at" label="Tanggal Terbit" type="datetime-local" :value="old('published_at', $announcement->published_at?->format('Y-m-d\TH:i'))" />

        <label class="inline-flex items-center gap-2 text-sm">
            <input type="checkbox" name="is_pinned" value="1" @checked(old('is_pinned', $announcement->is_pinned)) class="rounded border-outline text-primary focus:ring-accent">
            <span>Sematkan di bagian atas daftar pengumuman</span>
        </label>
    </div>

    <div class="flex flex-wrap gap-3">
        <button type="submit" class="rounded-md bg-primary text-white px-5 py-2.5 text-sm font-semibold hover:bg-primary-soft">Simpan</button>
        <a href="{{ route('admin.announcements.index') }}" class="rounded-md border border-outline px-5 py-2.5 text-sm font-semibold hover:bg-surface-muted">Batal</a>
    </div>
</form>
