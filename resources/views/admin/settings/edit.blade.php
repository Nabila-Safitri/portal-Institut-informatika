@php
    $groupLabels = [
        'hero' => 'Hero Beranda',
        'welcome' => 'Sambutan Pimpinan',
        'vision_mission' => 'Visi & Misi',
        'footer' => 'Footer & Kontak',
        'general' => 'Umum',
    ];
@endphp
<x-layouts.admin :title="'Pengaturan Situs'">
    <form method="POST" action="{{ route('admin.settings.update') }}" class="max-w-4xl space-y-6">
        @csrf
        @method('PUT')

        @foreach ($grouped as $group => $items)
            <section class="bg-surface-card rounded-card border border-outline-variant p-5 sm:p-6 space-y-5">
                <h2 class="text-lg font-bold text-primary">{{ $groupLabels[$group] ?? ucfirst(str_replace('_', ' ', $group)) }}</h2>
                @foreach ($items as $setting)
                    <div>
                        <label for="setting-{{ $setting->key }}" class="block text-sm font-semibold mb-1.5">{{ $setting->key }}</label>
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
                    </div>
                @endforeach
            </section>
        @endforeach

        <div class="flex flex-wrap gap-3">
            <button type="submit" class="rounded-md bg-primary text-white px-5 py-2.5 text-sm font-semibold hover:bg-primary-soft">Simpan Pengaturan</button>
        </div>
    </form>
</x-admin-layout>
