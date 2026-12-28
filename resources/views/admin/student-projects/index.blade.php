<x-layouts.admin :title="'Proyek Mahasiswa'">
    <x-slot:headerActions>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.student-projects.trash') }}" class="inline-flex items-center gap-1.5 rounded-md border border-outline px-4 py-2.5 text-sm font-semibold text-on-surface hover:bg-surface-muted">Sampah</a>
            <a href="{{ route('admin.student-projects.create') }}" class="inline-flex items-center gap-2 rounded-md bg-primary px-4 py-2.5 text-sm font-semibold text-white hover:bg-primary-soft">+ Tambah Proyek</a>
        </div>
    </x-slot:headerActions>

    <div class="bg-surface-card rounded-card border border-outline-variant p-4 sm:p-5">
        <form method="GET" action="{{ route('admin.student-projects.index') }}" class="flex flex-wrap items-end gap-3">
            <div class="flex-1 min-w-[200px]">
                <label for="q" class="block text-xs font-semibold text-on-surface-variant mb-1">Cari judul, mahasiswa, atau slug</label>
                <input id="q" name="q" value="{{ $search }}" placeholder="Kata kunci..."
                       class="w-full rounded-md border border-outline-variant bg-surface px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-accent">
            </div>
            <button type="submit" class="rounded-md bg-primary-soft text-white px-4 py-2 text-sm font-semibold hover:bg-primary">Cari</button>
            @if ($search !== '')
                <a href="{{ route('admin.student-projects.index') }}" class="text-sm text-accent-dark hover:underline">Reset</a>
            @endif
        </form>

        <div class="mt-5 overflow-x-auto">
            <table class="w-full min-w-[760px] text-left text-sm">
                <thead class="border-b border-outline-variant text-xs uppercase text-on-surface-variant">
                    <tr>
                        <th class="py-3 pr-4 font-semibold">Judul Proyek</th>
                        <th class="py-3 pr-4 font-semibold">Mahasiswa / Tim</th>
                        <th class="py-3 pr-4 font-semibold">Tag</th>
                        <th class="py-3 pr-4 font-semibold">Status</th>
                        <th class="py-3 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($projects as $item)
                        <tr>
                            <td class="py-3 pr-4">
                                <a href="{{ route('admin.student-projects.edit', $item) }}" class="font-semibold text-primary hover:text-accent-dark">{{ $item->title }}</a>
                                <p class="text-xs text-on-surface-variant">{{ $item->slug }}</p>
                            </td>
                            <td class="py-3 pr-4">{{ $item->student_name }}</td>
                            <td class="py-3 pr-4">
                                <div class="flex flex-wrap gap-1">
                                    @forelse ($item->tags as $tag)
                                        <span class="px-2 py-0.5 rounded-full bg-accent-container text-on-accent-container text-xs">{{ $tag->name }}</span>
                                    @empty
                                        <span class="text-on-surface-variant">—</span>
                                    @endforelse
                                </div>
                            </td>
                            <td class="py-3 pr-4"><span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $item->status === 'published' ? 'bg-emerald-50 text-emerald-800' : 'bg-amber-50 text-amber-800' }}">{{ ucfirst($item->status) }}</span></td>
                            <td class="py-3">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.student-projects.edit', $item) }}" class="px-3 py-1.5 rounded-md text-xs font-semibold border border-outline hover:bg-surface-muted">Ubah</a>
                                    <x-admin.delete-button :action="route('admin.student-projects.destroy', $item)" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-8 text-center text-on-surface-variant">Belum ada proyek mahasiswa.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <x-admin.pagination :items="$projects" />
    </div>
</x-admin-layout>
