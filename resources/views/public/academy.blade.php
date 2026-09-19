@extends('layouts.app')
@section('title', 'Academia Villa María — Prepárate para alcanzar tus metas')
@section('content')
    <x-breadcrumbs :items="['Academia Villa María' => '']" />

    @php
        $bannerSetting = $siteSettings['banner_academy']->value ?? ($settings['banner_academy']->value ?? null);
        $bgUrl = $bannerSetting
            ? (str_starts_with($bannerSetting, 'http') ? $bannerSetting : asset('storage/' . $bannerSetting))
            : ($bannerImage?->image_url ?? 'https://images.unsplash.com/photo-1434030216411-0b793f4b4173?auto=format&fit=crop&w=1920&q=80');
        $headerBadge = $siteSettings['academy_banner_badge']->value ?? ($settings['academy_banner_badge']->value ?? 'Centro de Alto Rendimiento');
        $headerTitle = $siteSettings['academy_banner_title']->value ?? ($settings['academy_banner_title']->value ?? 'Academia Villa María');
        $headerDesc  = $siteSettings['academy_banner_desc']->value ?? ($settings['academy_banner_desc']->value ?? '“Prepárate para alcanzar tus metas.” Programas de verano, nivelación escolar y preparación preuniversitaria con los más altos estándares pedagógicos.');
        $academyWhatsappNumber = preg_replace('/\D+/', '', (string) ($siteSettings['school_phone_secondary']->value ?? '51999888777'));
        $generalWhatsappText = rawurlencode('Hola, quiero más información sobre la Academia Villa María.');
        $rawPillars = $siteSettings['academy_pillars']->value ?? ($siteSettings['academy_pillars'] ?? null);
        $academyPillars = is_array($rawPillars)
            ? $rawPillars
            : (json_decode($rawPillars ?? '[]', true) ?: [
                ['icon' => 'book-open', 'icon_color' => 'vm-icon-red', 'title' => 'Material Exclusivo', 'desc' => 'Compendios teóricos y bancos de preguntas tipo admisión actualizados.'],
                ['icon' => 'user-group', 'icon_color' => 'vm-icon-red', 'title' => 'Plana Docente Selecta', 'desc' => 'Profesores con experiencia en academias de Lima y universidades.'],
                ['icon' => 'clipboard-document-check', 'icon_color' => 'vm-icon-blue', 'title' => 'Simulacros Semanales', 'desc' => 'Evaluaciones periódicas con ranking para medir tu progreso continuo.'],
                ['icon' => 'computer-desktop', 'icon_color' => 'vm-icon-red', 'title' => 'Aula Virtual 24/7', 'desc' => 'Clases grabadas y asesorías personalizadas en vivo desde cualquier dispositivo.'],
            ]);
    @endphp

    <!-- Hero Academia -->
    <section class="academy-hero relative min-h-[72vh] flex items-center overflow-hidden text-white py-20 sm:py-28">
        <div class="absolute inset-0 pointer-events-none">
            <img src="{{ $bgUrl }}" alt="{{ $bannerImage?->title ?? $headerTitle }}" class="w-full h-full object-cover object-center opacity-20 saturate-75">
            <div class="absolute inset-0" style="background: linear-gradient(105deg, rgba(176,14,20,0.98) 0%, rgba(237,28,36,0.94) 48%, rgba(176,14,20,0.76) 100%);"></div>
            <div class="absolute inset-y-0 right-0 w-[36%] min-w-[280px] bg-vm-blue-dark/30" style="clip-path: polygon(30% 0, 100% 0, 100% 100%, 0% 100%);"></div>
        </div>

        <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-12 w-full">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">
                <div class="lg:col-span-7 space-y-7 reveal-left">
                    <span class="inline-flex items-center gap-2 rounded-full bg-white/15 border border-white/25 px-4 py-1.5 text-[11px] font-black uppercase tracking-widest shadow-lg backdrop-blur-xs">
                        <span class="w-2 h-2 rounded-full bg-white"></span>
                        {{ $headerBadge }}
                    </span>
                    <div class="space-y-4">
                        <h1 class="text-4xl sm:text-6xl lg:text-7xl font-black tracking-tight uppercase leading-[0.95] text-white drop-shadow-lg">
                            {{ $headerTitle }}
                        </h1>
                        <p class="max-w-2xl text-base sm:text-xl text-white/85 font-light leading-relaxed">
                            {{ $headerDesc }}
                        </p>
                    </div>
                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="#cursos" class="inline-flex items-center justify-center px-8 py-4 rounded-xl bg-white text-vm-red hover:bg-vm-blue-light font-black text-xs sm:text-sm uppercase tracking-widest transition-all hover:-translate-y-0.5 shadow-xl shadow-vm-red-dark/20">
                            Ver programas
                        </a>
                        <a href="https://wa.me/{{ $academyWhatsappNumber }}?text={{ $generalWhatsappText }}" target="_blank" rel="noopener" class="inline-flex items-center justify-center px-8 py-4 rounded-xl bg-vm-blue-dark/75 hover:bg-vm-blue-dark text-white font-black text-xs sm:text-sm uppercase tracking-widest transition-all hover:-translate-y-0.5 border border-white/20">
                            Consultar por WhatsApp
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-5 reveal-right">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="vm-card p-6 bg-white/95 border-t-4 border-t-vm-red">
                            <p class="text-3xl sm:text-4xl font-black text-vm-red">{{ max($courses->count(), 1) }}</p>
                            <p class="text-[11px] uppercase tracking-widest font-bold text-slate-500 mt-1">Programas activos</p>
                        </div>
                        <div class="vm-card p-6 bg-white/95 border-t-4 border-t-vm-red">
                            <p class="text-3xl sm:text-4xl font-black text-vm-red">24/7</p>
                            <p class="text-[11px] uppercase tracking-widest font-bold text-slate-500 mt-1">Soporte académico</p>
                        </div>
                        <div class="col-span-2 vm-card p-6 sm:p-8 bg-white/95 border-l-4 border-l-vm-red">
                            <p class="text-xs font-black uppercase tracking-widest text-vm-red">Ruta intensiva</p>
                            <h2 class="text-2xl sm:text-3xl font-black text-slate-950 mt-2">Preparación con seguimiento real</h2>
                            <p class="text-sm text-slate-600 leading-relaxed mt-3">Ciclos, simulacros, material y acompañamiento para estudiantes que buscan subir su nivel con orden y exigencia.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Beneficios / Pilares -->
    <section class="academy-soft-panel py-24 lg:py-32 text-slate-900 border-b border-vm-red/15 relative overflow-hidden">
        <div class="absolute left-0 top-0 h-full w-2 bg-vm-red pointer-events-none"></div>
        <div class="absolute right-0 top-0 h-full w-[16%] min-w-[160px] bg-vm-blue-dark/8 pointer-events-none"></div>

        <div class="relative z-10 max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-12">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-end mb-16 reveal">
                <div class="lg:col-span-7 space-y-3">
                    <span class="vm-section-label">{{ $siteSettings['academy_section_badge']->value ?? ($siteSettings['academy_section_badge'] ?? 'Metodología Comprobada') }}</span>
                    <h2 class="text-3xl sm:text-5xl lg:text-6xl font-black text-vm-red tracking-tight leading-tight">
                        {{ $siteSettings['academy_section_title']->value ?? ($siteSettings['academy_section_title'] ?? 'Nuestros Pilares de Preparación') }}
                    </h2>
                </div>
                <p class="lg:col-span-5 text-slate-600 text-base sm:text-lg font-light leading-relaxed">
                    {{ $siteSettings['academy_section_desc']->value ?? ($siteSettings['academy_section_desc'] ?? 'Ciclos de preparación diseñados específicamente para superar los estándares de admisión de las mejores universidades.') }}
                </p>
            </div>

            <div data-stagger-grid class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($academyPillars as $index => $pillar)
                    @php
                        $iconName = $pillar['icon'] ?? 'book-open';
                        $iconColor = $index === 2 ? 'vm-icon-blue' : ($pillar['icon_color'] ?? 'vm-icon-red');
                    @endphp
                    <div class="vm-card p-7 space-y-5 border-t-4 {{ $index === 2 ? 'border-t-vm-blue' : 'border-t-vm-red' }} bg-white/95 group">
                        <div class="vm-icon-badge {{ $iconColor }}">
                            @if($iconName === 'user-group')
                                <x-heroicon-o-user-group class="w-6 h-6" />
                            @elseif($iconName === 'clipboard-document-check')
                                <x-heroicon-o-clipboard-document-check class="w-6 h-6" />
                            @elseif($iconName === 'computer-desktop')
                                <x-heroicon-o-computer-desktop class="w-6 h-6" />
                            @elseif($iconName === 'academic-cap')
                                <x-heroicon-o-academic-cap class="w-6 h-6" />
                            @elseif($iconName === 'rocket-launch')
                                <x-heroicon-o-rocket-launch class="w-6 h-6" />
                            @elseif($iconName === 'sparkles')
                                <x-heroicon-o-sparkles class="w-6 h-6" />
                            @elseif($iconName === 'light-bulb')
                                <x-heroicon-o-light-bulb class="w-6 h-6" />
                            @else
                                <x-heroicon-o-book-open class="w-6 h-6" />
                            @endif
                        </div>
                        <div class="space-y-2">
                            <p class="text-[10px] font-black uppercase tracking-widest {{ $index === 2 ? 'text-vm-blue' : 'text-vm-red' }}">Pilar {{ sprintf('%02d', $index + 1) }}</p>
                            <h3 class="font-black text-xl text-slate-950 group-hover:text-vm-red transition-colors">{{ $pillar['title'] ?? '' }}</h3>
                            <p class="text-sm text-slate-600 leading-relaxed">{{ $pillar['desc'] ?? '' }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Cursos -->
    <section id="cursos" class="academy-courses-panel py-24 lg:py-32 relative overflow-hidden">
        <div class="absolute left-0 top-0 h-1 w-full bg-vm-blue-dark/40 pointer-events-none"></div>
        <div class="relative z-10 max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-12">
            <div class="flex flex-col lg:flex-row justify-between items-start lg:items-end gap-8 mb-16 reveal">
                <div class="max-w-3xl space-y-3">
                    <span class="inline-flex items-center rounded-full bg-white/15 border border-white/20 px-4 py-1.5 text-[11px] font-black uppercase tracking-widest text-white">Oferta Académica</span>
                    <h2 class="text-3xl sm:text-5xl lg:text-6xl font-black text-white tracking-tight leading-tight">Cursos y Ciclos Disponibles</h2>
                    <p class="text-white/75 text-base sm:text-lg font-light leading-relaxed">Elige el programa que mejor se adapte a tus objetivos y nivel académico actual.</p>
                </div>
                <a href="https://wa.me/{{ $academyWhatsappNumber }}?text={{ $generalWhatsappText }}" target="_blank" rel="noopener" class="px-7 py-3.5 rounded-xl bg-white hover:bg-vm-blue-light text-vm-red text-xs font-black uppercase tracking-widest transition-all hover:-translate-y-0.5 shadow-xl shadow-vm-red-dark/20">
                    Pedir asesoría
                </a>
            </div>

            <div data-stagger-grid class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($courses as $index => $course)
                    @php
                        $courseWhatsappText = rawurlencode("Hola, quiero más información sobre {$course->title} de la Academia Villa María.");
                    @endphp
                    <article class="vm-card overflow-hidden flex flex-col justify-between group bg-white/95 border-t-4 {{ $index % 3 === 1 ? 'border-t-vm-blue' : 'border-t-vm-red' }}">
                        <div>
                            <div class="relative h-56 overflow-hidden bg-vm-red-light">
                                <img src="{{ $course->image_url }}" alt="{{ $course->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-slate-950/10 to-transparent"></div>
                                <div class="absolute top-4 left-4">
                                    <span class="{{ $index % 3 === 1 ? 'vm-badge vm-badge-blue' : 'vm-badge vm-badge-solid' }}">{{ $course->modality }}</span>
                                </div>
                                @if($course->price)
                                    <div class="absolute bottom-4 right-4 rounded-xl bg-white/95 px-4 py-2 shadow-lg">
                                        <p class="text-[10px] uppercase font-black tracking-widest text-slate-400">Inversión</p>
                                        <p class="text-lg font-black text-vm-red">S/ {{ number_format($course->price, 2) }}</p>
                                    </div>
                                @endif
                            </div>
                            <div class="p-7 space-y-5">
                                <div>
                                    <h3 class="text-2xl font-black text-slate-950 tracking-tight group-hover:text-vm-red transition-colors">{{ $course->title }}</h3>
                                    <p class="text-slate-600 text-sm leading-relaxed mt-2">{{ $course->description }}</p>
                                </div>
                                <div class="grid grid-cols-1 gap-2 text-xs text-slate-600 font-mono">
                                    @if($course->schedule)
                                        <p class="flex items-start gap-2 rounded-xl bg-vm-red-light/70 px-3 py-2"><x-heroicon-o-clock class="w-4 h-4 shrink-0 text-vm-red mt-0.5" /> <span>{{ $course->schedule }}</span></p>
                                    @endif
                                    @if($course->duration)
                                        <p class="flex items-start gap-2 rounded-xl bg-slate-50 px-3 py-2"><x-heroicon-o-calendar-days class="w-4 h-4 shrink-0 text-vm-blue mt-0.5" /> <span>{{ $course->duration }}</span></p>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="p-7 pt-0 grid grid-cols-2 gap-3">
                            <a href="https://wa.me/{{ $academyWhatsappNumber }}?text={{ $courseWhatsappText }}" target="_blank" rel="noopener" class="py-3 rounded-xl bg-vm-red hover:bg-vm-red-dark text-white text-xs font-black uppercase tracking-wider transition-colors text-center shadow-sm">
                                WhatsApp
                            </a>
                            <a href="{{ route('contact') }}" class="py-3 rounded-xl bg-slate-100 hover:bg-vm-blue hover:text-white border border-slate-200 text-slate-800 text-xs font-black uppercase tracking-wider transition-colors text-center">
                                Inscribirse
                            </a>
                        </div>
                    </article>
                @empty
                    <div class="col-span-3 text-center py-16 text-white/75">Próximos ciclos por aperturar en la Academia Villa María.</div>
                @endforelse
            </div>
        </div>
    </section>

    <x-cta-admission />
@endsection
