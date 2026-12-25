@php
    $isEdit = $link->exists;
@endphp

<form method="POST" action="{{ $isEdit ? route('admin.site-links.update', $link) : route('admin.site-links.store') }}" class="p-gutter-xl rounded-xl bg-surface-glass/75 backdrop-blur-xl border border-surface-glass shadow-lg flex flex-col gap-gutter-lg">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg">
        <x-admin.input name="label" label="Label" :value="$link->label" required />
        <x-admin.input name="url" label="URL" type="url" :value="$link->url" required placeholder="https://..." />
        <x-admin.input name="category" label="Kategori" :value="$link->category" placeholder="Contoh: Sistem Informasi" />
        <x-admin.input name="icon" label="Nama Ikon" :value="$link->icon" placeholder="Contoh: menu_book" help="Gunakan nama ikon Material Symbols." />
        <x-admin.input name="sort_order" label="Urutan Tampil" type="number" :value="$link->sort_order" min="0" />
    </div>

    <x-admin.checkbox name="is_active" label="Aktif tampil di footer portal" :checked="$link->is_active" />

    <div class="flex flex-wrap items-center gap-gutter-sm pt-gutter-sm border-t border-outline-variant/50">
        <button type="submit" class="inline-flex items-center gap-gutter-xs px-gutter-lg py-2.5 rounded-full bg-primary text-on-primary font-label text-label-lg shadow-md hover:bg-primary-hover transition-colors duration-150">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
            {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Tautan' }}
        </button>
        <a href="{{ route('admin.site-links.index') }}" class="inline-flex items-center gap-gutter-xs px-gutter-lg py-2.5 rounded-full bg-surface-glass/85 border border-surface-glass text-primary font-label text-label-lg shadow-sm hover:bg-surface-glass transition-colors duration-150">
            Batal
        </a>
    </div>
</form>
