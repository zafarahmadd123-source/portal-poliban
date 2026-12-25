@php
    $isEdit = $post->exists;
    $publishedAt = old('published_at', $post->published_at?->format('Y-m-d\TH:i'));
@endphp

<form method="POST" action="{{ $isEdit ? route('admin.' . $routePrefix . '.update', $post) : route('admin.' . $routePrefix . '.store') }}" enctype="multipart/form-data" class="flex flex-col gap-gutter-lg">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <section class="p-gutter-xl rounded-xl bg-surface-glass/75 backdrop-blur-xl border border-surface-glass shadow-lg grid grid-cols-1 lg:grid-cols-3 gap-gutter-lg">
        <div class="lg:col-span-2 flex flex-col gap-gutter-lg">
            <x-admin.input name="title" label="Judul" :value="$post->title" required />
            <x-admin.input name="slug" label="Slug" :value="$post->slug" placeholder="dibuat-otomatis-jika-kosong" help="Kosongkan untuk dibuat otomatis dari judul. Gunakan huruf kecil, angka, dan tanda hubung." />
            <x-admin.textarea name="excerpt" label="Ringkasan" :value="$post->excerpt" :rows="3" placeholder="Ringkasan singkat yang tampil pada kartu berita..." />
            <x-admin.textarea name="content" label="Isi Konten" :value="$post->content" :rows="14" required placeholder="Tulis isi konten di sini. Pisahkan paragraf dengan baris kosong." />
        </div>

        <div class="flex flex-col gap-gutter-lg">
            <x-admin.input name="category" label="Kategori" :value="$post->category" placeholder="Contoh: Akademik" />
            <x-admin.input name="published_at" label="Tanggal Terbit" type="datetime-local" :value="$publishedAt" help="Kosongkan untuk menyimpan sebagai draft." />
            <x-admin.image-input name="image" label="Gambar Utama" :current-url="\App\Support\MediaStorage::url($post->image)" />
        </div>
    </section>

    <div class="flex flex-wrap items-center gap-gutter-sm">
        <button type="submit" class="inline-flex items-center gap-gutter-xs px-gutter-lg py-2.5 rounded-full bg-primary text-on-primary font-label text-label-lg shadow-md hover:bg-primary-hover transition-colors duration-150">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
            {{ $isEdit ? 'Simpan Perubahan' : 'Simpan ' . $moduleTitle }}
        </button>
        <a href="{{ route('admin.' . $routePrefix . '.index') }}" class="inline-flex items-center gap-gutter-xs px-gutter-lg py-2.5 rounded-full bg-surface-glass/85 border border-surface-glass text-primary font-label text-label-lg shadow-sm hover:bg-surface-glass transition-colors duration-150">
            Batal
        </a>
    </div>
</form>
