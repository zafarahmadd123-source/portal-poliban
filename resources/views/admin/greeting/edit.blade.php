@extends('layouts.admin')

@section('title', 'Sambutan Pimpinan — Portal Admin Politeknik Negeri Banjarmasin')

@section('content')
    <x-admin.page-header
        title="Sambutan Pimpinan"
        description="Kelola judul, foto, dan isi sambutan pimpinan yang tampil di beranda portal."
    >
        <x-slot:actions>
            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-gutter-xs px-gutter-lg py-2.5 rounded-full bg-surface-glass/85 border border-surface-glass text-primary font-label text-label-lg shadow-sm hover:bg-surface-glass transition-colors duration-150">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                Kembali
            </a>
        </x-slot:actions>
    </x-admin.page-header>

    <form method="POST" action="{{ route('admin.greeting.update') }}" enctype="multipart/form-data" class="p-gutter-xl rounded-xl bg-surface-glass/75 backdrop-blur-xl border border-surface-glass shadow-lg flex flex-col gap-gutter-lg">
        @csrf
        @method('PUT')

        <x-admin.input name="title" label="Judul Sambutan" :value="$page->title" required />
        <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg">
            <x-admin.input
                name="director_name"
                label="Nama Direktur"
                :value="$page->director_name"
                placeholder="Joni Riadi, SST., MT"
            />
            <x-admin.input
                name="director_title"
                label="Jabatan"
                :value="$page->director_title"
                placeholder="Direktur Politeknik Negeri Banjarmasin"
            />
        </div>
        <x-admin.image-input
            name="image"
            label="Foto Direktur"
            :current-url="\App\Support\MediaStorage::url($page->image_path)"
        />
        <x-admin.textarea
            name="content"
            label="Isi Sambutan"
            :value="$page->content"
            :rows="12"
            required
            help="Pisahkan antar paragraf dengan baris kosong."
        />
        <x-admin.checkbox name="is_published" label="Tampilkan di portal publik" :checked="$page->is_published" />

        <div class="flex flex-wrap items-center gap-gutter-sm pt-gutter-sm border-t border-outline-variant/50">
            <button type="submit" class="inline-flex items-center gap-gutter-xs px-gutter-lg py-2.5 rounded-full bg-primary text-on-primary font-label text-label-lg shadow-md hover:bg-primary-hover transition-colors duration-150">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
                Simpan Sambutan
            </button>
            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-gutter-xs px-gutter-lg py-2.5 rounded-full bg-surface-glass/85 border border-surface-glass text-primary font-label text-label-lg shadow-sm hover:bg-surface-glass transition-colors duration-150">
                Batal
            </a>
        </div>
    </form>
@endsection
