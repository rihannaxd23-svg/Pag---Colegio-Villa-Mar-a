@extends('layouts.app')
@section('title', 'Nivel Secundaria — Colegio Villa María')

@section('content')
    <x-breadcrumbs :items="['Niveles Educativos' => route('levels'), 'Nivel Secundaria' => '']" />

    <!-- Header Banner -->
    <section class="py-20 bg-vm-red bg-gradient-to-b from-vm-red-dark via-vm-red/90 to-vm-red-dark text-white relative overflow-hidden">
        
        <!-- Imagen de fondo administrable desde Galería con degradado institucional -->
        <div class="absolute inset-0 pointer-events-none overflow-hidden">
            @php
                $bgUrl = $bannerImage?->image_url ?? 'https://images.unsplash.com/photo-1427504494785-3a9ca7044f45?auto=format&fit=crop&w=1920&q=80';
            @endphp
            <img src="{{ $bgUrl }}" alt="{{ $bannerImage?->title ?? 'Nivel Secundaria — Colegio Villa María' }}" class="w-full h-full object-cover opacity-50 scale-105 filter brightness-90">
            <div class="absolute inset-0 bg-gradient-to-t from-vm-red-dark/95 via-vm-red/60 to-vm-red-dark/85"></div>
            <div class="absolute -top-32 -left-32 w-[500px] h-[500px] bg-gradient-to-br from-vm-red/20 via-vm-red-dark/10 to-transparent rounded-full blur-[120px] pointer-events-none"></div>
            <div class="absolute -bottom-32 -right-32 w-[500px] h-[500px] bg-white/10 rounded-full blur-[100px] pointer-events-none"></div>
        </div>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="max-w-3xl space-y-4 reveal">
                <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/15 border border-white/30 text-white text-xs font-black uppercase tracking-widest">
                    Educación Secundaria • 12 a 17 Años
                </span>
                <h1 class="text-4xl sm:text-6xl font-black tracking-tight uppercase">Nivel Secundaria</h1>
                <p class="text-slate-200 text-lg sm:text-xl font-light leading-relaxed">
                    Formamos jóvenes líderes con visión global, excelencia académica y valores sólidos que les permiten afrontar con éxito el ingreso a las mejores universidades del país.
                </p>
                <div class="pt-4 flex flex-wrap gap-4">
                    <a href="{{ route('admissions') }}" class="px-6 py-3.5 rounded-xl bg-vm-red hover:bg-vm-red-dark text-white text-xs font-bold uppercase tracking-wider transition-all transform hover:-translate-y-0.5 shadow-lg shadow-vm-red/30">
                        Postular a Secundaria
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
                            <img src="{{ $level?->cover_image_url ?? 'https://images.unsplash.com/photo-1427504494785-3a9ca7044f45?auto=format&fit=crop&w=1000&q=80' }}"
                                 alt="Nivel Secundaria Colegio Villa María"
                                 class="w-full h-80 sm:h-[450px] object-cover group-hover:scale-105 transition-transform duration-700">
                            <div class="absolute top-4 left-4">
                                <span class="vm-badge vm-badge-solid shadow-sm">
                                    Nivel Secundaria
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="lg:col-span-6 space-y-6">
                        <div>
                            <span class="vm-section-label">
                                {{ $level?->subtitle ?? 'Estudiantes de 1° a 5° de Secundaria' }}
                            </span>
                            <h2 class="text-3xl sm:text-4xl font-bold text-vm-red tracking-tight mt-1">
                                Preparados para la Universidad y el Mundo
                            </h2>
                        </div>
                        <p class="text-slate-600 text-base sm:text-lg leading-relaxed">
                            {{ $level?->description ?? 'Nuestro Nivel Secundaria ofrece un bachillerato de excelencia con currículo enriquecido, preparación preuniversitaria intensiva y un programa de liderazgo ético que distingue a los egresados de Villa María en todas las universidades a las que postulan. El 100% de nuestros egresados ingresa a instituciones de educación superior.' }}
                        </p>
                        <div class="space-y-3 pt-2">
                            <h4 class="text-xs font-bold uppercase tracking-wider text-slate-700">Pilares del Programa:</h4>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                @php
                                    $features = $level?->features ?? [
                                        'Preparación preuniversitaria desde 3° año',
                                        'Inglés avanzado Cambridge — nivel B2/C1',
                                        'Matemáticas y Ciencias con nivel concurso',
                                        'Liderazgo ético y proyecto de vida personal',
                                        'Robótica avanzada y programación Python/IA',
                                        'Convenios con universidades nacionales e internacionales',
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
                    <h3 class="text-3xl font-bold text-vm-red tracking-tight">De la Exploración a la Especialización</h3>
                    <p class="text-slate-500 text-sm">Cada etapa tiene objetivos claros de desarrollo académico, personal y vocacional que preparan a los estudiantes para el acceso a la educación superior.</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="vm-card p-8 space-y-4">
                        <div class="vm-icon-badge vm-icon-red text-2xl">🧠</div>
                        <span class="vm-badge">1° y 2° Año</span>
                        <h4 class="text-xl font-bold text-vm-red">Ciclo VI — Adaptación</h4>
                        <p class="text-slate-600 text-sm leading-relaxed">Transición desde Primaria, consolidación del pensamiento abstracto, introducción a las áreas técnico-científicas, inglés intermedio Cambridge e inicio del proyecto de vida personal.</p>
                    </div>
                    <div class="vm-card p-8 space-y-4">
                        <div class="vm-icon-badge vm-icon-blue text-2xl">🚀</div>
                        <span class="vm-badge vm-badge-blue">3° y 4° Año</span>
                        <h4 class="text-xl font-bold text-vm-red">Ciclo VII — Consolidación</h4>
                        <p class="text-slate-600 text-sm leading-relaxed">Preparación preuniversitaria intensiva, inglés avanzado, robótica, liderazgo escolar, participación en olimpiadas de matemáticas y ciencias, talleres vocacionales y visitas a universidades.</p>
                    </div>
                    <div class="vm-card p-8 space-y-4">
                        <div class="vm-icon-badge vm-icon-gold text-2xl">🎓</div>
                        <span class="vm-badge vm-badge-gold">5° Año</span>
                        <h4 class="text-xl font-bold text-vm-red">Ciclo VII — Egreso</h4>
                        <p class="text-slate-600 text-sm leading-relaxed">Simulacros de examen de admisión universitaria, proyecto de investigación científica, inglés nivel C1, tutoría personalizada de postulación universitaria y ceremonia de promoción.</p>
                    </div>
                </div>
            </div>

            <!-- Dark Card -->
            <div class="vm-card p-8 sm:p-12 bg-gradient-to-br from-slate-900 to-vm-red-dark text-white reveal relative overflow-hidden">
                <div class="relative z-10 max-w-3xl space-y-6">
                    <span class="inline-block text-xs font-bold text-red-300 uppercase tracking-widest">Nuestros Egresados Hablan por Nosotros</span>
                    <h3 class="text-3xl sm:text-4xl font-bold text-white tracking-tight">100% de Ingreso a la Educación Superior</h3>
                    <p class="text-slate-300 text-base leading-relaxed">El 100% de los egresados de Villa María ingresa a universidades e institutos de educación superior, con presencia destacada en la Universidad Nacional Mayor de San Marcos, Universidad Nacional de Ingeniería, Pontificia Universidad Católica del Perú y universidades internacionales.</p>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 pt-4 text-center">
                        <div class="p-4 rounded-xl bg-white/10 border border-white/10 backdrop-blur-xs">
                            <span class="block text-2xl font-black text-white" data-counter>100%</span>
                            <span class="text-xs text-slate-300 font-medium">Ingreso Universitario</span>
                        </div>
                        <div class="p-4 rounded-xl bg-white/10 border border-white/10 backdrop-blur-xs">
                            <span class="block text-2xl font-black text-white" data-counter>B2+</span>
                            <span class="text-xs text-slate-300 font-medium">Nivel Inglés Egreso</span>
                        </div>
                        <div class="p-4 rounded-xl bg-white/10 border border-white/10 backdrop-blur-xs">
                            <span class="block text-2xl font-black text-white" data-counter>+50</span>
                            <span class="text-xs text-slate-300 font-medium">Años Formando Líderes</span>
                        </div>
                        <div class="p-4 rounded-xl bg-white/10 border border-white/10 backdrop-blur-xs">
                            <span class="block text-2xl font-black text-white" data-counter>Lima</span>
                            <span class="text-xs text-slate-300 font-medium">Convenios Universitarios</span>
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
                    <a href="{{ route('levels.inicial') }}" class="px-5 py-2.5 rounded-full text-xs font-bold bg-white hover:bg-slate-100 text-slate-700 transition-colors border border-slate-200 shadow-xs">
                        Nivel Inicial
                    </a>
                    <a href="{{ route('levels.primaria') }}" class="px-5 py-2.5 rounded-full text-xs font-bold bg-white hover:bg-slate-100 text-slate-700 transition-colors border border-slate-200 shadow-xs">
                        Nivel Primaria
                    </a>
                </div>
            </div>

        </div>
    </section>

    <x-cta-admission />
@endsection