@props([
    'title',
    'badge' => null,
    'description' => null,
    'bgUrl' => 'https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1920&q=80',
    'bgAlt' => null,
    'minHeight' => 'min-h-[50vh] sm:min-h-[60vh]',
])

<!-- Header Banner Estandarizado -->
<section {{ $attributes->merge(['class' => "vm-page-hero relative {$minHeight} flex flex-col justify-center bg-slate-950 text-white overflow-hidden py-16 sm:py-24"]) }}>
    <!-- Imagen de fondo administrable de alta resolución -->
    <div class="absolute inset-0 pointer-events-none overflow-hidden select-none">
        <img src="{{ $bgUrl }}" 
             alt="{{ $bgAlt ?? $title }}" 
             class="vm-page-hero-image w-full h-full object-cover object-center"
             loading="eager">
        
        <!-- Degradado suave direccional: protege tipografía blanca en el lado izquierdo y deja la fotografía nítida y libre a la derecha -->
        <div class="absolute inset-0 bg-gradient-to-r from-slate-950/80 via-slate-950/40 to-transparent"></div>
        <!-- Sutil viñeta vertical superior/inferior para contraste -->
        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-transparent to-black/20"></div>
        <div class="vm-page-hero-grid absolute inset-0"></div>
        <div class="vm-page-hero-panel absolute top-0 bottom-0 right-0 hidden md:block"></div>
    </div>

    <!-- Contenedor de Textos HTML Superpuestos -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 w-full">
        <div class="vm-page-hero-copy max-w-3xl space-y-4">
            @if(!empty($badge))
                <div>
                    <span class="vm-page-hero-badge inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/15 border border-white/30 text-white text-xs font-black uppercase tracking-widest drop-shadow-md backdrop-blur-xs">
                        {{ $badge }}
                    </span>
                </div>
            @endif

            <h1 class="vm-page-hero-title text-3xl sm:text-5xl lg:text-6xl font-black tracking-tight uppercase text-white drop-shadow-lg leading-tight break-words">
                {{ $title }}
            </h1>

            @if(!empty($description))
                <p class="vm-page-hero-description text-slate-100 text-base sm:text-lg md:text-xl font-light leading-relaxed drop-shadow-md max-w-2xl">
                    {{ $description }}
                </p>
            @endif

            {{ $slot }}
        </div>
    </div>
</section>
