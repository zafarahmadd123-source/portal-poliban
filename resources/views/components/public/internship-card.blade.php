@props(['internship'])

<article data-scroll-item class="liquid-glass p-4 flex flex-col gap-3">
    <header class="flex items-start justify-between gap-3 pb-3 border-b border-white/40">
        <div class="flex items-center gap-3 min-w-0">
            <span class="w-10 h-10 rounded-full bg-primary-container text-on-primary-container flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">factory</span>
            </span>
            <div class="min-w-0">
                <p class="font-label text-label-lg text-primary truncate">{{ $internship['partner']['name'] ?? 'Mitra Industri' }}</p>
                <p class="font-label text-label-sm text-on-surface-variant">{{ $internship['partner']['industry'] ?? 'Mitra Industri' }}</p>
            </div>
        </div>
        <span class="material-symbols-outlined text-title-lg text-secondary shrink-0" aria-hidden="true">workspace_premium</span>
    </header>

    <div class="rounded-2xl border border-white/50 bg-white/45 p-4 flex flex-col gap-3 flex-1">
        <div class="flex items-start justify-between gap-3">
            <h3 class="font-headline text-title-lg text-primary">
                <a href="{{ route('internships.show', $internship['slug']) }}" class="hover:underline decoration-secondary decoration-2 underline-offset-4 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary rounded-sm">
                    {{ $internship['title'] }}
                </a>
            </h3>
            @if ($internship['status'] === 'aktif')
                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-success text-on-success font-label text-label-sm shrink-0">
                    <span class="material-symbols-outlined text-label-md" aria-hidden="true">check_circle</span>
                    Aktif
                </span>
            @else
                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-surface-container text-on-surface-variant border border-outline-variant font-label text-label-sm shrink-0">
                    <span class="material-symbols-outlined text-label-md" aria-hidden="true">block</span>
                    Ditutup
                </span>
            @endif
        </div>

        <p class="font-body text-body-md text-on-surface-variant line-clamp-3">{{ $internship['description'] }}</p>

        <dl class="grid grid-cols-2 gap-3 font-body text-body-md">
            <div class="flex items-start gap-1.5">
                <span class="material-symbols-outlined text-title-md text-primary mt-0.5" aria-hidden="true">location_on</span>
                <div>
                    <dt class="font-label text-label-sm text-outline">Lokasi</dt>
                    <dd class="text-on-surface-variant">{{ $internship['location'] }}</dd>
                </div>
            </div>
            <div class="flex items-start gap-1.5">
                <span class="material-symbols-outlined text-title-md text-primary mt-0.5" aria-hidden="true">schedule</span>
                <div>
                    <dt class="font-label text-label-sm text-outline">Durasi</dt>
                    <dd class="text-on-surface-variant">{{ $internship['duration'] }}</dd>
                </div>
            </div>
            <div class="flex items-start gap-1.5">
                <span class="material-symbols-outlined text-title-md text-primary mt-0.5" aria-hidden="true">event</span>
                <div>
                    <dt class="font-label text-label-sm text-outline">Batas daftar</dt>
                    <dd class="text-on-surface-variant">{{ $internship['deadline'] }}</dd>
                </div>
            </div>
            <div class="flex items-start gap-1.5">
                <span class="material-symbols-outlined text-title-md text-primary mt-0.5" aria-hidden="true">groups</span>
                <div>
                    <dt class="font-label text-label-sm text-outline">Kuota</dt>
                    <dd class="text-on-surface-variant">{{ $internship['quota'] }} mahasiswa</dd>
                </div>
            </div>
        </dl>

        <footer class="mt-auto pt-3 border-t border-white/50 flex items-center justify-between gap-3">
            <span class="font-label text-label-md text-on-surface-variant">{{ $internship['partner']['name'] ?? 'Mitra Industri' }}</span>
            <a href="{{ route('internships.show', $internship['slug']) }}" class="inline-flex items-center gap-1 font-label text-label-md text-primary hover:gap-2 transition-all duration-150" aria-label="Lihat detail lowongan {{ $internship['title'] }}">
                Lihat detail
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
            </a>
        </footer>
    </div>
</article>
