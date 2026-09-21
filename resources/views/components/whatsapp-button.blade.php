@php
    $phone = preg_replace('/\D/', '', $whatsappNumber ?? '51926871632');
    if (!str_starts_with($phone, '51')) { $phone = '51' . $phone; }
    $chatOptions = [
        ['label' => 'Admisión 2027', 'message' => 'Hola, deseo información sobre el proceso de admisión 2027.'],
        ['label' => 'Niveles educativos', 'message' => 'Hola, deseo información sobre los niveles educativos.'],
        ['label' => 'Pensiones y costos', 'message' => 'Hola, deseo información sobre pensiones y costos.'],
        ['label' => 'Cita con psicología', 'message' => 'Hola, deseo agendar una cita con el área de psicología.'],
        ['label' => 'Hablar con un asesor', 'message' => 'Hola, deseo hablar con un asesor del colegio.'],
    ];
@endphp

<style>
    .vm-whatsapp-option {
        color: #061142;
        background: #fff;
        border: 1px solid #dbe3f3;
        transition: background .2s ease, color .2s ease, border-color .2s ease, transform .2s ease;
    }
    .vm-whatsapp-option:hover,
    .vm-whatsapp-option:focus-visible {
        color: #fff;
        background: #ed1c24;
        border-color: #ed1c24;
        transform: translateY(-1px);
        outline: none;
    }
</style>

<details class="group font-sans" style="position:fixed; right:1.5rem; bottom:1.5rem; width:3.5rem; height:3.5rem; z-index:9999;">
    <summary aria-label="Abrir opciones de atención por WhatsApp"
        class="flex h-14 w-14 cursor-pointer list-none items-center justify-center rounded-full text-white transition duration-200 hover:scale-105 focus:outline-none [&::-webkit-details-marker]:hidden"
        style="background:#25d366; box-shadow:0 12px 28px rgba(37,211,102,.42);">
        <span class="absolute inset-0 -z-10 rounded-full animate-ping opacity-40" style="background:#25d366; animation-duration:2.6s;"></span>
        <svg class="h-8 w-8" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
            <path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.48 1.32 5L2 22l5.25-1.38c1.47.8 3.13 1.22 4.79 1.22h.01c5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0012.04 2zm5.83 14.13c-.24.68-1.4 1.3-1.94 1.38-.5.08-1.12.11-1.81-.11-.42-.13-.95-.31-1.64-.6-2.89-1.25-4.77-4.16-4.92-4.35-.14-.19-1.18-1.57-1.18-3 0-1.42.75-2.12 1.01-2.41.27-.29.58-.36.78-.36.2 0 .39 0 .56.01.18.01.42-.07.66.5.24.58.82 2 .89 2.15.07.15.12.32.02.51-.09.19-.14.31-.28.48-.14.16-.29.36-.42.48-.14.13-.28.27-.12.53.16.27.71 1.17 1.53 1.9 1.05.94 1.94 1.23 2.21 1.37.27.14.43.12.59-.07.16-.19.68-.79.86-1.06.18-.27.36-.22.6-.13.24.09 1.53.72 1.79.85.26.13.44.19.5.3.06.11.06.63-.18 1.31z"/>
        </svg>
    </summary>

    <div class="overflow-y-auto rounded-2xl bg-white shadow-2xl"
         style="position:absolute; right:0; bottom:calc(100% + .75rem); width:min(21rem, calc(100vw - 2rem)); max-height:calc(100vh - 7rem); max-height:calc(100dvh - 7rem); box-shadow:0 20px 45px rgba(15,23,42,.22);">
        <div class="px-5 py-4 text-white" style="background:#b00e14; border-bottom:3px solid #ed1c24;">
            <div class="flex items-center gap-3">
                <span class="relative block shrink-0 overflow-hidden" style="width:42px; height:50px;" aria-label="Escudo Colegio Villa María">
                    <img src="{{ asset('images/logo-villamaria.png') }}" alt="Escudo Colegio Villa María"
                         style="position:absolute; width:98px; height:98px; max-width:none; left:-9px; top:-22px; object-fit:contain;">
                </span>
                <div>
                    <p class="text-sm font-extrabold">Colegio Villa María</p>
                    <p class="text-xs" style="color:#ffe5e7;">En línea · ¿Cómo podemos ayudarte?</p>
                </div>
            </div>
        </div>
        <div class="space-y-2 p-3" style="background:#f0f4fc;">
            <p class="rounded-xl rounded-tl-sm bg-white px-3 py-2.5 text-xs leading-relaxed shadow-sm" style="color:#334155; border:1px solid #dbe3f3;">Hola, selecciona una opción para iniciar tu consulta por WhatsApp.</p>
            @foreach ($chatOptions as $option)
                <a href="https://wa.me/{{ $phone }}?text={{ rawurlencode($option['message']) }}" target="_blank" rel="noopener noreferrer"
                    class="vm-whatsapp-option flex items-center justify-between rounded-xl px-3.5 py-3 text-xs font-bold shadow-sm">
                    <span>{{ $option['label'] }}</span><span aria-hidden="true">→</span>
                </a>
            @endforeach
        </div>
    </div>
</details>
