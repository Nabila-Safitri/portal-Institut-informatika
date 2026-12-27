<x-layouts.admin :title="'Manajemen User'">
    <x-slot:headerActions>
        <a href="{{ route('admin.users.create') }}" class="inline-flex items-center gap-2 rounded-md bg-primary px-4 py-2.5 text-sm font-semibold text-white hover:bg-primary-soft">+ Tambah User</a>
    </x-slot:headerActions>

    <div class="bg-surface-card rounded-card border border-outline-variant p-4 sm:p-5">
        <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-wrap items-end gap-3">
            <div class="flex-1 min-w-[200px]">
                <label for="q" class="block text-xs font-semibold text-on-surface-variant mb-1">Cari nama atau email</label>
                <input id="q" name="q" value="{{ $search }}" placeholder="Kata kunci..."
                       class="w-full rounded-md border border-outline-variant bg-surface px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-accent">
            </div>
            <button type="submit" class="rounded-md bg-primary-soft text-white px-4 py-2 text-sm font-semibold hover:bg-primary">Cari</button>
            @if ($search !== '')
                <a href="{{ route('admin.users.index') }}" class="text-sm text-accent-dark hover:underline">Reset</a>
            @endif
        </form>

        <div class="mt-5 overflow-x-auto">
            <table class="w-full min-w-[640px] text-left text-sm">
                <thead class="border-b border-outline-variant text-xs uppercase text-on-surface-variant">
                    <tr>
                        <th class="py-3 pr-4 font-semibold">Nama</th>
                        <th class="py-3 pr-4 font-semibold">Email</th>
                        <th class="py-3 pr-4 font-semibold">Role</th>
                        <th class="py-3 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($users as $item)
                        <tr>
                            <td class="py-3 pr-4 font-semibold text-primary">
                                {{ $item->name }}
                                @if ($item->is(auth()->user())) <span class="ml-1 text-xs font-normal text-on-surface-variant">(Anda)</span> @endif
                            </td>
                            <td class="py-3 pr-4">{{ $item->email }}</td>
                            <td class="py-3 pr-4"><span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $item->isAdmin() ? 'bg-primary-container text-primary' : 'bg-accent-container text-on-accent-container' }}">{{ ucfirst($item->role) }}</span></td>
                            <td class="py-3">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.users.edit', $item) }}" class="px-3 py-1.5 rounded-md text-xs font-semibold border border-outline hover:bg-surface-muted">Ubah</a>
                                    @unless ($item->is(auth()->user()))
                                        <x-admin.delete-button :action="route('admin.users.destroy', $item)" />
                                    @endunless
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="py-8 text-center text-on-surface-variant">Belum ada pengguna.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <x-admin.pagination :items="$users" />
    </div>
</x-admin-layout>
