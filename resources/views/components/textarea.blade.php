@props(['name', 'label' => null, 'value' => null, 'rows' => 3, 'required' => false, 'hint' => null])
@php
    $id = $attributes->get('id') ?? $name;
@endphp
<div>
    @if ($label)
        <label for="{{ $id }}" class="block text-sm font-medium text-slate-700 mb-1">
            {{ $label }} @if ($required)
                <span class="text-rose-500">*</span>
            @endif
        </label>
    @endif

    <textarea id="{{ $id }}" name="{{ $name }}" rows="{{ $rows }}"
        {{ $attributes->merge(['class' => 'block w-full rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm']) }}>{{ old($name, $value) }}</textarea>

    @if ($hint)
        <p class="mt-1 text-xs text-slate-500">{{ $hint }}</p>
    @endif
    @error($name)
        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
    @enderror
</div>
