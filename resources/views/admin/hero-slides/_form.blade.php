@php
    $isEdit = $slide->exists;
@endphp

<form method="POST" action="{{ $isEdit ? route('admin.hero-slides.update', $slide) : route('admin.hero-slides.store') }}" enctype="multipart/form-data" class="p-gutter-xl rounded-xl bg-surface-glass/75 backdrop-blur-xl border border-surface-glass shadow-lg grid grid-cols-1 lg:grid-cols-3 gap-gutter-lg">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="lg:col-span-2 flex flex-col gap-gutter-lg">
        <x-admin.input name="badge" label="Badge" :value="$slide->badge" placeholder="Contoh: Kampus Vokasi Unggulan" />
        <x-admin.input name="title" label="Judul" :value="$slide->title" required />
        <x-admin.textarea name="subtitle" label="Deskripsi" :value="$slide->subtitle" :rows="4" placeholder="Deskripsi singkat slide..." />
        <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg">
            <x-admin.input name="cta_label" label="Label Tombol Utama" :value="$slide->cta_label" placeholder="Contoh: Jelajahi Program Studi" />
            <x-admin.input name="cta_url" label="URL Tombol Utama" :value="$slide->cta_url" placeholder="/program-studi" />
            <x-admin.input name="secondary_cta_label" label="Label Tombol Sekunder" :value="$slide->secondary_cta_label" placeholder="Contoh: Lihat Lowongan Magang" />
            <x-admin.input name="secondary_cta_url" label="URL Tombol Sekunder" :value="$slide->secondary_cta_url" placeholder="/magang" />
        </div>
    </div>

    <div class="flex flex-col gap-gutter-lg">
        <x-admin.image-input name="image" label="Gambar Slide" :current-url="\App\Support\MediaStorage::url($slide->image)" :required="! $isEdit" />
        <x-admin.input name="sort_order" label="Urutan Tampil" type="number" :value="$slide->sort_order" min="0" />
        <x-admin.checkbox name="is_active" label="Aktif tampil di beranda" :checked="$slide->is_active" />
    </div>

    <div class="lg:col-span-3 flex flex-wrap items-center gap-gutter-sm pt-gutter-sm border-t border-outline-variant/50">
        <button type="submit" class="inline-flex items-center gap-gutter-xs px-gutter-lg py-2.5 rounded-full bg-primary text-on-primary font-label text-label-lg shadow-md hover:bg-primary-hover transition-colors duration-150">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
            {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Slide' }}
        </button>
        <a href="{{ route('admin.hero-slides.index') }}" class="inline-flex items-center gap-gutter-xs px-gutter-lg py-2.5 rounded-full bg-surface-glass/85 border border-surface-glass text-primary font-label text-label-lg shadow-sm hover:bg-surface-glass transition-colors duration-150">
            Batal
        </a>
    </div>
</form>
