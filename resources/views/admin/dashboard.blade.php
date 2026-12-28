<x-layouts.admin :title="'Dashboard'">
    <div class="mb-6 rounded-card bg-primary text-on-primary p-6 bg-tech-grid">
        <p class="text-xs uppercase tracking-wider text-accent-bright font-semibold">Panel Pengelola</p>
        <h2 class="mt-1 text-2xl font-bold">Selamat datang, {{ auth()->user()->name }}</h2>
        <p class="mt-1 text-sm text-primary-container">Ringkasan konten yang dapat Anda kelola sesuai peran {{ ucfirst(auth()->user()->role) }}.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach ($stats as $item)
            <a href="{{ $item['route'] }}" class="bg-surface-card rounded-card border border-outline-variant p-5 hover:border-accent transition-colors">
                <div class="flex items-center justify-between gap-3">
                    <span class="w-11 h-11 rounded-lg flex items-center justify-center {{ $item['tone'] }}"><x-icon :name="$item['icon']" class="h-6 w-6" /></span>
                    <span class="font-serif text-3xl font-extrabold text-primary">{{ $item['count'] }}</span>
                </div>
                <p class="mt-3 text-sm font-semibold text-on-surface">{{ $item['label'] }}</p>
            </a>
        @endforeach
    </div>

    <div class="mt-8 grid grid-cols-1 lg:grid-cols-2 gap-6">
        <section class="bg-surface-card rounded-card border border-outline-variant p-5">
            <div class="flex items-center justify-between gap-2 mb-3">
                <h3 class="font-bold text-primary">Berita Terbaru</h3>
                <a href="{{ route('admin.news.index') }}" class="text-sm text-accent-dark hover:underline">Lihat semua</a>
            </div>
            <ul class="divide-y divide-outline-variant text-sm">
                @forelse ($recentNews as $item)
                    <li class="py-2.5 flex items-start justify-between gap-3">
                        <a href="{{ route('admin.news.edit', $item) }}" class="font-medium hover:text-accent-dark truncate">{{ $item->title }}</a>
                        <span class="shrink-0 text-xs px-2 py-0.5 rounded-full {{ $item->status === 'published' ? 'bg-emerald-50 text-emerald-800' : 'bg-amber-50 text-amber-800' }}">{{ ucfirst($item->status) }}</span>
                    </li>
                @empty
                    <li class="py-3 text-on-surface-variant">Belum ada berita.</li>
                @endforelse
            </ul>
        </section>

        <section class="bg-surface-card rounded-card border border-outline-variant p-5">
            <div class="flex items-center justify-between gap-2 mb-3">
                <h3 class="font-bold text-primary">Proyek Mahasiswa Terbaru</h3>
                <a href="{{ route('admin.student-projects.index') }}" class="text-sm text-accent-dark hover:underline">Lihat semua</a>
            </div>
            <ul class="divide-y divide-outline-variant text-sm">
                @forelse ($recentProjects as $item)
                    <li class="py-2.5 flex items-start justify-between gap-3">
                        <a href="{{ route('admin.student-projects.edit', $item) }}" class="font-medium hover:text-accent-dark truncate">{{ $item->title }}</a>
                        <span class="shrink-0 text-xs px-2 py-0.5 rounded-full {{ $item->status === 'published' ? 'bg-emerald-50 text-emerald-800' : 'bg-amber-50 text-amber-800' }}">{{ ucfirst($item->status) }}</span>
                    </li>
                @empty
                    <li class="py-3 text-on-surface-variant">Belum ada proyek.</li>
                @endforelse
            </ul>
        </section>
    </div>
</x-admin-layout>
