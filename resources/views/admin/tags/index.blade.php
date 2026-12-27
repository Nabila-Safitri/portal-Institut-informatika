<x-layouts.admin :title="'Tag Portofolio'">
    <x-slot:headerActions>
        <a href="{{ route('admin.tags.create') }}" class="inline-flex items-center gap-2 rounded-md bg-primary px-4 py-2.5 text-sm font-semibold text-white hover:bg-primary-soft">+ Tambah Tag</a>
    </x-slot:headerActions>

    <div class="bg-surface-card rounded-card border border-outline-variant p-4 sm:p-5">
        <form method="GET" action="{{ route('admin.tags.index') }}" class="flex flex-wrap items-end gap-3">
            <div class="flex-1 min-w-[200px]">
                <label for="q" class="block text-xs font-semibold text-on-surface-variant mb-1">Cari nama atau slug</label>
                <input id="q" name="q" value="{{ $search }}" placeholder="Kata kunci..."
                       class="w-full rounded-md border border-outline-variant bg-surface px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-accent">
            </div>
            <button type="submit" class="rounded-md bg-primary-soft text-white px-4 py-2 text-sm font-semibold hover:bg-primary">Cari</button>
            @if ($search !== '')
                <a href="{{ route('admin.tags.index') }}" class="text-sm text-accent-dark hover:underline">Reset</a>
            @endif
        </form>

        <div class="mt-5 overflow-x-auto">
            <table class="w-full min-w-[520px] text-left text-sm">
                <thead class="border-b border-outline-variant text-xs uppercase text-on-surface-variant">
                    <tr>
                        <th class="py-3 pr-4 font-semibold">Nama Tag</th>
                        <th class="py-3 pr-4 font-semibold">Slug</th>
                        <th class="py-3 pr-4 font-semibold">Jumlah Proyek</th>
                        <th class="py-3 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($tags as $item)
                        <tr>
                            <td class="py-3 pr-4 font-semibold text-primary">{{ $item->name }}</td>
                            <td class="py-3 pr-4 font-mono text-xs text-on-surface-variant">{{ $item->slug }}</td>
                            <td class="py-3 pr-4">{{ $item->student_projects_count }}</td>
                            <td class="py-3">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.tags.edit', $item) }}" class="px-3 py-1.5 rounded-md text-xs font-semibold border border-outline hover:bg-surface-muted">Ubah</a>
                                    <x-admin.delete-button :action="route('admin.tags.destroy', $item)" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="py-8 text-center text-on-surface-variant">Belum ada tag.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <x-admin.pagination :items="$tags" />
    </div>
</x-admin-layout>
