@extends('layouts.app')
@section('title', 'Academia Villa María — Prepárate para alcanzar tus metas')
@section('content')
    <x-breadcrumbs :items="['Academia Villa María' => '']" />
        <!-- Header Banner Estandarizado -->
    @php
        $bannerSetting = $siteSettings['banner_academy']->value ?? ($settings['banner_academy']->value ?? null);
        $bgUrl = $bannerSetting
            ? (str_starts_with($bannerSetting, 'http') ? $bannerSetting : asset('storage/' . $bannerSetting))
            : ($bannerImage?->image_url ?? 'https://images.unsplash.com/photo-1434030216411-0b793f4b4173?auto=format&fit=crop&w=1920&q=80');
        $headerBadge = $siteSettings['academy_banner_badge']->value ?? ($settings['academy_banner_badge']->value ?? 'Centro de Alto Rendimiento');
        $headerTitle = $siteSettings['academy_banner_title']->value ?? ($settings['academy_banner_title']->value ?? 'Academia Villa María');
        $headerDesc  = $siteSettings['academy_banner_desc']->value ?? ($settings['academy_banner_desc']->value ?? '“Prepárate para alcanzar tus metas.” Programas de verano, nivelación escolar y preparación preuniversitaria con los más altos estándares pedagógicos.');
    @endphp
    <x-banner-header 
        :title="$headerTitle"
        :badge="$headerBadge"
        :description="$headerDesc"
        :bg-url="$bgUrl"
        :bg-alt="$bannerImage?->title ?? $headerTitle"
    />

    <!-- Beneficios / Pilares -->
    <section class="py-20 bg-vm-blue-vivid/[0.06] text-slate-900 border-b border-slate-100 relative overflow-hidden">
        <div class="absolute -top-32 -right-32 w-[500px] h-[500px] bg-vm-blue-vivid/5 rounded-full blur-[120px] pointer-events-none"></div>
        <div class="absolute -bottom-32 -left-32 w-[450px] h-[450px] bg-vm-blue-light/30 rounded-full blur-[100px] pointer-events-none"></div>
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @php
                $rawPillars = $siteSettings['academy_pillars']->value ?? ($siteSettings['academy_pillars'] ?? null);
                $academyPillars = is_array($rawPillars)
                    ? $rawPillars
                    : (json_decode($rawPillars ?? '[]', true) ?: [
                        ['icon' => 'book-open', 'icon_color' => 'vm-icon-red', 'title' => 'Material Exclusivo', 'desc' => 'Compendios teóricos y bancos de preguntas tipo admisión actualizados.'],
                        ['icon' => 'user-group', 'icon_color' => 'vm-icon-blue', 'title' => 'Plana Docente Selecta', 'desc' => 'Profesores con experiencia en academias de Lima y universidades.'],
                        ['icon' => 'clipboard-document-check', 'icon_color' => 'vm-icon-blue', 'title' => 'Simulacros Semanales', 'desc' => 'Evaluaciones periódicas con ranking para medir tu progreso continuo.'],
                        ['icon' => 'computer-desktop', 'icon_color' => 'vm-icon-green', 'title' => 'Aula Virtual 24/7', 'desc' => 'Clases grabadas y asesorías personalizadas en vivo desde cualquier dispositivo.'],
                    ]);
            @endphp
            <div class="text-center max-w-3xl mx-auto space-y-3 mb-16 reveal">
                <span class="vm-section-label">{{ $siteSettings['academy_section_badge']->value ?? ($siteSettings['academy_section_badge'] ?? 'Metodología Comprobada') }}</span>
                <h2 class="text-3xl sm:text-4xl font-bold text-vm-red tracking-tight">{{ $siteSettings['academy_section_title']->value ?? ($siteSettings['academy_section_title'] ?? 'Nuestros Pilares de Preparación') }}</h2>
                <p class="text-slate-600 text-sm sm:text-base">{{ $siteSettings['academy_section_desc']->value ?? ($siteSettings['academy_section_desc'] ?? 'Ciclos de preparación diseñados específicamente para superar los estándares de admisión de las mejores universidades.') }}</p>
            </div>
            <div data-stagger-grid class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($academyPillars as $pillar)
                    @php
                        $iconName = $pillar['icon'] ?? 'book-open';
                        $iconColor = $pillar['icon_color'] ?? 'vm-icon-blue';
                    @endphp
                    <div class="vm-card p-6 text-center space-y-4">
                        <div class="mx-auto vm-icon-badge {{ $iconColor }}">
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
                        <h3 class="font-bold text-lg text-vm-red">{{ $pillar['title'] ?? '' }}</h3>
                        <p class="text-xs text-slate-600 leading-relaxed">{{ $pillar['desc'] ?? '' }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Cursos -->
    <section id="cursos" class="py-24 bg-vm-blue-light text-slate-900 border-b border-slate-200 relative overflow-hidden">
        <div class="absolute -top-32 -right-32 w-[500px] h-[500px] bg-vm-blue-vivid/5 rounded-full blur-[120px] pointer-events-none"></div>
        <div class="absolute -bottom-32 -left-32 w-[450px] h-[450px] bg-vm-blue-light/30 rounded-full blur-[100px] pointer-events-none"></div>
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center max-w-3xl mx-auto space-y-3 mb-16 reveal">
                <span class="vm-section-label">Oferta Académica</span>
                <h2 class="text-3xl sm:text-4xl font-bold text-vm-red tracking-tight">Cursos y Ciclos Disponibles</h2>
                <p class="text-slate-600 text-sm sm:text-base">Elige el programa que mejor se adapte a tus objetivos y nivel académico actual.</p>
            </div>
            <div data-stagger-grid class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($courses as $index => $course)
                    @php
                        $badgeStyles = ['vm-badge', 'vm-badge-blue', 'vm-badge-blue'];
                        $badgeStyle = $badgeStyles[$index % 3];
                        $iconColors = ['vm-icon-red', 'vm-icon-blue', 'vm-icon-blue'];
                        $iconColor = $iconColors[$index % 3];
                    @endphp
                    <div class="vm-card p-6 sm:p-8 space-y-5 flex flex-col justify-between {{ $index % 3 == 1 ? 'border-t-4 border-t-vm-blue shadow-md' : '' }}">
                        <div class="space-y-4">
                            <div class="flex items-center justify-between">
                                <div class="vm-icon-badge {{ $iconColor }}">
                                    @if($index % 3 == 0) <x-heroicon-o-academic-cap class="w-6 h-6" /> @elseif($index % 3 == 1) <x-heroicon-o-rocket-launch class="w-6 h-6" /> @else <x-heroicon-o-flag class="w-6 h-6" /> @endif
                                </div>
                                <span class="{{ $badgeStyle }}">{{ $course->modality }}</span>
                            </div>
                            <div>
                                <h3 class="text-xl sm:text-2xl font-bold text-vm-red tracking-tight">{{ $course->title }}</h3>
                                <p class="text-slate-600 text-sm leading-relaxed mt-2">{{ $course->description }}</p>
                            </div>
                            <div class="space-y-1.5 pt-3 border-t border-slate-100 text-xs text-slate-600 font-mono">
                                @if($course->schedule)<p class="flex items-center gap-2"><x-heroicon-o-clock class="w-4 h-4 shrink-0 text-slate-500" /> <span>Horario: {{ $course->schedule }}</span></p>@endif
                                @if($course->duration)<p class="flex items-center gap-2"><x-heroicon-o-calendar-days class="w-4 h-4 shrink-0 text-slate-500" /> <span>Duración: {{ $course->duration }}</span></p>@endif
                            </div>
                        </div>
                        <div class="pt-5 border-t border-slate-100 flex items-center justify-between">
                            @if($course->price)
                                <div>
                                    <p class="text-[10px] uppercase font-bold text-slate-400 tracking-wider">Inversión</p>
                                    <p class="text-xl font-black text-vm-red">S/ {{ number_format($course->price, 2) }}</p>
                                </div>
                            @endif
                            <a href="{{ route('contact') }}" class="px-5 py-2.5 rounded-xl {{ $index % 3 == 1 ? 'bg-vm-blue hover:bg-vm-blue-dark' : 'bg-vm-red hover:bg-vm-red-dark' }} text-white text-xs font-bold uppercase tracking-wider transition-colors shadow-sm">Inscribirse</a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 text-center py-16 text-slate-400">Próximos ciclos por aperturar en la Academia Villa María.</div>
                @endforelse
            </div>
        </div>
    </section>
    <x-cta-admission />
@endsection
