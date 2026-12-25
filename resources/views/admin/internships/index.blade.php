@extends('layouts.admin')

@section('title', 'Lowongan Magang — Portal Admin Politeknik Negeri Banjarmasin')

@section('content')
    <x-admin.page-header
        title="Lowongan Magang"
        description="Kelola lowongan magang dari mitra industri beserta persyaratan dan batas pendaftarannya."
    >
        <x-slot:actions>
            <a href="{{ route('admin.internships.create') }}" class="inline-flex items-center gap-gutter-xs px-gutter-lg py-2.5 rounded-full bg-primary text-on-primary font-label text-label-lg shadow-md hover:bg-primary-hover transition-colors duration-150">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
                Tambah Lowongan
            </a>
        </x-slot:actions>
    </x-admin.page-header>

    <x-admin.search-bar
        :action="route('admin.internships.index')"
        :search="$search"
        placeholder="Cari posisi, lokasi, atau deskripsi..."
    >
        <div class="md:w-48">
            <label for="admin-partner-filter" class="sr-only">Filter mitra</label>
            <select id="admin-partner-filter" name="partner" class="w-full px-gutter-md py-2.5 rounded-full bg-surface-glass/85 border border-surface-glass focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 font-body text-body-md text-on-surface">
                <option value="">Semua mitra</option>
                @foreach ($partners as $partner)
                    <option value="{{ $partner->slug }}" @selected($partnerFilter === $partner->slug)>{{ $partner->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="md:w-40">
            <label for="admin-status-filter" class="sr-only">Filter status</label>
            <select id="admin-status-filter" name="status" class="w-full px-gutter-md py-2.5 rounded-full bg-surface-glass/85 border border-surface-glass focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 font-body text-body-md text-on-surface">
                <option value="">Semua status</option>
                <option value="aktif" @selected($statusFilter === 'aktif')>Aktif</option>
                <option value="ditutup" @selected($statusFilter === 'ditutup')>Ditutup</option>
            </select>
        </div>
    </x-admin.search-bar>

    <section class="rounded-xl bg-surface-glass/75 backdrop-blur-xl border border-surface-glass shadow-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-outline-variant/50">
                        <th class="px-gutter-lg py-gutter-md font-label text-label-md text-on-surface-variant">Posisi</th>
                        <th class="px-gutter-lg py-gutter-md font-label text-label-md text-on-surface-variant">Mitra</th>
                        <th class="px-gutter-lg py-gutter-md font-label text-label-md text-on-surface-variant">Lokasi</th>
                        <th class="px-gutter-lg py-gutter-md font-label text-label-md text-on-surface-variant">Batas Daftar</th>
                        <th class="px-gutter-lg py-gutter-md font-label text-label-md text-on-surface-variant">Kuota</th>
                        <th class="px-gutter-lg py-gutter-md font-label text-label-md text-on-surface-variant">Status</th>
                        <th class="px-gutter-lg py-gutter-md font-label text-label-md text-on-surface-variant text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($internships as $internship)
                        <tr class="border-b border-outline-variant/30 last:border-b-0">
                            <td class="px-gutter-lg py-gutter-md">
                                <p class="font-title text-title-md text-primary">{{ $internship->title }}</p>
                                <p class="font-body text-body-md text-on-surface-variant">{{ $internship->duration }}</p>
                            </td>
                            <td class="px-gutter-lg py-gutter-md font-body text-body-md text-on-surface-variant">{{ $internship->partner?->name ?? '-' }}</td>
                            <td class="px-gutter-lg py-gutter-md font-body text-body-md text-on-surface-variant">{{ $internship->location }}</td>
                            <td class="px-gutter-lg py-gutter-md font-body text-body-md text-on-surface-variant">{{ $internship->deadline?->format('d/m/Y') ?? '-' }}</td>
                            <td class="px-gutter-lg py-gutter-md font-body text-body-md text-on-surface-variant tabular-nums">{{ $internship->quota }}</td>
                            <td class="px-gutter-lg py-gutter-md">
                                @if ($internship->status === 'aktif')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-success/10 text-success border border-success/20 font-label text-label-sm">Aktif</span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-container text-on-surface-variant border border-outline-variant font-label text-label-sm">Ditutup</span>
                                @endif
                            </td>
                            <td class="px-gutter-lg py-gutter-md">
                                <div class="flex items-center justify-end gap-gutter-xs">
                                    <a href="{{ route('admin.internships.edit', $internship) }}" class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-primary-container text-on-primary-container hover:opacity-90 transition-opacity duration-150" aria-label="Edit {{ $internship->title }}">
                                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">edit</span>
                                    </a>
                                    <form method="POST" action="{{ route('admin.internships.destroy', $internship) }}" onsubmit="return confirm('Hapus lowongan magang ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-error/10 text-error hover:bg-error/20 transition-colors duration-150" aria-label="Hapus {{ $internship->title }}">
                                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">delete</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-gutter-lg py-gutter-xl text-center font-body text-body-md text-on-surface-variant">Belum ada lowongan magang.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <x-admin.pagination :paginator="$internships" />
@endsection
