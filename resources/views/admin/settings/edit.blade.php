@php
    $groupLabels = [
        'hero' => 'Hero Beranda',
        'welcome' => 'Sambutan Pimpinan',
        'vision_mission' => 'Visi & Misi',
        'footer' => 'Footer & Kontak',
        'general' => 'Umum',
    ];

    $leaderName = (string) ($settings->firstWhere('key', 'welcome_leader_name')?->value ?? 'Pimpinan Institut Informatika');
    $leaderInitials = collect(preg_split('/[\s,]+/', trim($leaderName)))
        ->filter()
        ->reject(fn (string $word): bool => str_contains($word, '.'))
        ->take(2)
        ->map(fn (string $word): string => mb_strtoupper(mb_substr($word, 0, 1)))
        ->implode('');
@endphp
<x-layouts.admin :title="'Pengaturan Situs'">
    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="max-w-4xl space-y-6">
        @csrf
        @method('PUT')

        @foreach ($grouped as $group => $items)
            <section class="bg-surface-card rounded-card border border-outline-variant p-5 sm:p-6 space-y-5">
                <h2 class="text-lg font-bold text-primary">{{ $groupLabels[$group] ?? ucfirst(str_replace('_', ' ', $group)) }}</h2>
                @foreach ($items as $setting)
                    <div>
                        <label for="setting-{{ $setting->key }}" class="block text-sm font-semibold mb-1.5">{{ $setting->key }}</label>
                        @if ($setting->key === 'welcome_leader_photo')
                            <input id="setting-{{ $setting->key }}" name="welcome_leader_photo" type="file" accept=".jpg,.jpeg,.png,.webp"
                                   class="w-full rounded-md border {{ $errors->has('welcome_leader_photo') ? 'border-error' : 'border-outline-variant' }} bg-surface px-3 py-2 text-sm">
                            <p class="mt-1 text-xs text-on-surface-variant">jpg, jpeg, png, webp · maksimal 2 MB</p>
                            @error('welcome_leader_photo') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                            @if ($setting->value)
                                <img src="{{ image_url($setting->value) }}" alt="Pratinjau foto rektor" class="mt-3 aspect-[4/5] w-40 rounded-md border border-outline-variant bg-surface object-cover">
                            @else
                                <div class="mt-3 flex aspect-[4/5] w-40 flex-col items-center justify-center rounded-md border border-outline-variant bg-primary p-4 text-center">
                                    <span class="flex h-14 w-14 items-center justify-center rounded-full border-2 border-accent/60 bg-primary/70 font-serif text-xl font-bold text-accent-bright">{{ $leaderInitials }}</span>
                                </div>
                            @endif
                        @else
                            @if (in_array($setting->type, ['textarea', 'image'], true) || str_contains((string) $setting->value, "\n") || strlen((string) $setting->value) > 120)
                                <textarea id="setting-{{ $setting->key }}" name="settings[{{ $setting->key }}]" rows="{{ $setting->type === 'textarea' ? 5 : 3 }}"
                                          class="w-full rounded-md border {{ $errors->has('settings.'.$setting->key) ? 'border-error' : 'border-outline-variant' }} bg-surface px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-accent">{{ old('settings.'.$setting->key, $setting->value) }}</textarea>
                            @else
                                <input id="setting-{{ $setting->key }}" name="settings[{{ $setting->key }}]" type="text"
                                       value="{{ old('settings.'.$setting->key, $setting->value) }}"
                                       class="w-full rounded-md border {{ $errors->has('settings.'.$setting->key) ? 'border-error' : 'border-outline-variant' }} bg-surface px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-accent">
                            @endif
                            @error('settings.'.$setting->key) <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                            @if ($setting->type === 'image')
                                <img src="{{ image_url(old('settings.'.$setting->key, $setting->value)) }}" alt="Pratinjau {{ $setting->key }}" class="mt-3 aspect-video w-full max-w-xs rounded-md border border-outline-variant bg-surface object-cover">
                            @endif
                        @endif
                    </div>
                @endforeach
            </section>
        @endforeach

        <div class="flex flex-wrap gap-3">
            <button type="submit" class="rounded-md bg-primary text-white px-5 py-2.5 text-sm font-semibold hover:bg-primary-soft">Simpan Pengaturan</button>
        </div>
    </form>
</x-admin-layout>
