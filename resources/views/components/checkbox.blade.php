@props([
    'disabled' => false,
    'name',
    'id' => $name,
    'label' => '',
    'helpText' => null,
])
<div>
    <div class="flex items-center">
        <input 
            type="checkbox"
            id="{{ $id }}"
            name="{{ $name }}"
            {{ $attributes->wire('model') }}
            {{ $disabled ? 'disabled' : '' }}
            @class([
                'w-4 h-4 rounded focus:ring-2',
                'text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 dark:bg-gray-700 dark:border-gray-600' => !$errors->has($name),
                'text-red-600 bg-red-50 border-red-300 focus:ring-red-500 dark:bg-red-700 dark:border-red-600' => $errors->has($name)
            ])    
        >

        @if ($label !== '')
            <label for="{{ $id }}"
                @class([
                    'ms-2 text-sm font-medium',
                    'text-gray-900 dark:text-gray-300' => !$errors->has($name),
                    'text-red-700 dark:text-red-500' => $errors->has($name)
                ])
            >
                {{ $label }}
            </label>
        @endif
    </div>

    @if ($helpText && !$errors->has($name))
        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400" >{{ $helpText }}</p>
    @endif

    @error($name)
        <p class="mt-1 text-sm text-red-600 dark:text-red-500" > {{ $message }} </p>
    @enderror
</div>