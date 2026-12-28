<x-layouts.admin :title="'Sampah Proyek Mahasiswa'">
    <x-slot:headerActions>
        <a href="{{ route('admin.student-projects.index') }}" class="inline-flex items-center gap-2 rounded-md border border-outline px-4 py-2.5 text-sm font-semibold text-on-surface hover:bg-surface-muted">Kembali ke Proyek</a>
    </x-slot:headerActions>

    <div class="bg-surface-card rounded-card border border-outline-variant p-4 sm:p-5">
        <div class="mt-1 overflow-x-auto">
            <table class="w-full min-w-[760px] text-left text-sm">
                <thead class="border-b border-outline-variant text-xs uppercase text-on-surface-variant">
                    <tr>
                        <th class="py-3 pr-4 font-semibold">Judul Proyek</th>
                        <th class="py-3 pr-4 font-semibold">Mahasiswa / Tim</th>
                        <th class="py-3 pr-4 font-semibold">Tag</th>
                        <th class="py-3 pr-4 font-semibold">Dihapus Pada</th>
                        <th class="py-3 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($projects as $item)
                        <tr>
                            <td class="py-3 pr-4">
                                <p class="font-semibold text-primary">{{ $item->title }}</p>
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
                            <td class="py-3 pr-4 text-on-surface-variant">{{ $item->deleted_at?->translatedFormat('d M Y H:i') }}</td>
                            <td class="py-3">
                                <div class="flex items-center justify-end gap-2">
                                    <form method="POST" action="{{ route('admin.student-projects.restore', $item) }}">
                                        @csrf
                                        <button type="submit" class="px-3 py-1.5 rounded-md text-xs font-semibold border border-outline hover:bg-surface-muted">Pulihkan</button>
                                    </form>
                                    @if (auth()->user()->isAdmin())
                                        <x-admin.delete-button :action="route('admin.student-projects.force-delete', $item)" label="Hapus Permanen" name="proyek ini" />
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-8 text-center text-on-surface-variant">Sampah proyek mahasiswa kosong.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <x-admin.pagination :items="$projects" />
    </div>
</x-layouts.admin>
