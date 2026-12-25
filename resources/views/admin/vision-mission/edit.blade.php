@extends('layouts.admin')

@section('title', 'Visi & Misi — Portal Admin Politeknik Negeri Banjarmasin')

@section('content')
    <x-admin.page-header
        title="Visi, Misi & Gambaran Umum"
        description="Kelola konten profil institusi yang tampil di halaman profil publik."
    >
        <x-slot:actions>
            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-gutter-xs px-gutter-lg py-2.5 rounded-full bg-surface-glass/85 border border-surface-glass text-primary font-label text-label-lg shadow-sm hover:bg-surface-glass transition-colors duration-150">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                Kembali
            </a>
        </x-slot:actions>
    </x-admin.page-header>

    <form method="POST" action="{{ route('admin.vision-mission.update') }}" class="p-gutter-xl rounded-xl bg-surface-glass/75 backdrop-blur-xl border border-surface-glass shadow-lg flex flex-col gap-gutter-lg">
        @csrf
        @method('PUT')

        <x-admin.textarea name="vision" label="Visi" :value="$vision" :rows="4" required />
        <x-admin.textarea
            name="missions"
            label="Misi"
            :value="$missions"
            :rows="8"
            required
            help="Tulis setiap poin misi pada baris baru."
        />
        <x-admin.textarea
            name="overview"
            label="Gambaran Umum Institusi"
            :value="$overview"
            :rows="8"
            required
            help="Pisahkan antar paragraf dengan baris kosong."
        />
        <x-admin.checkbox name="is_published" label="Tampilkan di halaman profil publik" :checked="$isPublished" />

        <div class="flex flex-wrap items-center gap-gutter-sm pt-gutter-sm border-t border-outline-variant/50">
            <button type="submit" class="inline-flex items-center gap-gutter-xs px-gutter-lg py-2.5 rounded-full bg-primary text-on-primary font-label text-label-lg shadow-md hover:bg-primary-hover transition-colors duration-150">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
                Simpan Visi & Misi
            </button>
            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-gutter-xs px-gutter-lg py-2.5 rounded-full bg-surface-glass/85 border border-surface-glass text-primary font-label text-label-lg shadow-sm hover:bg-surface-glass transition-colors duration-150">
                Batal
            </a>
        </div>
    </form>
@endsection
