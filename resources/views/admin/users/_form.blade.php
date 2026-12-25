@php
    $isEdit = $user->exists;
@endphp

<form method="POST" action="{{ $isEdit ? route('admin.users.update', $user) : route('admin.users.store') }}" class="p-gutter-xl rounded-xl bg-surface-glass/75 backdrop-blur-xl border border-surface-glass shadow-lg flex flex-col gap-gutter-lg">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg">
        <x-admin.input name="name" label="Nama Lengkap" :value="$user->name" required />
        <x-admin.input name="email" label="Email" type="email" :value="$user->email" required />
        <x-admin.select
            name="role"
            label="Role"
            :value="$user->role"
            :options="['admin' => 'Admin', 'editor' => 'Editor']"
            required
        />
        <x-admin.input
            name="password"
            label="Password"
            type="password"
            :required="! $isEdit"
            placeholder="{{ $isEdit ? 'Kosongkan jika tidak diubah' : 'Minimal 8 karakter' }}"
            autocomplete="new-password"
        />
        <x-admin.input
            name="password_confirmation"
            label="Konfirmasi Password"
            type="password"
            :required="! $isEdit"
            autocomplete="new-password"
        />
    </div>

    <div class="flex flex-wrap items-center gap-gutter-sm pt-gutter-sm border-t border-outline-variant/50">
        <button type="submit" class="inline-flex items-center gap-gutter-xs px-gutter-lg py-2.5 rounded-full bg-primary text-on-primary font-label text-label-lg shadow-md hover:bg-primary-hover transition-colors duration-150">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
            {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Pengguna' }}
        </button>
        <a href="{{ route('admin.users.index') }}" class="inline-flex items-center gap-gutter-xs px-gutter-lg py-2.5 rounded-full bg-surface-glass/85 border border-surface-glass text-primary font-label text-label-lg shadow-sm hover:bg-surface-glass transition-colors duration-150">
            Batal
        </a>
    </div>
</form>
