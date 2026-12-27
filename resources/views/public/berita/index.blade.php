<x-layouts.public title="Berita & Kegiatan">
    <x-page-header
        title="Berita & Kegiatan"
        subtitle="Informasi terkini seputar prestasi mahasiswa, kegiatan akademik, riset, dan kemitraan Institut Informatika."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Berita'],
        ]"
    />

    <section class="py-12 sm:py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @if ($newsList->isNotEmpty())
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($newsList as $news)
                        <x-news-card :news="$news" />
                    @endforeach
                </div>

                @if ($newsList->hasPages())
                    <div class="mt-10 border-t border-outline-variant pt-8">
                        {{ $newsList->links('components.pagination') }}
                    </div>
                @endif
            @else
                <x-empty-state title="Belum ada berita" message="Berita yang sudah diterbitkan akan muncul di halaman ini." />
            @endif
        </div>
    </section>
</x-layouts.public>
