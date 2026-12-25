@extends('layouts.admin')

@section('title', 'Tambah Tautan Sistem — Portal Admin Politeknik Negeri Banjarmasin')

@section('content')
    <x-admin.page-header
        title="Tambah Tautan Sistem"
        description="Tambahkan tautan sistem informasi baru untuk footer portal."
    >
        <x-slot:actions>
            <a href="{{ route('admin.site-links.index') }}" class="inline-flex items-center gap-gutter-xs px-gutter-lg py-2.5 rounded-full bg-surface-glass/85 border border-surface-glass text-primary font-label text-label-lg shadow-sm hover:bg-surface-glass transition-colors duration-150">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                Kembali
            </a>
        </x-slot:actions>
    </x-admin.page-header>

    @include('admin.site-links._form')
@endsection
