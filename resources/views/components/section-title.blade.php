@props([
    'title',
    'subtitle' => null,
    'tag' => null,
    'align' => 'center',
])

@php
    $alignClass = [
        'center' => 'text-center items-center',
        'left' => 'text-left items-start',
        'right' => 'text-right items-end',
    ][$align] ?? 'text-center items-center';
@endphp

<div {{ $attributes->merge(['class' => "flex flex-col mb-10 {$alignClass}"]) }}>
    @if ($tag)
        <span class="vm-badge mb-3">
            <span class="w-1.5 h-1.5 rounded-full bg-vm-red inline-block"></span>
            {{ $tag }}
        </span>
    @endif

    <h2 class="text-3xl sm:text-4xl font-bold text-vm-red tracking-tight">
        {{ $title }}
    </h2>

    @if ($subtitle)
        <p class="mt-3 text-base sm:text-lg text-slate-600 max-w-2xl font-light">
            {{ $subtitle }}
        </p>
    @endif

    <div class="mt-4 flex items-center gap-1.5">
        <span class="w-10 h-1 bg-vm-red rounded-full"></span>
        <span class="w-2.5 h-1 bg-vm-gold rounded-full"></span>
    </div>
</div>

