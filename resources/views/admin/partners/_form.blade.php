@php
    $isEdit = $partner->exists;
@endphp

<form method="POST" action="{{ $isEdit ? route('admin.partners.update', $partner) : route('admin.partners.store') }}" enctype="multipart/form-data" class="p-gutter-xl rounded-xl bg-surface-glass/75 backdrop-blur-xl border border-surface-glass shadow-lg grid grid-cols-1 lg:grid-cols-3 gap-gutter-lg">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="lg:col-span-2 flex flex-col gap-gutter-lg">
        <x-admin.input name="name" label="Nama Mitra" :value="$partner->name" required />
        <x-admin.input name="slug" label="Slug" :value="$partner->slug" placeholder="dibuat-otomatis-jika-kosong" help="Kosongkan untuk dibuat otomatis dari nama mitra." />
        <x-admin.input name="industry" label="Bidang Usaha" :value="$partner->industry" required placeholder="Contoh: Energi & Ketenagalistrikan" />
        <x-admin.input name="website" label="Website" type="url" :value="$partner->website" placeholder="https://perusahaan.co.id" />
        <x-admin.textarea name="description" label="Deskripsi" :value="$partner->description" :rows="5" placeholder="Deskripsi singkat mitra industri..." />
    </div>

    <div class="flex flex-col gap-gutter-lg">
        <x-admin.image-input name="logo" label="Logo Mitra" :current-url="\App\Support\MediaStorage::url($partner->logo)" />
        <x-admin.checkbox name="is_active" label="Aktif tampil di portal publik" :checked="$partner->is_active" />
    </div>

    <div class="lg:col-span-3 flex flex-wrap items-center gap-gutter-sm pt-gutter-sm border-t border-outline-variant/50">
        <button type="submit" class="inline-flex items-center gap-gutter-xs px-gutter-lg py-2.5 rounded-full bg-primary text-on-primary font-label text-label-lg shadow-md hover:bg-primary-hover transition-colors duration-150">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
            {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Mitra' }}
        </button>
        <a href="{{ route('admin.partners.index') }}" class="inline-flex items-center gap-gutter-xs px-gutter-lg py-2.5 rounded-full bg-surface-glass/85 border border-surface-glass text-primary font-label text-label-lg shadow-sm hover:bg-surface-glass transition-colors duration-150">
            Batal
        </a>
    </div>
</form>
