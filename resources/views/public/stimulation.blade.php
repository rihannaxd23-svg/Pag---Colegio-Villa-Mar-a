@extends('layouts.app')
@section('title', 'Estimulación Temprana — Colegio Villa María')

@section('content')
    <x-breadcrumbs :items="['Niveles Educativos' => route('levels'), 'Estimulación Temprana' => '']" />

    <!-- Header Banner -->
    <section class="py-20 bg-vm-red bg-gradient-to-b from-vm-red-dark via-vm-red/90 to-vm-red-dark text-white relative overflow-hidden">
        
        <!-- Imagen de fondo administrable desde Galería con degradado institucional -->
        <div class="absolute inset-0 pointer-events-none overflow-hidden">
            @php
                $bgUrl = $bannerImage?->image_url ?? 'https://images.unsplash.com/photo-1544717305-2782549b5136?auto=format&fit=crop&w=1920&q=80';
            @endphp
            <img src="{{ $bgUrl }}" alt="{{ $bannerImage?->title ?? 'Estimulación Temprana — Colegio Villa María' }}" class="w-full h-full object-cover opacity-50 scale-105 filter brightness-90">
            <div class="absolute inset-0 bg-gradient-to-t from-vm-red-dark/95 via-vm-red/60 to-vm-red-dark/85"></div>
            <div class="absolute -top-32 -left-32 w-[500px] h-[500px] bg-gradient-to-br from-vm-red/20 via-vm-red-dark/10 to-transparent rounded-full blur-[120px] pointer-events-none"></div>
            <div class="absolute -bottom-32 -right-32 w-[500px] h-[500px] bg-white/10 rounded-full blur-[100px] pointer-events-none"></div>
        </div>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="max-w-3xl space-y-4 reveal">
                <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/15 border border-white/30 text-white text-xs font-black uppercase tracking-widest">
                    Primera Infancia • 6 Meses a 2 Años
                </span>
                <h1 class="text-4xl sm:text-6xl font-black tracking-tight uppercase">Estimulación Temprana</h1>
                <p class="text-slate-200 text-lg sm:text-xl font-light leading-relaxed">
                    Potenciamos las capacidades neurológicas, sensoriales y socioemocionales de tu bebé en un ambiente de amor, seguridad y juego guiado.
                </p>
                <div class="pt-4 flex flex-wrap gap-4">
                    <a href="{{ route('admissions') }}" class="px-6 py-3.5 rounded-xl bg-vm-red hover:bg-vm-red-dark text-white text-xs font-bold uppercase tracking-wider transition-all transform hover:-translate-y-0.5 shadow-lg shadow-vm-red/30">
                        Postular a Estimulación
                    </a>
                    <a href="{{ route('contact') }}" class="px-6 py-3.5 rounded-xl bg-white/10 hover:bg-white/20 text-white text-xs font-bold transition-colors border border-white/20">
                        Agendar Visita Guiada
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Propuesta y Pilares de Aprendizaje -->
    <section class="py-20 bg-vm-red/[0.08] text-slate-900 relative overflow-hidden">
        <div class="absolute -top-32 -right-32 w-[500px] h-[500px] bg-vm-red/5 rounded-full blur-[120px] pointer-events-none"></div>
        <div class="absolute -bottom-32 -left-32 w-[450px] h-[450px] bg-vm-blue-light/30 rounded-full blur-[100px] pointer-events-none"></div>
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-20">
            
            <!-- Bloque Principal con Imagen -->
            <div class="vm-card p-8 sm:p-12 reveal">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                    <div class="lg:col-span-6">
                        <div class="rounded-2xl overflow-hidden border border-slate-100 shadow-md relative group">
                            <img src="{{ $level?->cover_image_url ?? 'https://images.unsplash.com/photo-1544717305-2782549b5136?auto=format&fit=crop&w=1000&q=80' }}"
                                 alt="Estimulación Temprana Colegio Villa María"
                                 class="w-full h-80 sm:h-[450px] object-cover group-hover:scale-105 transition-transform duration-700">
                            <div class="absolute top-4 left-4">
                                <span class="vm-badge vm-badge-solid shadow-sm">
                                    Primera Infancia
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="lg:col-span-6 space-y-6">
                        <div>
                            <span class="vm-section-label">
                                {{ $level?->subtitle ?? 'Bebés y Niños de 6 meses a 2 años' }}
                            </span>
                            <h2 class="text-3xl sm:text-4xl font-bold text-vm-red tracking-tight mt-1">
                                El Mejor Comienzo para su Desarrollo Integral
                            </h2>
                        </div>
                        <p class="text-slate-600 text-base sm:text-lg leading-relaxed">
                            {{ $level?->description ?? 'Nuestro programa de Estimulación Temprana está diseñado por especialistas en neurodesarrollo infantil para brindar estímulos sensoriales, psicomotrices y lingüísticos oportunos, respetando el ritmo biológico y emocional de cada niño.' }}
                        </p>
                        <div class="space-y-3 pt-2">
                            <h4 class="text-xs font-bold uppercase tracking-wider text-slate-700">Pilares del Programa:</h4>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                @php
                                    $features = $level?->features ?? [
                                        'Estimulación sensorial y psicomotriz temprana',
                                        'Desarrollo del lenguaje y expresión musical',
                                        'Fortalecimiento del apego seguro y socialización',
                                        'Aulas acolchadas, climatizadas y material no tóxico',
                                        'Acompañamiento psicopedagógico y talleres para padres',
                                        'Talleres de estimulación multisensorial y ritmo'
                                    ];
                                @endphp
                                @foreach($features as $feat)
                                    <div class="flex items-center gap-3 text-sm text-slate-700 bg-slate-50/80 p-3 rounded-xl border border-slate-100">
                                        <span class="vm-icon-badge vm-icon-red w-6 h-6 text-xs shrink-0 font-bold">✓</span>
                                        <span class="font-medium text-xs">{{ $feat }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="pt-4 flex flex-wrap gap-4">
                            <a href="{{ route('admissions') }}" class="px-6 py-3 rounded-xl bg-vm-red hover:bg-vm-red-dark text-white text-xs font-bold uppercase tracking-wider transition-colors shadow-sm">
                                Postular a este Nivel
                            </a>
                            <a href="{{ route('contact') }}" class="px-6 py-3 rounded-xl bg-white border border-slate-200 hover:border-vm-red text-slate-700 hover:text-vm-red text-xs font-bold transition-colors shadow-xs">
                                Solicitar Información
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Etapas por Edad -->
            <div class="space-y-8 pt-6 reveal">
                <div class="text-center max-w-2xl mx-auto space-y-3">
                    <span class="vm-section-label">Etapas de Desarrollo</span>
                    <h3 class="text-3xl font-bold text-vm-red tracking-tight">Acompañamiento por Grupos de Edad</h3>
                    <p class="text-slate-500 text-sm">Sesiones estructuradas con actividades adaptadas a los hitos madurativos de tu hijo.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <!-- Etapa 1 -->
                    <div class="vm-card p-8 space-y-4">
                        <div class="vm-icon-badge vm-icon-red text-2xl">
                            👶
                        </div>
                        <span class="vm-badge">6 a 12 Meses</span>
                        <h4 class="text-xl font-bold text-vm-red">Lactantes & Exploradores</h4>
                        <p class="text-slate-600 text-sm leading-relaxed">
                            Enfoque en control cefálico, volteo, sedestación, gateo, texturas, estimulación visual, auditiva y fortalecimiento del vínculo de confianza.
                        </p>
                    </div>

                    <!-- Etapa 2 -->
                    <div class="vm-card p-8 space-y-4">
                        <div class="vm-icon-badge vm-icon-blue text-2xl">
                            🚶
                        </div>
                        <span class="vm-badge vm-badge-blue">12 a 18 Meses</span>
                        <h4 class="text-xl font-bold text-vm-red">Gateadores & Caminantes</h4>
                        <p class="text-slate-600 text-sm leading-relaxed">
                            Consolidación de la marcha independiente, equilibrio, motricidad fina, prensión en pinza, balbuceo guiado e iniciación en la interacción con pares.
                        </p>
                    </div>

                    <!-- Etapa 3 -->
                    <div class="vm-card p-8 space-y-4">
                        <div class="vm-icon-badge vm-icon-gold text-2xl">
                            🎨
                        </div>
                        <span class="vm-badge vm-badge-gold">18 a 24 Meses</span>
                        <h4 class="text-xl font-bold text-vm-red">Pequeños Creadores</h4>
                        <p class="text-slate-600 text-sm leading-relaxed">
                            Ampliación del vocabulario, resolución simple de problemas, juego simbólico, expresión plástica con dactilopintura y preparación para Inicial.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Infraestructura Especializada -->
            <div class="vm-card p-8 sm:p-12 bg-gradient-to-br from-slate-900 to-vm-red-dark text-white reveal relative overflow-hidden">
                <div class="relative z-10 max-w-3xl space-y-6">
                    <span class="inline-block text-xs font-bold text-red-300 uppercase tracking-widest">Espacios Seguros y Confortables</span>
                    <h3 class="text-3xl sm:text-4xl font-bold text-white tracking-tight">Ambientes Diseñados Exclusivamente para la Primera Infancia</h3>
                    <p class="text-slate-300 text-base leading-relaxed">
                        Nuestras salas de estimulación cuentan con pisos antimpacto higienizados, módulos psicomotrices de espuma de alta densidad, iluminación natural, climatización controlada y circuito cerrado de monitoreo para la tranquilidad de los padres.
                    </p>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 pt-4 text-center">
                        <div class="p-4 rounded-xl bg-white/10 border border-white/10 backdrop-blur-xs">
                            <span class="block text-2xl font-black text-white" data-counter>100%</span>
                            <span class="text-xs text-slate-300 font-medium">Material Acolchado</span>
                        </div>
                        <div class="p-4 rounded-xl bg-white/10 border border-white/10 backdrop-blur-xs">
                            <span class="block text-2xl font-black text-white" data-counter>1:5</span>
                            <span class="text-xs text-slate-300 font-medium">Ratio Docente/Bebé</span>
                        </div>
                        <div class="p-4 rounded-xl bg-white/10 border border-white/10 backdrop-blur-xs">
                            <span class="block text-2xl font-black text-white" data-counter>24/7</span>
                            <span class="text-xs text-slate-300 font-medium">Tópico y Primeros Auxilios</span>
                        </div>
                        <div class="p-4 rounded-xl bg-white/10 border border-white/10 backdrop-blur-xs">
                            <span class="block text-2xl font-black text-white" data-counter>Clima</span>
                            <span class="text-xs text-slate-300 font-medium">Ambientes Confortables</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Navegación entre Niveles -->
            <div class="pt-8 text-center space-y-4">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-widest">Explora Nuestra Propuesta Completa</span>
                <div class="flex flex-wrap items-center justify-center gap-3">
                    <a href="{{ route('levels') }}" class="px-5 py-2.5 rounded-full text-xs font-bold bg-white hover:bg-slate-100 text-slate-700 transition-colors border border-slate-200 shadow-xs">
                        Ver Todos los Niveles
                    </a>
                    <a href="{{ route('levels') }}#inicial" class="px-5 py-2.5 rounded-full text-xs font-bold bg-white hover:bg-slate-100 text-slate-700 transition-colors border border-slate-200 shadow-xs">
                        Nivel Inicial
                    </a>
                    <a href="{{ route('levels') }}#primaria" class="px-5 py-2.5 rounded-full text-xs font-bold bg-white hover:bg-slate-100 text-slate-700 transition-colors border border-slate-200 shadow-xs">
                        Nivel Primaria
                    </a>
                    <a href="{{ route('levels') }}#secundaria" class="px-5 py-2.5 rounded-full text-xs font-bold bg-white hover:bg-slate-100 text-slate-700 transition-colors border border-slate-200 shadow-xs">
                        Nivel Secundaria
                    </a>
                </div>
            </div>

        </div>
    </section>

    <x-cta-admission />
@endsection

