@php
    $isEdit = $facility->exists;
@endphp

<form method="POST" action="{{ $isEdit ? route('admin.facilities.update', $facility) : route('admin.facilities.store') }}" enctype="multipart/form-data" class="p-gutter-xl rounded-xl bg-surface-glass/75 backdrop-blur-xl border border-surface-glass shadow-lg grid grid-cols-1 lg:grid-cols-3 gap-gutter-lg">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="lg:col-span-2 flex flex-col gap-gutter-lg">
        <x-admin.input name="name" label="Nama Fasilitas" :value="$facility->name" required />
        <x-admin.input name="slug" label="Slug" :value="$facility->slug" placeholder="dibuat-otomatis-jika-kosong" help="Kosongkan untuk dibuat otomatis dari nama fasilitas." />
        <x-admin.textarea name="description" label="Deskripsi" :value="$facility->description" :rows="5" required />
    </div>

    <div class="flex flex-col gap-gutter-lg">
        <x-admin.image-input name="image" label="Gambar Fasilitas" :current-url="\App\Support\MediaStorage::url($facility->image)" />
        <x-admin.input name="category" label="Kategori" :value="$facility->category" placeholder="Contoh: Laboratorium" />
        <x-admin.input name="location" label="Lokasi" :value="$facility->location" placeholder="Contoh: Gedung Teknik Elektro" />
        <x-admin.input name="capacity" label="Kapasitas" :value="$facility->capacity" placeholder="Contoh: 30 mahasiswa per sesi" />
        <x-admin.input name="icon" label="Nama Ikon" :value="$facility->icon" placeholder="Contoh: science" help="Gunakan nama ikon Material Symbols." />
        <x-admin.checkbox name="is_active" label="Aktif tampil di portal publik" :checked="$facility->is_active" />
    </div>

    <div class="lg:col-span-3 flex flex-wrap items-center gap-gutter-sm pt-gutter-sm border-t border-outline-variant/50">
        <button type="submit" class="inline-flex items-center gap-gutter-xs px-gutter-lg py-2.5 rounded-full bg-primary text-on-primary font-label text-label-lg shadow-md hover:bg-primary-hover transition-colors duration-150">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
            {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Fasilitas' }}
        </button>
        <a href="{{ route('admin.facilities.index') }}" class="inline-flex items-center gap-gutter-xs px-gutter-lg py-2.5 rounded-full bg-surface-glass/85 border border-surface-glass text-primary font-label text-label-lg shadow-sm hover:bg-surface-glass transition-colors duration-150">
            Batal
        </a>
    </div>
</form>
