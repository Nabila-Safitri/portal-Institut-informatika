@php
    $isEdit = $news->exists;
    $formAction = $isEdit ? route('admin.news.update', $news) : route('admin.news.store');
@endphp
    <form method="POST" action="{{ $formAction }}" enctype="multipart/form-data" class="max-w-4xl space-y-5" x-data="{ slug: '{{ old('slug', $news->slug) }}', makeSlug(value) { this.slug = value.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, ''); } }">
        @csrf
        @if ($isEdit) @method('PUT') @endif

        <div class="bg-surface-card rounded-card border border-outline-variant p-5 sm:p-6 space-y-5">
            <x-admin.field name="title" label="Judul Berita" :required="true" :value="old('title', $news->title)" placeholder="Judul berita..." x-on:input="makeSlug($event.target.value)" />

            <div>
                <label for="field-slug" class="block text-sm font-semibold mb-1.5">Slug <span class="text-error">*</span></label>
                <input id="field-slug" name="slug" x-model="slug" value="{{ old('slug', $news->slug) }}" required
                       class="w-full rounded-md border {{ $errors->has('slug') ? 'border-error' : 'border-outline-variant' }} bg-surface px-3.5 py-2.5 text-sm font-mono focus:outline-none focus:ring-2 focus:ring-accent">
                @error('slug') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
            </div>

            <x-admin.field name="excerpt" label="Ringkasan" :value="old('excerpt', $news->excerpt)" placeholder="Ringkasan singkat untuk kartu berita" hint="Maksimal 1000 karakter." />

            <div>
                <label for="field-body" class="block text-sm font-semibold mb-1.5">Isi Berita <span class="text-error">*</span></label>
                <textarea id="field-body" name="body" rows="10" required
                          class="w-full rounded-md border {{ $errors->has('body') ? 'border-error' : 'border-outline-variant' }} bg-surface px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-accent">{{ old('body', $news->body) }}</textarea>
                @error('body') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="field-thumbnail" class="block text-sm font-semibold mb-1.5">Thumbnail</label>
                    <input id="field-thumbnail" name="thumbnail" type="file" accept=".jpg,.jpeg,.png,.webp"
                           class="w-full rounded-md border {{ $errors->has('thumbnail') ? 'border-error' : 'border-outline-variant' }} bg-surface px-3 py-2 text-sm">
                    <p class="mt-1 text-xs text-on-surface-variant">jpg, jpeg, png, webp · maksimal 2 MB</p>
                    @error('thumbnail') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    <img src="{{ image_url(old('thumbnail', $news->thumbnail)) }}" alt="Pratinjau thumbnail" class="mt-3 aspect-video w-full max-w-xs rounded-md border border-outline-variant bg-surface object-cover">
                    @if ($news->thumbnail)
                        <label class="mt-2 inline-flex items-center gap-2 text-xs text-on-surface-variant">
                            <input type="checkbox" name="remove_thumbnail" value="1"> Hapus gambar saat ini
                        </label>
                    @endif
                </div>

                <div>
                    <label for="field-status" class="block text-sm font-semibold mb-1.5">Status <span class="text-error">*</span></label>
                    <select id="field-status" name="status" required class="w-full rounded-md border border-outline-variant bg-surface px-3.5 py-2.5 text-sm">
                        <option value="draft" @selected(old('status', $news->status ?? 'draft') === 'draft')>Draft</option>
                        <option value="published" @selected(old('status', $news->status) === 'published')>Published</option>
                    </select>
                    @error('status') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                </div>
            </div>

            <x-admin.field name="published_at" label="Tanggal Terbit" type="datetime-local" :value="old('published_at', $news->published_at?->format('Y-m-d\TH:i'))" />
        </div>

        <div class="flex flex-wrap gap-3">
            <button type="submit" class="rounded-md bg-primary text-white px-5 py-2.5 text-sm font-semibold hover:bg-primary-soft">Simpan</button>
            <a href="{{ route('admin.news.index') }}" class="rounded-md border border-outline px-5 py-2.5 text-sm font-semibold hover:bg-surface-muted">Batal</a>
        </div>
    </form>
