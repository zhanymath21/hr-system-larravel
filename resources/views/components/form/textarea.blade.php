@props(['name', 'label' => null, 'value' => null, 'rows' => 3, 'required' => false, 'help' => null])

@php
    $hasError = $errors->has($name);
@endphp

<div {{ $attributes->only('class')->merge(['class' => 'mb-4']) }}>
    @if ($label)
        <label for="{{ $name }}" class="block text-sm font-medium text-gray-700 mb-1">
            {{ $label }}
            @if ($required)
                <span class="text-red-500">*</span>
            @endif
        </label>
    @endif

    <textarea id="{{ $name }}" name="{{ $name }}" rows="{{ $rows }}"
        @if ($required) required @endif
        {{ $attributes->except(['class'])->merge([
            'class' =>
                'w-full rounded-lg border px-3 py-2 text-sm shadow-sm focus:outline-none focus:ring-2 ' .
                ($hasError ? 'border-red-400 focus:ring-red-300' : 'border-gray-300 focus:ring-indigo-300'),
        ]) }}>{{ old($name, $value) }}</textarea>

    @if ($help)
        <p class="mt-1 text-xs text-gray-500">{{ $help }}</p>
    @endif

    @error($name)
        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
    @enderror
</div>
