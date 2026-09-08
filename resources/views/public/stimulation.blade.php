@extends('layouts.app')
@section('title', 'Estimulación Temprana — Colegio Villa María')

@section('content')
    <x-breadcrumbs :items="['Niveles Educativos' => route('levels'), 'Estimulación Temprana' => '']" />

        <!-- Header Banner Estandarizado -->
    @php
        $bannerSetting = $siteSettings['banner_stimulation']->value ?? ($settings['banner_stimulation']->value ?? null);
        $bgUrl = $bannerSetting
            ? (str_starts_with($bannerSetting, 'http') ? $bannerSetting : asset('storage/' . $bannerSetting))
            : ($bannerImage?->image_url ?? ($level?->cover_image ? $level->cover_image_url : 'https://images.unsplash.com/photo-1544717305-2782549b5136?auto=format&fit=crop&w=1920&q=80'));
        $headerBadge = $siteSettings['stimulation_banner_badge']->value ?? ($settings['stimulation_banner_badge']->value ?? 'Primera Infancia • 6 Meses a 2 Años');
        $headerTitle = $siteSettings['stimulation_banner_title']->value ?? ($settings['stimulation_banner_title']->value ?? 'Estimulación Temprana');
        $headerDesc  = $siteSettings['stimulation_banner_desc']->value ?? ($settings['stimulation_banner_desc']->value ?? 'Potenciamos las capacidades motrices, sensoriales y afectivas de los más pequeños en un entorno cálido, seguro y estimulante.');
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

                @php
                    $cycles = $level?->cycles ?? [
                        [
                            'badge' => '6 a 12 Meses',
                            'title' => 'Lactantes & Exploradores',
                            'description' => 'Enfoque en control cefálico, volteo, sedestación, gateo, texturas, estimulación visual, auditiva y fortalecimiento del vínculo de confianza.',
                            'icon' => 'face-smile'
                        ],
                        [
                            'badge' => '12 a 18 Meses',
                            'title' => 'Gateadores & Caminantes',
                            'description' => 'Consolidación de la marcha independiente, equilibrio, motricidad fina, prensión en pinza, balbuceo guiado e iniciación en la interacción con pares.',
                            'icon' => 'user'
                        ],
                        [
                            'badge' => '18 a 24 Meses',
                            'title' => 'Pequeños Creadores',
                            'description' => 'Ampliación del vocabulario, resolución simple de problemas, juego simbólico, expresión plástica con dactilopintura y preparación para Inicial.',
                            'icon' => 'paint-brush'
                        ]
                    ];
                @endphp

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    @foreach($cycles as $idx => $cycle)
                        <div class="vm-card p-8 space-y-4">
                            <div class="vm-icon-badge {{ $idx === 0 ? 'vm-icon-red' : 'vm-icon-blue' }}">
                                @php $iconName = $cycle['icon'] ?? ''; @endphp
                                @if($iconName === 'face-smile')
                                    <x-heroicon-o-face-smile class="w-6 h-6" />
                                @elseif($iconName === 'user')
                                    <x-heroicon-o-user class="w-6 h-6" />
                                @elseif($iconName === 'paint-brush')
                                    <x-heroicon-o-paint-brush class="w-6 h-6" />
                                @elseif($iconName === 'arrow-trending-up')
                                    <x-heroicon-o-arrow-trending-up class="w-6 h-6" />
                                @elseif($iconName === 'rocket-launch')
                                    <x-heroicon-o-rocket-launch class="w-6 h-6" />
                                @elseif($iconName === 'book-open')
                                    <x-heroicon-o-book-open class="w-6 h-6" />
                                @elseif($iconName === 'beaker')
                                    <x-heroicon-o-beaker class="w-6 h-6" />
                                @elseif($iconName === 'flag')
                                    <x-heroicon-o-flag class="w-6 h-6" />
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
                            <p class="text-slate-600 text-sm leading-relaxed">
                                {{ $cycle['description'] ?? '' }}
                            </p>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Infraestructura Especializada -->
            @php
                $stats = $level?->stats ?? [
                    ['value' => '100%', 'label' => 'Material Acolchado'],
                    ['value' => '1:5', 'label' => 'Ratio Docente/Bebé'],
                    ['value' => '24/7', 'label' => 'Tópico y Primeros Auxilios'],
                    ['value' => 'Clima', 'label' => 'Ambientes Confortables'],
                ];
                $darkBadge = $level?->dark_card_badge ?: 'Espacios Seguros y Confortables';
                $darkTitle = $level?->dark_card_title ?: 'Ambientes Diseñados Exclusivamente para la Primera Infancia';
                $darkDesc = $level?->dark_card_desc ?: 'Nuestras salas de estimulación cuentan con pisos antimpacto higienizados, módulos psicomotrices de espuma de alta densidad, iluminación natural, climatización controlada y circuito cerrado de monitoreo para la tranquilidad de los padres.';
            @endphp
            <div class="vm-card p-8 sm:p-12 bg-gradient-to-br from-slate-900 to-vm-red-dark text-white reveal relative overflow-hidden">
                <div class="relative z-10 max-w-3xl space-y-6">
                    <span class="inline-block text-xs font-bold text-red-300 uppercase tracking-widest">{{ $darkBadge }}</span>
                    <h3 class="text-3xl sm:text-4xl font-bold text-white tracking-tight">{{ $darkTitle }}</h3>
                    <p class="text-slate-300 text-base leading-relaxed">
                        {{ $darkDesc }}
                    </p>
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

