@props(['name' => 'user-outline'])
@php
    $directFileIcon = "icons." . $name;
@endphp
<x-dynamic-component :component="$directFileIcon" {{ $attributes }} />