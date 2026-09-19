@extends('layouts.app')
@section('title', 'Inicio — Colegio & Academia Villa María')
@section('content')

    <!-- 1. HERO DE PANTALLA COMPLETA (Cinematic Editorial Hero con Carrusel Dinámico) -->
    <div class="w-full max-w-full overflow-hidden relative">
        <section id="hero-section" class="w-full relative min-h-[70vh] lg:min-h-[85vh] lg:max-h-[900px] flex flex-col justify-between bg-slate-950 text-white overflow-hidden pt-12 sm:pt-16 lg:pt-20 pb-10 sm:pb-12">
            <!-- Carrusel de Imágenes Dinámico (Slider Swiper) con Overlay Continuo -->
            <div id="hero-parallax-bg" class="absolute inset-0 pointer-events-none overflow-hidden select-none">
                @php
                    if (!isset($heroSlides) || $heroSlides->isEmpty()) {
                        $heroSlides = collect([
                            [
                                'url' => 'https://images.unsplash.com/photo-1580582932707-520aed937b7b?w=1920&auto=format&fit=crop&q=85',
                                'title' => 'Colegio Villa María',
                            ]
                        ]);
                    }
                @endphp

                <!-- Slider Swiper con transición Fade continua -->
                <div class="swiper hero-swiper absolute inset-0 w-full h-full">
                    <div class="swiper-wrapper w-full h-full">
                        @foreach($heroSlides as $slide)
                            <div class="swiper-slide w-full h-full relative overflow-hidden">
                                <img src="{{ $slide['url'] }}"
                                     alt="{{ $slide['title'] ?? 'Colegio Villa María' }}"
                                     class="w-full h-full object-cover [object-position:center_30%]"
                                     style="opacity: 0.16; filter: saturate(0.75) brightness(0.72);"
                                     loading="{{ $loop->first ? 'eager' : 'lazy' }}">
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Máscara azul institucional: el fondo toma el azul profundo del botón Conócenos y la imagen queda como textura -->
                <div class="absolute inset-0" style="background: #061142;"></div>
                <div class="absolute inset-0" style="background: linear-gradient(90deg, #061142 0%, #061142 48%, #0A1B63 100%);"></div>
                <div class="absolute inset-0" style="background: linear-gradient(0deg, #061142 0%, rgba(6,17,66,0.92) 50%, rgba(6,17,66,0.86) 100%);"></div>
                <div class="absolute inset-0 opacity-[0.16]" style="background-image: radial-gradient(rgba(255,255,255,0.42) 1px, transparent 1px); background-size: 18px 18px;"></div>
                <div class="absolute inset-0 opacity-[0.18]" style="background-image: linear-gradient(135deg, rgba(255,255,255,0.16) 0 1px, transparent 1px 18px); background-size: 24px 24px;"></div>
                <div class="absolute inset-0" style="background: radial-gradient(circle at 18% 24%, rgba(255,255,255,0.16), transparent 28%), radial-gradient(circle at 82% 18%, rgba(237,28,36,0.14), transparent 24%);"></div>
            </div>

            <!-- Contenido Principal del Hero -->
            <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-12 relative z-10 w-full flex-grow flex flex-col justify-center py-8 sm:py-12 lg:py-16">
                <div class="max-w-4xl space-y-5 sm:space-y-7">
                    <!-- Tagline Mono/Editorial -->
                    <div class="hero-item inline-flex items-center gap-2.5 sm:gap-3 px-3.5 sm:px-4 py-1.5 rounded-full bg-vm-blue-dark/55 border border-white/25 backdrop-blur-md text-[11px] sm:text-xs font-mono tracking-widest text-slate-100 uppercase drop-shadow-md shadow-lg shadow-vm-blue-dark/20">
                        <span class="w-2 h-2 rounded-full bg-white animate-ping"></span>
                        <span class="text-white font-bold">{{ $heroBadgeMain ?? 'Admisión 2026 Abierta' }}</span>
                        @if(!empty($heroBadgeSub))
                            <span class="text-white/50">•</span>
                            <span>{{ $heroBadgeSub }}</span>
                        @endif
                    </div>

                    <!-- Título Enorme en Negrita (Editorial Style): Escala tipográfica armónica sin superposición de líneas -->
                    <h1 class="hero-item text-white drop-shadow-lg">
                        <span class="block text-white/85 font-light text-2xl sm:text-4xl md:text-5xl lg:text-6xl tracking-wider mb-1.5 sm:mb-2 drop-shadow-md leading-tight">
                            {{ $heroTitleSmall ?? 'COLEGIO' }}
                        </span>
                        <span class="block text-4xl sm:text-6xl md:text-7xl lg:text-[6.5rem] xl:text-[7.5rem] font-black uppercase tracking-tight leading-[1.02] text-white drop-shadow-lg">
                            {{ $heroTitleBig ?? 'VILLA MARÍA' }}
                        </span>
                    </h1>

                    <!-- Subtítulo (Cita) y Botones agrupados en una sola columna angosta a la izquierda (max-w-2xl) -->
                    <div class="hero-item max-w-2xl space-y-5 sm:space-y-6 pt-1 sm:pt-2">
                        <p class="text-base sm:text-lg md:text-xl lg:text-2xl text-slate-100 font-light leading-relaxed drop-shadow-md">
                            {{ $heroQuote ?? '“Formando estudiantes para construir el futuro con excelencia académica, valores éticos y visión global en Paramonga.”' }}
                        </p>

                        <!-- Botones alineados a la izquierda con estilo rounded-xl unificado -->
                        <div class="flex flex-wrap items-center justify-start gap-3.5 sm:gap-4 pt-1">
                            <a href="{{ $siteSettings['hero_cta_primary_url']->value ?? route('admissions') }}"
                               class="inline-flex items-center justify-center px-7 sm:px-8 py-3.5 sm:py-4 rounded-xl bg-vm-red hover:bg-vm-red-dark text-white font-bold text-xs sm:text-sm uppercase tracking-wider transition-all transform hover:-translate-y-0.5 shadow-lg shadow-vm-red/25 border border-vm-red hover:border-vm-red-dark text-center leading-none min-h-[48px] sm:min-h-[52px]">
                                {{ $heroCtaPrimaryText ?? 'Admisión 2026' }}
                            </a>
                            <a href="{{ $siteSettings['hero_cta_secondary_url']->value ?? route('about') }}"
                               class="inline-flex items-center justify-center px-7 sm:px-8 py-3.5 sm:py-4 rounded-xl bg-white hover:bg-vm-blue-light text-vm-blue-dark font-bold text-xs sm:text-sm uppercase tracking-wider transition-all transform hover:-translate-y-0.5 border border-white hover:border-white backdrop-blur-xs text-center leading-none min-h-[48px] sm:min-h-[52px] shadow-lg shadow-vm-blue-dark/30">
                                {{ $heroCtaSecondaryText ?? 'Conócenos' }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Franja Inferior del Hero (Stats Responsivas + Scroll Indicator) -->
            <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-12 relative z-10 w-full border-t border-white/20 pt-5 sm:pt-6 pb-2">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 sm:gap-6">
                    <div class="grid grid-cols-3 gap-3 sm:gap-10 md:gap-14 lg:gap-16 w-full md:w-auto">
                        <div class="min-w-0">
                            <p class="text-xl sm:text-3xl md:text-4xl font-black text-white tracking-tight" data-counter>{{ $heroStat1Number ?? '+50' }}</p>
                            <p class="text-[10px] sm:text-xs uppercase tracking-wide sm:tracking-widest text-slate-300 font-medium mt-0.5 sm:mt-1 truncate sm:whitespace-normal leading-tight">{{ $heroStat1Label ?? 'Años de Historia' }}</p>
                        </div>
                        <div class="min-w-0">
                            <p class="text-xl sm:text-3xl md:text-4xl font-black text-white tracking-tight" data-counter>{{ $heroStat2Number ?? '100%' }}</p>
                            <p class="text-[10px] sm:text-xs uppercase tracking-wide sm:tracking-widest text-slate-300 font-medium mt-0.5 sm:mt-1 truncate sm:whitespace-normal leading-tight">{{ $heroStat2Label ?? 'Ingreso Superior' }}</p>
                        </div>
                        <div class="min-w-0">
                            <p class="text-xl sm:text-3xl md:text-4xl font-black text-white tracking-tight" data-counter>{{ $heroStat3Number ?? '2' }}</p>
                            <p class="text-[10px] sm:text-xs uppercase tracking-wide sm:tracking-widest text-slate-300 font-medium mt-0.5 sm:mt-1 truncate sm:whitespace-normal leading-tight">{{ $heroStat3Label ?? 'Sedes Educativas' }}</p>
                        </div>
                    </div>

                    <div class="hidden md:flex items-center gap-3 text-xs font-mono uppercase tracking-widest text-slate-300 shrink-0">
                        <span>Explora nuestra propuesta</span>
                        <span class="text-white/70 text-sm animate-bounce">↓</span>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- 2. FRANJA DE LOGOS / CERTIFICACIONES / ALIADOS (Cinta Roja Institucional Profunda) -->
    <div class="w-full bg-vm-red-dark text-white py-4 border-b border-white/15 overflow-hidden shadow-sm">
        <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-12 flex flex-wrap items-center justify-center sm:justify-between gap-4 sm:gap-6 text-xs font-mono uppercase tracking-wider text-white font-bold">
            @if(isset($heroTickerBadges) && count($heroTickerBadges) > 0)
                @foreach($heroTickerBadges as $idx => $badge)
                    <span class="hover:text-yellow-300 transition-colors flex items-center gap-2 drop-shadow-xs">{{ $badge }}</span>
                    @if(!$loop->last)
                        <span class="text-white/70 hidden sm:inline select-none font-black">•</span>
                    @endif
                @endforeach
            @else
                <span class="hover:text-yellow-300 transition-colors flex items-center gap-2 drop-shadow-xs"><x-heroicon-o-academic-cap class="w-4 h-4 text-yellow-400 shrink-0" /> <span>Bachillerato de Excelencia</span></span>
                <span class="text-white/70 hidden sm:inline select-none font-black">•</span>
                <span class="hover:text-yellow-300 transition-colors flex items-center gap-2 drop-shadow-xs"><x-heroicon-o-language class="w-4 h-4 text-yellow-400 shrink-0" /> <span>Inglés Intensivo Cambridge</span></span>
                <span class="text-white/70 hidden md:inline select-none font-black">•</span>
                <span class="hover:text-yellow-300 transition-colors flex items-center gap-2 drop-shadow-xs"><x-heroicon-o-beaker class="w-4 h-4 text-yellow-400 shrink-0" /> <span>Innovación STEAM & Robótica</span></span>
                <span class="text-white/70 hidden lg:inline select-none font-black">•</span>
                <span class="hover:text-yellow-300 transition-colors flex items-center gap-2 drop-shadow-xs"><x-heroicon-o-building-library class="w-4 h-4 text-yellow-400 shrink-0" /> <span>Convenios Universitarios</span></span>
                <span class="text-white/70 hidden xl:inline select-none font-black">•</span>
                <span class="hover:text-yellow-300 transition-colors flex items-center gap-2 drop-shadow-xs"><x-heroicon-o-trophy class="w-4 h-4 text-yellow-400 shrink-0" /> <span>Sede Campestre & Deportes</span></span>
            @endif
        </div>
    </div>

    <!-- MARQUEE INFINITO INSTITUCIONAL (Rojo Brillante / Degradado Dinámico) -->
    <div class="w-full max-w-full overflow-hidden relative">
        <div class="bg-gradient-to-r from-vm-red-mid via-vm-red to-vm-red-mid text-white py-3 sm:py-3.5 overflow-hidden border-b border-white/20 relative select-none shadow-md">
            <div class="flex animate-marquee whitespace-nowrap font-bold text-xs sm:text-sm uppercase tracking-widest text-white">
                <div class="flex items-center gap-8 shrink-0 pr-8">
                    @if(isset($heroMarqueeItems) && count($heroMarqueeItems) > 0)
                        @foreach($heroMarqueeItems as $marqueeItem)
                            <span class="drop-shadow-xs">{{ $marqueeItem }}</span>
                            <span class="text-yellow-200 select-none font-bold text-base">•</span>
                        @endforeach
                    @else
                        <span class="drop-shadow-xs">Admisiones 2026 Abiertas</span>
                        <span class="text-yellow-200 select-none font-bold text-base">•</span>
                        <span class="drop-shadow-xs">Sede Principal Paramonga</span>
                        <span class="text-yellow-200 select-none font-bold text-base">•</span>
                        <span class="drop-shadow-xs">100% Ingreso Universitario</span>
                        <span class="text-yellow-200 select-none font-bold text-base">•</span>
                        <span class="drop-shadow-xs">Sede Campestre & Deportes</span>
                        <span class="text-yellow-200 select-none font-bold text-base">•</span>
                        <span class="drop-shadow-xs">Formación Bilingüe & STEAM</span>
                        <span class="text-yellow-200 select-none font-bold text-base">•</span>
                        <span class="drop-shadow-xs">+50 Años de Excelencia Pedagógica</span>
                        <span class="text-yellow-200 select-none font-bold text-base">•</span>
                        <span class="drop-shadow-xs">Valores Éticos y Cristianos</span>
                        <span class="text-yellow-200 select-none font-bold text-base">•</span>
                    @endif
                </div>
                <div class="flex items-center gap-8 shrink-0 pr-8" aria-hidden="true">
                    @if(isset($heroMarqueeItems) && count($heroMarqueeItems) > 0)
                        @foreach($heroMarqueeItems as $marqueeItem)
                            <span class="drop-shadow-xs">{{ $marqueeItem }}</span>
                            <span class="text-yellow-200 select-none font-bold text-base">•</span>
                        @endforeach
                    @else
                        <span class="drop-shadow-xs">Admisiones 2026 Abiertas</span>
                        <span class="text-yellow-200 select-none font-bold text-base">•</span>
                        <span class="drop-shadow-xs">Sede Principal Paramonga</span>
                        <span class="text-yellow-200 select-none font-bold text-base">•</span>
                        <span class="drop-shadow-xs">100% Ingreso Universitario</span>
                        <span class="text-yellow-200 select-none font-bold text-base">•</span>
                        <span class="drop-shadow-xs">Sede Campestre & Deportes</span>
                        <span class="text-yellow-200 select-none font-bold text-base">•</span>
                        <span class="drop-shadow-xs">Formación Bilingüe & STEAM</span>
                        <span class="text-yellow-200 select-none font-bold text-base">•</span>
                        <span class="drop-shadow-xs">+50 Años de Excelencia Pedagógica</span>
                        <span class="text-yellow-200 select-none font-bold text-base">•</span>
                        <span class="drop-shadow-xs">Valores Éticos y Cristianos</span>
                        <span class="text-yellow-200 select-none font-bold text-base">•</span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- 3. BIENVENIDA PERSONAL (Directora — Editorial Split) -->
    <section class="py-24 lg:py-32 vm-home-soft-red vm-pattern-welcome text-slate-900 relative overflow-hidden">
        <div class="absolute left-0 top-0 h-full w-1.5 bg-vm-red pointer-events-none"></div>
        <div class="absolute right-0 top-0 h-full w-[12%] min-w-[120px] bg-vm-blue-dark/10 pointer-events-none"></div>

        <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-12 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">

                {{-- Columna Izquierda: Foto --}}
                <div class="lg:col-span-5 flex justify-center lg:justify-start reveal-left">
                    <div class="relative w-full max-w-md">
                        {{-- Fondo decorativo detrás de la foto --}}
                        <div class="absolute -bottom-4 -right-4 w-full h-full rounded-2xl bg-vm-red/15 border border-vm-red/20"></div>
                        <div class="relative w-full aspect-[3/4] rounded-2xl overflow-hidden border border-white shadow-2xl bg-slate-100">
                            <img src="{{ $welcomePhoto }}"
                                 alt="{{ $welcomeName }}"
                                 class="w-full h-full object-cover object-top">
                        </div>
                        {{-- Badge de rol flotante --}}
                        <div class="absolute -bottom-5 left-6 bg-vm-blue-dark border border-white/20 rounded-xl px-5 py-2.5 shadow-lg">
                            <p class="text-[11px] font-mono font-bold text-vm-red uppercase tracking-widest">{{ $welcomeRole }}</p>
                        </div>
                    </div>
                </div>

                {{-- Columna Derecha: Tarjeta Contenedora de Bienvenida --}}
                <div class="lg:col-span-7 reveal-right">
                    <div class="vm-card p-8 sm:p-12 space-y-8 border-l-4 border-l-vm-red bg-white/95">
                        {{-- Label superior --}}
                        <span class="vm-badge">
                            {{ $welcomeLabel }}
                        </span>

                        {{-- Título --}}
                        <div class="space-y-1">
                            <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold tracking-tight text-vm-red">
                                <span class="block text-slate-400 font-light text-xl sm:text-2xl mb-1">Mensaje Institucional</span>
                                <span class="block text-vm-red">Bienvenida a la Familia Villa María</span>
                            </h2>
                        </div>

                        {{-- Cita con comillas estilizadas --}}
                        <div class="relative pl-6 sm:pl-8 border-l-4 border-vm-red">
                            <svg class="absolute -top-3 -left-2 w-8 h-8 text-vm-red/20 pointer-events-none" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/>
                            </svg>
                            <p class="text-slate-600 text-base sm:text-lg lg:text-xl leading-relaxed font-light italic">
                                “{{ $welcomeMessage }}”
                            </p>
                        </div>

                        {{-- Firma --}}
                        <div class="pt-6 border-t border-slate-100 flex items-center justify-between flex-wrap gap-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-0.5 bg-vm-red shrink-0"></div>
                                <div>
                                    <p class="text-lg font-bold text-vm-red tracking-tight">{{ $welcomeName }}</p>
                                    <p class="text-xs font-bold text-vm-red uppercase tracking-widest mt-0.5">{{ $welcomeRole }}</p>
                                </div>
                            </div>
                            <a href="{{ $siteSettings['welcome_cta_url']->value ?? route('about') }}" class="group inline-flex items-center gap-2 text-xs font-bold text-vm-red hover:text-vm-red-dark uppercase tracking-widest transition-colors">
                                <span>{{ $siteSettings['welcome_cta_text']->value ?? 'Ver Propuesta Educativa' }}</span>
                                <span class="group-hover:translate-x-1 transition-transform">→</span>
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- 4. NUESTRA PROPUESTA EDUCATIVA (Full-Width Split) -->
    <section class="py-24 lg:py-32 vm-home-red vm-pattern-model relative overflow-hidden">
        <div class="absolute left-0 top-0 h-full w-2 bg-vm-red pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 right-0 h-1 bg-vm-red pointer-events-none"></div>
        <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-12 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">
                <div class="lg:col-span-6 space-y-6 reveal-left">
                    <span class="vm-section-label">{{ $pedagogyLabel ?? '03 / Modelo Pedagógico' }}</span>
                    <h2 class="text-3xl sm:text-5xl lg:text-6xl font-bold tracking-tight text-white leading-tight">
                        {{ $pedagogyTitle ?? 'Educación Centrada en la Persona' }}
                    </h2>
                    <p class="text-white/80 text-base sm:text-lg leading-relaxed font-light">
                        {{ $pedagogyDescription ?? 'En el Colegio Villa María integramos metodologías activas donde el estudiante es protagonista de su aprendizaje, fomentando el pensamiento crítico, la investigación, el arte y el deporte.' }}
                    </p>
                    
                    {{-- Contenedor estructurado de los 3 pilares del modelo --}}
                    <div class="vm-card p-6 sm:p-8 space-y-5 border-t-4 border-t-vm-red">
                        <div class="flex items-start gap-4 pb-4 border-b border-slate-100">
                            <div class="vm-icon-badge vm-icon-red w-8 h-8 font-mono text-xs font-bold shrink-0">01</div>
                            <div>
                                <h4 class="font-bold text-vm-red text-base">{{ $pedagogyItem1Title ?? 'Programa Bilingüe Inglés Intensivo' }}</h4>
                                <p class="text-slate-600 text-xs sm:text-sm mt-0.5">{{ $pedagogyItem1Desc ?? 'Preparación continua y progresiva para certificaciones internacionales.' }}</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4 pb-4 border-b border-slate-100">
                            <div class="vm-icon-badge vm-icon-red w-8 h-8 font-mono text-xs font-bold shrink-0">02</div>
                            <div>
                                <h4 class="font-bold text-vm-red text-base">{{ $pedagogyItem2Title ?? 'Acompañamiento Psicopedagógico' }}</h4>
                                <p class="text-slate-600 text-xs sm:text-sm mt-0.5">{{ $pedagogyItem2Desc ?? 'Tutoría y seguimiento constante para el bienestar socioemocional del alumno.' }}</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="vm-icon-badge vm-icon-blue w-8 h-8 font-mono text-xs font-bold shrink-0">03</div>
                            <div>
                                <h4 class="font-bold text-vm-red text-base">{{ $pedagogyItem3Title ?? 'Deportes & Expresión Artística' }}</h4>
                                <p class="text-slate-600 text-xs sm:text-sm mt-0.5">{{ $pedagogyItem3Desc ?? 'Formación integral del cuerpo y el espíritu en amplios espacios dedicados.' }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="pt-2">
                        <a href="{{ route('levels') }}" class="inline-flex items-center gap-3 text-sm font-bold uppercase tracking-wider text-white hover:text-red-200 transition-colors group">
                            <span>Conoce nuestra propuesta por nivel educativo</span>
                            <span class="group-hover:translate-x-1 transition-transform">→</span>
                        </a>
                    </div>
                </div>
                <div class="lg:col-span-6 grid grid-cols-2 gap-4 lg:gap-6 reveal-right">
                    @php
                        $pedagogy1 = $pedagogyImages->get(0);
                        $pedagogy2 = $pedagogyImages->get(1);
                        $pedagogy1Url = $pedagogy1?->image_url ?? 'https://images.unsplash.com/photo-1577896851231-70ef18881754?auto=format&fit=crop&w=800&q=80';
                        $pedagogy2Url = $pedagogy2?->image_url ?? 'https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=800&q=80';
                    @endphp
                    <img src="{{ $pedagogy1Url }}" alt="{{ $pedagogy1?->title ?? 'Aula Villa María' }}" class="w-full h-80 object-cover rounded-2xl border border-white/20 shadow-2xl shadow-black/20">
                    <img src="{{ $pedagogy2Url }}" alt="{{ $pedagogy2?->title ?? 'Laboratorio STEAM' }}" class="w-full h-80 object-cover rounded-2xl border border-white/20 shadow-2xl shadow-black/20 mt-10">
                </div>
            </div>

            {{-- Pilares Institucionales --}}
            <div class="mt-24 pt-16 border-t border-white/15">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-end mb-16 reveal">
                    <div class="lg:col-span-8 space-y-3">
                        <span class="vm-section-label">{{ $pilaresLabel ?? '03.1 / Fundamentos' }}</span>
                        <h3 class="text-3xl sm:text-5xl font-bold tracking-tight text-white">
                            {{ $pilaresTitle ?? 'Nuestros Pilares Formativos' }}
                        </h3>
                    </div>
                    <div class="lg:col-span-4 text-white/75 text-base font-light leading-relaxed">
                        {{ $pilaresDescription ?? 'Un modelo educativo integral diseñado para despertar el potencial innato de cada estudiante mediante el rigor y el afecto pedagógico.' }}
                    </div>
                </div>

                <div data-stagger-grid class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="vm-card p-8 sm:p-10 flex flex-col justify-between group">
                        <div class="space-y-4">
                            <div class="vm-icon-badge vm-icon-red"><x-heroicon-o-academic-cap class="w-6 h-6" /></div>
                            <span class="vm-badge">{{ $pilar1Badge ?? 'Académico' }}</span>
                            <h3 class="text-2xl font-bold text-slate-900 leading-tight group-hover:text-vm-red transition-colors">{{ $pilar1Title ?? 'Excelencia Académica' }}</h3>
                            <p class="text-slate-600 text-sm sm:text-base leading-relaxed">{{ $pilar1Description ?? 'Currículo riguroso y actualizado con estándares internacionales que prepara para los más altos desafíos universitarios y profesionales.' }}</p>
                        </div>
                        <div class="pt-6 mt-6 border-t border-slate-100 flex items-center justify-between text-xs font-bold uppercase tracking-wider text-vm-red">
                            <span>{{ $pilar1Link ?? 'Programa Continuo' }}</span>
                            <span class="group-hover:translate-x-1 transition-transform">→</span>
                        </div>
                    </div>

                    <div class="vm-card p-8 sm:p-10 flex flex-col justify-between group">
                        <div class="space-y-4">
                            <div class="vm-icon-badge vm-icon-blue"><x-heroicon-o-shield-check class="w-6 h-6" /></div>
                            <span class="vm-badge vm-badge-blue">{{ $pilar2Badge ?? 'Humano' }}</span>
                            <h3 class="text-2xl font-bold text-slate-900 leading-tight group-hover:text-vm-red transition-colors">{{ $pilar2Title ?? 'Formación en Valores' }}</h3>
                            <p class="text-slate-600 text-sm sm:text-base leading-relaxed">{{ $pilar2Description ?? 'Desarrollo del sentido de empatía, responsabilidad social, ética y principios humanos cristianos en cada una de nuestras actividades cotidianas.' }}</p>
                        </div>
                        <div class="pt-6 mt-6 border-t border-slate-100 flex items-center justify-between text-xs font-bold uppercase tracking-wider text-vm-red">
                            <span>{{ $pilar2Link ?? 'Liderazgo Ético' }}</span>
                            <span class="group-hover:translate-x-1 transition-transform">→</span>
                        </div>
                    </div>

                    <div class="vm-card p-8 sm:p-10 flex flex-col justify-between group">
                        <div class="space-y-4">
                            <div class="vm-icon-badge vm-icon-blue"><x-heroicon-o-light-bulb class="w-6 h-6" /></div>
                            <span class="vm-badge vm-badge-blue">{{ $pilar3Badge ?? 'Futuro' }}</span>
                            <h3 class="text-2xl font-bold text-slate-900 leading-tight group-hover:text-vm-red transition-colors">{{ $pilar3Title ?? 'Tecnología & STEAM' }}</h3>
                            <p class="text-slate-600 text-sm sm:text-base leading-relaxed">{{ $pilar3Description ?? 'Laboratorios equipados con robótica educativa, ciencias aplicadas y competencias digitales desde los primeros grados de formación escolar.' }}</p>
                        </div>
                        <div class="pt-6 mt-6 border-t border-slate-100 flex items-center justify-between text-xs font-bold uppercase tracking-wider text-vm-red">
                            <span>{{ $pilar3Link ?? 'Innovación Activa' }}</span>
                            <span class="group-hover:translate-x-1 transition-transform">→</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- 5. NIVELES EDUCATIVOS -->
    <section class="py-24 lg:py-32 vm-home-soft-red vm-pattern-levels text-slate-900 relative overflow-hidden">
        <div class="absolute left-0 top-0 h-2 w-full bg-vm-red pointer-events-none"></div>
        <div class="absolute right-0 bottom-0 h-24 w-full bg-vm-blue-dark/6 pointer-events-none" style="clip-path: polygon(0 55%, 100% 0, 100% 100%, 0% 100%);"></div>
        <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-12 relative z-10">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-end gap-6 mb-16 reveal">
                <div class="space-y-3">
                    <span class="vm-section-label">03 / Etapas de Formación</span>
                    <h2 class="text-3xl sm:text-5xl lg:text-6xl font-bold text-vm-red tracking-tight">
                        Niveles Educativos
                    </h2>
                </div>
                <a href="{{ route('levels') }}" class="px-6 py-3 rounded-full border border-slate-200 bg-white hover:bg-slate-50 text-xs font-bold uppercase tracking-wider text-slate-700 hover:text-vm-red transition-colors shadow-xs">
                    Ver todos los niveles →
                </a>
            </div>
            <div data-stagger-grid class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                @forelse($levels as $index => $level)
                    <div class="vm-card overflow-hidden flex flex-col justify-between group border-t-4 {{ $index % 2 === 0 ? 'border-t-vm-red' : 'border-t-vm-blue' }}">
                        <div>
                            @if($level->cover_image)
                                <div class="h-60 overflow-hidden relative">
                                    <img src="{{ $level->cover_image_url }}" alt="{{ $level->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                                    <div class="absolute top-4 left-4">
                                        <span class="vm-badge vm-badge-solid shadow-sm">
                                            Nivel {{ sprintf('%02d', $index + 1) }}
                                        </span>
                                    </div>
                                </div>
                            @endif
                            <div class="p-8 space-y-3">
                                <h3 class="text-2xl font-bold text-slate-900 group-hover:text-vm-red transition-colors">{{ $level->name }}</h3>
                                @if($level->subtitle)
                                    <p class="text-xs font-bold text-vm-red uppercase tracking-wider">{{ $level->subtitle }}</p>
                                @endif
                                <p class="text-slate-600 text-sm leading-relaxed line-clamp-3">{{ $level->description }}</p>
                            </div>
                        </div>
                        <div class="p-8 pt-0">
                            <a href="{{ route('levels') }}" class="block w-full py-3.5 text-center rounded-xl bg-vm-red hover:bg-vm-red-dark text-white text-xs font-bold uppercase tracking-wider transition-colors shadow-sm">
                                Ver Propuesta Curricular
                            </a>
                        </div>
                    </div>
                @empty
                    <p class="text-slate-400 col-span-3 text-center py-12">Niveles en configuración.</p>
                @endforelse
            </div>
        </div>
    </section>

    <!-- 6. VIDA EN VILLA MARÍA (GALERÍA HORIZONTAL SLIDER CON SCROLLTRIGGER) -->
    <section id="horizontal-gallery-section" class="w-full vm-home-red vm-pattern-life py-24 relative overflow-hidden">
        <div class="absolute top-0 left-0 right-0 h-12 bg-vm-blue-dark/20 pointer-events-none" style="clip-path: polygon(0 0, 100% 0, 100% 45%, 0 100%);"></div>
        <div class="absolute bottom-0 left-0 right-0 h-1 bg-vm-blue-dark/40 pointer-events-none"></div>
        <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-12 mb-12 relative z-10">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-end gap-6">
                <div class="space-y-3">
                    <span class="vm-section-label">04 / Experiencia Integral</span>
                    <h2 class="text-3xl sm:text-5xl lg:text-6xl font-bold text-white tracking-tight">
                        Vida en Villa María
                    </h2>
                </div>
                <div class="text-xs font-mono uppercase tracking-widest text-white/80 font-bold flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-white animate-pulse"></span>
                    <span>Vitrina continua • Pasa el cursor para pausar</span>
                </div>
            </div>
        </div>

        @php
            $defaultVida = [
                [
                    'image_url' => 'https://images.unsplash.com/photo-1577896851231-70ef18881754?auto=format&fit=crop&w=800&q=80',
                    'badge'     => '01 — Innovación',
                    'badge_color' => 'text-red-300',
                    'title'     => 'Laboratorios STEAM',
                    'caption'   => 'Exploración científica y pensamiento lógico desde temprana edad.',
                ],
                [
                    'image_url' => 'https://images.unsplash.com/photo-1526976668912-1a811878dd37?auto=format&fit=crop&w=800&q=80',
                    'badge'     => '02 — Deportes',
                    'badge_color' => 'text-vm-red-mid',
                    'title'     => 'Sede Campestre',
                    'caption'   => 'Desarrollo físico, disciplina y atletismo en amplios campos deportivos.',
                ],
                [
                    'image_url' => 'https://images.unsplash.com/photo-1511632765486-a01980e01a18?auto=format&fit=crop&w=800&q=80',
                    'badge'     => '03 — Cultura',
                    'badge_color' => 'text-vm-red-mid',
                    'title'     => 'Música, Teatro & Danza',
                    'caption'   => 'Sensibilidad, creatividad y confianza escénica en cada presentación.',
                ],
                [
                    'image_url' => 'https://images.unsplash.com/photo-1544717305-2782549b5136?auto=format&fit=crop&w=800&q=80',
                    'badge'     => '04 — Comunidad',
                    'badge_color' => 'text-vm-red-mid',
                    'title'     => 'Liderazgo Ético',
                    'caption'   => 'Formación espiritual y solidaridad activa en nuestra comunidad.',
                ],
                [
                    'image_url' => 'https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=800&q=80',
                    'badge'     => '05 — Bilingüe',
                    'badge_color' => 'text-vm-red-mid',
                    'title'     => 'Inglés Intensivo',
                    'caption'   => 'Certificaciones de prestigio para un mundo sin fronteras.',
                ],
            ];

            $badgeColors = ['text-vm-red', 'text-vm-red-mid', 'text-vm-red-dark'];
        @endphp

        <div class="horizontal-gallery-wrapper w-full overflow-hidden relative z-10">
            <div id="horizontal-track" class="flex gap-8 px-4 sm:px-8 w-max items-center">
                @if(isset($vidaVillaMaria) && $vidaVillaMaria->isNotEmpty())
                    @foreach($vidaVillaMaria as $index => $item)
                        @php
                            $colorClass = $badgeColors[$index % count($badgeColors)];
                        @endphp
                        <div class="w-[320px] sm:w-[420px] h-[480px] rounded-2xl overflow-hidden relative group bg-white border border-white/20 shrink-0 shadow-2xl shadow-vm-red-dark/20 hover:shadow-2xl transition-all">
                            <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                            {{-- Overlay sutil en la franja inferior para legibilidad óptima sin tapar la foto --}}
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-950/25 to-transparent flex flex-col justify-end p-8">
                                <span class="text-xs font-mono font-bold {{ $colorClass }} uppercase tracking-wider mb-1">
                                    {{ sprintf('%02d — Experiencia', $index + 1) }}
                                </span>
                                <h3 class="text-2xl font-bold text-white leading-tight">{{ $item->title }}</h3>
                                @if($item->caption)
                                    <p class="text-xs text-slate-200 mt-2 line-clamp-2 leading-relaxed">{{ $item->caption }}</p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                @else
                    @foreach($defaultVida as $defaultItem)
                        <div class="w-[320px] sm:w-[420px] h-[480px] rounded-2xl overflow-hidden relative group bg-white border border-white/20 shrink-0 shadow-2xl shadow-vm-red-dark/20 hover:shadow-2xl transition-all">
                            <img src="{{ $defaultItem['image_url'] }}" alt="{{ $defaultItem['title'] }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                            {{-- Overlay sutil en la franja inferior para legibilidad óptima sin tapar la foto --}}
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-950/25 to-transparent flex flex-col justify-end p-8">
                                <span class="text-xs font-mono font-bold {{ $defaultItem['badge_color'] }} uppercase tracking-wider mb-1">{{ $defaultItem['badge'] }}</span>
                                <h3 class="text-2xl font-bold text-white leading-tight">{{ $defaultItem['title'] }}</h3>
                                <p class="text-xs text-slate-200 mt-2 line-clamp-2 leading-relaxed">{{ $defaultItem['caption'] }}</p>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </section>

    <!-- 7. TALLERES Y DEPORTES -->
    <section class="py-24 lg:py-32 vm-home-soft-red vm-pattern-workshops text-slate-900 relative overflow-hidden">
        <div class="absolute left-0 top-0 h-full w-2 bg-vm-red pointer-events-none"></div>
        <div class="absolute right-0 top-0 h-full w-[16%] min-w-[150px] bg-vm-blue-dark/8 pointer-events-none"></div>
        <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-12 relative z-10">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-end gap-6 mb-16 reveal">
                <div class="space-y-3">
                    <span class="vm-section-label">05 / Extracurricular</span>
                    <h2 class="text-3xl sm:text-5xl lg:text-6xl font-bold text-vm-red tracking-tight">
                        Talleres & Deportes
                    </h2>
                </div>
                <a href="{{ route('workshops') }}" class="px-6 py-3 rounded-full border border-slate-200 bg-white hover:bg-slate-50 text-xs font-bold uppercase tracking-wider text-slate-700 hover:text-vm-red transition-colors shadow-xs">
                    Explorar todos los talleres →
                </a>
            </div>
            <div data-stagger-grid class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($workshops as $workshop)
                    <div class="vm-card overflow-hidden flex flex-col justify-between group border-b-4 border-b-vm-red">
                        <div>
                            @if($workshop->image)
                                <div class="h-48 overflow-hidden relative">
                                    <img src="{{ $workshop->image_url }}" alt="{{ $workshop->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                    <span class="absolute top-3 right-3 vm-badge vm-badge-solid shadow-sm">{{ $workshop->type }}</span>
                                </div>
                            @endif
                            <div class="p-6 space-y-2.5">
                                <h4 class="font-bold text-xl text-slate-900 group-hover:text-vm-red transition-colors">{{ $workshop->title }}</h4>
                                <p class="text-xs sm:text-sm text-slate-600 line-clamp-2 leading-relaxed">{{ $workshop->description }}</p>
                                @if($workshop->schedule)<p class="text-xs text-vm-red font-mono pt-1"><span class="inline-flex items-center gap-1.5"><x-heroicon-o-clock class="w-3.5 h-3.5 shrink-0" /> {{ $workshop->schedule }}</span></p>@endif
                            </div>
                        </div>
                        <div class="p-6 pt-0">
                            <a href="{{ route('workshops') }}" class="text-xs font-bold uppercase tracking-wider text-vm-red hover:text-vm-red-dark transition-colors flex items-center gap-1">
                                <span>Conocer más</span> →
                            </a>
                        </div>
                    </div>
                @empty
                    <p class="text-slate-400 col-span-3 text-center py-12">Talleres disponibles próximamente.</p>
                @endforelse
            </div>
        </div>
    </section>

    <!-- 8. INFRAESTRUCTURA -->
    <section class="py-24 lg:py-32 vm-home-red vm-pattern-facilities relative overflow-hidden">
        <div class="absolute left-0 top-0 h-full w-2 bg-vm-red pointer-events-none"></div>
        <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-12 relative z-10">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-end gap-6 mb-16 reveal">
                <div class="space-y-3">
                    <span class="vm-section-label">06 / Ambientes y Espacios</span>
                    <h2 class="text-3xl sm:text-5xl lg:text-6xl font-bold text-white tracking-tight">
                        Nuestra Infraestructura
                    </h2>
                </div>
                <a href="{{ route('facilities') }}" class="px-6 py-3 rounded-full border border-white/20 bg-white/10 hover:bg-white text-xs font-bold uppercase tracking-wider text-white hover:text-vm-red transition-colors shadow-xs">
                    Ver todos los espacios →
                </a>
            </div>
            <div data-stagger-grid class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @forelse($facilities as $facility)
                    <div class="vm-card group relative overflow-hidden h-80">
                        <img src="{{ $facility->cover_image_url ?? 'https://images.unsplash.com/photo-1562774053-701939374585?auto=format&fit=crop&w=800&q=80' }}" alt="{{ $facility->name }}" class="w-full h-full object-cover {{ $facility->images->count() <= 1 ? 'group-hover:scale-105 transition-transform duration-700' : '' }}">
                        @if($facility->images->count() > 1)
                            <img src="{{ $facility->images[1]->image_url ?? $facility->cover_image_url ?? 'https://images.unsplash.com/photo-1562774053-701939374585?auto=format&fit=crop&w=800&q=80' }}" alt="{{ $facility->name }}" class="absolute inset-0 w-full h-full object-cover opacity-0 group-hover:opacity-100 transition-opacity duration-500">
                        @endif

                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-950/25 to-transparent flex flex-col justify-end p-6 pointer-events-none">
                            <span class="text-[10px] font-mono font-bold uppercase tracking-widest text-red-300 mb-1">{{ $facility->category ?? 'Instalación' }}</span>
                            <h3 class="text-2xl font-bold text-white leading-tight">{{ $facility->name }}</h3>
                            <p class="text-xs text-slate-200 line-clamp-2 mt-1 leading-relaxed">{{ $facility->description }}</p>
                        </div>
                    </div>
                @empty
                    <p class="text-white/70 col-span-3 text-center py-12">Galería en actualización.</p>
                @endforelse
            </div>
        </div>
    </section>

    <!-- 9. PRÓXIMOS EVENTOS -->
    <section class="py-24 lg:py-32 vm-home-red vm-pattern-events relative overflow-hidden">
        <div class="absolute left-0 top-0 h-1 w-full bg-vm-blue-dark/40 pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 right-0 h-12 bg-white/10 pointer-events-none" style="clip-path: polygon(0 40%, 100% 0, 100% 100%, 0% 100%);"></div>
        <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-12 relative z-10">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-end gap-6 mb-16 reveal">
                <div class="space-y-3">
                    <span class="vm-section-label">07 / Calendario Institucional</span>
                    <h2 class="text-3xl sm:text-5xl lg:text-6xl font-bold text-white tracking-tight">
                        Agenda & Eventos
                    </h2>
                </div>
                <a href="{{ route('events') }}" class="px-6 py-3 rounded-full border border-white/20 bg-white hover:bg-vm-blue-light text-xs font-bold uppercase tracking-wider text-vm-red hover:text-vm-blue-dark transition-colors shadow-xs">
                    Ver calendario completo →
                </a>
            </div>
            <div data-stagger-grid class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @forelse($events as $event)
                    <div class="vm-card p-8 flex flex-col justify-between group border-t-4 border-t-vm-blue">
                        <div class="space-y-4">
                            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                                <span class="vm-badge">{{ $event->category }}</span>
                                <span class="text-xs text-slate-500 font-mono"><span class="inline-flex items-center gap-1"><x-heroicon-o-calendar-days class="w-3.5 h-3.5 shrink-0" /> {{ $event->event_date ? $event->event_date->translatedFormat('d M, Y') : '' }}</span></span>
                            </div>
                            <h3 class="text-2xl font-bold text-slate-900 leading-tight group-hover:text-vm-red transition-colors">{{ $event->title }}</h3>
                            <p class="text-xs sm:text-sm text-slate-600 line-clamp-3 leading-relaxed">{{ $event->content }}</p>
                            @if($event->location)<p class="text-xs text-slate-600 flex items-center gap-2 pt-2"><span class="text-vm-red shrink-0"><x-heroicon-o-map-pin class="w-3.5 h-3.5 inline" /></span> {{ $event->location }}</p>@endif
                        </div>
                        <div class="pt-6 border-t border-slate-100 mt-6">
                            <a href="{{ route('events') }}" class="text-xs font-bold uppercase tracking-wider text-vm-red hover:text-vm-red-dark transition-colors flex items-center gap-1">
                                <span>Detalles del evento</span> →
                            </a>
                        </div>
                    </div>
                @empty
                    <p class="text-white/75 col-span-3 text-center py-12">No hay eventos programados para los próximos días.</p>
                @endforelse
            </div>
        </div>
    </section>

    <!-- 10. NOTICIAS -->
    <section class="py-24 lg:py-32 vm-home-soft-red vm-pattern-news text-slate-900 relative overflow-hidden">
        <div class="absolute left-0 top-0 h-full w-1.5 bg-vm-red pointer-events-none"></div>
        <div class="absolute right-0 bottom-0 h-24 w-full bg-vm-blue-dark/6 pointer-events-none" style="clip-path: polygon(0 100%, 100% 20%, 100% 100%, 0% 100%);"></div>
        <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-12 relative z-10">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-end gap-6 mb-16 reveal">
                <div class="space-y-3">
                    <span class="vm-section-label">08 / Actualidad Escolar</span>
                    <h2 class="text-3xl sm:text-5xl lg:text-6xl font-bold text-vm-red tracking-tight">
                        Últimas Noticias
                    </h2>
                </div>
                <a href="{{ route('news.index') }}" class="px-6 py-3 rounded-full border border-slate-200 bg-white hover:bg-slate-50 text-xs font-bold uppercase tracking-wider text-slate-700 hover:text-vm-red transition-colors shadow-xs">
                    Ver todas las noticias →
                </a>
            </div>
            <div data-stagger-grid class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @forelse($featuredNews as $item)
                    <article class="vm-card overflow-hidden flex flex-col justify-between group border-t-4 border-t-vm-red">
                        <div>
                            @if($item->image)
                                <div class="h-60 overflow-hidden relative">
                                    <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                    <span class="absolute top-3 left-3 vm-badge vm-badge-solid shadow-sm">{{ $item->category }}</span>
                                </div>
                            @endif
                            <div class="p-8 space-y-3">
                                <div class="flex items-center gap-2 text-xs font-mono text-slate-400">
                                    <span class="inline-flex items-center gap-1"><x-heroicon-o-calendar-days class="w-3.5 h-3.5 shrink-0" /> {{ $item->published_at ? $item->published_at->translatedFormat('d M, Y') : '' }}</span>
                                </div>
                                <h3 class="text-2xl font-bold text-vm-red leading-tight line-clamp-2 group-hover:text-vm-red transition-colors">
                                    <a href="{{ route('news.show', $item->slug) }}">{{ $item->title }}</a>
                                </h3>
                                <p class="text-slate-600 text-xs sm:text-sm leading-relaxed line-clamp-3">{{ $item->excerpt }}</p>
                            </div>
                        </div>
                        <div class="p-8 pt-0">
                            <a href="{{ route('news.show', $item->slug) }}" class="text-xs font-bold uppercase tracking-wider text-vm-red hover:text-vm-red-dark transition-colors flex items-center gap-1">
                                <span>Leer artículo completo</span> →
                            </a>
                        </div>
                    </article>
                @empty
                    <p class="text-slate-400 col-span-3 text-center py-12">No hay noticias publicadas recientemente.</p>
                @endforelse
            </div>
        </div>
    </section>

    <!-- 11. NUESTRAS SEDES -->
    <section class="py-24 lg:py-32 vm-home-red vm-pattern-campuses relative overflow-hidden">
        <div class="absolute left-0 top-0 h-full w-2 bg-vm-red pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 right-0 h-1 bg-vm-red pointer-events-none"></div>
        <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-12 relative z-10">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-end gap-6 mb-16 reveal">
                <div class="space-y-3">
                    <span class="vm-section-label">09 / Sedes & Campus</span>
                    <h2 class="text-3xl sm:text-5xl lg:text-6xl font-bold text-white tracking-tight">
                        Nuestras Sedes
                    </h2>
                </div>
                <a href="{{ route('campuses') }}" class="px-6 py-3 rounded-full border border-white/20 bg-white/10 hover:bg-white text-xs font-bold uppercase tracking-wider text-white hover:text-vm-red transition-colors shadow-xs">
                    Ver detalles de sedes →
                </a>
            </div>
            <div data-stagger-grid class="grid grid-cols-1 md:grid-cols-2 gap-8">
                @forelse($campuses as $campus)
                    <div class="vm-card overflow-hidden flex flex-col justify-between group border-t-4 border-t-vm-red">
                        <div>
                            @if($campus->cover_image)
                                <div class="h-64 overflow-hidden relative">
                                    <img src="{{ $campus->cover_image_url }}" alt="{{ $campus->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                                </div>
                            @endif
                            <div class="p-8 space-y-4">
                                <h3 class="text-3xl font-bold text-slate-900 group-hover:text-vm-red transition-colors">{{ $campus->name }}</h3>
                                <div class="space-y-2 text-xs font-mono text-slate-700">
                                    <p class="flex items-start gap-2"><x-heroicon-o-map-pin class="w-4 h-4 text-vm-red shrink-0 inline" /> <span>{{ $campus->address }}</span></p>
                                    @if($campus->phone)<p class="flex items-center gap-2"><x-heroicon-o-phone class="w-4 h-4 text-vm-red shrink-0 inline" /> <span>{{ $campus->phone }}</span></p>@endif
                                    @if($campus->schedule)<p class="flex items-center gap-2"><x-heroicon-o-clock class="w-4 h-4 text-vm-blue shrink-0 inline" /> <span>{{ $campus->schedule }}</span></p>@endif
                                </div>
                                <p class="text-slate-600 text-xs sm:text-sm leading-relaxed line-clamp-3">{{ $campus->description }}</p>
                            </div>
                        </div>
                        <div class="p-8 pt-0 flex gap-4">
                            <a href="{{ route('campuses') }}" class="flex-1 py-3 text-center rounded-xl bg-slate-100 hover:bg-slate-200 border border-slate-200 text-slate-800 text-xs font-bold uppercase tracking-wider transition-colors">
                                Ver Sede y Galería
                            </a>
                            <a href="{{ route('contact') }}" class="px-6 py-3 rounded-xl bg-vm-red hover:bg-vm-red-dark text-white text-xs font-bold uppercase tracking-wider transition-colors shadow-sm">
                                Visitar
                            </a>
                        </div>
                    </div>
                @empty
                    <p class="text-white/70 col-span-2 text-center py-12">Sedes disponibles próximamente.</p>
                @endforelse
            </div>
        </div>
    </section>

    <!-- 12. ACADEMIA VILLA MARÍA -->
    <section class="py-24 lg:py-32 vm-home-soft-red vm-pattern-academy text-slate-900 border-b border-vm-red/15 relative overflow-hidden">
        @php
            $academyWhatsappNumber = preg_replace('/\D+/', '', (string) ($siteSettings['school_phone_secondary']->value ?? '51999888777'));
            $academiaPresencialText = rawurlencode('Hola, quiero más información sobre la modalidad presencial de la Academia Villa María.');
            $academiaVirtualText = rawurlencode('Hola, quiero más información sobre la modalidad virtual de la Academia Villa María.');
        @endphp
        <div class="absolute inset-0 pointer-events-none" style="background: linear-gradient(135deg, rgba(253,237,237,0.96) 0%, rgba(255,255,255,0.88) 52%, rgba(253,237,237,0.92) 100%);"></div>
        <div class="absolute inset-0 pointer-events-none opacity-[0.28]" style="background-image: radial-gradient(rgba(237,28,36,0.28) 1px, transparent 1px); background-size: 20px 20px;"></div>
        <div class="absolute top-[-18%] right-[-8%] w-[44%] min-w-[320px] h-[72%] rounded-bl-[55%] bg-vm-red/12 pointer-events-none"></div>
        <div class="absolute bottom-[-28%] left-[-8%] w-[38%] min-w-[280px] h-[64%] rounded-tr-[55%] bg-vm-red/10 pointer-events-none"></div>
        <div class="absolute inset-y-0 right-0 w-[18%] min-w-[180px] bg-vm-blue-dark/8 pointer-events-none"></div>
        <div class="absolute right-0 top-0 h-full w-[2px] bg-vm-blue-dark/25 pointer-events-none"></div>

        <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-12 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">
                <div class="lg:col-span-6 space-y-6 reveal-left">
                    <span class="inline-flex items-center gap-2 rounded-full bg-vm-red text-white px-4 py-1.5 text-[11px] font-black uppercase tracking-widest shadow-lg shadow-vm-red/20">
                        <span class="w-2 h-2 rounded-full bg-white"></span>
                        Extensión Académica & Preuniversitaria
                    </span>
                    <h2 class="text-3xl sm:text-5xl font-bold tracking-tight text-vm-red leading-tight">
                        Academia Villa María
                    </h2>
                    <p class="text-lg text-slate-700 font-light leading-relaxed">
                        “Prepárate para alcanzar tus metas con ciclos de verano, reforzamiento escolar y preparación de alto nivel.”
                    </p>
                    <div class="grid grid-cols-2 gap-4 pt-2">
                        <a href="https://wa.me/{{ $academyWhatsappNumber }}?text={{ $academiaPresencialText }}" target="_blank" rel="noopener" class="vm-card p-6 flex items-center gap-4 border-t-4 border-t-vm-red bg-white/95 hover:border-vm-red hover:-translate-y-1 transition-all group/card">
                            <div class="vm-icon-badge vm-icon-red group-hover/card:bg-vm-red group-hover/card:text-white transition-colors"><x-heroicon-o-building-library class="w-6 h-6" /></div>
                            <div>
                                <p class="text-xl font-bold text-vm-red">{{ $academiaPresencialTitle ?? 'Presencial' }}</p>
                                <p class="text-xs text-slate-500 font-medium">{{ $academiaPresencialSubtitle ?? 'En nuestras sedes' }}</p>
                            </div>
                        </a>
                        <a href="https://wa.me/{{ $academyWhatsappNumber }}?text={{ $academiaVirtualText }}" target="_blank" rel="noopener" class="vm-card p-6 flex items-center gap-4 border-t-4 border-t-vm-blue bg-white/95 hover:border-vm-blue hover:-translate-y-1 transition-all group/card">
                            <div class="vm-icon-badge vm-icon-blue group-hover/card:bg-vm-blue group-hover/card:text-white transition-colors"><x-heroicon-o-computer-desktop class="w-6 h-6" /></div>
                            <div>
                                <p class="text-xl font-bold text-vm-red">{{ $academiaVirtualTitle ?? 'Virtual' }}</p>
                                <p class="text-xs text-slate-500 font-medium">{{ $academiaVirtualSubtitle ?? 'Plataforma en vivo' }}</p>
                            </div>
                        </a>
                    </div>
                    <div class="pt-4">
                        <a href="{{ route('academy') }}" class="px-9 py-4 rounded-xl bg-vm-red hover:bg-vm-red-dark text-white font-bold text-xs sm:text-sm uppercase tracking-widest transition-all transform hover:-translate-y-0.5 shadow-lg shadow-vm-red/30 inline-block">
                            Inscríbete en la Academia
                        </a>
                    </div>
                </div>
                <div data-stagger-grid class="lg:col-span-6 grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @forelse($academyCourses as $index => $course)
                        @php
                            $courseWhatsappText = rawurlencode("Hola, quiero más información sobre {$course->title} de la Academia Villa María.");
                        @endphp
                        <a href="https://wa.me/{{ $academyWhatsappNumber }}?text={{ $courseWhatsappText }}" target="_blank" rel="noopener" class="vm-card p-6 space-y-3 flex flex-col justify-between group border-l-4 {{ $index % 4 === 1 ? 'border-l-vm-blue' : 'border-l-vm-red' }} bg-white/95 hover:-translate-y-1 hover:shadow-2xl transition-all relative overflow-hidden">
                            <span class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-vm-red via-vm-red-mid to-vm-blue opacity-80"></span>
                            <div class="space-y-2">
                                <span class="{{ $index % 4 === 1 ? 'vm-badge vm-badge-blue' : 'vm-badge' }}">{{ $course->modality }}</span>
                                <h4 class="font-bold text-base text-slate-900 group-hover:text-vm-red transition-colors">{{ $course->title }}</h4>
                                <p class="text-xs text-slate-600 line-clamp-2 leading-relaxed">{{ $course->description }}</p>
                            </div>
                            <div class="pt-2 border-t border-vm-red/10 flex items-center justify-between gap-3">
                                @if($course->price)<p class="text-sm font-bold text-vm-red font-mono">S/ {{ number_format($course->price, 2) }}</p>@endif
                                <span class="text-[10px] font-black uppercase tracking-wider text-vm-blue-dark group-hover:text-vm-red transition-colors">WhatsApp →</span>
                            </div>
                        </a>
                    @empty
                        <div class="vm-card p-8 col-span-2 text-center text-xs text-slate-500 font-mono">Próximos ciclos y cursos por aperturar.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </section>

    <!-- 13. TESTIMONIOS -->
    @php
        $testBadge = $siteSettings['testimonials_badge']->value ?? '10 / Comunidad Educativa';
        $testTitle = $siteSettings['testimonials_title']->value ?? 'Lo que Dice Nuestra Gente';
        $testSubtitle = $siteSettings['testimonials_subtitle']->value ?? 'Testimonios de familias y egresados que han experimentado la transformación formativa del Colegio Villa María.';
        $testItems = $siteSettings['testimonials_items']->value ?? [];
        $testItems = is_array($testItems) ? $testItems : [];
        $activeTestimonials = array_filter($testItems, fn($t) => ($t['is_active'] ?? true));
    @endphp
    @if(count($activeTestimonials) > 0)
    <section class="py-24 lg:py-32 vm-home-soft-red vm-pattern-testimonials text-slate-900 relative overflow-hidden">
        <div class="absolute left-0 top-0 h-full w-1.5 bg-vm-red pointer-events-none"></div>
        <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-12 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-end mb-16 reveal">
                <div class="lg:col-span-8 space-y-3">
                    <span class="vm-section-label">{{ $testBadge }}</span>
                    <h2 class="text-3xl sm:text-5xl lg:text-6xl font-bold text-vm-red tracking-tight">
                        {{ $testTitle }}
                    </h2>
                </div>
                <div class="lg:col-span-4 text-slate-600 text-base sm:text-lg font-light leading-relaxed">
                    {{ $testSubtitle }}
                </div>
            </div>
            <div data-stagger-grid class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach($activeTestimonials as $testimonial)
                <div class="vm-card p-8 sm:p-10 space-y-6 flex flex-col justify-between border-t-4 border-t-vm-red">
                    <div class="space-y-4">
                        <div class="flex items-center gap-1 text-vm-blue">
                            @for($i = 0; $i < ($testimonial['stars'] ?? 5); $i++)
                                <x-heroicon-s-star class="w-4 h-4" />
                            @endfor
                        </div>
                        <p class="text-slate-600 text-sm sm:text-base italic leading-relaxed">“{{ $testimonial['quote'] ?? '' }}”</p>
                    </div>
                    <div class="pt-6 border-t border-slate-100">
                        <p class="font-bold text-vm-red text-sm">{{ $testimonial['author'] ?? '' }}</p>
                        <p class="text-xs text-slate-500 mt-0.5">{{ $testimonial['role'] ?? '' }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- 14. CTA ADMISIÓN 2026 -->
    <x-cta-admission />
@endsection
