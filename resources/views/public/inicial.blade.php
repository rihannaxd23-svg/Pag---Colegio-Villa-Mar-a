@extends('layouts.app')
@section('title', 'Nivel Inicial — Colegio Villa María')

@section('content')
    <x-breadcrumbs :items="['Niveles Educativos' => route('levels'), 'Nivel Inicial' => '']" />

    <!-- Header Banner -->
    <section class="py-20 bg-vm-red bg-gradient-to-b from-vm-red-dark via-vm-red/90 to-vm-red-dark text-white relative overflow-hidden">
        
        <!-- Imagen de fondo administrable desde Galería con degradado institucional -->
        <div class="absolute inset-0 pointer-events-none overflow-hidden">
            @php
                $bgUrl = $bannerImage?->image_url ?? 'https://images.unsplash.com/photo-1503454537195-1dcabb73ffb9?auto=format&fit=crop&w=1920&q=80';
            @endphp
            <img src="{{ $bgUrl }}" alt="{{ $bannerImage?->title ?? 'Nivel Inicial — Colegio Villa María' }}" class="w-full h-full object-cover opacity-50 scale-105 filter brightness-90">
            <div class="absolute inset-0 bg-gradient-to-t from-vm-red-dark/95 via-vm-red/60 to-vm-red-dark/85"></div>
            <div class="absolute -top-32 -left-32 w-[500px] h-[500px] bg-gradient-to-br from-vm-red/20 via-vm-red-dark/10 to-transparent rounded-full blur-[120px] pointer-events-none"></div>
            <div class="absolute -bottom-32 -right-32 w-[500px] h-[500px] bg-white/10 rounded-full blur-[100px] pointer-events-none"></div>
        </div>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="max-w-3xl space-y-4 reveal">
                <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/15 border border-white/30 text-white text-xs font-black uppercase tracking-widest">
                    Primera Infancia • 3 a 5 Años
                </span>
                <h1 class="text-4xl sm:text-6xl font-black tracking-tight uppercase">Nivel Inicial</h1>
                <p class="text-slate-200 text-lg sm:text-xl font-light leading-relaxed">
                    Despertamos la curiosidad natural de los niños en un ambiente cálido, lúdico y seguro que impulsa su desarrollo integral antes del ingreso a Primaria.
                </p>
                <div class="pt-4 flex flex-wrap gap-4">
                    <a href="{{ route('admissions') }}" class="px-6 py-3.5 rounded-xl bg-vm-red hover:bg-vm-red-dark text-white text-xs font-bold uppercase tracking-wider transition-all transform hover:-translate-y-0.5 shadow-lg shadow-vm-red/30">
                        Postular a Inicial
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
                            <img src="{{ $level?->cover_image_url ?? 'https://images.unsplash.com/photo-1503454537195-1dcabb73ffb9?auto=format&fit=crop&w=1000&q=80' }}"
                                 alt="Nivel Inicial Colegio Villa María"
                                 class="w-full h-80 sm:h-[450px] object-cover group-hover:scale-105 transition-transform duration-700">
                            <div class="absolute top-4 left-4">
                                <span class="vm-badge vm-badge-solid shadow-sm">
                                    Nivel Inicial
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="lg:col-span-6 space-y-6">
                        <div>
                            <span class="vm-section-label">
                                {{ $level?->subtitle ?? 'Niños y Niñas de 3 a 5 años' }}
                            </span>
                            <h2 class="text-3xl sm:text-4xl font-bold text-vm-red tracking-tight mt-1">
                                Aprender Jugando, Crecer Explorando
                            </h2>
                        </div>
                        <p class="text-slate-600 text-base sm:text-lg leading-relaxed">
                            {{ $level?->description ?? 'Nuestro Nivel Inicial ofrece un entorno de aprendizaje basado en el juego, la exploración sensorial y el desarrollo emocional. Con docentes especializadas en primera infancia, cada aula es un espacio de descubrimiento donde los niños construyen las bases cognitivas, sociales y lingüísticas esenciales para su vida escolar.' }}
                        </p>
                        <div class="space-y-3 pt-2">
                            <h4 class="text-xs font-bold uppercase tracking-wider text-slate-700">Pilares del Programa:</h4>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                @php
                                    $features = $level?->features ?? [
                                        'Aprendizaje basado en el juego y la exploración',
                                        'Desarrollo del lenguaje oral y preescritura',
                                        'Iniciación al inglés con metodología lúdica',
                                        'Psicomotricidad, música y artes plásticas',
                                        'Formación en valores y convivencia pacífica',
                                        'Aulas ambientadas por proyectos temáticos',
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

            <!-- Etapas -->
            <div class="space-y-8 pt-6 reveal">
                <div class="text-center max-w-2xl mx-auto space-y-3">
                    <span class="vm-section-label">Ciclos de Aprendizaje</span>
                    <h3 class="text-3xl font-bold text-vm-red tracking-tight">Aulas por Grupos de Edad</h3>
                    <p class="text-slate-500 text-sm">Cada sección es atendida por docentes especializadas que diseñan experiencias acordes al momento evolutivo de cada grupo.</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="vm-card p-8 space-y-4">
                        <div class="vm-icon-badge vm-icon-red text-2xl">🌱</div>
                        <span class="vm-badge">3 Años</span>
                        <h4 class="text-xl font-bold text-vm-red">Pequeños Exploradores</h4>
                        <p class="text-slate-600 text-sm leading-relaxed">Adaptación al ambiente escolar, desarrollo de autonomía básica, juego paralelo, iniciación en normas de convivencia y estimulación sensorial con materiales naturales.</p>
                    </div>
                    <div class="vm-card p-8 space-y-4">
                        <div class="vm-icon-badge vm-icon-blue text-2xl">🎨</div>
                        <span class="vm-badge vm-badge-blue">4 Años</span>
                        <h4 class="text-xl font-bold text-vm-red">Creadores en Acción</h4>
                        <p class="text-slate-600 text-sm leading-relaxed">Consolidación del lenguaje oral, juego simbólico y cooperativo, prelectura, iniciación a la numeración, expresión plástica y musical, e inglés conversacional.</p>
                    </div>
                    <div class="vm-card p-8 space-y-4">
                        <div class="vm-icon-badge vm-icon-gold text-2xl">🚀</div>
                        <span class="vm-badge vm-badge-gold">5 Años</span>
                        <h4 class="text-xl font-bold text-vm-red">Listos para Primaria</h4>
                        <p class="text-slate-600 text-sm leading-relaxed">Preescritura, razonamiento matemático básico, lectura inicial de sílabas y palabras, autocontrol emocional y habilidades de trabajo colaborativo para el tránsito a Primaria.</p>
                    </div>
                </div>
            </div>

            <!-- Dark Card -->
            <div class="vm-card p-8 sm:p-12 bg-gradient-to-br from-slate-900 to-vm-red-dark text-white reveal relative overflow-hidden">
                <div class="relative z-10 max-w-3xl space-y-6">
                    <span class="inline-block text-xs font-bold text-red-300 uppercase tracking-widest">Espacios Pensados para la Infancia</span>
                    <h3 class="text-3xl sm:text-4xl font-bold text-white tracking-tight">Aulas Luminosas y Patios de Juego Seguros</h3>
                    <p class="text-slate-300 text-base leading-relaxed">Nuestras aulas de Inicial cuentan con mobiliario a escala infantil, rincones de aprendizaje temáticos (biblioteca, matemática, arte, ciencia), pizarras interactivas y amplios patios techados con pavimento antimpacto para el juego libre y estructurado.</p>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 pt-4 text-center">
                        <div class="p-4 rounded-xl bg-white/10 border border-white/10 backdrop-blur-xs">
                            <span class="block text-2xl font-black text-white" data-counter>1:15</span>
                            <span class="text-xs text-slate-300 font-medium">Ratio Docente/Alumno</span>
                        </div>
                        <div class="p-4 rounded-xl bg-white/10 border border-white/10 backdrop-blur-xs">
                            <span class="block text-2xl font-black text-white" data-counter>100%</span>
                            <span class="text-xs text-slate-300 font-medium">Aulas Climatizadas</span>
                        </div>
                        <div class="p-4 rounded-xl bg-white/10 border border-white/10 backdrop-blur-xs">
                            <span class="block text-2xl font-black text-white" data-counter>6</span>
                            <span class="text-xs text-slate-300 font-medium">Rincones Temáticos</span>
                        </div>
                        <div class="p-4 rounded-xl bg-white/10 border border-white/10 backdrop-blur-xs">
                            <span class="block text-2xl font-black text-white" data-counter>Diario</span>
                            <span class="text-xs text-slate-300 font-medium">Reporte a Padres</span>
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
                    <a href="{{ route('levels.stimulation') }}" class="px-5 py-2.5 rounded-full text-xs font-bold bg-white hover:bg-slate-100 text-slate-700 transition-colors border border-slate-200 shadow-xs">
                        Estimulación Temprana
                    </a>
                    <a href="{{ route('levels.primaria') }}" class="px-5 py-2.5 rounded-full text-xs font-bold bg-white hover:bg-slate-100 text-slate-700 transition-colors border border-slate-200 shadow-xs">
                        Nivel Primaria
                    </a>
                    <a href="{{ route('levels.secundaria') }}" class="px-5 py-2.5 rounded-full text-xs font-bold bg-white hover:bg-slate-100 text-slate-700 transition-colors border border-slate-200 shadow-xs">
                        Nivel Secundaria
                    </a>
                </div>
            </div>

        </div>
    </section>

    <x-cta-admission />
@endsection