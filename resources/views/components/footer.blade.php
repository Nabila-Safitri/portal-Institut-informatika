@props(['settings' => collect()])

@php
    $siteName = $settings['site_name'] ?? 'Institut Informatika';
    $siteTagline = $settings['site_tagline'] ?? 'Kampus teknologi informasi berfokus pada rekayasa perangkat lunak, kecerdasan buatan, dan inovasi digital.';
    $address = $settings['campus_address'] ?? null;
    $email = $settings['campus_email'] ?? null;
    $phone = $settings['campus_phone'] ?? null;
    $copyright = $settings['footer_copyright'] ?? ('© '.date('Y').' '.$siteName.'. Seluruh hak cipta dilindungi.');

    $safeUrl = static function (?string $url): ?string {
        if (! $url) {
            return null;
        }
        $scheme = parse_url($url, PHP_URL_SCHEME);
        return in_array(strtolower((string) $scheme), ['http', 'https'], true) ? $url : null;
    };

    $instagram = $safeUrl($settings['social_instagram'] ?? null);
    $youtube = $safeUrl($settings['social_youtube'] ?? null);
    $linkedin = $safeUrl($settings['social_linkedin'] ?? null);
@endphp

<footer class="border-t border-primary-soft bg-primary text-on-primary">
    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
        <div class="grid grid-cols-1 gap-10 md:grid-cols-2 lg:grid-cols-12">
            {{-- Identitas Kampus --}}
            <div class="lg:col-span-5">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-accent/15 text-accent-bright ring-1 ring-accent/30">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <polyline points="4 17 10 11 4 5" />
                            <line x1="12" y1="19" x2="20" y2="19" />
                        </svg>
                    </span>
                    <span class="font-serif text-lg font-bold tracking-tight text-white">{{ $siteName }}</span>
                </a>
                <p class="mt-4 max-w-md text-sm leading-relaxed text-slate-300">
                    {{ $siteTagline }}
                </p>

                @if ($instagram || $youtube || $linkedin)
                    <div class="mt-6 flex items-center gap-3">
                        @if ($instagram)
                            <a href="{{ $instagram }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram" class="flex h-9 w-9 items-center justify-center rounded-lg border border-primary-soft bg-primary-soft/40 text-slate-200 transition-colors hover:border-accent hover:text-accent-bright">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect x="2" y="2" width="20" height="20" rx="5" ry="5" />
                                    <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z" />
                                    <line x1="17.5" y1="6.5" x2="17.51" y2="6.5" />
                                </svg>
                            </a>
                        @endif
                        @if ($youtube)
                            <a href="{{ $youtube }}" target="_blank" rel="noopener noreferrer" aria-label="YouTube" class="flex h-9 w-9 items-center justify-center rounded-lg border border-primary-soft bg-primary-soft/40 text-slate-200 transition-colors hover:border-accent hover:text-accent-bright">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 11.75a29 29 0 0 0 .46 5.33A2.78 2.78 0 0 0 3.4 19c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2 29 29 0 0 0 .46-5.25 29 29 0 0 0-.46-5.33z" />
                                    <polygon points="9.75 15.02 15.5 11.75 9.75 8.48 9.75 15.02" />
                                </svg>
                            </a>
                        @endif
                        @if ($linkedin)
                            <a href="{{ $linkedin }}" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn" class="flex h-9 w-9 items-center justify-center rounded-lg border border-primary-soft bg-primary-soft/40 text-slate-200 transition-colors hover:border-accent hover:text-accent-bright">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z" />
                                    <rect x="2" y="9" width="4" height="12" />
                                    <circle cx="4" cy="4" r="2" />
                                </svg>
                            </a>
                        @endif
                    </div>
                @endif
            </div>

            {{-- Tautan Cepat --}}
            <div class="lg:col-span-3">
                <h2 class="text-sm font-bold uppercase tracking-wider text-accent-bright">Tautan Cepat</h2>
                <ul class="mt-4 space-y-2.5 text-sm text-slate-300">
                    <li><a href="{{ route('vision-mission') }}" class="transition-colors hover:text-accent-bright">Visi &amp; Misi</a></li>
                    <li><a href="{{ route('study-programs.index') }}" class="transition-colors hover:text-accent-bright">Program Studi</a></li>
                    <li><a href="{{ route('facilities.index') }}" class="transition-colors hover:text-accent-bright">Fasilitas Kampus</a></li>
                    <li><a href="{{ route('news.index') }}" class="transition-colors hover:text-accent-bright">Berita Terbaru</a></li>
                    <li><a href="{{ route('announcements.index') }}" class="transition-colors hover:text-accent-bright">Pengumuman</a></li>
                    <li><a href="{{ route('portfolio.index') }}" class="transition-colors hover:text-accent-bright">Portofolio Mahasiswa</a></li>
                </ul>
            </div>

            {{-- Kontak --}}
            <div class="lg:col-span-4">
                <h2 class="text-sm font-bold uppercase tracking-wider text-accent-bright">Kontak &amp; Lokasi</h2>
                <ul class="mt-4 space-y-3 text-sm text-slate-300">
                    @if ($address)
                        <li class="flex items-start gap-2.5">
                            <svg class="mt-0.5 h-4 w-4 shrink-0 text-accent" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" />
                                <circle cx="12" cy="10" r="3" />
                            </svg>
                            <span>{{ $address }}</span>
                        </li>
                    @endif
                    @if ($email)
                        <li class="flex items-center gap-2.5">
                            <svg class="h-4 w-4 shrink-0 text-accent" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="2" y="4" width="20" height="16" rx="2" />
                                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                            </svg>
                            <a href="mailto:{{ $email }}" class="break-all transition-colors hover:text-accent-bright">{{ $email }}</a>
                        </li>
                    @endif
                    @if ($phone)
                        <li class="flex items-center gap-2.5">
                            <svg class="h-4 w-4 shrink-0 text-accent" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
                            </svg>
                            <span>{{ $phone }}</span>
                        </li>
                    @endif
                </ul>
            </div>
        </div>

        <div class="mt-10 border-t border-primary-soft pt-6 text-center text-xs text-slate-400 sm:flex sm:items-center sm:justify-between sm:text-left">
            <p>{{ $copyright }}</p>
            <p class="mt-2 font-mono text-[11px] text-slate-400 sm:mt-0">Portal Resmi • Institut Informatika</p>
        </div>
    </div>
</footer>
