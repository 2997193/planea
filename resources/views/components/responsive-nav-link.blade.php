{{-- bootstrap el mismo enlace sirve para escritorio y mvil: el navbar colapsa solo --}}
@props(['active' => false])

<a {{ $attributes->class(['nav-link', 'active' => $active]) }}>
    {{ $slot }}
</a>
