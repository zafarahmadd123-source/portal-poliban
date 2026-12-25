@php
    $isEdit = $internship->exists;
    $partnerOptions = $partners->pluck('name', 'id')->all();
@endphp

<form method="POST" action="{{ $isEdit ? route('admin.internships.update', $internship) : route('admin.internships.store') }}" class="p-gutter-xl rounded-xl bg-surface-glass/75 backdrop-blur-xl border border-surface-glass shadow-lg grid grid-cols-1 lg:grid-cols-3 gap-gutter-lg">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="lg:col-span-2 flex flex-col gap-gutter-lg">
        <x-admin.input name="title" label="Posisi Magang" :value="$internship->title" required />
        <x-admin.input name="slug" label="Slug" :value="$internship->slug" placeholder="dibuat-otomatis-jika-kosong" help="Kosongkan untuk dibuat otomatis dari posisi magang." />
        <x-admin.textarea name="description" label="Deskripsi Lowongan" :value="$internship->description" :rows="5" required placeholder="Jelaskan posisi, tugas, dan lingkup magang..." />
        <x-admin.textarea name="requirements" label="Persyaratan" :value="$internship->requirements" :rows="6" placeholder="Satu persyaratan per baris..." help="Tulis setiap persyaratan pada baris baru." />
    </div>

    <div class="flex flex-col gap-gutter-lg">
        <x-admin.select name="partner_id" label="Mitra Industri" :value="$internship->partner_id" :options="$partnerOptions" placeholder="Pilih mitra industri" required />
        <x-admin.input name="location" label="Lokasi" :value="$internship->location" required placeholder="Contoh: Banjarmasin, Kalimantan Selatan" />
        <x-admin.input name="duration" label="Durasi" :value="$internship->duration" required placeholder="Contoh: 6 Bulan" />
        <x-admin.input name="deadline" label="Batas Pendaftaran" type="date" :value="$internship->deadline?->format('Y-m-d')" required />
        <x-admin.input name="quota" label="Kuota" type="number" :value="$internship->quota" required min="0" />
        <x-admin.select name="status" label="Status" :value="$internship->status" :options="['aktif' => 'Aktif', 'ditutup' => 'Ditutup']" required />
        <x-admin.input name="apply_url" label="Tautan Pendaftaran" type="url" :value="$internship->apply_url" placeholder="https://..." />
    </div>

    <div class="lg:col-span-3 flex flex-wrap items-center gap-gutter-sm pt-gutter-sm border-t border-outline-variant/50">
        <button type="submit" class="inline-flex items-center gap-gutter-xs px-gutter-lg py-2.5 rounded-full bg-primary text-on-primary font-label text-label-lg shadow-md hover:bg-primary-hover transition-colors duration-150">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
            {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Lowongan' }}
        </button>
        <a href="{{ route('admin.internships.index') }}" class="inline-flex items-center gap-gutter-xs px-gutter-lg py-2.5 rounded-full bg-surface-glass/85 border border-surface-glass text-primary font-label text-label-lg shadow-sm hover:bg-surface-glass transition-colors duration-150">
            Batal
        </a>
    </div>
</form>
