@extends('layouts.app')
@section('title', 'Academia Villa María — Prepárate para alcanzar tus metas')
@section('content')
    <x-breadcrumbs :items="['Academia Villa María' => '']" />
    <!-- Header Banner -->
    <section class="py-24 bg-vm-red bg-gradient-to-b from-vm-red-dark via-vm-red/90 to-vm-red-dark text-white relative overflow-hidden">
        
        <!-- Imagen de fondo administrable desde Galería con degradado institucional -->
        <div class="absolute inset-0 pointer-events-none overflow-hidden">
            @php
                $bgUrl = $bannerImage?->image_url ?? 'https://images.unsplash.com/photo-1434030216411-0b793f4b4173?auto=format&fit=crop&w=1920&q=80';
            @endphp
            <img src="{{ $bgUrl }}" alt="{{ $bannerImage?->title ?? 'Academia Villa María — Colegio Villa María' }}" class="w-full h-full object-cover opacity-50 scale-105 filter brightness-90">
            <div class="absolute inset-0 bg-gradient-to-t from-vm-red-dark/95 via-vm-red/60 to-vm-red-dark/85"></div>
            <div class="absolute -top-32 -left-32 w-[500px] h-[500px] bg-gradient-to-br from-vm-red/20 via-vm-red-dark/10 to-transparent rounded-full blur-[120px] pointer-events-none"></div>
            <div class="absolute -bottom-32 -right-32 w-[500px] h-[500px] bg-white/10 rounded-full blur-[100px] pointer-events-none"></div>
        </div>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="max-w-3xl space-y-6 reveal">
                <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/15 border border-white/30 text-white text-xs font-black uppercase tracking-widest">★ Centro de Alto Rendimiento</span>
                <h1 class="text-4xl sm:text-6xl lg:text-7xl font-black tracking-tight uppercase leading-tight">Academia <br><span class="text-transparent bg-clip-text bg-gradient-to-r from-amber-200 via-white to-red-200">Villa María</span></h1>
                <p class="text-slate-100 text-xl sm:text-2xl font-light">“Prepárate para alcanzar tus metas.”</p>
                <p class="text-slate-100 text-sm sm:text-base leading-relaxed">Programas de verano, nivelación escolar, ciclo preuniversitario y preparación para exámenes de admisión con los docentes más destacados de la región.</p>
                <div class="pt-4">
                    <a href="#cursos" class="px-8 py-4 rounded-xl bg-white hover:bg-slate-100 text-vm-red font-bold text-sm uppercase tracking-wider transition-all transform hover:-translate-y-0.5 shadow-lg inline-block">Inscríbete en la Academia</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Beneficios -->
    <section class="py-20 bg-vm-red/[0.08] text-slate-900 border-b border-slate-100 relative overflow-hidden">
        <div class="absolute -top-32 -right-32 w-[500px] h-[500px] bg-vm-red/5 rounded-full blur-[120px] pointer-events-none"></div>
        <div class="absolute -bottom-32 -left-32 w-[450px] h-[450px] bg-vm-blue-light/30 rounded-full blur-[100px] pointer-events-none"></div>
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto space-y-3 mb-16 reveal">
                <span class="vm-section-label">Metodología Comprobada</span>
                <h2 class="text-3xl sm:text-4xl font-bold text-vm-red tracking-tight">Nuestros Pilares de Preparación</h2>
                <p class="text-slate-600 text-sm sm:text-base">Ciclos de preparación diseñados específicamente para superar los estándares de admisión de las mejores universidades.</p>
            </div>
            <div data-stagger-grid class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="vm-card p-6 text-center space-y-4">
                    <div class="mx-auto vm-icon-badge vm-icon-red">📚</div>
                    <h3 class="font-bold text-lg text-vm-red">Material Exclusivo</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">Compendios teóricos y bancos de preguntas tipo admisión actualizados.</p>
                </div>
                <div class="vm-card p-6 text-center space-y-4">
                    <div class="mx-auto vm-icon-badge vm-icon-blue">👨‍🏫</div>
                    <h3 class="font-bold text-lg text-vm-red">Plana Docente Selecta</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">Profesores con experiencia en academias de Lima y universidades.</p>
                </div>
                <div class="vm-card p-6 text-center space-y-4">
                    <div class="mx-auto vm-icon-badge vm-icon-gold">📝</div>
                    <h3 class="font-bold text-lg text-vm-red">Simulacros Semanales</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">Evaluaciones periódicas con ranking para medir tu progreso continuo.</p>
                </div>
                <div class="vm-card p-6 text-center space-y-4">
                    <div class="mx-auto vm-icon-badge vm-icon-green">💻</div>
                    <h3 class="font-bold text-lg text-vm-red">Aula Virtual 24/7</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">Clases grabadas y asesorías personalizadas en vivo desde cualquier dispositivo.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Cursos -->
    <section id="cursos" class="py-24 bg-vm-cream text-slate-900 border-b border-slate-200 relative overflow-hidden relative overflow-hidden">
        <div class="absolute -top-32 -right-32 w-[500px] h-[500px] bg-vm-red/5 rounded-full blur-[120px] pointer-events-none"></div>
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
                        $badgeStyles = ['vm-badge', 'vm-badge-blue', 'vm-badge-gold'];
                        $badgeStyle = $badgeStyles[$index % 3];
                        $iconColors = ['vm-icon-red', 'vm-icon-blue', 'vm-icon-gold'];
                        $iconColor = $iconColors[$index % 3];
                    @endphp
                    <div class="vm-card p-6 sm:p-8 space-y-5 flex flex-col justify-between">
                        <div class="space-y-4">
                            <div class="flex items-center justify-between">
                                <div class="vm-icon-badge {{ $iconColor }}">
                                    @if($index % 3 == 0) 🎓 @elseif($index % 3 == 1) 🚀 @else 🎯 @endif
                                </div>
                                <span class="{{ $badgeStyle }}">{{ $course->modality }}</span>
                            </div>
                            <div>
                                <h3 class="text-xl sm:text-2xl font-bold text-vm-red tracking-tight">{{ $course->title }}</h3>
                                <p class="text-slate-600 text-sm leading-relaxed mt-2">{{ $course->description }}</p>
                            </div>
                            <div class="space-y-1.5 pt-3 border-t border-slate-100 text-xs text-slate-600 font-mono">
                                @if($course->schedule)<p class="flex items-center gap-2"><span>📅</span> <span>Horario: {{ $course->schedule }}</span></p>@endif
                                @if($course->duration)<p class="flex items-center gap-2"><span>⏳</span> <span>Duración: {{ $course->duration }}</span></p>@endif
                            </div>
                        </div>
                        <div class="pt-5 border-t border-slate-100 flex items-center justify-between">
                            @if($course->price)
                                <div>
                                    <p class="text-[10px] uppercase font-bold text-slate-400 tracking-wider">Inversión</p>
                                    <p class="text-xl font-black text-vm-red">S/ {{ number_format($course->price, 2) }}</p>
                                </div>
                            @endif
                            <a href="{{ route('contact') }}" class="px-5 py-2.5 rounded-xl bg-vm-red hover:bg-vm-red-dark text-white text-xs font-bold uppercase tracking-wider transition-colors shadow-sm">Inscribirse</a>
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

