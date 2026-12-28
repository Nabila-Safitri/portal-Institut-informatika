@php
    $isEdit = $studyProgram->exists;
    $formAction = $isEdit ? route('admin.study-programs.update', $studyProgram) : route('admin.study-programs.store');
@endphp
<form method="POST" action="{{ $formAction }}" enctype="multipart/form-data" class="max-w-4xl space-y-5" x-data="{ slug: '{{ old('slug', $studyProgram->slug) }}', makeSlug(value) { this.slug = value.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, ''); } }">
    @csrf
    @if ($isEdit) @method('PUT') @endif

    <div class="bg-surface-card rounded-card border border-outline-variant p-5 sm:p-6 space-y-5">
        <x-admin.field name="name" label="Nama Program Studi" :required="true" :value="old('name', $studyProgram->name)" x-on:input="makeSlug($event.target.value)" />

        <div>
            <label for="field-slug" class="block text-sm font-semibold mb-1.5">Slug <span class="text-error">*</span></label>
            <input id="field-slug" name="slug" x-model="slug" value="{{ old('slug', $studyProgram->slug) }}" required
                   class="w-full rounded-md border {{ $errors->has('slug') ? 'border-error' : 'border-outline-variant' }} bg-surface px-3.5 py-2.5 text-sm font-mono focus:outline-none focus:ring-2 focus:ring-accent">
            @error('slug') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
            <div>
                <label for="field-degree" class="block text-sm font-semibold mb-1.5">Jenjang <span class="text-error">*</span></label>
                <select id="field-degree" name="degree" required class="w-full rounded-md border border-outline-variant bg-surface px-3.5 py-2.5 text-sm">
                    @foreach (['D3', 'D4', 'S1', 'S2'] as $degree)
                        <option value="{{ $degree }}" @selected(old('degree', $studyProgram->degree ?? 'S1') === $degree)>{{ $degree }}</option>
                    @endforeach
                </select>
                @error('degree') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
            </div>
            <x-admin.field name="accreditation" label="Akreditasi" :value="old('accreditation', $studyProgram->accreditation)" placeholder="Unggul" />
            <x-admin.field name="sort_order" label="Urutan Tampil" type="number" :required="true" :value="old('sort_order', $studyProgram->sort_order ?? 0)" />
        </div>

        <x-admin.field name="summary" label="Ringkasan" :value="old('summary', $studyProgram->summary)" />

        <div>
            <label for="field-description" class="block text-sm font-semibold mb-1.5">Deskripsi Lengkap <span class="text-error">*</span></label>
            <textarea id="field-description" name="description" rows="7" required
                      class="w-full rounded-md border {{ $errors->has('description') ? 'border-error' : 'border-outline-variant' }} bg-surface px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-accent">{{ old('description', $studyProgram->description) }}</textarea>
            @error('description') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="field-image" class="block text-sm font-semibold mb-1.5">Gambar</label>
            <input id="field-image" name="image" type="file" accept=".jpg,.jpeg,.png,.webp"
                   class="w-full rounded-md border {{ $errors->has('image') ? 'border-error' : 'border-outline-variant' }} bg-surface px-3 py-2 text-sm">
            <p class="mt-1 text-xs text-on-surface-variant">jpg, jpeg, png, webp · maksimal 2 MB</p>
            @error('image') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
            <img src="{{ image_url(old('image', $studyProgram->image)) }}" alt="Pratinjau gambar" class="mt-3 aspect-video w-full max-w-xs rounded-md border border-outline-variant bg-surface object-cover">
            @if ($studyProgram->image)
                <label class="mt-2 inline-flex items-center gap-2 text-xs text-on-surface-variant">
                    <input type="checkbox" name="remove_image" value="1"> Hapus gambar saat ini
                </label>
            @endif
        </div>

        <label class="inline-flex items-center gap-2 text-sm">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $studyProgram->exists ? $studyProgram->is_active : true)) class="rounded border-outline text-primary focus:ring-accent">
            <span>Aktif tampil di situs publik</span>
        </label>
    </div>

    <div class="flex flex-wrap gap-3">
        <button type="submit" class="rounded-md bg-primary text-white px-5 py-2.5 text-sm font-semibold hover:bg-primary-soft">Simpan</button>
        <a href="{{ route('admin.study-programs.index') }}" class="rounded-md border border-outline px-5 py-2.5 text-sm font-semibold hover:bg-surface-muted">Batal</a>
    </div>
</form>
