@props(['variant' => 'primary', 'text' => 'default badge'])

@php
    $variantClassess = [
        "primary" => "bg-blue-100 text-blue-500 dark:bg-blue-900 dark:text-blue-300",
        "danger" => "bg-red-100 text-red-500 dark:bg-red-900 dark:text-red-300",
        "warning" => "bg-yellow-100 text-yellow-500 dark:bg-yellow-900 dark:text-yellow-300",
        "success" => "bg-green-100 text-green-500 dark:bg-green-900 dark:text-green-300",
    ][$variant];

    $badgeClassess = collect([
        'text-xs font-medium px-2.5 py-0.5 rounded',
        $variantClassess
    ])->filter()->implode(' ');
@endphp

<div class="{{ $badgeClassess }}" >
    {{ $text }}
</div>