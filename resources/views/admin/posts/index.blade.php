@extends('layouts.admin')

@section('title', $moduleTitle . ' — Portal Admin Politeknik Negeri Banjarmasin')

@section('content')
    <x-admin.page-header
        :title="$moduleTitle"
        :description="'Kelola konten ' . strtolower($moduleTitle) . ' yang tampil di portal publik.'"
    >
        <x-slot:actions>
            <a href="{{ route('admin.' . $routePrefix . '.create') }}" class="inline-flex items-center gap-gutter-xs px-gutter-lg py-2.5 rounded-full bg-primary text-on-primary font-label text-label-lg shadow-md hover:bg-primary-hover transition-colors duration-150">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
                Tambah {{ $moduleTitle }}
            </a>
        </x-slot:actions>
    </x-admin.page-header>

    <x-admin.search-bar
        :action="route('admin.' . $routePrefix . '.index')"
        :search="$search"
        :placeholder="'Cari judul, kategori, atau ringkasan ' . strtolower($moduleTitle) . '...'"
    />

    <section class="rounded-xl bg-surface-glass/75 backdrop-blur-xl border border-surface-glass shadow-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-outline-variant/50">
                        <th class="px-gutter-lg py-gutter-md font-label text-label-md text-on-surface-variant">Judul</th>
                        <th class="px-gutter-lg py-gutter-md font-label text-label-md text-on-surface-variant">Kategori</th>
                        <th class="px-gutter-lg py-gutter-md font-label text-label-md text-on-surface-variant">Tanggal Terbit</th>
                        <th class="px-gutter-lg py-gutter-md font-label text-label-md text-on-surface-variant">Penulis</th>
                        <th class="px-gutter-lg py-gutter-md font-label text-label-md text-on-surface-variant text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($posts as $post)
                        <tr class="border-b border-outline-variant/30 last:border-b-0">
                            <td class="px-gutter-lg py-gutter-md">
                                <p class="font-title text-title-md text-primary">{{ $post->title }}</p>
                                <p class="font-body text-body-md text-on-surface-variant">{{ \Illuminate\Support\Str::limit($post->excerpt ?: $post->content, 90) }}</p>
                            </td>
                            <td class="px-gutter-lg py-gutter-md">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-primary-container text-on-primary-container font-label text-label-md">{{ $post->category }}</span>
                            </td>
                            <td class="px-gutter-lg py-gutter-md font-body text-body-md text-on-surface-variant">
                                {{ $post->published_at?->format('d/m/Y H:i') ?? 'Draft' }}
                            </td>
                            <td class="px-gutter-lg py-gutter-md font-body text-body-md text-on-surface-variant">{{ $post->author?->name ?? '-' }}</td>
                            <td class="px-gutter-lg py-gutter-md">
                                <div class="flex items-center justify-end gap-gutter-xs">
                                    <a href="{{ route('admin.' . $routePrefix . '.edit', $post) }}" class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-primary-container text-on-primary-container hover:opacity-90 transition-opacity duration-150" aria-label="Edit {{ $post->title }}">
                                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">edit</span>
                                    </a>
                                    <form method="POST" action="{{ route('admin.' . $routePrefix . '.destroy', $post) }}" onsubmit="return confirm('Hapus konten ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-error/10 text-error hover:bg-error/20 transition-colors duration-150" aria-label="Hapus {{ $post->title }}">
                                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">delete</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-gutter-lg py-gutter-xl text-center font-body text-body-md text-on-surface-variant">Belum ada data {{ strtolower($moduleTitle) }}.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <x-admin.pagination :paginator="$posts" />
@endsection
