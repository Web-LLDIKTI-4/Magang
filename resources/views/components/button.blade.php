@props([
    'type' => '#',
    'route' => null,
    'class' => 'btn-primary',
])

@if ($type == 'button')
    <button class="btn btn-sm {{ $class }}">
        {{ $slot }}
    </button>
@else
    <a class="btn btn-sm {{ $class }}" href="{{ $route }}">
        {{ $slot }}
    </a>
@endif