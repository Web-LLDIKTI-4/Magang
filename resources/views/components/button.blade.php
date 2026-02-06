@props([
    'type' => 'link',
    'route' => 'javascript:void(0)',
    'class' => 'btn-primary',
    'icon' => null,
    'title' => null,
    // Delete button attributes
    'deleteId' => null,
    'deleteUrl' => null,
    'deleteTable' => null,
    'deleteMethod' => 'PUT',
    'deleteIdField' => 'id',
    // Modal button attributes
    'modal' => null,
    'modalSrc' => null,
])

@php
    $attributes = $attributes->merge([
        'class' => 'btn btn-sm ' . $class,
        'title' => $title,
    ]);
    
    if ($deleteId) {
        $attributes = $attributes->merge([
            'id' => 'hapus_' . $deleteId,
            'data-url' => $deleteUrl,
            'data-table' => $deleteTable,
            'data-method' => $deleteMethod,
            'data-id-field' => $deleteIdField,
        ]);
    }
    
    $useModalHref = false;
    if ($modal) {
        $attributes = $attributes->merge([
            'data-bs-toggle' => 'modal',
            'data-src' => $modalSrc,
        ])->class(['modalButton']);
        $useModalHref = true;
    }
@endphp

@if ($type == 'button')
    <button {{ $attributes }}>
        @if ($icon)<i class="{{ $icon }}"></i>@endif
        {{ $slot }}
    </button>
@else
    <a href="{{ $useModalHref ? '#' . $modal : $route }}" {{ $attributes }}>
        @if ($icon)<i class="{{ $icon }}"></i>@endif
        {{ $slot }}
    </a>
@endif