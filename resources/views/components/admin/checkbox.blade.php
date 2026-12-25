@props(['name', 'label', 'checked' => false])

<label for="{{ $name }}" class="inline-flex items-center gap-gutter-sm font-body text-body-md text-on-surface-variant cursor-pointer">
    <input type="hidden" name="{{ $name }}" value="0">
    <input
        id="{{ $name }}"
        name="{{ $name }}"
        type="checkbox"
        value="1"
        @checked((bool) old($name, $checked))
        class="w-4 h-4 rounded-sm border-outline-variant text-primary focus:ring-primary/30"
    >
    {{ $label }}
</label>
