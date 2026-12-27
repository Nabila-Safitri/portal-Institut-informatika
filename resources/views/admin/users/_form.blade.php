@php
    $isEdit = $user->exists;
    $formAction = $isEdit ? route('admin.users.update', $user) : route('admin.users.store');
@endphp
<form method="POST" action="{{ $formAction }}" class="max-w-2xl space-y-5">
    @csrf
    @if ($isEdit) @method('PUT') @endif

    <div class="bg-surface-card rounded-card border border-outline-variant p-5 sm:p-6 space-y-5">
        <x-admin.field name="name" label="Nama Lengkap" :required="true" :value="old('name', $user->name)" />
        <x-admin.field name="email" label="Email" type="email" :required="true" :value="old('email', $user->email)" />

        <div>
            <label for="field-role" class="block text-sm font-semibold mb-1.5">Role <span class="text-error">*</span></label>
            <select id="field-role" name="role" required class="w-full rounded-md border border-outline-variant bg-surface px-3.5 py-2.5 text-sm">
                <option value="admin" @selected(old('role', $user->role ?? 'editor') === 'admin')>Admin</option>
                <option value="editor" @selected(old('role', $user->role ?? 'editor') === 'editor')>Editor</option>
            </select>
            @error('role') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <x-admin.field name="password" label="{{ $isEdit ? 'Kata Sandi Baru (opsional)' : 'Kata Sandi' }}" type="password" :required="!$isEdit" hint="Minimal 8 karakter." />
            <x-admin.field name="password_confirmation" label="Konfirmasi Kata Sandi" type="password" :required="!$isEdit" />
        </div>
    </div>

    <div class="flex flex-wrap gap-3">
        <button type="submit" class="rounded-md bg-primary text-white px-5 py-2.5 text-sm font-semibold hover:bg-primary-soft">Simpan</button>
        <a href="{{ route('admin.users.index') }}" class="rounded-md border border-outline px-5 py-2.5 text-sm font-semibold hover:bg-surface-muted">Batal</a>
    </div>
</form>
