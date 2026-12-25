@extends('layouts.admin')

@section('title', 'Hero Slider — Portal Admin Politeknik Negeri Banjarmasin')

@section('content')
    <x-admin.page-header
        title="Hero Slider"
        description="Kelola slide utama yang tampil pada bagian hero di beranda portal."
    >
        <x-slot:actions>
            <a href="{{ route('admin.hero-slides.create') }}" class="inline-flex items-center gap-gutter-xs px-gutter-lg py-2.5 rounded-full bg-primary text-on-primary font-label text-label-lg shadow-md hover:bg-primary-hover transition-colors duration-150">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
                Tambah Slide
            </a>
        </x-slot:actions>
    </x-admin.page-header>

    <x-admin.search-bar
        :action="route('admin.hero-slides.index')"
        :search="$search"
        placeholder="Cari judul atau subtitle slide..."
    />

    <section class="rounded-xl bg-surface-glass/75 backdrop-blur-xl border border-surface-glass shadow-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-outline-variant/50">
                        <th class="px-gutter-lg py-gutter-md font-label text-label-md text-on-surface-variant">Slide</th>
                        <th class="px-gutter-lg py-gutter-md font-label text-label-md text-on-surface-variant">Badge</th>
                        <th class="px-gutter-lg py-gutter-md font-label text-label-md text-on-surface-variant">Urutan</th>
                        <th class="px-gutter-lg py-gutter-md font-label text-label-md text-on-surface-variant">Status</th>
                        <th class="px-gutter-lg py-gutter-md font-label text-label-md text-on-surface-variant text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($slides as $slide)
                        <tr class="border-b border-outline-variant/30 last:border-b-0">
                            <td class="px-gutter-lg py-gutter-md">
                                <div class="flex items-center gap-gutter-sm">
                                    <img src="{{ \App\Support\MediaStorage::url($slide->image) }}" alt="{{ $slide->title }}" class="w-24 h-14 rounded-md object-cover border border-surface-glass shadow-sm shrink-0">
                                    <div>
                                        <p class="font-title text-title-md text-primary">{{ $slide->title }}</p>
                                        <p class="font-body text-body-md text-on-surface-variant">{{ \Illuminate\Support\Str::limit($slide->subtitle, 80) }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-gutter-lg py-gutter-md font-body text-body-md text-on-surface-variant">{{ $slide->badge ?: '-' }}</td>
                            <td class="px-gutter-lg py-gutter-md font-body text-body-md text-on-surface-variant tabular-nums">{{ $slide->sort_order }}</td>
                            <td class="px-gutter-lg py-gutter-md">
                                @if ($slide->is_active)
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-success/10 text-success border border-success/20 font-label text-label-sm">Aktif</span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-container text-on-surface-variant border border-outline-variant font-label text-label-sm">Nonaktif</span>
                                @endif
                            </td>
                            <td class="px-gutter-lg py-gutter-md">
                                <div class="flex items-center justify-end gap-gutter-xs">
                                    <a href="{{ route('admin.hero-slides.edit', $slide) }}" class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-primary-container text-on-primary-container hover:opacity-90 transition-opacity duration-150" aria-label="Edit slide {{ $slide->title }}">
                                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">edit</span>
                                    </a>
                                    <form method="POST" action="{{ route('admin.hero-slides.destroy', $slide) }}" onsubmit="return confirm('Hapus slide ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-error/10 text-error hover:bg-error/20 transition-colors duration-150" aria-label="Hapus slide {{ $slide->title }}">
                                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">delete</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-gutter-lg py-gutter-xl text-center font-body text-body-md text-on-surface-variant">Belum ada slide.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <x-admin.pagination :paginator="$slides" />
@endsection
