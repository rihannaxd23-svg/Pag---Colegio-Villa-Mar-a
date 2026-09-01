@props([
    'variant' => 'blue',
    'href' => null,
    'type' => 'button',
])

@php
    $baseClasses = 'inline-flex items-center justify-center px-5 py-2.5 text-sm font-semibold rounded-lg transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer';
    
    $variants = [
        'blue' => 'bg-vm-red text-white hover:bg-vm-red-dark focus:ring-vm-red shadow-md hover:shadow-lg',
        'red' => 'bg-vm-red text-white hover:bg-vm-red-dark focus:ring-vm-red shadow-md hover:shadow-lg',
        'white' => 'bg-white text-vm-red hover:bg-slate-100 focus:ring-slate-300 border border-slate-200 shadow-sm',
        'outline-blue' => 'border-2 border-vm-red text-vm-red hover:bg-vm-red hover:text-white focus:ring-vm-red',
        'outline-red' => 'border-2 border-vm-red text-vm-red hover:bg-vm-red hover:text-white focus:ring-vm-red',
    ];

    $classes = $baseClasses . ' ' . ($variants[$variant] ?? $variants['blue']);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </button>
@endif
