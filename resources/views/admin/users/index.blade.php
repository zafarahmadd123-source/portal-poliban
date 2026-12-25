@extends('layouts.admin')

@section('title', 'Manajemen Pengguna — Portal Admin Politeknik Negeri Banjarmasin')

@section('content')
    <header class="flex flex-col gap-gutter-sm">
        <span class="self-start inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-secondary-container text-on-secondary-container border border-secondary/30 font-label text-label-sm">
            <span class="material-symbols-outlined text-label-md" aria-hidden="true">group</span>
            Khusus Admin
        </span>
        <h1 class="font-headline text-display-md-mobile md:text-display-md text-primary">Manajemen Pengguna</h1>
        <p class="font-body text-body-lg text-on-surface-variant">Daftar akun admin dan editor yang memiliki akses ke portal pengelolaan konten.</p>
    </header>

    <section class="rounded-xl bg-surface-glass/75 backdrop-blur-xl border border-surface-glass shadow-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-outline-variant/50">
                        <th class="px-gutter-lg py-gutter-md font-label text-label-md text-on-surface-variant">Nama</th>
                        <th class="px-gutter-lg py-gutter-md font-label text-label-md text-on-surface-variant">Email</th>
                        <th class="px-gutter-lg py-gutter-md font-label text-label-md text-on-surface-variant">Role</th>
                        <th class="px-gutter-lg py-gutter-md font-label text-label-md text-on-surface-variant">Dibuat</th>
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
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-gutter-lg py-gutter-xl text-center font-body text-body-md text-on-surface-variant">Belum ada pengguna.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <div>
        {{ $users->links() }}
    </div>
@endsection
