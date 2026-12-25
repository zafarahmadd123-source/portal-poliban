@php
    $isEdit = $program->exists;
    $courses = old('courses', implode("\n", $program->courses ?? []));
    $careers = old('careers', implode("\n", $program->careers ?? []));
@endphp

<form method="POST" action="{{ $isEdit ? route('admin.study-programs.update', $program) : route('admin.study-programs.store') }}" enctype="multipart/form-data" class="p-gutter-xl rounded-xl bg-surface-glass/75 backdrop-blur-xl border border-surface-glass shadow-lg grid grid-cols-1 lg:grid-cols-3 gap-gutter-lg">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="lg:col-span-2 flex flex-col gap-gutter-lg">
        <x-admin.input name="name" label="Nama Program Studi" :value="$program->name" required />
        <x-admin.input name="slug" label="Slug" :value="$program->slug" placeholder="dibuat-otomatis-jika-kosong" help="Kosongkan untuk dibuat otomatis dari nama program studi." />
        <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg">
            <x-admin.select name="degree" label="Jenjang" :value="$program->degree" :options="['D3' => 'D3', 'D4' => 'D4']" required />
            <x-admin.input name="department" label="Jurusan" :value="$program->department" required />
            <x-admin.input name="accreditation" label="Akreditasi" :value="$program->accreditation" placeholder="Contoh: Baik Sekali" />
            <x-admin.input name="duration" label="Masa Studi" :value="$program->duration" placeholder="Contoh: 8 Semester" />
            <x-admin.input name="credits" label="Beban Studi (SKS)" type="number" :value="$program->credits" min="1" />
            <x-admin.select name="icon_tone" label="Warna Ikon" :value="$program->icon_tone" :options="['primary' => 'Biru', 'secondary' => 'Kuning']" />
        </div>
        <x-admin.textarea name="summary" label="Ringkasan" :value="$program->summary" :rows="3" placeholder="Ringkasan singkat program studi..." />
        <x-admin.textarea name="description" label="Deskripsi Lengkap" :value="$program->description" :rows="6" required />
        <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg">
            <x-admin.textarea name="courses" label="Mata Kuliah Inti" :value="$courses" :rows="6" help="Satu mata kuliah per baris." />
            <x-admin.textarea name="careers" label="Prospek Karier" :value="$careers" :rows="6" help="Satu prospek karier per baris." />
        </div>
    </div>

    <div class="flex flex-col gap-gutter-lg">
        <x-admin.image-input name="image" label="Gambar Program Studi" :current-url="\App\Support\MediaStorage::url($program->image)" />
        <x-admin.input name="icon" label="Nama Ikon" :value="$program->icon" placeholder="Contoh: computer" help="Gunakan nama ikon Material Symbols." />
        <x-admin.checkbox name="is_active" label="Aktif tampil di portal publik" :checked="$program->is_active" />
    </div>

    <div class="lg:col-span-3 flex flex-wrap items-center gap-gutter-sm pt-gutter-sm border-t border-outline-variant/50">
        <button type="submit" class="inline-flex items-center gap-gutter-xs px-gutter-lg py-2.5 rounded-full bg-primary text-on-primary font-label text-label-lg shadow-md hover:bg-primary-hover transition-colors duration-150">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
            {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Program Studi' }}
        </button>
        <a href="{{ route('admin.study-programs.index') }}" class="inline-flex items-center gap-gutter-xs px-gutter-lg py-2.5 rounded-full bg-surface-glass/85 border border-surface-glass text-primary font-label text-label-lg shadow-sm hover:bg-surface-glass transition-colors duration-150">
            Batal
        </a>
    </div>
</form>
