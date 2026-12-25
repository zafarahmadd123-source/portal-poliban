@props(['internship'])

<article class="h-full p-gutter-lg rounded-lg bg-surface-glass/75 backdrop-blur-xl border border-surface-glass shadow-lg hover:shadow-xl hover:-translate-y-0.5 transition-transform duration-150 ease-out flex flex-col gap-gutter-md">
    <header class="flex items-start justify-between gap-gutter-sm">
        <div>
            <p class="font-label text-label-md text-on-surface-variant">{{ $internship['partner']['name'] ?? 'Mitra Industri' }}</p>
            <h3 class="mt-0.5 font-headline text-title-lg text-primary">
                <a href="{{ route('internships.show', $internship['slug']) }}" class="hover:underline decoration-secondary decoration-2 underline-offset-4 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary rounded-sm">
                    {{ $internship['title'] }}
                </a>
            </h3>
        </div>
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
    </header>

    <p class="font-body text-body-md text-on-surface-variant line-clamp-3">{{ $internship['description'] }}</p>

    <dl class="grid grid-cols-2 gap-gutter-sm font-body text-body-md">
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

    <footer class="mt-auto pt-gutter-sm border-t border-outline-variant/50 flex items-center justify-between gap-gutter-sm">
        <span class="font-label text-label-md text-on-surface-variant">{{ $internship['partner']['industry'] ?? 'Mitra Industri' }}</span>
        <a href="{{ route('internships.show', $internship['slug']) }}" class="inline-flex items-center gap-1 font-label text-label-md text-primary hover:gap-2 transition-all duration-150" aria-label="Lihat detail lowongan {{ $internship['title'] }}">
            Lihat detail
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
        </a>
    </footer>
</article>
