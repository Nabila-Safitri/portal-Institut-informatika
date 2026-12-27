@props(['name', 'label', 'required' => false, 'type' => 'text', 'value' => null, 'placeholder' => '', 'hint' => null])

@php
    $fieldValue = old($name, $value);
@endphp
<div>
    <label for="field-{{ $name }}" class="block text-sm font-semibold mb-1.5">{{ $label }} @if ($required) <span class="text-error">*</span> @endif</label>
    <input id="field-{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ $fieldValue }}" placeholder="{{ $placeholder }}"
           @if ($required) required @endif
           class="w-full rounded-md border {{ $errors->has($name) ? 'border-error' : 'border-outline-variant' }} bg-surface px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-accent">
    @if ($hint)
        <p class="mt-1 text-xs text-on-surface-variant">{{ $hint }}</p>
    @endif
    @error($name)
        <p class="mt-1 text-xs text-error">{{ $message }}</p>
    @enderror
</div>
