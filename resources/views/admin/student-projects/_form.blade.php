@php
    $isEdit = $project->exists;
    $formAction = $isEdit ? route('admin.student-projects.update', $project) : route('admin.student-projects.store');
    $selectedTags = old('tags', $isEdit ? $project->tags->pluck('id')->all() : []);
@endphp
<form method="POST" action="{{ $formAction }}" enctype="multipart/form-data" class="max-w-4xl space-y-5" x-data="{ slug: '{{ old('slug', $project->slug) }}', makeSlug(value) { this.slug = value.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, ''); } }">
    @csrf
    @if ($isEdit) @method('PUT') @endif

    <div class="bg-surface-card rounded-card border border-outline-variant p-5 sm:p-6 space-y-5">
        <x-admin.field name="title" label="Judul Proyek" :required="true" :value="old('title', $project->title)" x-on:input="makeSlug($event.target.value)" />

        <div>
            <label for="field-slug" class="block text-sm font-semibold mb-1.5">Slug <span class="text-error">*</span></label>
            <input id="field-slug" name="slug" x-model="slug" value="{{ old('slug', $project->slug) }}" required
                   class="w-full rounded-md border {{ $errors->has('slug') ? 'border-error' : 'border-outline-variant' }} bg-surface px-3.5 py-2.5 text-sm font-mono focus:outline-none focus:ring-2 focus:ring-accent">
            @error('slug') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
            <x-admin.field name="student_name" label="Nama Mahasiswa / Tim" :required="true" :value="old('student_name', $project->student_name)" />
            <x-admin.field name="student_year" label="Angkatan / Tahun" :value="old('student_year', $project->student_year)" placeholder="2026" />
            <div>
                <label for="field-study_program_id" class="block text-sm font-semibold mb-1.5">Program Studi</label>
                <select id="field-study_program_id" name="study_program_id" class="w-full rounded-md border border-outline-variant bg-surface px-3.5 py-2.5 text-sm">
                    <option value="">— Tidak ada —</option>
                    @foreach ($studyPrograms as $program)
                        <option value="{{ $program->id }}" @selected(old('study_program_id', $project->study_program_id) == $program->id)>{{ $program->degree }} {{ $program->name }}</option>
                    @endforeach
                </select>
                @error('study_program_id') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
            </div>
        </div>

        <x-admin.field name="summary" label="Ringkasan" :value="old('summary', $project->summary)" />

        <div>
            <label for="field-description" class="block text-sm font-semibold mb-1.5">Deskripsi Lengkap <span class="text-error">*</span></label>
            <textarea id="field-description" name="description" rows="8" required
                      class="w-full rounded-md border {{ $errors->has('description') ? 'border-error' : 'border-outline-variant' }} bg-surface px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-accent">{{ old('description', $project->description) }}</textarea>
            @error('description') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <p class="text-sm font-semibold mb-2">Tag Portofolio</p>
            <div class="flex flex-wrap gap-2">
                @foreach ($tags as $tag)
                    <label class="inline-flex items-center gap-2 rounded-full border border-outline-variant bg-surface px-3 py-1.5 text-xs cursor-pointer hover:border-accent">
                        <input type="checkbox" name="tags[]" value="{{ $tag->id }}" @checked(in_array($tag->id, $selectedTags)) class="rounded border-outline text-primary focus:ring-accent">
                        <span>{{ $tag->name }}</span>
                    </label>
                @endforeach
            </div>
            @error('tags') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
            @error('tags.*') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label for="field-thumbnail" class="block text-sm font-semibold mb-1.5">Thumbnail</label>
                <input id="field-thumbnail" name="thumbnail" type="file" accept=".jpg,.jpeg,.png,.webp"
                       class="w-full rounded-md border {{ $errors->has('thumbnail') ? 'border-error' : 'border-outline-variant' }} bg-surface px-3 py-2 text-sm">
                <p class="mt-1 text-xs text-on-surface-variant">jpg, jpeg, png, webp · maksimal 2 MB</p>
                @error('thumbnail') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                <img src="{{ image_url(old('thumbnail', $project->thumbnail)) }}" alt="Pratinjau thumbnail" class="mt-3 aspect-video w-full max-w-xs rounded-md border border-outline-variant bg-surface object-cover">
                @if ($project->thumbnail)
                    <label class="mt-2 inline-flex items-center gap-2 text-xs text-on-surface-variant">
                        <input type="checkbox" name="remove_thumbnail" value="1"> Hapus gambar saat ini
                    </label>
                @endif
            </div>

            <div>
                <label for="field-status" class="block text-sm font-semibold mb-1.5">Status <span class="text-error">*</span></label>
                <select id="field-status" name="status" required class="w-full rounded-md border border-outline-variant bg-surface px-3.5 py-2.5 text-sm">
                    <option value="draft" @selected(old('status', $project->status ?? 'draft') === 'draft')>Draft</option>
                    <option value="published" @selected(old('status', $project->status) === 'published')>Published</option>
                </select>
                @error('status') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <x-admin.field name="demo_url" label="URL Demo" type="url" :value="old('demo_url', $project->demo_url)" placeholder="https://..." />
            <x-admin.field name="repo_url" label="URL Repository" type="url" :value="old('repo_url', $project->repo_url)" placeholder="https://..." />
        </div>

        <x-admin.field name="published_at" label="Tanggal Terbit" type="datetime-local" :value="old('published_at', $project->published_at?->format('Y-m-d\TH:i'))" />

        <label class="inline-flex items-center gap-2 text-sm">
            <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $project->is_featured)) class="rounded border-outline text-primary focus:ring-accent">
            <span>Tampilkan di sorotan beranda</span>
        </label>
    </div>

    <div class="flex flex-wrap gap-3">
        <button type="submit" class="rounded-md bg-primary text-white px-5 py-2.5 text-sm font-semibold hover:bg-primary-soft">Simpan</button>
        <a href="{{ route('admin.student-projects.index') }}" class="rounded-md border border-outline px-5 py-2.5 text-sm font-semibold hover:bg-surface-muted">Batal</a>
    </div>
</form>
