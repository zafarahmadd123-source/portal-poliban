@extends('layouts.admin')

@section('title', 'Manajemen Pengguna — Portal Admin Politeknik Negeri Banjarmasin')

@section('content')
    <x-admin.page-header
        title="Manajemen Pengguna"
        description="Daftar akun admin dan editor yang memiliki akses ke portal pengelolaan konten."
    >
        <x-slot:actions>
            <a href="{{ route('admin.users.create') }}" class="inline-flex items-center gap-gutter-xs px-gutter-lg py-2.5 rounded-full bg-primary text-on-primary font-label text-label-lg shadow-md hover:bg-primary-hover transition-colors duration-150">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">person_add</span>
                Tambah Pengguna
            </a>
        </x-slot:actions>
    </x-admin.page-header>

    <x-admin.search-bar
        :action="route('admin.users.index')"
        :search="$search"
        placeholder="Cari nama atau email..."
    >
        <div class="md:w-44">
            <label for="admin-role-filter" class="sr-only">Filter role</label>
            <select id="admin-role-filter" name="role" class="w-full px-gutter-md py-2.5 rounded-full bg-surface-glass/85 border border-surface-glass focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 font-body text-body-md text-on-surface">
                <option value="">Semua role</option>
                <option value="admin" @selected($roleFilter === 'admin')>Admin</option>
                <option value="editor" @selected($roleFilter === 'editor')>Editor</option>
            </select>
        </div>
    </x-admin.search-bar>

    <section class="rounded-xl bg-surface-glass/75 backdrop-blur-xl border border-surface-glass shadow-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-outline-variant/50">
                        <th class="px-gutter-lg py-gutter-md font-label text-label-md text-on-surface-variant">Nama</th>
                        <th class="px-gutter-lg py-gutter-md font-label text-label-md text-on-surface-variant">Email</th>
                        <th class="px-gutter-lg py-gutter-md font-label text-label-md text-on-surface-variant">Role</th>
                        <th class="px-gutter-lg py-gutter-md font-label text-label-md text-on-surface-variant">Dibuat</th>
                        <th class="px-gutter-lg py-gutter-md font-label text-label-md text-on-surface-variant text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr class="border-b border-outline-variant/30 last:border-b-0">
                            <td class="px-gutter-lg py-gutter-md font-title text-title-md text-primary">{{ $user->name }}</td>
                            <td class="px-gutter-lg py-gutter-md font-body text-body-md text-on-surface-variant">{{ $user->email }}</td>
                            <td class="px-gutter-lg py-gutter-md">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full font-label text-label-sm {{ $user->isAdmin() ? 'bg-secondary-container text-on-secondary-container border border-secondary/30' : 'bg-primary-container text-on-primary-container' }}">
                                    <span class="material-symbols-outlined text-label-md" aria-hidden="true">{{ $user->isAdmin() ? 'admin_panel_settings' : 'edit_note' }}</span>
                                    {{ $user->isAdmin() ? 'Admin' : 'Editor' }}
                                </span>
                            </td>
                            <td class="px-gutter-lg py-gutter-md font-body text-body-md text-on-surface-variant">{{ $user->created_at?->format('d/m/Y') }}</td>
                            <td class="px-gutter-lg py-gutter-md">
                                <div class="flex items-center justify-end gap-gutter-xs">
                                    <a href="{{ route('admin.users.edit', $user) }}" class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-primary-container text-on-primary-container hover:opacity-90 transition-opacity duration-150" aria-label="Edit pengguna {{ $user->name }}">
                                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">edit</span>
                                    </a>
                                    @if (! $user->is(auth()->user()))
                                        <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Hapus pengguna ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-error/10 text-error hover:bg-error/20 transition-colors duration-150" aria-label="Hapus pengguna {{ $user->name }}">
                                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">delete</span>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-gutter-lg py-gutter-xl text-center font-body text-body-md text-on-surface-variant">Belum ada pengguna.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <x-admin.pagination :paginator="$users" />
@endsection
