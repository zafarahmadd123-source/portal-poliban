@php
    $isEdit = $testimonial->exists;
@endphp

<form method="POST" action="{{ $isEdit ? route('admin.testimonials.update', $testimonial) : route('admin.testimonials.store') }}" enctype="multipart/form-data" class="p-gutter-xl rounded-xl bg-surface-glass/75 backdrop-blur-xl border border-surface-glass shadow-lg grid grid-cols-1 lg:grid-cols-3 gap-gutter-lg">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="lg:col-span-2 flex flex-col gap-gutter-lg">
        <x-admin.input name="name" label="Nama Alumni" :value="$testimonial->name" required />
        <x-admin.input name="program" label="Program Studi / Angkatan" :value="$testimonial->program" placeholder="Contoh: Alumni D4 Teknik Informatika 2024" />
        <x-admin.input name="role" label="Pekerjaan / Jabatan" :value="$testimonial->role" placeholder="Contoh: Software Engineer" />
        <x-admin.textarea name="quote" label="Kutipan Testimoni" :value="$testimonial->quote" :rows="5" required />
    </div>

    <div class="flex flex-col gap-gutter-lg">
        <x-admin.image-input name="photo" label="Foto Alumni" :current-url="\App\Support\MediaStorage::url($testimonial->photo)" />
        <x-admin.input name="sort_order" label="Urutan Tampil" type="number" :value="$testimonial->sort_order" min="0" />
        <x-admin.checkbox name="is_active" label="Aktif tampil di beranda" :checked="$testimonial->is_active" />
    </div>

    <div class="lg:col-span-3 flex flex-wrap items-center gap-gutter-sm pt-gutter-sm border-t border-outline-variant/50">
        <button type="submit" class="inline-flex items-center gap-gutter-xs px-gutter-lg py-2.5 rounded-full bg-primary text-on-primary font-label text-label-lg shadow-md hover:bg-primary-hover transition-colors duration-150">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
            {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Testimoni' }}
        </button>
        <a href="{{ route('admin.testimonials.index') }}" class="inline-flex items-center gap-gutter-xs px-gutter-lg py-2.5 rounded-full bg-surface-glass/85 border border-surface-glass text-primary font-label text-label-lg shadow-sm hover:bg-surface-glass transition-colors duration-150">
            Batal
        </a>
    </div>
</form>
