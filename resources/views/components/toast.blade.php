@props([
    'position' => 'top-right'
])

@php
    $positionClassess = [
        'top-right' => 'top-5 right-5',
        'top-left' => 'top-5 left-5',
        'bottom-right' => 'bottom-5 right-5',
        'bottom-left' => 'bottom-5 left-5',
    ][$position];
@endphp

<div
    x-data="{
        show: false,
        type: 'success',
        message: '',
        timer: null,
        showToast(detail) {
            this.show = true;
            this.type = detail[0].type || 'success';
            this.message = detail[0].message;
            clearTimeout(this.timer);
            this.timer = setTimeout(() => {
                this.show = false;
            }, 5000);
        }
    }"
    x-on:show-toast.window="showToast($event.detail)"
    x-show="show"
    x-transition:enter="transform ease-out duration-300 transition"
    x-transition:enter-start="translate-y-2 opacity-0 sm:translate-y-0 sm:translate-x-2"
    x-transition:enter-end="translate-y-0 opacity-100 sm:translate-x-0"
    x-transition:leave="transition ease-in duration-100"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    class="fixed {{ $positionClassess }} z-50 w-full max-w-xs"
    style="display: none"
>
    <div
        id="toast-interactive"
        class="w-full max-w-xs p-2.5 text-gray-500 bg-white rounded shadow dark:bg-gray-800 dark:text-gray-400"
        :class="{
            'border-l-4 border-green-500': type === 'success',
            'border-l-4 border-red-500': type === 'error',
            'border-l-4 border-yellow-500': type === 'warning',
            'border-l-4 border-blue-500': type === 'info',
        }"
        role="alert"
    >
        <div class="flex" >
            <div
                class="inline-flex items-center justify-center flex-shrink-0 w-8 h-8 rounded-full"
                :class="{
                    'bg-green-100 text-green-500 dark:bg-green-800 dark:text-green-200': type === 'success',
                    'bg-red-100 text-red-500 dark:bg-red-800 dark:text-red-200': type === 'error',
                    'bg-yellow-100 text-yellow-500 dark:bg-yellow-800 dark:text-yellow-200': type === 'warning',
                    'bg-blue-100 text-blue-500 dark:bg-blue-800 dark:text-blue-200': type === 'info',
                }"
            >
                <!-- Success Icon -->
                <svg x-show="type === 'success'" class="w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5Zm3.707 8.207-4 4a1 1 0 0 1-1.414 0l-2-2a1 1 0 0 1 1.414-1.414L9 10.586l3.293-3.293a1 1 0 0 1 1.414 1.414Z"/>
                </svg>
                <!-- Error Icon -->
                <svg x-show="type === 'error'" class="w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5Zm3.707 11.793a1 1 0 1 1-1.414 1.414L10 11.414l-2.293 2.293a1 1 0 0 1-1.414-1.414L8.586 10 6.293 7.707a1 1 0 0 1 1.414-1.414L10 8.586l2.293-2.293a1 1 0 0 1 1.414 1.414L11.414 10l2.293 2.293Z"/>
                </svg>
                <!-- Warning Icon -->
                <svg x-show="type === 'warning'" class="w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM10 15a1 1 0 1 1 0-2 1 1 0 0 1 0 2Zm1-4a1 1 0 0 1-2 0V6a1 1 0 0 1 2 0v5Z"/>
                </svg>
                 <!-- Info Icon -->
                <svg x-show="type === 'info'" class="w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z"/>
                </svg>
            </div>
            <div class="ms-3 text-sm font-normal" x-text="message"></div>
        </div>
    </div>
</div>