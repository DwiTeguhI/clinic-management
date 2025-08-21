@props([
    "variant" => "primary",
    "size" => "base",
    "type" => "button",
    "full" => false,
    "href" => false,
    "disabled" => false
])

@php
    $baseClasses = "inline-flex items-center justify-center font-medium text-center rounded focus:ring-2 focus:outline-none";

    $sizeClasses = [
        "xs" => "px-3 py-2 text-xs",
        "sm" => "px-3 py-2 text-sm",
        "base" => "px-5 py-2.5 text-sm",
        "lg" => "px-5 py-3 text-base",
        "xl" => "px-6 py-3.5 text-base"
    ][$size];

    $variantClasses = [
        "primary" => "text-white bg-blue-500 hover:bg-blue-600 focus:ring-blue-300 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800",
        "alternative" => "text-gray-900 bg-white border border-gray-200 hover:bg-gray-100 hover:text-blue-700 focus:z-10 focus:ring-gray-100 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700",
        "dark" => "text-white bg-gray-800 hover:bg-gray-900 focus:ring-gray-300 dark:bg-gray-800 dark:hover:bg-gray-700 dark:focus:ring-gray-700 dark:border-gray-700",
        "light" => "text-gray-900 bg-white border border-gray-300 hover:bg-gray-100 focus:ring-gray-100 dark:bg-gray-800 dark:text-white dark:border-gray-600 dark:hover:bg-gray-700 dark:hover:border-gray-600 dark:focus:ring-gray-700",
        "success" => "text-white bg-green-500 hover:bg-green-600 focus:ring-green-300 dark:bg-green-600 dark:hover:bg-green-700 dark:focus:ring-green-800",
        "danger" => "text-white bg-red-500 hover:bg-red-600 focus:ring-red-300 dark:bg-red-600 dark:hover:bg-red-700 dark:focus:ring-red-900",
        "warning" => "text-white bg-yellow-400 hover:bg-yellow-500 focus:ring-yellow-300 dark:focus:ring-yellow-900"
    ][$variant];

    $disabledClasses = "cursor-not-allowed opacity-50";
    $fullClasses = $full ? 'w-full' : '';
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->class([$baseClasses, $sizeClasses, $variantClasses, $fullClasses, $disabled ? $disabledClasses : '']) }} >
        {{ $slot }}
    </a>
@else
    <button type={{ $type }} {{ $attributes->class([$baseClasses, $sizeClasses, $variantClasses, $fullClasses, $disabled ? $disabledClasses : ''])->merge(['disabled' => $disabled]) }} >
        {{ $slot }}
    </button>
@endif