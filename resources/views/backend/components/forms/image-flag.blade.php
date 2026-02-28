@props(['lang'])

@php
    $flagPath = getFlagPath($lang);
@endphp

<img
    src="{{ $flagPath }}" 
    alt="{{ strtoupper($lang) }}"
>