@extends('layouts.app')
@section('title', 'Conócenos — Historia, Misión y Valores')
@section('content')
    <x-breadcrumbs :items="['Conócenos' => '']" />
    <!-- Header Banner -->
    <section class="py-24 bg-vm-red bg-gradient-to-b from-vm-red-dark via-vm-red/90 to-vm-red-dark text-white relative overflow-hidden">
        
        <!-- Imagen de fondo administrable desde Galería con degradado institucional -->
        <div class="absolute inset-0 pointer-events-none overflow-hidden">
            @php
                $bgUrl = $bannerImage?->image_url ?? 'https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1920&q=80';
            @endphp
            <img src="{{ $bgUrl }}" alt="{{ $bannerImage?->title ?? 'Conócenos — Colegio Villa María' }}" class="w-full h-full object-cover opacity-50 scale-105 filter brightness-90">
            <div class="absolute inset-0 bg-gradient-to-t from-vm-red-dark/95 via-vm-red/60 to-vm-red-dark/85"></div>
            <div class="absolute -top-32 -left-32 w-[500px] h-[500px] bg-gradient-to-br from-vm-red/20 via-vm-red-dark/10 to-transparent rounded-full blur-[120px] pointer-events-none"></div>
            <div class="absolute -bottom-32 -right-32 w-[500px] h-[500px] bg-white/10 rounded-full blur-[100px] pointer-events-none"></div>
        </div>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="max-w-3xl space-y-5 reveal">
                <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/15 border border-white/30 text-white text-xs font-mono uppercase tracking-widest backdrop-blur-xs">
                    <span class="w-2 h-2 rounded-full bg-white animate-ping"></span>
                    Nuestra Identidad & Trayectoria
                </span>
                <h1 class="text-4xl sm:text-6xl lg:text-7xl font-black tracking-tight uppercase leading-tight">
                    Conócenos
                </h1>
                <p class="text-slate-100 text-lg sm:text-xl font-light leading-relaxed">
                    Más de 50 años liderando la formación integral, humana y académica de generaciones comprometidas con el Perú.
                </p>
            </div>
        </div>
    </section>

    <!-- Misión y Visión -->
    <section class="py-20 bg-vm-cream text-slate-900 border-b border-slate-100 relative overflow-hidden">
        <div class="absolute -top-32 -right-32 w-[500px] h-[500px] bg-vm-red/5 rounded-full blur-[120px] pointer-events-none"></div>
        <div class="absolute -bottom-32 -left-32 w-[450px] h-[450px] bg-vm-blue-light/30 rounded-full blur-[100px] pointer-events-none"></div>
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="vm-card p-8 sm:p-10 space-y-5 reveal delay-100">
                    <div class="vm-icon-badge vm-icon-red text-xl">🎯</div>
                    <div>
                        <h2 class="text-2xl sm:text-3xl font-bold text-vm-red tracking-tight">Nuestra Misión</h2>
                        <p class="text-slate-600 text-base leading-relaxed mt-3">Formar estudiantes líderes con sólida formación científica, humanista y cristiana, capaces de transformar su entorno con pensamiento crítico, principios éticos y vocación de servicio.</p>
                    </div>
                </div>
                <div class="vm-card p-8 sm:p-10 space-y-5 reveal delay-200">
                    <div class="vm-icon-badge vm-icon-blue text-xl">🔭</div>
                    <div>
                        <h2 class="text-2xl sm:text-3xl font-bold text-vm-red tracking-tight">Nuestra Visión</h2>
                        <p class="text-slate-600 text-base leading-relaxed mt-3">Ser reconocidos como una institución educativa referente a nivel nacional por nuestra excelencia académica, innovación pedagógica y egresados íntegros que construyen el futuro.</p>
                    </div>
                </div>
            </div>

            <!-- Valores -->
            <div class="mt-20 reveal">
                <div class="text-center max-w-3xl mx-auto space-y-3 mb-12">
                    <span class="vm-section-label">Fundamentos Éticos</span>
                    <h3 class="text-2xl sm:text-3xl font-bold text-vm-red tracking-tight">Valores Institucionales</h3>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
                    <div class="vm-card p-5 text-center space-y-3 flex flex-col items-center">
                        <div class="vm-icon-badge vm-icon-gold">✨</div>
                        <h4 class="font-bold text-vm-red text-sm">Excelencia</h4>
                        <p class="text-[11px] text-slate-500">Superación constante</p>
                    </div>
                    <div class="vm-card p-5 text-center space-y-3 flex flex-col items-center">
                        <div class="vm-icon-badge vm-icon-blue">🕊️</div>
                        <h4 class="font-bold text-vm-red text-sm">Fe y Ética</h4>
                        <p class="text-[11px] text-slate-500">Principios cristianos</p>
                    </div>
                    <div class="vm-card p-5 text-center space-y-3 flex flex-col items-center">
                        <div class="vm-icon-badge vm-icon-red">🤝</div>
                        <h4 class="font-bold text-vm-red text-sm">Solidaridad</h4>
                        <p class="text-[11px] text-slate-500">Compromiso social</p>
                    </div>
                    <div class="vm-card p-5 text-center space-y-3 flex flex-col items-center">
                        <div class="vm-icon-badge vm-icon-blue">⏱️</div>
                        <h4 class="font-bold text-vm-red text-sm">Disciplina</h4>
                        <p class="text-[11px] text-slate-500">Orden y constancia</p>
                    </div>
                    <div class="vm-card p-5 text-center space-y-3 flex flex-col items-center">
                        <div class="vm-icon-badge vm-icon-gold">💡</div>
                        <h4 class="font-bold text-vm-red text-sm">Innovación</h4>
                        <p class="text-[11px] text-slate-500">Creatividad STEAM</p>
                    </div>
                    <div class="vm-card p-5 text-center space-y-3 flex flex-col items-center">
                        <div class="vm-icon-badge vm-icon-green">🌱</div>
                        <h4 class="font-bold text-vm-red text-sm">Liderazgo</h4>
                        <p class="text-[11px] text-slate-500">Iniciativa y empatía</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Línea de Tiempo -->
    <section class="py-24 bg-vm-red/[0.08] text-slate-900 border-b border-slate-200 relative overflow-hidden relative overflow-hidden">
        <div class="absolute -top-32 -right-32 w-[500px] h-[500px] bg-vm-red/5 rounded-full blur-[120px] pointer-events-none"></div>
        <div class="absolute -bottom-32 -left-32 w-[450px] h-[450px] bg-vm-blue-light/30 rounded-full blur-[100px] pointer-events-none"></div>
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center max-w-3xl mx-auto space-y-3 mb-16 reveal">
                <span class="vm-section-label">Nuestra Trayectoria</span>
                <h2 class="text-3xl sm:text-5xl font-bold text-vm-red tracking-tight">Historia del Colegio</h2>
                <p class="text-slate-600 text-base sm:text-lg">Un camino de vocación, crecimiento y trascendencia educativa.</p>
            </div>
            <div class="relative border-l-2 border-slate-200 max-w-3xl mx-auto space-y-12 pl-6 sm:pl-10">
                @forelse($history as $index => $item)
                    <div class="relative group reveal delay-{{ min(($index + 1) * 100, 500) }}">
                        <!-- Círculo del Timeline -->
                        <div class="absolute -left-[31px] sm:-left-[47px] top-1.5 w-6 h-6 rounded-full bg-white border-4 border-vm-red group-hover:scale-125 transition-transform shadow-md"></div>
                        
                        <!-- Tarjeta del Hito -->
                        <div class="vm-card p-6 sm:p-8 space-y-3">
                            <span class="vm-badge">{{ $item->year_label }}</span>
                            <h3 class="text-xl sm:text-2xl font-bold text-vm-red tracking-tight">{{ $item->title }}</h3>
                            <p class="text-slate-600 text-sm leading-relaxed">{{ $item->description }}</p>
                            @if($item->image_url)
                                <div class="mt-4 rounded-xl overflow-hidden h-48 border border-slate-100 shadow-sm">
                                    <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="w-full h-full object-cover">
                                </div>
                            @endif

                        </div>
                    </div>
                @empty
                    <p class="text-slate-400 text-center py-8">Hitos históricos en edición.</p>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Nuestra Comunidad -->
    <section class="py-24 bg-vm-cream text-slate-900 relative overflow-hidden">
        <div class="absolute -top-32 -right-32 w-[500px] h-[500px] bg-vm-red/5 rounded-full blur-[120px] pointer-events-none"></div>
        <div class="absolute -bottom-32 -left-32 w-[450px] h-[450px] bg-vm-blue-light/30 rounded-full blur-[100px] pointer-events-none"></div>
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div class="space-y-6 reveal-left">
                    <span class="vm-section-label">Familia Villa María</span>
                    <h2 class="text-3xl sm:text-4xl font-bold text-vm-red tracking-tight leading-tight">Nuestra Comunidad</h2>
                    <p class="text-slate-600 text-base leading-relaxed">Creemos firmemente en la alianza entre la escuela, los padres de familia y los educadores. Juntos creamos un ecosistema formativo cálido, respetuoso y estimulante.</p>
                    <div class="grid grid-cols-2 gap-4 pt-2">
                        <div class="vm-card p-6 space-y-2">
                            <div class="vm-icon-badge vm-icon-red mb-1">🎓</div>
                            <p class="text-3xl font-bold text-vm-red">+1,200</p>
                            <p class="text-xs text-slate-500 font-medium">Estudiantes en formación</p>
                        </div>
                        <div class="vm-card p-6 space-y-2">
                            <div class="vm-icon-badge vm-icon-blue mb-1">👨‍🏫</div>
                            <p class="text-3xl font-bold text-vm-red">+60</p>
                            <p class="text-xs text-slate-500 font-medium">Docentes especialistas</p>
                        </div>
                    </div>
                    <div class="pt-2">
                        <a href="{{ route('teachers') }}" class="px-6 py-3 rounded-xl bg-vm-red text-white text-xs font-bold hover:bg-vm-red-dark transition-colors inline-block shadow-sm">Conoce a nuestros docentes →</a>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4 reveal-right">
                    @php
                        $com1 = isset($communityImages) ? $communityImages->get(0) : null;
                        $com2 = isset($communityImages) ? $communityImages->get(1) : null;
                        $com1Url = $com1?->image_url ?? 'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?auto=format&fit=crop&w=600&q=80';
                        $com2Url = $com2?->image_url ?? 'https://images.unsplash.com/photo-1571260899304-425eee4c7efc?auto=format&fit=crop&w=600&q=80';
                    @endphp
                    <img src="{{ $com1Url }}" alt="{{ $com1?->title ?? 'Comunidad Villa María' }}" class="w-full h-64 object-cover rounded-2xl border border-slate-100 shadow-md">
                    <img src="{{ $com2Url }}" alt="{{ $com2?->title ?? 'Estudiantes en el patio' }}" class="w-full h-64 object-cover rounded-2xl border border-slate-100 shadow-md mt-8">
                </div>
            </div>
        </div>
    </section>
    <x-cta-admission />
@endsection

