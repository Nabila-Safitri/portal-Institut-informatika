<x-layouts.admin :title="'Program Studi'">
    <x-slot:headerActions>
        <a href="{{ route('admin.study-programs.create') }}" class="inline-flex items-center gap-2 rounded-md bg-primary px-4 py-2.5 text-sm font-semibold text-white hover:bg-primary-soft">+ Tambah Program Studi</a>
    </x-slot:headerActions>

    <div class="bg-surface-card rounded-card border border-outline-variant p-4 sm:p-5">
        <form method="GET" action="{{ route('admin.study-programs.index') }}" class="flex flex-wrap items-end gap-3">
            <div class="flex-1 min-w-[200px]">
                <label for="q" class="block text-xs font-semibold text-on-surface-variant mb-1">Cari nama atau slug</label>
                <input id="q" name="q" value="{{ $search }}" placeholder="Kata kunci..."
                       class="w-full rounded-md border border-outline-variant bg-surface px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-accent">
            </div>
            <button type="submit" class="rounded-md bg-primary-soft text-white px-4 py-2 text-sm font-semibold hover:bg-primary">Cari</button>
            @if ($search !== '')
                <a href="{{ route('admin.study-programs.index') }}" class="text-sm text-accent-dark hover:underline">Reset</a>
            @endif
        </form>

        <div class="mt-5 overflow-x-auto">
            <table class="w-full min-w-[680px] text-left text-sm">
                <thead class="border-b border-outline-variant text-xs uppercase text-on-surface-variant">
                    <tr>
                        <th class="py-3 pr-4 font-semibold">Nama</th>
                        <th class="py-3 pr-4 font-semibold">Jenjang</th>
                        <th class="py-3 pr-4 font-semibold">Urutan</th>
                        <th class="py-3 pr-4 font-semibold">Proyek</th>
                        <th class="py-3 pr-4 font-semibold">Status</th>
                        <th class="py-3 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($studyPrograms as $item)
                        <tr>
                            <td class="py-3 pr-4">
                                <a href="{{ route('admin.study-programs.edit', $item) }}" class="font-semibold text-primary hover:text-accent-dark">{{ $item->name }}</a>
                                <p class="text-xs text-on-surface-variant">{{ $item->slug }}</p>
                            </td>
                            <td class="py-3 pr-4">{{ $item->degree }}</td>
                            <td class="py-3 pr-4">{{ $item->sort_order }}</td>
                            <td class="py-3 pr-4">{{ $item->student_projects_count }}</td>
                            <td class="py-3 pr-4"><span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $item->is_active ? 'bg-emerald-50 text-emerald-800' : 'bg-slate-100 text-slate-700' }}">{{ $item->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                            <td class="py-3">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.study-programs.edit', $item) }}" class="px-3 py-1.5 rounded-md text-xs font-semibold border border-outline hover:bg-surface-muted">Ubah</a>
                                    <x-admin.delete-button :action="route('admin.study-programs.destroy', $item)" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-8 text-center text-on-surface-variant">Belum ada program studi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <x-admin.pagination :items="$studyPrograms" />
    </div>
</x-admin-layout>
