<x-layouts.public title="Pengumuman">
    <x-page-header
        title="Pengumuman"
        subtitle="Pemberitahuan resmi akademik, kemahasiswaan, beasiswa, dan layanan kampus Institut Informatika."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Pengumuman'],
        ]"
    />

    <section class="py-12 sm:py-16">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
            @if ($announcements->isNotEmpty())
                <div class="space-y-4">
                    @foreach ($announcements as $announcement)
                        <x-announcement-item :announcement="$announcement" />
                    @endforeach
                </div>

                @if ($announcements->hasPages())
                    <div class="mt-10 border-t border-outline-variant pt-8">
                        {{ $announcements->links('components.pagination') }}
                    </div>
                @endif
            @else
                <x-empty-state title="Belum ada pengumuman" message="Pengumuman yang sudah diterbitkan akan muncul di halaman ini." />
            @endif
        </div>
    </section>
</x-layouts.public>
