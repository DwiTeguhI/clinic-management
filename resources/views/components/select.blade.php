@props([
    'name',
    'id' => $name,
    'label' => '',
    'options' => [],
    'selected' => null,
    'placeholder' => '',
    'helpText' => null,
])

@php
    $hasError = !empty($error) || $errors->has($name);

    $inputClassess = collect([
        'border text-sm rounded block w-full p-2.5',
        'bg-gray-50 border-gray-300 text-gray-900 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500',
        $hasError ? 'bg-red-50 border-red-500 text-red-900 placeholder-red-700 focus:ring-red-600 focus:border-red-500 dark:bg-gray-700 dark:border-red-500 dark:text-red-500 dark:placeholder-red-500' : '',
    ])->filter()->implode(' ');
@endphp

<div class="space-y-1">
    @if ($label !== '')
        <label for="{{ $id }}" 
            @class([
                'block mb-2 text-sm font-medium',
                'text-gray-900 dark:text-white' => !$errors->has($name),
                'text-red-700 dark:text-red-500' => $errors->has($name),
            ])
        >
            {{ $label }}
        </label>
    @endif
    <select 
        name="{{ $name }}" 
        id="{{ $id }}"
        {{ $attributes->wire('model') }}
        class="{{ $inputClassess }}"
    >
        <option value='' {{ is_null($selected) ? 'selected' : '' }}>{{ $placeholder }}</option>
        @foreach($options as $option)
            <option 
                value="{{ $option['value'] }}" 
                {{ $selected == $option['value'] ? 'selected' : '' }}
                {{ $option['disabled'] ? 'disabled' : '' }}
            >
                {{ $option['label'] }}
            </option>
        @endforeach
    </select>

    @if ($helpText && !$errors->has($name))
        <p class="mt-2 text-xs text-gray-500 dark:text-gray-400"> {{ $helpText }} </p>
    @endif

    @error($name)
        <p class="mt-2 text-sm text-red-600 dark:text-red-500"> {{ $message }} </p>
    @enderror
</div>