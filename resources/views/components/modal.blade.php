@props(['id', 'size' => '2xl'])

@php
    $sizeClassess = [
        'sm' => 'max-w-sm', 'md' => 'max-w-md', 'lg' => 'max-w-lg', 'xl' => 'max-w-xl',
        '2xl' => 'max-w-2xl', '3xl' => 'max-w-3xl', '4xl' => 'max-w-4xl', '5xl' => 'max-w-5xl',
        '6xl' => 'max-w-6xl', '7xl' => 'max-w-7xl',
    ][$size];
@endphp

<div
    x-data="{ show: false }"
    x-on:open-modal.window="show = $event.detail.id === '{{ $id }}' ? true : show"
    x-on:close-modal.window="show = $event.detail.id === '{{ $id }}' ? false : show"
    x-on:keydown.escape.window="show = false"
    x-show="show"
    id="{{ $id }}"
    class="fixed inset-0 z-50 overflow-y-auto px-4 py-6 sm:px-0"
    style="display: none"
>
    <div
        class="fixed inset-0 transform transition-all"
        x-show="show"
        x-on:click="show = false"
        x-transition:enter="ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
    >
        <div class="absolute inset-0 bg-gray-900/75"></div>
    </div>

    <div
        x-show="show"
        class="relative mb-6 bg-white rounded overflow-hidden shadow-lg transform transition-all sm:w-full {{ $sizeClassess }} sm:mx-auto"
        x-transition:enter="ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
        x-transition:leave="ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
        x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
    >
        <div class="flex items-center justify-between p-2.5 md:p-3 border-b border-gray-200 rounded-t dark:border-gray-600" >
            <h3 class="text-lg font-semibold text-gray-800 dark:text-white" >
                {{ $title }}
            </h3>
            <button type="button" @click="show = false" class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white">
                <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/></svg>
                <span class="sr-only">Close modal</span>
            </button>
        </div>

        <div class="p-2.5 md:p-3 space-y-4">
            {{ $slot }}
        </div>

        @if (isset($footer))
            <div class="flex items-center justify-end p-2.5 md:p-3 border-t border-gray-200 rounded-b dark:border-gray-600 space-x-3">
                {{ $footer }}
            </div>
        @endif
    </div>
</div>