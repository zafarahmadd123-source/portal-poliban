@extends('layouts.admin')

@section('title', 'Testimoni — Portal Admin Politeknik Negeri Banjarmasin')

@section('content')
    <x-admin.page-header
        title="Testimoni"
        description="Kelola testimoni alumni yang tampil di beranda portal."
    >
        <x-slot:actions>
            <a href="{{ route('admin.testimonials.create') }}" class="inline-flex items-center gap-gutter-xs px-gutter-lg py-2.5 rounded-full bg-primary text-on-primary font-label text-label-lg shadow-md hover:bg-primary-hover transition-colors duration-150">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
                Tambah Testimoni
            </a>
        </x-slot:actions>
    </x-admin.page-header>

    <x-admin.search-bar
        :action="route('admin.testimonials.index')"
        :search="$search"
        placeholder="Cari nama, program, atau peran alumni..."
    />

    <section class="rounded-xl bg-surface-glass/75 backdrop-blur-xl border border-surface-glass shadow-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-outline-variant/50">
                        <th class="px-gutter-lg py-gutter-md font-label text-label-md text-on-surface-variant">Alumni</th>
                        <th class="px-gutter-lg py-gutter-md font-label text-label-md text-on-surface-variant">Program</th>
                        <th class="px-gutter-lg py-gutter-md font-label text-label-md text-on-surface-variant">Pekerjaan</th>
                        <th class="px-gutter-lg py-gutter-md font-label text-label-md text-on-surface-variant">Urutan</th>
                        <th class="px-gutter-lg py-gutter-md font-label text-label-md text-on-surface-variant">Status</th>
                        <th class="px-gutter-lg py-gutter-md font-label text-label-md text-on-surface-variant text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($testimonials as $testimonial)
                        <tr class="border-b border-outline-variant/30 last:border-b-0">
                            <td class="px-gutter-lg py-gutter-md">
                                <div class="flex items-center gap-gutter-sm">
                                    @if ($testimonial->photo)
                                        <img src="{{ \App\Support\MediaStorage::url($testimonial->photo) }}" alt="{{ $testimonial->name }}" class="w-10 h-10 rounded-full object-cover border border-surface-glass shrink-0">
                                    @else
                                        <span class="w-10 h-10 rounded-full bg-primary-container text-on-primary-container font-headline text-title-md flex items-center justify-center shrink-0" aria-hidden="true">{{ mb_substr($testimonial->name, 0, 1) }}</span>
                                    @endif
                                    <div>
                                        <p class="font-title text-title-md text-primary">{{ $testimonial->name }}</p>
                                        <p class="font-body text-body-md text-on-surface-variant">{{ \Illuminate\Support\Str::limit($testimonial->quote, 70) }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-gutter-lg py-gutter-md font-body text-body-md text-on-surface-variant">{{ $testimonial->program ?: '-' }}</td>
                            <td class="px-gutter-lg py-gutter-md font-body text-body-md text-on-surface-variant">{{ $testimonial->role ?: '-' }}</td>
                            <td class="px-gutter-lg py-gutter-md font-body text-body-md text-on-surface-variant tabular-nums">{{ $testimonial->sort_order }}</td>
                            <td class="px-gutter-lg py-gutter-md">
                                @if ($testimonial->is_active)
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-success/10 text-success border border-success/20 font-label text-label-sm">Aktif</span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-container text-on-surface-variant border border-outline-variant font-label text-label-sm">Nonaktif</span>
                                @endif
                            </td>
                            <td class="px-gutter-lg py-gutter-md">
                                <div class="flex items-center justify-end gap-gutter-xs">
                                    <a href="{{ route('admin.testimonials.edit', $testimonial) }}" class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-primary-container text-on-primary-container hover:opacity-90 transition-opacity duration-150" aria-label="Edit testimoni {{ $testimonial->name }}">
                                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">edit</span>
                                    </a>
                                    <form method="POST" action="{{ route('admin.testimonials.destroy', $testimonial) }}" onsubmit="return confirm('Hapus testimoni ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-error/10 text-error hover:bg-error/20 transition-colors duration-150" aria-label="Hapus testimoni {{ $testimonial->name }}">
                                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">delete</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-gutter-lg py-gutter-xl text-center font-body text-body-md text-on-surface-variant">Belum ada testimoni.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <x-admin.pagination :paginator="$testimonials" />
@endsection
