@props([
    'disabled' => false,
    'readonly' => false,
    'type' => 'text',
    'name',
    'id' => $name,
    'label' => '',
    'placeholder' => '',
    'helpText' => null,
    'leadingIcon' => '',
    'autocomplete' => 'on',
])

@php
    $hasError = !empty($error) || $errors->has($name);

    $inputClasses = collect([
        'border text-sm rounded block w-full',
        !$leadingIcon ? 'p-2.5' : '',
        $leadingIcon ? 'ps-10 p-2.5' : '',
        'bg-gray-50 border-gray-300 text-gray-900 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500',
        $disabled || $readonly ? 'bg-gray-200 border-gray-300 text-gray-900 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-gray-400' : '',
        $disabled ? 'cursor-not-allowed' : '',
        $hasError ? 'bg-red-50 border-red-500 text-red-900 placeholder-red-700 focus:ring-red-600 focus:border-red-500 dark:bg-gray-700 dark:border-red-500 dark:text-red-500 dark:placeholder-red-500' : '',
    ])->filter()->implode(' ');
@endphp

<div class="space-y-1" >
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

    <div class="relative">
        @if ($leadingIcon !== '')
            <div class="absolute inset-y-0 start-0 flex items-center ps-3.5 pointer-events-none">
                <x-icon :name="$leadingIcon" class="size-4" />
            </div>
        @endif
        <input 
            type="{{ $type }}"
            id="{{ $id }}"
            name="{{ $name }}"
            placeholder="{{ $placeholder }}"
            {{ $attributes->wire('model') }}
            {{ $disabled ? 'disabled' : '' }}
            {{ $readonly ? 'readonly' : '' }}
            {{ $attributes }}
            class="{{ $inputClasses }}"
            autocomplete="{{ $autocomplete }}"
        >
    </div>

    @if ($helpText && !$errors->has($name))
        <p class="mt-2 text-sm text-gray-500 dark:text-gray-400"> {{ $helpText }} </p>
    @endif

    @error($name)
        <p class="mt-2 text-sm text-red-600 dark:text-red-500"> {{ $message }} </p>
    @enderror
</div>