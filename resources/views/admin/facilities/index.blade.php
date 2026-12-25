@extends('layouts.admin')

@section('title', 'Fasilitas — Portal Admin Politeknik Negeri Banjarmasin')

@section('content')
    <x-admin.page-header
        title="Fasilitas"
        description="Kelola daftar fasilitas kampus dan layanan mahasiswa."
    >
        <x-slot:actions>
            <a href="{{ route('admin.facilities.create') }}" class="inline-flex items-center gap-gutter-xs px-gutter-lg py-2.5 rounded-full bg-primary text-on-primary font-label text-label-lg shadow-md hover:bg-primary-hover transition-colors duration-150">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
                Tambah Fasilitas
            </a>
        </x-slot:actions>
    </x-admin.page-header>

    <x-admin.search-bar
        :action="route('admin.facilities.index')"
        :search="$search"
        placeholder="Cari nama, kategori, atau lokasi fasilitas..."
    />

    <section class="rounded-xl bg-surface-glass/75 backdrop-blur-xl border border-surface-glass shadow-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-outline-variant/50">
                        <th class="px-gutter-lg py-gutter-md font-label text-label-md text-on-surface-variant">Fasilitas</th>
                        <th class="px-gutter-lg py-gutter-md font-label text-label-md text-on-surface-variant">Kategori</th>
                        <th class="px-gutter-lg py-gutter-md font-label text-label-md text-on-surface-variant">Lokasi</th>
                        <th class="px-gutter-lg py-gutter-md font-label text-label-md text-on-surface-variant">Kapasitas</th>
                        <th class="px-gutter-lg py-gutter-md font-label text-label-md text-on-surface-variant">Status</th>
                        <th class="px-gutter-lg py-gutter-md font-label text-label-md text-on-surface-variant text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($facilities as $facility)
                        <tr class="border-b border-outline-variant/30 last:border-b-0">
                            <td class="px-gutter-lg py-gutter-md">
                                <p class="font-title text-title-md text-primary">{{ $facility->name }}</p>
                                <p class="font-body text-body-md text-on-surface-variant">{{ \Illuminate\Support\Str::limit($facility->description, 80) }}</p>
                            </td>
                            <td class="px-gutter-lg py-gutter-md font-body text-body-md text-on-surface-variant">{{ $facility->category ?: '-' }}</td>
                            <td class="px-gutter-lg py-gutter-md font-body text-body-md text-on-surface-variant">{{ $facility->location ?: '-' }}</td>
                            <td class="px-gutter-lg py-gutter-md font-body text-body-md text-on-surface-variant">{{ $facility->capacity ?: '-' }}</td>
                            <td class="px-gutter-lg py-gutter-md">
                                @if ($facility->is_active)
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-success/10 text-success border border-success/20 font-label text-label-sm">Aktif</span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-container text-on-surface-variant border border-outline-variant font-label text-label-sm">Nonaktif</span>
                                @endif
                            </td>
                            <td class="px-gutter-lg py-gutter-md">
                                <div class="flex items-center justify-end gap-gutter-xs">
                                    <a href="{{ route('admin.facilities.edit', $facility) }}" class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-primary-container text-on-primary-container hover:opacity-90 transition-opacity duration-150" aria-label="Edit {{ $facility->name }}">
                                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">edit</span>
                                    </a>
                                    <form method="POST" action="{{ route('admin.facilities.destroy', $facility) }}" onsubmit="return confirm('Hapus fasilitas ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-error/10 text-error hover:bg-error/20 transition-colors duration-150" aria-label="Hapus {{ $facility->name }}">
                                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">delete</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-gutter-lg py-gutter-xl text-center font-body text-body-md text-on-surface-variant">Belum ada fasilitas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <x-admin.pagination :paginator="$facilities" />
@endsection
