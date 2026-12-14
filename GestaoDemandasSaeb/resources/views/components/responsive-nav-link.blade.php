@props(['active'])

@php
$classes = ($active ?? false)
            ? 'nav-link d-block w-100 ps-3 py-2 border-start border-4 border-primary text-primary fw-semibold bg-primary bg-opacity-10'
            : 'nav-link d-block w-100 ps-3 py-2 border-start border-4 border-transparent text-secondary';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
