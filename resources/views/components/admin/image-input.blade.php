@props(['name', 'label', 'currentUrl' => null, 'required' => false, 'help' => 'Format JPG, PNG, atau WebP; maksimal 2 MB.'])

<div class="flex flex-col gap-gutter-xs" x-data="{ preview: @js($currentUrl) }">
    <label for="{{ $name }}" class="font-label text-label-md text-on-surface-variant">
        {{ $label }}
        @if ($required)<span class="text-error">*</span>@endif
    </label>
    <div class="flex flex-col sm:flex-row sm:items-center gap-gutter-md">
        <template x-if="preview">
            <img :src="preview" alt="Pratinjau gambar" class="h-28 w-44 object-cover rounded-md border border-surface-glass shadow-sm bg-surface-glass">
        </template>
        <input
            id="{{ $name }}"
            name="{{ $name }}"
            type="file"
            accept="image/jpeg,image/png,image/webp"
            @if ($required) required @endif
            @change="preview = $event.target.files.length ? URL.createObjectURL($event.target.files[0]) : @js($currentUrl)"
            class="block w-full font-body text-body-md text-on-surface-variant file:mr-gutter-md file:px-gutter-md file:py-2 file:rounded-full file:border-0 file:bg-primary-container file:text-on-primary-container file:font-label file:text-label-md hover:file:opacity-90"
        >
    </div>
    <p class="font-body text-body-md text-on-surface-variant">{{ $help }}</p>
    @error($name)
        <p class="font-body text-body-md text-error">{{ $message }}</p>
    @enderror
</div>
