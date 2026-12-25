@props(['name', 'label', 'value' => '', 'type' => 'text', 'placeholder' => '', 'required' => false, 'help' => null])

<div class="flex flex-col gap-gutter-xs">
    <label for="{{ $name }}" class="font-label text-label-md text-on-surface-variant">
        {{ $label }}
        @if ($required)<span class="text-error">*</span>@endif
    </label>
    <input
        id="{{ $name }}"
        name="{{ $name }}"
        type="{{ $type }}"
        value="{{ old($name, $value) }}"
        placeholder="{{ $placeholder }}"
        @if ($required) required @endif
        {{ $attributes->merge(['class' => 'w-full px-gutter-md py-2.5 rounded-md bg-surface-glass/85 border border-surface-glass focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 font-body text-body-md text-on-surface placeholder:text-outline']) }}
    >
    @if ($help)
        <p class="font-body text-body-md text-on-surface-variant">{{ $help }}</p>
    @endif
    @error($name)
        <p class="font-body text-body-md text-error">{{ $message }}</p>
    @enderror
</div>
