@props([
    'title' => null,
    'subtitle' => null,
    'badge' => null,
    'badgeColor' => 'red',
    'icon' => null,
    'iconColor' => 'red',
])

@php
    $badgeColors = [
        'red'  => 'vm-badge',
        'blue' => 'vm-badge vm-badge-blue',
        'gold' => 'vm-badge vm-badge-gold',
    ];
    $badgeClass = $badgeColors[$badgeColor] ?? $badgeColors['red'];

    $iconColors = [
        'red'  => 'vm-icon-red',
        'blue' => 'vm-icon-blue',
        'gold' => 'vm-icon-gold',
        'green'=> 'vm-icon-green',
    ];
    $iconClass = $iconColors[$iconColor] ?? $iconColors['red'];
@endphp

<div {{ $attributes->merge(['class' => 'vm-card p-6 sm:p-8 flex flex-col justify-between']) }}>
    <div>
        @if ($icon)
            <div class="mb-5">
                <div class="vm-icon-badge {{ $iconClass }}">
                    {!! $icon !!}
                </div>
            </div>
        @endif

        @if ($badge || $title || $subtitle)
            <div class="mb-4 space-y-2">
                @if ($badge)
                    <span class="{{ $badgeClass }}">
                        {{ $badge }}
                    </span>
                @endif

                @if ($title)
                    <h3 class="text-xl sm:text-2xl font-bold text-vm-red tracking-tight">
                        {{ $title }}
                    </h3>
                @endif

                @if ($subtitle)
                    <p class="text-xs sm:text-sm text-slate-500 font-medium">
                        {{ $subtitle }}
                    </p>
                @endif
            </div>
        @endif

        <div class="text-slate-600 text-sm leading-relaxed">
            {{ $slot }}
        </div>
    </div>

    @if (isset($footer))
        <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between text-xs">
            {{ $footer }}
        </div>
    @endif
</div>

