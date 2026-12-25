@extends('layouts.admin')

@section('title', 'Tambah ' . $moduleTitle . ' — Portal Admin Politeknik Negeri Banjarmasin')

@section('content')
    <x-admin.page-header
        :title="'Tambah ' . $moduleTitle"
        :description="'Tambahkan konten ' . strtolower($moduleTitle) . ' baru untuk portal publik.'"
    >
        <x-slot:actions>
            <a href="{{ route('admin.' . $routePrefix . '.index') }}" class="inline-flex items-center gap-gutter-xs px-gutter-lg py-2.5 rounded-full bg-surface-glass/85 border border-surface-glass text-primary font-label text-label-lg shadow-sm hover:bg-surface-glass transition-colors duration-150">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                Kembali
            </a>
        </x-slot:actions>
    </x-admin.page-header>

    @include('admin.posts._form')
@endsection
