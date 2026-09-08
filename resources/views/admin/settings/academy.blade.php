@extends('layouts.admin')

@section('title', 'Página de Academia')
@section('header', 'Configuración de la Página de Academia')

@section('content')
<form method="POST" action="{{ route('admin.settings.academy.update') }}" enctype="multipart/form-data" class="space-y-8">
    @csrf
    @method('PUT')

    {{-- Flash messages --}}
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

    @php
        $pillarsRaw = $settings['academy_pillars']->value ?? '[]';
        $pillars = json_decode($pillarsRaw, true) ?: [];
        while (count($pillars) < 4) {
            $pillars[] = ['title' => '', 'desc' => '', 'icon' => 'book-open', 'icon_color' => 'vm-icon-blue'];
        }
    @endphp

    <!-- SECCIÓN 0: BANNER DE CABECERA DE ACADEMIA -->
    <div class="bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-8 space-y-6 shadow-xs">
        <div>
            <h3 class="text-lg font-black text-slate-900 flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-vm-red"></span>
                Fotografía de Portada / Banner de Academia
            </h3>
            <p class="text-xs text-slate-500 mt-1">Imagen fotográfica que se mostrará en el encabezado superior de la página de Academia.</p>
        </div>

        <div class="space-y-2">
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Imagen de Cabecera (Banner de Fondo)</label>
            <div class="flex items-center gap-4">
                @php
                    $currentBanner = $settings['banner_academy']->value ?? null;
                    $currentBannerUrl = $currentBanner ? (str_starts_with($currentBanner, 'http') ? $currentBanner : asset('storage/' . $currentBanner)) : 'https://images.unsplash.com/photo-1434030216411-0b793f4b4173?auto=format&fit=crop&w=1920&q=80';
                @endphp
                <img id="preview-banner-academy" src="{{ $currentBannerUrl }}" alt="Banner Academia" class="w-32 h-20 object-cover rounded-xl border border-slate-200 shadow-xs">
                <div class="flex-grow space-y-1">
                    <input type="file" name="banner_academy" data-preview="preview-banner-academy" accept="image/*" class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3.5 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-vm-red file:text-white hover:file:bg-vm-red-dark file:cursor-pointer cursor-pointer">
                    <p class="text-[11px] text-slate-400">Recomendado: 1920x600px en JPG, WEBP o PNG. También administrable desde Galería Multimedia (módulo Academia).</p>
                </div>
            </div>
        </div>
    </div>

    <!-- SECCIÓN 1: ENCABEZADO DE LA SECCIÓN DE PILARES -->
    <div class="bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-8 space-y-6 shadow-xs">
        <div>
            <h3 class="text-lg font-black text-slate-900 flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-vm-red"></span>
                Encabezado de la Sección de Pilares
            </h3>
            <p class="text-xs text-slate-500 mt-1">Configura el título y descripción que introducen la metodología de la Academia Villa María.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Badge Superior</label>
                <input type="text" name="academy_section_badge" value="{{ old('academy_section_badge', $settings['academy_section_badge']->value ?? 'Metodología Comprobada') }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red bg-slate-50/50">
            </div>

            <div class="space-y-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Título de la Sección</label>
                <input type="text" name="academy_section_title" value="{{ old('academy_section_title', $settings['academy_section_title']->value ?? 'Nuestros Pilares de Preparación') }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red bg-slate-50/50">
            </div>

            <div class="md:col-span-2 space-y-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Descripción de la Sección</label>
                <textarea name="academy_section_desc" rows="2" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red bg-slate-50/50">{{ old('academy_section_desc', $settings['academy_section_desc']->value ?? 'Ciclos de preparación diseñados específicamente para superar los estándares de admisión de las mejores universidades.') }}</textarea>
            </div>
        </div>
    </div>

    <!-- SECCIÓN 2: 4 PILARES DE PREPARACIÓN -->
    <div class="bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-8 space-y-6 shadow-xs">
        <div>
            <h3 class="text-lg font-black text-slate-900 flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-vm-blue"></span>
                Nuestros 4 Pilares de Preparación
            </h3>
            <p class="text-xs text-slate-500 mt-1">Configura las 4 tarjetas de beneficios y metodología que diferencian a la Academia.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($pillars as $idx => $pillar)
                <div class="p-5 rounded-xl bg-slate-50/70 border border-slate-200/70 space-y-4 flex flex-col justify-between">
                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Pilar #{{ $idx + 1 }}</span>
                        </div>

                        <div>
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">Título</label>
                            <input type="text" name="academy_pillars[{{ $idx }}][title]" value="{{ old("academy_pillars.$idx.title", $pillar['title'] ?? '') }}" class="w-full px-3 py-2 text-xs font-bold rounded-lg border border-slate-200 bg-white focus:ring-1 focus:ring-vm-red" placeholder="Título del Pilar">
                        </div>

                        <div>
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">Descripción</label>
                            <textarea name="academy_pillars[{{ $idx }}][desc]" rows="3" class="w-full px-3 py-2 text-xs rounded-lg border border-slate-200 bg-white focus:ring-1 focus:ring-vm-red leading-relaxed" placeholder="Descripción detallada">{{ old("academy_pillars.$idx.desc", $pillar['desc'] ?? '') }}</textarea>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-2 pt-2 border-t border-slate-200/60">
                        <div>
                            <label class="block text-[10px] font-semibold text-slate-500 mb-1">Icono</label>
                            <select name="academy_pillars[{{ $idx }}][icon]" class="w-full px-2 py-1.5 text-xs rounded-lg border border-slate-200 bg-white">
                                @php
                                    $iconOptions = [
                                        'book-open' => 'Libro',
                                        'user-group' => 'Grupo Docente',
                                        'clipboard-document-check' => 'Simulacros / Check',
                                        'computer-desktop' => 'Computadora / Aula',
                                        'academic-cap' => 'Birrete',
                                        'rocket-launch' => 'Cohete',
                                        'light-bulb' => 'Foco / Idea',
                                        'sparkles' => 'Estrellas'
                                    ];
                                @endphp
                                @foreach($iconOptions as $val => $lbl)
                                    <option value="{{ $val }}" {{ (old("academy_pillars.$idx.icon", $pillar['icon'] ?? '') == $val) ? 'selected' : '' }}>{{ $lbl }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-[10px] font-semibold text-slate-500 mb-1">Color</label>
                            <select name="academy_pillars[{{ $idx }}][icon_color]" class="w-full px-2 py-1.5 text-xs rounded-lg border border-slate-200 bg-white">
                                <option value="vm-icon-red" {{ (old("academy_pillars.$idx.icon_color", $pillar['icon_color'] ?? '') == 'vm-icon-red') ? 'selected' : '' }}>Rojo</option>
                                <option value="vm-icon-blue" {{ (old("academy_pillars.$idx.icon_color", $pillar['icon_color'] ?? '') == 'vm-icon-blue') ? 'selected' : '' }}>Azul</option>
                                <option value="vm-icon-green" {{ (old("academy_pillars.$idx.icon_color", $pillar['icon_color'] ?? '') == 'vm-icon-green') ? 'selected' : '' }}>Verde</option>
                            </select>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- BOTONES DE ACCIÓN -->
    <div class="flex items-center justify-end gap-4 pt-4">
        <a href="{{ route('admin.dashboard') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 text-slate-600 text-sm font-semibold hover:bg-slate-50 transition-colors">
            Cancelar
        </a>
        <button type="submit" class="px-8 py-3 rounded-xl bg-vm-red hover:bg-vm-red-dark text-white text-sm font-black uppercase tracking-wider transition-all shadow-md cursor-pointer">
            Guardar Configuración de Academia
        </button>
    </div>
</form>
@endsection
