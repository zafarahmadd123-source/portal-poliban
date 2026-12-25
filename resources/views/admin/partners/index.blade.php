@extends('layouts.admin')

@section('title', 'Mitra Industri — Portal Admin Politeknik Negeri Banjarmasin')

@section('content')
    <x-admin.page-header
        title="Mitra Industri"
        description="Kelola data mitra industri, logo, bidang usaha, dan tautan resminya."
    >
        <x-slot:actions>
            <a href="{{ route('admin.partners.create') }}" class="inline-flex items-center gap-gutter-xs px-gutter-lg py-2.5 rounded-full bg-primary text-on-primary font-label text-label-lg shadow-md hover:bg-primary-hover transition-colors duration-150">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">add_business</span>
                Tambah Mitra
            </a>
        </x-slot:actions>
    </x-admin.page-header>

    <x-admin.search-bar
        :action="route('admin.partners.index')"
        :search="$search"
        placeholder="Cari nama, bidang usaha, atau deskripsi mitra..."
    />

    <section class="rounded-xl bg-surface-glass/75 backdrop-blur-xl border border-surface-glass shadow-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-outline-variant/50">
                        <th class="px-gutter-lg py-gutter-md font-label text-label-md text-on-surface-variant">Mitra</th>
                        <th class="px-gutter-lg py-gutter-md font-label text-label-md text-on-surface-variant">Bidang Usaha</th>
                        <th class="px-gutter-lg py-gutter-md font-label text-label-md text-on-surface-variant">Website</th>
                        <th class="px-gutter-lg py-gutter-md font-label text-label-md text-on-surface-variant">Lowongan</th>
                        <th class="px-gutter-lg py-gutter-md font-label text-label-md text-on-surface-variant">Status</th>
                        <th class="px-gutter-lg py-gutter-md font-label text-label-md text-on-surface-variant text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($partners as $partner)
                        <tr class="border-b border-outline-variant/30 last:border-b-0">
                            <td class="px-gutter-lg py-gutter-md">
                                <div class="flex items-center gap-gutter-sm">
                                    @if ($partner->logo)
                                        <img src="{{ \App\Support\MediaStorage::url($partner->logo) }}" alt="Logo {{ $partner->name }}" class="w-10 h-10 rounded-full object-contain bg-surface-glass p-1 border border-surface-glass shrink-0">
                                    @else
                                        <span class="w-10 h-10 rounded-full bg-primary-container text-on-primary-container font-headline text-title-md flex items-center justify-center shrink-0" aria-hidden="true">{{ mb_substr($partner->name, 0, 1) }}</span>
                                    @endif
                                    <div>
                                        <p class="font-title text-title-md text-primary">{{ $partner->name }}</p>
                                        <p class="font-body text-body-md text-on-surface-variant">{{ \Illuminate\Support\Str::limit($partner->description, 70) }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-gutter-lg py-gutter-md font-body text-body-md text-on-surface-variant">{{ $partner->industry }}</td>
                            <td class="px-gutter-lg py-gutter-md font-body text-body-md text-on-surface-variant">
                                @if ($partner->website)
                                    <a href="{{ $partner->website }}" target="_blank" rel="noopener noreferrer" class="text-primary hover:underline">{{ \Illuminate\Support\Str::limit($partner->website, 35) }}</a>
                                @else
                                    -
                                @endif
                            </td>
                            <td class="px-gutter-lg py-gutter-md font-body text-body-md text-on-surface-variant tabular-nums">{{ $partner->internships_count }}</td>
                            <td class="px-gutter-lg py-gutter-md">
                                @if ($partner->is_active)
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-success/10 text-success border border-success/20 font-label text-label-sm">Aktif</span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-container text-on-surface-variant border border-outline-variant font-label text-label-sm">Nonaktif</span>
                                @endif
                            </td>
                            <td class="px-gutter-lg py-gutter-md">
                                <div class="flex items-center justify-end gap-gutter-xs">
                                    <a href="{{ route('admin.partners.edit', $partner) }}" class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-primary-container text-on-primary-container hover:opacity-90 transition-opacity duration-150" aria-label="Edit {{ $partner->name }}">
                                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">edit</span>
                                    </a>
                                    <form method="POST" action="{{ route('admin.partners.destroy', $partner) }}" onsubmit="return confirm('Hapus mitra ini? Lowongan yang terkait juga akan terhapus.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-error/10 text-error hover:bg-error/20 transition-colors duration-150" aria-label="Hapus {{ $partner->name }}">
                                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">delete</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-gutter-lg py-gutter-xl text-center font-body text-body-md text-on-surface-variant">Belum ada mitra industri.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <x-admin.pagination :paginator="$partners" />
@endsection
