@extends('layouts.admin')

@section('title', 'Hero de Inicio')
@section('header', 'Hero de Inicio — Textos, Estadísticas y Franjas')

@section('content')
<form method="POST" action="{{ route('admin.settings.hero.update') }}" enctype="multipart/form-data" class="space-y-8">
    @csrf
    @method('PUT')

    {{-- Flash success --}}
    @if(session('success'))
        <div class="flex items-center gap-3 px-5 py-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold">
            <svg class="w-5 h-5 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            {{ session('success') }}
        </div>
    @endif

    @if(isset($errors) && $errors->any())
        <div class="px-5 py-4 rounded-2xl bg-red-50 border border-red-200 text-red-700 text-sm space-y-1">
            @foreach($errors->all() as $e)<p>• {{ $e }}</p>@endforeach
        </div>
    @endif

    {{-- SECCIÓN 0: Carrusel de Fotografías del Hero Slider --}}
    <div class="bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-8 space-y-6 shadow-xs">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-4">
            <div>
                <h3 class="text-lg font-black text-slate-900 flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-vm-red"></span>
                    Fotografías del Carrusel de Portada (Hero Slider)
                </h3>
                <p class="text-xs text-slate-500 mt-1">Imágenes que rotan automáticamente en la portada principal. Administra el orden, títulos y visibilidad.</p>
            </div>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-slate-100 text-slate-700 text-xs font-bold">
                {{ $heroSlides->count() }} Fotografías en el Slider
            </span>
        </div>

        {{-- Lista de diapositivas actuales --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @forelse($heroSlides as $slide)
                <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/50 space-y-3 relative group">
                    <div class="relative h-36 rounded-lg overflow-hidden bg-slate-900 border border-slate-200 shadow-xs">
                        <img src="{{ $slide->image_url }}" alt="{{ $slide->title }}" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/70 via-transparent to-transparent pointer-events-none"></div>
                        <span class="absolute top-2 left-2 px-2 py-0.5 rounded-md bg-black/60 text-white text-[10px] font-mono font-bold">
                            #{{ $slide->order }}
                        </span>
                    </div>

                    <div class="space-y-2">
                        <div>
                            <label class="block text-[10px] font-bold text-slate-600 uppercase tracking-wider">Título de la Fotografía</label>
                            <input type="text" 
                                   name="hero_slides[{{ $slide->id }}][title]" 
                                   value="{{ old("hero_slides.{$slide->id}.title", $slide->title) }}" 
                                   class="w-full px-2.5 py-1.5 rounded-lg bg-white border border-slate-200 text-slate-900 text-xs focus:ring-2 focus:ring-vm-red focus:outline-none">
                        </div>

                        <div class="flex items-center justify-between gap-3 pt-1">
                            <div class="flex items-center gap-2">
                                <label class="text-[10px] font-bold text-slate-600 uppercase">Orden:</label>
                                <input type="number" 
                                       name="hero_slides[{{ $slide->id }}][order]" 
                                       value="{{ old("hero_slides.{$slide->id}.order", $slide->order) }}" 
                                       class="w-14 px-2 py-1 rounded-lg bg-white border border-slate-200 text-slate-900 text-xs text-center font-bold focus:ring-2 focus:ring-vm-red focus:outline-none">
                            </div>

                            <label class="flex items-center gap-1.5 text-xs text-slate-700 font-semibold cursor-pointer select-none">
                                <input type="checkbox" 
                                       name="hero_slides[{{ $slide->id }}][is_active]" 
                                       value="1" 
                                       {{ old("hero_slides.{$slide->id}.is_active", $slide->is_active) ? 'checked' : '' }} 
                                       class="w-3.5 h-3.5 rounded border-slate-300 text-vm-red focus:ring-vm-red">
                                <span>Activa</span>
                            </label>

                            <button type="submit" 
                                    form="delete-slide-{{ $slide->id }}" 
                                    onclick="return confirm('¿Eliminar esta fotografía del carrusel de portada?')" 
                                    class="p-1.5 rounded-lg bg-red-50 hover:bg-red-100 text-red-600 text-xs font-bold transition-colors cursor-pointer" 
                                    title="Eliminar del slider">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-8 text-center text-slate-400 text-xs">
                    No hay fotografías configuradas en el carrusel. Sube tu primera fotografía a continuación.
                </div>
            @endforelse
        </div>

        {{-- Subir nueva fotografía al Hero --}}
        <div class="p-5 rounded-xl border border-dashed border-slate-300 bg-slate-50 space-y-4">
            <h4 class="text-xs font-black uppercase tracking-wider text-slate-700 flex items-center gap-1.5">
                <svg class="w-4 h-4 text-vm-red" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Agregar Nueva Fotografía al Carrusel
            </h4>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-end">
                <div class="space-y-1 sm:col-span-2">
                    <label class="block text-[10px] font-bold text-slate-600 uppercase">Seleccionar Fotografía</label>
                    <div class="flex items-center gap-3">
                        <img id="preview-new-slide" src="" alt="Vista previa" class="w-16 h-10 object-cover rounded-lg bg-slate-200 hidden border border-slate-300 shrink-0">
                        <input type="file" 
                               name="new_hero_slide" 
                               data-preview="preview-new-slide" 
                               accept="image/*" 
                               class="block w-full text-xs text-slate-500 file:mr-2.5 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-vm-red file:text-white hover:file:bg-vm-red-dark file:cursor-pointer cursor-pointer">
                    </div>
                </div>

                <div class="space-y-1">
                    <label class="block text-[10px] font-bold text-slate-600 uppercase">Título Descriptivo</label>
                    <input type="text" 
                           name="new_hero_title" 
                           placeholder="Ej: Aulas Modernas STEAM" 
                           class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-slate-900 text-xs focus:ring-2 focus:ring-vm-red focus:outline-none">
                </div>
            </div>
            <p class="text-[10px] text-slate-400">Las fotos deben ser fotografías limpias sin textos ni logos superpuestos. Recomendado: 1920x1080px en formato JPG o WebP.</p>
        </div>
    </div>

    {{-- 1. SECCIÓN: Badge Superior Editorial --}}
    <div class="bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-8 space-y-6 shadow-xs">
        <div>
            <h3 class="text-lg font-black text-slate-900 flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-vm-red"></span>
                Badge Superior Flotante
            </h3>
            <p class="text-xs text-slate-500 mt-1">Texto en cápsula editorial ubicado en la parte superior del Hero.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div class="space-y-1.5">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Texto Principal (Destacado)</label>
                <input type="text"
                       name="hero_badge_main"
                       value="{{ old('hero_badge_main', $settings['hero_badge_main']->value ?? 'Admisión 2026 Abierta') }}"
                       class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all"
                       placeholder="Ej: Admisión 2026 Abierta">
            </div>

            <div class="space-y-1.5">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Texto Secundario (Niveles)</label>
                <input type="text"
                       name="hero_badge_sub"
                       value="{{ old('hero_badge_sub', $settings['hero_badge_sub']->value ?? 'Estimulación, Inicial, Primaria y Secundaria') }}"
                       class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all"
                       placeholder="Ej: Estimulación, Inicial, Primaria y Secundaria">
            </div>
        </div>
    </div>

    {{-- 2. SECCIÓN: Título y Cita Principal --}}
    <div class="bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-8 space-y-6 shadow-xs">
        <div>
            <h3 class="text-lg font-black text-slate-900 flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-vm-red"></span>
                Título Principal y Cita Institucional
            </h3>
            <p class="text-xs text-slate-500 mt-1">Encabezado de portada en dos líneas de jerarquía tipográfica.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div class="space-y-1.5">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Primera Línea (Superior Pequeña)</label>
                <input type="text"
                       name="hero_title_small"
                       value="{{ old('hero_title_small', $settings['hero_title_small']->value ?? 'COLEGIO') }}"
                       class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all"
                       placeholder="Ej: COLEGIO">
            </div>

            <div class="space-y-1.5">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Segunda Línea (Principal Grande)</label>
                <input type="text"
                       name="hero_title_big"
                       value="{{ old('hero_title_big', $settings['hero_title_big']->value ?? 'VILLA MARÍA') }}"
                       class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all"
                       placeholder="Ej: VILLA MARÍA">
            </div>
        </div>

        <div class="space-y-1.5">
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Cita / Lema de Bienvenida</label>
            <textarea name="hero_quote"
                      rows="3"
                      class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all leading-relaxed"
                      placeholder="Formando estudiantes para construir el futuro con excelencia académica, valores éticos y visión global en Paramonga.">{{ old('hero_quote', $settings['hero_quote']->value ?? '“Formando estudiantes para construir el futuro con excelencia académica, valores éticos y visión global en Paramonga.”') }}</textarea>
        </div>
    </div>

    {{-- 3. SECCIÓN: Botones de Llamado a la Acción (Textos) --}}
    <div class="bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-8 space-y-6 shadow-xs">
        <div>
            <h3 class="text-lg font-black text-slate-900 flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-vm-red"></span>
                Botones de Llamado a la Acción (CTAs)
            </h3>
            <p class="text-xs text-slate-500 mt-1">Los enlaces internos dirigen automáticamente a las páginas de Admisiones y Conócenos.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div class="space-y-3">
                <div class="space-y-1.5">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Texto del Botón Principal (Destacado)</label>
                    <input type="text"
                           name="hero_cta_primary_text"
                           value="{{ old('hero_cta_primary_text', $settings['hero_cta_primary_text']->value ?? 'Admisión 2026') }}"
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all"
                           placeholder="Ej: Admisión 2026">
                </div>
                <div class="space-y-1.5">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Enlace del Botón Principal</label>
                    <input type="text"
                           name="hero_cta_primary_url"
                           value="{{ old('hero_cta_primary_url', $settings['hero_cta_primary_url']->value ?? '/admision') }}"
                           class="w-full px-4 py-2 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 text-xs font-mono focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all"
                           placeholder="Ej: /admision">
                </div>
            </div>

            <div class="space-y-3">
                <div class="space-y-1.5">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Texto del Botón Secundario (Borde Blanco)</label>
                    <input type="text"
                           name="hero_cta_secondary_text"
                           value="{{ old('hero_cta_secondary_text', $settings['hero_cta_secondary_text']->value ?? 'Conócenos') }}"
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all"
                           placeholder="Ej: Conócenos">
                </div>
                <div class="space-y-1.5">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Enlace del Botón Secundario</label>
                    <input type="text"
                           name="hero_cta_secondary_url"
                           value="{{ old('hero_cta_secondary_url', $settings['hero_cta_secondary_url']->value ?? '/conocenos') }}"
                           class="w-full px-4 py-2 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 text-xs font-mono focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all"
                           placeholder="Ej: /conocenos">
                </div>
            </div>
        </div>
    </div>

    {{-- 4. SECCIÓN: 3 Estadísticas Clave --}}
    <div class="bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-8 space-y-6 shadow-xs">
        <div>
            <h3 class="text-lg font-black text-slate-900 flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-vm-red"></span>
                Estadísticas de Impacto (Franja Inferior del Hero)
            </h3>
            <p class="text-xs text-slate-500 mt-1">Cifras que validan la trayectoria y excelencia institucional.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            {{-- Stat 1 --}}
            <div class="p-4 rounded-xl bg-slate-50/70 border border-slate-200/70 space-y-3">
                <div class="space-y-1">
                    <label class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider">Estadística 1 — Cifra</label>
                    <input type="text"
                           name="hero_stat_1_number"
                           value="{{ old('hero_stat_1_number', $settings['hero_stat_1_number']->value ?? '+50') }}"
                           class="w-full px-3.5 py-2 rounded-lg bg-white border border-slate-200 text-slate-900 font-bold text-sm focus:outline-none focus:ring-2 focus:ring-vm-red"
                           placeholder="Ej: +50">
                </div>
                <div class="space-y-1">
                    <label class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider">Estadística 1 — Etiqueta</label>
                    <input type="text"
                           name="hero_stat_1_label"
                           value="{{ old('hero_stat_1_label', $settings['hero_stat_1_label']->value ?? 'Años de Historia') }}"
                           class="w-full px-3.5 py-2 rounded-lg bg-white border border-slate-200 text-slate-900 text-xs focus:outline-none focus:ring-2 focus:ring-vm-red"
                           placeholder="Ej: Años de Historia">
                </div>
            </div>

            {{-- Stat 2 --}}
            <div class="p-4 rounded-xl bg-slate-50/70 border border-slate-200/70 space-y-3">
                <div class="space-y-1">
                    <label class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider">Estadística 2 — Cifra</label>
                    <input type="text"
                           name="hero_stat_2_number"
                           value="{{ old('hero_stat_2_number', $settings['hero_stat_2_number']->value ?? '100%') }}"
                           class="w-full px-3.5 py-2 rounded-lg bg-white border border-slate-200 text-slate-900 font-bold text-sm focus:outline-none focus:ring-2 focus:ring-vm-red"
                           placeholder="Ej: 100%">
                </div>
                <div class="space-y-1">
                    <label class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider">Estadística 2 — Etiqueta</label>
                    <input type="text"
                           name="hero_stat_2_label"
                           value="{{ old('hero_stat_2_label', $settings['hero_stat_2_label']->value ?? 'Ingreso Superior') }}"
                           class="w-full px-3.5 py-2 rounded-lg bg-white border border-slate-200 text-slate-900 text-xs focus:outline-none focus:ring-2 focus:ring-vm-red"
                           placeholder="Ej: Ingreso Superior">
                </div>
            </div>

            {{-- Stat 3 --}}
            <div class="p-4 rounded-xl bg-slate-50/70 border border-slate-200/70 space-y-3">
                <div class="space-y-1">
                    <label class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider">Estadística 3 — Cifra</label>
                    <input type="text"
                           name="hero_stat_3_number"
                           value="{{ old('hero_stat_3_number', $settings['hero_stat_3_number']->value ?? '2') }}"
                           class="w-full px-3.5 py-2 rounded-lg bg-white border border-slate-200 text-slate-900 font-bold text-sm focus:outline-none focus:ring-2 focus:ring-vm-red"
                           placeholder="Ej: 2">
                </div>
                <div class="space-y-1">
                    <label class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider">Estadística 3 — Etiqueta</label>
                    <input type="text"
                           name="hero_stat_3_label"
                           value="{{ old('hero_stat_3_label', $settings['hero_stat_3_label']->value ?? 'Sedes Educativas') }}"
                           class="w-full px-3.5 py-2 rounded-lg bg-white border border-slate-200 text-slate-900 text-xs focus:outline-none focus:ring-2 focus:ring-vm-red"
                           placeholder="Ej: Sedes Educativas">
                </div>
            </div>
        </div>
    </div>

    {{-- 5. SECCIÓN: Franja Superior (Certificaciones / Aliados) --}}
    <div class="bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-8 space-y-6 shadow-xs">
        <div>
            <h3 class="text-lg font-black text-slate-900 flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-vm-red"></span>
                Franja Superior: Certificaciones & Aliados
            </h3>
            <p class="text-xs text-slate-500 mt-1">Fila editorial oscura con logos/textos. Escribe cada ítem en una línea distinta (o separados por punto y coma <code>;</code>). Puedes incluir emojis o iconos.</p>
        </div>

        @php
            $defaultTicker = "Bachillerato de Excelencia\nInglés Intensivo Cambridge\nInnovación STEAM & Robótica\nConvenios Universitarios\nSede Campestre & Deportes";
        @endphp

        <div class="space-y-2">
            <textarea name="hero_ticker_badges"
                      rows="6"
                      class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 text-sm font-mono focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all leading-relaxed"
                      placeholder="Bachillerato de Excelencia&#10;Inglés Intensivo Cambridge&#10;Innovación STEAM & Robótica&#10;Convenios Universitarios&#10;Sede Campestre & Deportes">{{ old('hero_ticker_badges', $settings['hero_ticker_badges']->value ?? $defaultTicker) }}</textarea>
            <p class="text-[11px] text-slate-400">Consejo: Cada línea representa un elemento separado por un punto central <code>•</code> en la barra.</p>
        </div>
    </div>

    {{-- 6. SECCIÓN: Franja Inferior Marquee en Movimiento --}}
    <div class="bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-8 space-y-6 shadow-xs">
        <div>
            <h3 class="text-lg font-black text-slate-900 flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-vm-red"></span>
                Franja Inferior: Cinta en Movimiento Continuo (Marquee)
            </h3>
            <p class="text-xs text-slate-500 mt-1">Cinta roja con desplazamiento infinito. Escribe cada elemento en una línea distinta (o separados por <code>;</code>). </p>
        </div>

        @php
            $defaultMarquee = "Admisiones 2026 Abiertas\nSede Principal Paramonga\n100% Ingreso Universitario\nSede Campestre & Deportes\nFormación Bilingüe & STEAM\n+50 Años de Excelencia Pedagógica\nValores Éticos y Cristianos";
        @endphp

        <div class="space-y-2">
            <textarea name="hero_marquee_items"
                      rows="8"
                      class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 text-sm font-mono focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all leading-relaxed"
                      placeholder="Admisiones 2026 Abiertas&#10;Sede Principal Paramonga&#10;100% Ingreso Universitario&#10;Sede Campestre & Deportes&#10;Formación Bilingüe & STEAM&#10;+50 Años de Excelencia Pedagógica&#10;Valores Éticos y Cristianos">{{ old('hero_marquee_items', $settings['hero_marquee_items']->value ?? $defaultMarquee) }}</textarea>
            <p class="text-[11px] text-slate-400">Consejo: El sistema duplicará automáticamente estos elementos para que la animación fluya sin cortes de forma infinita.</p>
        </div>
    </div>

    {{-- 7. SECCIÓN: Modelo Pedagógico (Educación Centrada en la Persona) --}}
    <div class="bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-8 space-y-6 shadow-xs">
        <div>
            <h3 class="text-lg font-black text-slate-900 flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-vm-red"></span>
                Sección: Modelo Pedagógico
            </h3>
            <p class="text-xs text-slate-500 mt-1">Configura los títulos, descripción general y los 3 pilares del modelo pedagógico en la página de inicio.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div class="space-y-1.5">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Label Superior</label>
                <input type="text"
                       name="pedagogy_label"
                       value="{{ old('pedagogy_label', $settings['pedagogy_label']->value ?? '03 / Modelo Pedagógico') }}"
                       class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all"
                       placeholder="Ej: 03 / Modelo Pedagógico">
            </div>

            <div class="space-y-1.5">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Título Principal</label>
                <input type="text"
                       name="pedagogy_title"
                       value="{{ old('pedagogy_title', $settings['pedagogy_title']->value ?? 'Educación Centrada en la Persona') }}"
                       class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all"
                       placeholder="Ej: Educación Centrada en la Persona">
            </div>

            <div class="space-y-1.5 sm:col-span-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Párrafo Descriptivo</label>
                <textarea name="pedagogy_description"
                          rows="3"
                          class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all">{{ old('pedagogy_description', $settings['pedagogy_description']->value ?? 'En el Colegio Villa María integramos metodologías activas donde el estudiante es protagonista de su aprendizaje, fomentando el pensamiento crítico, la investigación, el arte y el deporte.') }}</textarea>
            </div>
        </div>

        {{-- 3 Ítems del Modelo --}}
        <div class="pt-4 border-t border-slate-100 space-y-4">
            <h4 class="text-xs font-black text-slate-700 uppercase tracking-widest">3 Ítems / Pilares del Modelo</h4>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                {{-- Ítem 1 --}}
                <div class="bg-slate-50 p-4 rounded-xl border border-slate-200 space-y-3">
                    <span class="text-xs font-bold text-vm-red uppercase tracking-wider">Ítem 01</span>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1">Título</label>
                        <input type="text"
                               name="pedagogy_item_1_title"
                               value="{{ old('pedagogy_item_1_title', $settings['pedagogy_item_1_title']->value ?? 'Programa Bilingüe Inglés Intensivo') }}"
                               class="w-full px-3 py-2 rounded-lg bg-white border border-slate-200 text-slate-900 text-xs focus:outline-none focus:ring-2 focus:ring-vm-red">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1">Descripción</label>
                        <textarea name="pedagogy_item_1_description"
                                  rows="2"
                                  class="w-full px-3 py-2 rounded-lg bg-white border border-slate-200 text-slate-900 text-xs focus:outline-none focus:ring-2 focus:ring-vm-red">{{ old('pedagogy_item_1_description', $settings['pedagogy_item_1_description']->value ?? 'Preparación continua y progresiva para certificaciones internacionales.') }}</textarea>
                    </div>
                </div>

                {{-- Ítem 2 --}}
                <div class="bg-slate-50 p-4 rounded-xl border border-slate-200 space-y-3">
                    <span class="text-xs font-bold text-vm-blue uppercase tracking-wider">Ítem 02</span>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1">Título</label>
                        <input type="text"
                               name="pedagogy_item_2_title"
                               value="{{ old('pedagogy_item_2_title', $settings['pedagogy_item_2_title']->value ?? 'Acompañamiento Psicopedagógico') }}"
                               class="w-full px-3 py-2 rounded-lg bg-white border border-slate-200 text-slate-900 text-xs focus:outline-none focus:ring-2 focus:ring-vm-red">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1">Descripción</label>
                        <textarea name="pedagogy_item_2_description"
                                  rows="2"
                                  class="w-full px-3 py-2 rounded-lg bg-white border border-slate-200 text-slate-900 text-xs focus:outline-none focus:ring-2 focus:ring-vm-red">{{ old('pedagogy_item_2_description', $settings['pedagogy_item_2_description']->value ?? 'Tutoría y seguimiento constante para el bienestar socioemocional del alumno.') }}</textarea>
                    </div>
                </div>

                {{-- Ítem 3 --}}
                <div class="bg-slate-50 p-4 rounded-xl border border-slate-200 space-y-3">
                    <span class="text-xs font-bold text-vm-blue uppercase tracking-wider">Ítem 03</span>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1">Título</label>
                        <input type="text"
                               name="pedagogy_item_3_title"
                               value="{{ old('pedagogy_item_3_title', $settings['pedagogy_item_3_title']->value ?? 'Deportes & Expresión Artística') }}"
                               class="w-full px-3 py-2 rounded-lg bg-white border border-slate-200 text-slate-900 text-xs focus:outline-none focus:ring-2 focus:ring-vm-red">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1">Descripción</label>
                        <textarea name="pedagogy_item_3_description"
                                  rows="2"
                                  class="w-full px-3 py-2 rounded-lg bg-white border border-slate-200 text-slate-900 text-xs focus:outline-none focus:ring-2 focus:ring-vm-red">{{ old('pedagogy_item_3_description', $settings['pedagogy_item_3_description']->value ?? 'Formación integral del cuerpo y el espíritu en amplios espacios dedicados.') }}</textarea>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- 8. SECCIÓN: Nuestros Pilares Formativos --}}
    <div class="bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-8 space-y-6 shadow-xs">
        <div>
            <h3 class="text-lg font-black text-slate-900 flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-vm-red"></span>
                Sección: Nuestros Pilares Formativos
            </h3>
            <p class="text-xs text-slate-500 mt-1">Configura la cabecera y las 3 tarjetas de pilares (Académico, Humano y Futuro).</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div class="space-y-1.5">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Label Superior</label>
                <input type="text"
                       name="pilares_label"
                       value="{{ old('pilares_label', $settings['pilares_label']->value ?? '03.1 / Fundamentos') }}"
                       class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all"
                       placeholder="Ej: 03.1 / Fundamentos">
            </div>

            <div class="space-y-1.5">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Título Principal</label>
                <input type="text"
                       name="pilares_title"
                       value="{{ old('pilares_title', $settings['pilares_title']->value ?? 'Nuestros Pilares Formativos') }}"
                       class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all"
                       placeholder="Ej: Nuestros Pilares Formativos">
            </div>

            <div class="space-y-1.5 sm:col-span-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Párrafo Descriptivo</label>
                <textarea name="pilares_description"
                          rows="2"
                          class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all">{{ old('pilares_description', $settings['pilares_description']->value ?? 'Un modelo educativo integral diseñado para despertar el potencial innato de cada estudiante mediante el rigor y el afecto pedagógico.') }}</textarea>
            </div>
        </div>

        {{-- 3 Tarjetas de Pilares --}}
        <div class="pt-4 border-t border-slate-100 space-y-4">
            <h4 class="text-xs font-black text-slate-700 uppercase tracking-widest">3 Tarjetas de Pilares</h4>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                {{-- Tarjeta 1 --}}
                <div class="bg-slate-50 p-4 rounded-xl border border-slate-200 space-y-3">
                    <span class="text-xs font-bold text-vm-red uppercase tracking-wider">Tarjeta 01 — Académico</span>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1">Badge</label>
                        <input type="text"
                               name="pilar_1_badge"
                               value="{{ old('pilar_1_badge', $settings['pilar_1_badge']->value ?? 'Académico') }}"
                               class="w-full px-3 py-2 rounded-lg bg-white border border-slate-200 text-slate-900 text-xs focus:outline-none focus:ring-2 focus:ring-vm-red">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1">Título</label>
                        <input type="text"
                               name="pilar_1_title"
                               value="{{ old('pilar_1_title', $settings['pilar_1_title']->value ?? 'Excelencia Académica') }}"
                               class="w-full px-3 py-2 rounded-lg bg-white border border-slate-200 text-slate-900 text-xs focus:outline-none focus:ring-2 focus:ring-vm-red">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1">Descripción</label>
                        <textarea name="pilar_1_description"
                                  rows="3"
                                  class="w-full px-3 py-2 rounded-lg bg-white border border-slate-200 text-slate-900 text-xs focus:outline-none focus:ring-2 focus:ring-vm-red">{{ old('pilar_1_description', $settings['pilar_1_description']->value ?? 'Currículo riguroso y actualizado con estándares internacionales que prepara para los más altos desafíos universitarios y profesionales.') }}</textarea>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1">Texto del Link Inferior</label>
                        <input type="text"
                               name="pilar_1_link_text"
                               value="{{ old('pilar_1_link_text', $settings['pilar_1_link_text']->value ?? 'Programa Continuo') }}"
                               class="w-full px-3 py-2 rounded-lg bg-white border border-slate-200 text-slate-900 text-xs focus:outline-none focus:ring-2 focus:ring-vm-red">
                    </div>
                </div>

                {{-- Tarjeta 2 --}}
                <div class="bg-slate-50 p-4 rounded-xl border border-slate-200 space-y-3">
                    <span class="text-xs font-bold text-vm-blue uppercase tracking-wider">Tarjeta 02 — Humano</span>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1">Badge</label>
                        <input type="text"
                               name="pilar_2_badge"
                               value="{{ old('pilar_2_badge', $settings['pilar_2_badge']->value ?? 'Humano') }}"
                               class="w-full px-3 py-2 rounded-lg bg-white border border-slate-200 text-slate-900 text-xs focus:outline-none focus:ring-2 focus:ring-vm-red">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1">Título</label>
                        <input type="text"
                               name="pilar_2_title"
                               value="{{ old('pilar_2_title', $settings['pilar_2_title']->value ?? 'Formación en Valores') }}"
                               class="w-full px-3 py-2 rounded-lg bg-white border border-slate-200 text-slate-900 text-xs focus:outline-none focus:ring-2 focus:ring-vm-red">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1">Descripción</label>
                        <textarea name="pilar_2_description"
                                  rows="3"
                                  class="w-full px-3 py-2 rounded-lg bg-white border border-slate-200 text-slate-900 text-xs focus:outline-none focus:ring-2 focus:ring-vm-red">{{ old('pilar_2_description', $settings['pilar_2_description']->value ?? 'Desarrollo del sentido de empatía, responsabilidad social, ética y principios humanos cristianos en cada una de nuestras actividades cotidianas.') }}</textarea>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1">Texto del Link Inferior</label>
                        <input type="text"
                               name="pilar_2_link_text"
                               value="{{ old('pilar_2_link_text', $settings['pilar_2_link_text']->value ?? 'Liderazgo Ético') }}"
                               class="w-full px-3 py-2 rounded-lg bg-white border border-slate-200 text-slate-900 text-xs focus:outline-none focus:ring-2 focus:ring-vm-red">
                    </div>
                </div>

                {{-- Tarjeta 3 --}}
                <div class="bg-slate-50 p-4 rounded-xl border border-slate-200 space-y-3">
                    <span class="text-xs font-bold text-vm-blue uppercase tracking-wider">Tarjeta 03 — Futuro</span>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1">Badge</label>
                        <input type="text"
                               name="pilar_3_badge"
                               value="{{ old('pilar_3_badge', $settings['pilar_3_badge']->value ?? 'Futuro') }}"
                               class="w-full px-3 py-2 rounded-lg bg-white border border-slate-200 text-slate-900 text-xs focus:outline-none focus:ring-2 focus:ring-vm-red">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1">Título</label>
                        <input type="text"
                               name="pilar_3_title"
                               value="{{ old('pilar_3_title', $settings['pilar_3_title']->value ?? 'Tecnología & STEAM') }}"
                               class="w-full px-3 py-2 rounded-lg bg-white border border-slate-200 text-slate-900 text-xs focus:outline-none focus:ring-2 focus:ring-vm-red">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1">Descripción</label>
                        <textarea name="pilar_3_description"
                                  rows="3"
                                  class="w-full px-3 py-2 rounded-lg bg-white border border-slate-200 text-slate-900 text-xs focus:outline-none focus:ring-2 focus:ring-vm-red">{{ old('pilar_3_description', $settings['pilar_3_description']->value ?? 'Laboratorios equipados con robótica educativa, ciencias aplicadas y competencias digitales desde los primeros grados de formación escolar.') }}</textarea>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1">Texto del Link Inferior</label>
                        <input type="text"
                               name="pilar_3_link_text"
                               value="{{ old('pilar_3_link_text', $settings['pilar_3_link_text']->value ?? 'Innovación Activa') }}"
                               class="w-full px-3 py-2 rounded-lg bg-white border border-slate-200 text-slate-900 text-xs focus:outline-none focus:ring-2 focus:ring-vm-red">
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- 9. SECCIÓN: Tarjetas de Academia en Portada (Presencial & Virtual) --}}
    <div class="bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-8 space-y-6 shadow-xs">
        <div>
            <h3 class="text-lg font-black text-slate-900 flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-vm-blue"></span>
                Sección: Tarjetas de Academia en Portada
            </h3>
            <p class="text-xs text-slate-500 mt-1">Configura los títulos y subtítulos de las dos modalidades de la sección Academia en la página de inicio.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            {{-- Modalidad Presencial --}}
            <div class="bg-slate-50 p-5 rounded-2xl border border-slate-200 space-y-4">
                <span class="text-xs font-bold text-vm-red uppercase tracking-wider flex items-center gap-2">
                    <x-heroicon-o-building-library class="w-4 h-4 text-vm-red inline mr-1" /> Modalidad Presencial
                </span>
                <div class="space-y-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Título</label>
                        <input type="text"
                               name="academia_presencial_title"
                               value="{{ old('academia_presencial_title', $settings['academia_presencial_title']->value ?? 'Presencial') }}"
                               class="w-full px-4 py-2.5 rounded-xl bg-white border border-slate-200 text-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red"
                               placeholder="Ej: Presencial">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Subtítulo</label>
                        <input type="text"
                               name="academia_presencial_subtitle"
                               value="{{ old('academia_presencial_subtitle', $settings['academia_presencial_subtitle']->value ?? 'En nuestras sedes') }}"
                               class="w-full px-4 py-2.5 rounded-xl bg-white border border-slate-200 text-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red"
                               placeholder="Ej: En nuestras sedes">
                    </div>
                </div>
            </div>

            {{-- Modalidad Virtual --}}
            <div class="bg-slate-50 p-5 rounded-2xl border border-slate-200 space-y-4">
                <span class="text-xs font-bold text-vm-blue uppercase tracking-wider flex items-center gap-2">
                    <x-heroicon-o-computer-desktop class="w-4 h-4 text-vm-blue inline mr-1" /> Modalidad Virtual
                </span>
                <div class="space-y-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Título</label>
                        <input type="text"
                               name="academia_virtual_title"
                               value="{{ old('academia_virtual_title', $settings['academia_virtual_title']->value ?? 'Virtual') }}"
                               class="w-full px-4 py-2.5 rounded-xl bg-white border border-slate-200 text-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red"
                               placeholder="Ej: Virtual">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Subtítulo</label>
                        <input type="text"
                               name="academia_virtual_subtitle"
                               value="{{ old('academia_virtual_subtitle', $settings['academia_virtual_subtitle']->value ?? 'Plataforma en vivo') }}"
                               class="w-full px-4 py-2.5 rounded-xl bg-white border border-slate-200 text-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red"
                               placeholder="Ej: Plataforma en vivo">
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Botón Guardar Flotante / Sticky --}}
    <div class="sticky bottom-4 z-20 flex justify-end">
        <button type="submit"
                class="px-8 py-3.5 rounded-xl bg-vm-red hover:bg-vm-red-dark text-white font-bold text-sm shadow-xl hover:shadow-2xl transition-all transform hover:-translate-y-0.5 flex items-center gap-2 cursor-pointer">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            <span>Guardar Configuración del Inicio</span>
        </button>
    </div>
</form>

{{-- Formularios ocultos de eliminación para cada diapositiva --}}
@foreach($heroSlides as $slide)
    <form id="delete-slide-{{ $slide->id }}" action="{{ route('admin.settings.hero.slide.destroy', $slide) }}" method="POST" class="hidden">
        @csrf
        @method('DELETE')
    </form>
@endforeach
@endsection