@extends('layouts.app')
@section('title', 'Nivel Primaria — Colegio Villa María')

@section('content')
    <x-breadcrumbs :items="['Niveles Educativos' => route('levels'), 'Nivel Primaria' => '']" />

        <!-- Header Banner Estandarizado -->
    @php
        $bannerSetting = $siteSettings['banner_primaria']->value ?? ($settings['banner_primaria']->value ?? null);
        $bgUrl = $bannerSetting
            ? (str_starts_with($bannerSetting, 'http') ? $bannerSetting : asset('storage/' . $bannerSetting))
            : ($bannerImage?->image_url ?? ($level?->cover_image ? $level->cover_image_url : 'https://images.unsplash.com/photo-1588072432836-e10032774350?auto=format&fit=crop&w=1920&q=80'));
        $headerBadge = $siteSettings['primaria_banner_badge']->value ?? ($settings['primaria_banner_badge']->value ?? 'Educación Básica • 6 a 11 Años');
        $headerTitle = $siteSettings['primaria_banner_title']->value ?? ($settings['primaria_banner_title']->value ?? 'Nivel Primaria');
        $headerDesc  = $siteSettings['primaria_banner_desc']->value ?? ($settings['primaria_banner_desc']->value ?? 'Formamos estudiantes sólidos en valores y pensamiento crítico, con énfasis en el dominio del inglés, las matemáticas y las ciencias.');
    @endphp
    <x-banner-header 
        :title="$headerTitle"
        :badge="$headerBadge"
        :description="$headerDesc"
        :bg-url="$bgUrl"
        :bg-alt="$bannerImage?->title ?? $headerTitle"
    />

    <!-- Propuesta y Pilares de Aprendizaje -->
    <section class="py-20 bg-vm-blue-vivid/[0.06] text-slate-900 relative overflow-hidden">
        <div class="absolute -top-32 -right-32 w-[500px] h-[500px] bg-vm-blue-vivid/5 rounded-full blur-[120px] pointer-events-none"></div>
        <div class="absolute -bottom-32 -left-32 w-[450px] h-[450px] bg-vm-blue-light/30 rounded-full blur-[100px] pointer-events-none"></div>
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-20">

            <!-- Bloque Principal con Imagen -->
            <div class="vm-card p-8 sm:p-12 reveal">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                    <div class="lg:col-span-6">
                        <div class="rounded-2xl overflow-hidden border border-slate-100 shadow-md relative group">
                            <img src="{{ $level?->cover_image_url ?? 'https://images.unsplash.com/photo-1588072432836-e10032774350?auto=format&fit=crop&w=1000&q=80' }}"
                                 alt="Nivel Primaria Colegio Villa María"
                                 class="w-full h-80 sm:h-[450px] object-cover group-hover:scale-105 transition-transform duration-700">
                            <div class="absolute top-4 left-4">
                                <span class="vm-badge vm-badge-solid shadow-sm">
                                    Nivel Primaria
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="lg:col-span-6 space-y-6">
                        <div>
                            <span class="vm-section-label">
                                {{ $level?->subtitle ?? 'Estudiantes de 1° a 6° Grado' }}
                            </span>
                            <h2 class="text-3xl sm:text-4xl font-bold text-vm-red tracking-tight mt-1">
                                Construyendo las Bases del Éxito Académico
                            </h2>
                        </div>
                        <p class="text-slate-600 text-base sm:text-lg leading-relaxed">
                            {{ $level?->description ?? 'En Villa María, Primaria es mucho más que contenidos. Nuestros docentes son guías que despiertan el pensamiento crítico, la creatividad y el amor por el aprendizaje. Con un currículo enriquecido en matemáticas, ciencias, inglés intensivo y habilidades digitales, cada alumno avanza a su ritmo con evaluación formativa continua.' }}
                        </p>
                        <div class="space-y-3 pt-2">
                            <h4 class="text-xs font-bold uppercase tracking-wider text-slate-700">Pilares del Programa:</h4>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                @php
                                    $features = $level?->features ?? [
                                        'Matemáticas con resolución de problemas reales',
                                        'Inglés intensivo desde 1° grado (Cambridge)',
                                        'Ciencias experimentales con laboratorio STEAM',
                                        'Lectura comprensiva y producción de textos',
                                        'Formación en valores y ciudadanía digital',
                                        'Arte, música y educación física integradas',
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
                    <h3 class="text-3xl font-bold text-vm-red tracking-tight">Progresión por Ciclos</h3>
                    <p class="text-slate-500 text-sm">Cada ciclo tiene metas de aprendizaje claras y estrategias pedagógicas adaptadas a la edad de los estudiantes.</p>
                </div>

                @php
                    $cycles = $level?->cycles ?? [
                        [
                            'badge' => '1° y 2° Grado',
                            'title' => 'Ciclo III — Inicios',
                            'description' => 'Consolidación de la lectoescritura y cálculo básico, adaptación a la vida escolar, formación de hábitos de estudio, exploración científica con experimentos simples e inglés inicial.',
                            'icon' => 'book-open'
                        ],
                        [
                            'badge' => '3°, 4° y 5° Grado',
                            'title' => 'Ciclo IV — Construcción',
                            'description' => 'Pensamiento lógico-matemático, comprensión lectora avanzada, proyectos interdisciplinarios, inglés intermedio, robótica introductoria y desarrollo de habilidades sociales.',
                            'icon' => 'beaker'
                        ],
                        [
                            'badge' => '6° Grado',
                            'title' => 'Ciclo V — Transición',
                            'description' => 'Consolidación del perfil de egreso de Primaria, tutoría de orientación al tránsito a Secundaria, inglés avanzado, liderazgo estudiantil y proyectos de ciencias aplicadas.',
                            'icon' => 'flag'
                        ]
                    ];
                @endphp

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    @foreach($cycles as $idx => $cycle)
                        <div class="vm-card p-8 space-y-4">
                            <div class="vm-icon-badge {{ $idx === 0 ? 'vm-icon-red' : 'vm-icon-blue' }}">
                                @php $iconName = $cycle['icon'] ?? ''; @endphp
                                @if($iconName === 'book-open')
                                    <x-heroicon-o-book-open class="w-6 h-6" />
                                @elseif($iconName === 'beaker')
                                    <x-heroicon-o-beaker class="w-6 h-6" />
                                @elseif($iconName === 'flag')
                                    <x-heroicon-o-flag class="w-6 h-6" />
                                @elseif($iconName === 'arrow-trending-up')
                                    <x-heroicon-o-arrow-trending-up class="w-6 h-6" />
                                @elseif($iconName === 'paint-brush')
                                    <x-heroicon-o-paint-brush class="w-6 h-6" />
                                @elseif($iconName === 'rocket-launch')
                                    <x-heroicon-o-rocket-launch class="w-6 h-6" />
                                @elseif($iconName === 'face-smile')
                                    <x-heroicon-o-face-smile class="w-6 h-6" />
                                @elseif($iconName === 'user')
                                    <x-heroicon-o-user class="w-6 h-6" />
                                @elseif($iconName === 'cpu-chip')
                                    <x-heroicon-o-cpu-chip class="w-6 h-6" />
                                @elseif($iconName === 'academic-cap')
                                    <x-heroicon-o-academic-cap class="w-6 h-6" />
                                @else
                                    <x-heroicon-o-sparkles class="w-6 h-6" />
                                @endif
                            </div>
                            <span class="vm-badge {{ $idx === 0 ? '' : 'vm-badge-blue' }}">{{ $cycle['badge'] ?? '' }}</span>
                            <h4 class="text-xl font-bold text-vm-red">{{ $cycle['title'] ?? '' }}</h4>
                            <p class="text-slate-600 text-sm leading-relaxed">{{ $cycle['description'] ?? '' }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Dark Card -->
            @php
                $stats = $level?->stats ?? [
                    ['value' => '6', 'label' => 'Grados / Secciones'],
                    ['value' => '1:20', 'label' => 'Ratio Docente/Alumno'],
                    ['value' => '100%', 'label' => 'Inglés desde 1° Grado'],
                    ['value' => 'Lab', 'label' => 'STEAM & Robótica'],
                ];
                $darkBadge = $level?->dark_card_badge ?: 'Resultados que nos Distinguen';
                $darkTitle = $level?->dark_card_title ?: 'Excelencia Académica Medida en Logros Reales';
                $darkDesc = $level?->dark_card_desc ?: 'Nuestros alumnos de Primaria consistentemente obtienen resultados destacados en evaluaciones nacionales y competencias regionales, respaldados por un sistema de evaluación formativa que detecta y atiende oportunamente las necesidades de cada estudiante.';
            @endphp
            <div class="vm-card p-8 sm:p-12 bg-gradient-to-br from-slate-900 to-vm-red-dark text-white reveal relative overflow-hidden">
                <div class="relative z-10 max-w-3xl space-y-6">
                    <span class="inline-block text-xs font-bold text-red-300 uppercase tracking-widest">{{ $darkBadge }}</span>
                    <h3 class="text-3xl sm:text-4xl font-bold text-white tracking-tight">{{ $darkTitle }}</h3>
                    <p class="text-slate-300 text-base leading-relaxed">{{ $darkDesc }}</p>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 pt-4 text-center">
                        @foreach($stats as $st)
                            <div class="p-4 rounded-xl bg-white/10 border border-white/10 backdrop-blur-xs">
                                <span class="block text-2xl font-black text-white" data-counter>{{ $st['value'] ?? '' }}</span>
                                <span class="text-xs text-slate-300 font-medium">{{ $st['label'] ?? '' }}</span>
                            </div>
                        @endforeach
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
                    <a href="{{ route('levels.secundaria') }}" class="px-5 py-2.5 rounded-full text-xs font-bold bg-white hover:bg-slate-100 text-slate-700 transition-colors border border-slate-200 shadow-xs">
                        Nivel Secundaria
                    </a>
                </div>
            </div>

        </div>
    </section>

    <x-cta-admission />
@endsection