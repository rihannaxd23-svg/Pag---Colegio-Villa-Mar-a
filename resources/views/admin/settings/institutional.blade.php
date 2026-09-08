@extends('layouts.admin')

@section('title', 'Misión, Visión y Valores')
@section('header', 'Identidad Institucional (Misión, Visión y Valores)')

@section('content')
<form method="POST" action="{{ route('admin.settings.institutional.update') }}" enctype="multipart/form-data" id="institutional-form" class="space-y-8">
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

    <!-- SECCIÓN 1: BANNER DE CONÓCENOS -->
    <div class="bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-8 space-y-6 shadow-xs">
        <div>
            <h3 class="text-lg font-black text-slate-900 flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-vm-blue"></span>
                Encabezado de la Página "Conócenos"
            </h3>
            <p class="text-xs text-slate-500 mt-1">Personaliza el título, distintivo, resumen e imagen de fondo de cabecera.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Badge Superior</label>
                <input type="text" name="about_banner_badge" value="{{ old('about_banner_badge', $settings['about_banner_badge']->value ?? 'Nuestra Identidad & Trayectoria') }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-vm-blue bg-slate-50/50">
            </div>

            <div class="space-y-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Título Principal</label>
                <input type="text" name="about_banner_title" value="{{ old('about_banner_title', $settings['about_banner_title']->value ?? 'Conócenos') }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-vm-blue bg-slate-50/50">
            </div>

            <div class="md:col-span-2 space-y-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Descripción del Encabezado</label>
                <textarea name="about_banner_desc" rows="3" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-vm-blue bg-slate-50/50">{{ old('about_banner_desc', $settings['about_banner_desc']->value ?? 'Más de 50 años liderando la formación integral, humana y académica de generaciones comprometidas con el Perú.') }}</textarea>
            </div>

            <div class="md:col-span-2 space-y-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Imagen de Cabecera Conócenos (Banner de Fondo)</label>
                <div class="flex items-center gap-4">
                    @php
                        $currentBanner = $settings['banner_about']->value ?? null;
                        $currentBannerUrl = $currentBanner ? (str_starts_with($currentBanner, 'http') ? $currentBanner : asset('storage/' . $currentBanner)) : 'https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1920&q=80';
                    @endphp
                    <img id="preview-banner-about" src="{{ $currentBannerUrl }}" alt="Banner Conócenos" class="w-32 h-20 object-cover rounded-xl border border-slate-200 shadow-xs">
                    <div class="flex-grow space-y-1">
                        <input type="file" name="banner_about" data-preview="preview-banner-about" accept="image/*" class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3.5 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-vm-blue file:text-white hover:file:bg-vm-blue-dark file:cursor-pointer cursor-pointer">
                        <p class="text-[11px] text-slate-400">Recomendado: 1920x600px en JPG, WEBP o PNG. También administrable desde Galería Multimedia (módulo Conócenos).</p>
                    </div>
                </div>
            </div>

            <div class="md:col-span-2 space-y-2 pt-2 border-t border-slate-100">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Imagen de Cabecera Docentes (Banner de Fondo)</label>
                <div class="flex items-center gap-4">
                    @php
                        $currentTeachersBanner = $settings['banner_teachers']->value ?? null;
                        $currentTeachersBannerUrl = $currentTeachersBanner ? (str_starts_with($currentTeachersBanner, 'http') ? $currentTeachersBanner : asset('storage/' . $currentTeachersBanner)) : 'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?auto=format&fit=crop&w=1920&q=80';
                    @endphp
                    <img id="preview-banner-teachers" src="{{ $currentTeachersBannerUrl }}" alt="Banner Docentes" class="w-32 h-20 object-cover rounded-xl border border-slate-200 shadow-xs">
                    <div class="flex-grow space-y-1">
                        <input type="file" name="banner_teachers" data-preview="preview-banner-teachers" accept="image/*" class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3.5 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-vm-blue file:text-white hover:file:bg-vm-blue-dark file:cursor-pointer cursor-pointer">
                        <p class="text-[11px] text-slate-400">Recomendado: 1920x600px en JPG, WEBP o PNG. También administrable desde Galería Multimedia (módulo Docentes).</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- SECCIÓN 2: MISIÓN Y VISIÓN -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Misión -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-8 space-y-5 shadow-xs">
            <div>
                <h3 class="text-lg font-black text-slate-900 flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-vm-blue"></span>
                    Misión Institucional
                </h3>
                <p class="text-xs text-slate-500 mt-1">El propósito fundamental que guía la labor educativa diaria.</p>
            </div>

            <div class="space-y-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Título de Misión</label>
                <input type="text" name="mission_title" value="{{ old('mission_title', $settings['mission_title']->value ?? 'Nuestra Misión') }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-vm-blue bg-slate-50/50">
            </div>

            <div class="space-y-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Texto de la Misión</label>
                <textarea name="mission_text" rows="5" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-vm-blue bg-slate-50/50">{{ old('mission_text', $settings['mission_text']->value ?? 'Formar estudiantes líderes con sólida formación científica, humanista y cristiana, capaces de transformar su entorno con pensamiento crítico, principios éticos y vocación de servicio.') }}</textarea>
            </div>
        </div>

        <!-- Visión -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-8 space-y-5 shadow-xs">
            <div>
                <h3 class="text-lg font-black text-slate-900 flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-vm-red"></span>
                    Visión Institucional
                </h3>
                <p class="text-xs text-slate-500 mt-1">La proyección a futuro y aspiración como comunidad escolar.</p>
            </div>

            <div class="space-y-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Título de Visión</label>
                <input type="text" name="vision_title" value="{{ old('vision_title', $settings['vision_title']->value ?? 'Nuestra Visión') }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red bg-slate-50/50">
            </div>

            <div class="space-y-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Texto de la Visión</label>
                <textarea name="vision_text" rows="5" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red bg-slate-50/50">{{ old('vision_text', $settings['vision_text']->value ?? 'Ser reconocidos como una institución educativa referente a nivel nacional por nuestra excelencia académica, innovación pedagógica y egresados íntegros que construyen el futuro.') }}</textarea>
            </div>
        </div>
    </div>

    <!-- SECCIÓN 3: VALORES INSTITUCIONALES -->
    <div class="bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-8 space-y-6 shadow-xs">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h3 class="text-lg font-black text-slate-900 flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
                    Valores Institucionales
                </h3>
                <p class="text-xs text-slate-500 mt-1">Pilar ético que se muestra en las tarjetas de valores de la página Conócenos.</p>
            </div>
            <button type="button" onclick="addValue()" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-amber-500 text-slate-950 text-xs font-bold hover:bg-amber-400 transition-colors shadow-xs cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>Añadir Valor</span>
            </button>
        </div>

        <input type="hidden" name="values_items" id="input_values_items">
        <div id="values-container" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 pt-2">
            <!-- Cargado dinámicamente con JavaScript -->
        </div>
    </div>

    <!-- SECCIÓN 4: COMUNIDAD Y ALIANZA FORMATIVA -->
    <div class="bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-8 space-y-6 shadow-xs">
        <div>
            <h3 class="text-lg font-black text-slate-900 flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                Sección "Nuestra Comunidad / Familia Villa María"
            </h3>
            <p class="text-xs text-slate-500 mt-1">Personaliza el texto de la comunidad y las dos métricas estadísticas destacadas en la página Conócenos.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Badge Superior</label>
                <input type="text" name="about_community_badge" value="{{ old('about_community_badge', $settings['about_community_badge']->value ?? 'Familia Villa María') }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-slate-50/50">
            </div>

            <div class="space-y-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Título Principal</label>
                <input type="text" name="about_community_title" value="{{ old('about_community_title', $settings['about_community_title']->value ?? 'Nuestra Comunidad') }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-slate-50/50">
            </div>

            <div class="md:col-span-2 space-y-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Descripción / Mensaje Formativo</label>
                <textarea name="about_community_desc" rows="3" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-slate-50/50">{{ old('about_community_desc', $settings['about_community_desc']->value ?? 'Creemos firmemente en la alianza entre la escuela, los padres de familia y los educadores. Juntos creamos un ecosistema formativo cálido, respetuoso y estimulante.') }}</textarea>
            </div>

            <!-- Métrica 1 -->
            <div class="p-4 bg-slate-50 rounded-xl border border-slate-200/80 space-y-3">
                <span class="text-xs font-bold text-vm-red uppercase tracking-wider">Métrica 1 (Estudiantes)</span>
                <div class="space-y-2">
                    <label class="block text-[11px] font-semibold text-slate-600">Número / Cifra (ej. +1,200)</label>
                    <input type="text" name="about_stat_1_number" value="{{ old('about_stat_1_number', $settings['about_stat_1_number']->value ?? '+1,200') }}" class="w-full px-3 py-2 rounded-lg bg-white border border-slate-200 text-sm text-slate-900 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>
                <div class="space-y-2">
                    <label class="block text-[11px] font-semibold text-slate-600">Etiqueta (ej. Estudiantes en formación)</label>
                    <input type="text" name="about_stat_1_label" value="{{ old('about_stat_1_label', $settings['about_stat_1_label']->value ?? 'Estudiantes en formación') }}" class="w-full px-3 py-2 rounded-lg bg-white border border-slate-200 text-sm text-slate-900 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>
            </div>

            <!-- Métrica 2 -->
            <div class="p-4 bg-slate-50 rounded-xl border border-slate-200/80 space-y-3">
                <span class="text-xs font-bold text-vm-blue uppercase tracking-wider">Métrica 2 (Docentes)</span>
                <div class="space-y-2">
                    <label class="block text-[11px] font-semibold text-slate-600">Número / Cifra (ej. +60)</label>
                    <input type="text" name="about_stat_2_number" value="{{ old('about_stat_2_number', $settings['about_stat_2_number']->value ?? '+60') }}" class="w-full px-3 py-2 rounded-lg bg-white border border-slate-200 text-sm text-slate-900 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>
                <div class="space-y-2">
                    <label class="block text-[11px] font-semibold text-slate-600">Etiqueta (ej. Docentes especialistas)</label>
                    <input type="text" name="about_stat_2_label" value="{{ old('about_stat_2_label', $settings['about_stat_2_label']->value ?? 'Docentes especialistas') }}" class="w-full px-3 py-2 rounded-lg bg-white border border-slate-200 text-sm text-slate-900 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>
            </div>

            <div class="md:col-span-2 space-y-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Texto del Botón a Docentes</label>
                <input type="text" name="about_teachers_btn_text" value="{{ old('about_teachers_btn_text', $settings['about_teachers_btn_text']->value ?? 'Conoce a nuestros docentes →') }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-slate-50/50">
            </div>
        </div>
    </div>

    <!-- BOTONES DE ACCIÓN -->
    <div class="flex items-center justify-end gap-4 pt-4">
        <a href="{{ route('admin.dashboard') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 text-slate-600 text-sm font-semibold hover:bg-slate-50 transition-colors">
            Cancelar
        </a>
        <button type="submit" class="px-8 py-3 rounded-xl bg-vm-red hover:bg-vm-red-dark text-white text-sm font-black uppercase tracking-wider transition-all shadow-md cursor-pointer">
            Guardar Misión, Visión y Valores
        </button>
    </div>
</form>

@php
    $rawValues = $settings['values_items']->value ?? null;
    if (is_string($rawValues)) $rawValues = json_decode($rawValues, true);
    if (!is_array($rawValues) || empty($rawValues)) {
        $rawValues = [
            ['title' => 'Excelencia', 'description' => 'Superación constante', 'icon' => 'sparkles'],
            ['title' => 'Fe y Ética', 'description' => 'Principios cristianos', 'icon' => 'shield-check'],
            ['title' => 'Solidaridad', 'description' => 'Compromiso social', 'icon' => 'heart'],
            ['title' => 'Disciplina', 'description' => 'Orden y constancia', 'icon' => 'clock'],
            ['title' => 'Innovación', 'description' => 'Creatividad STEAM', 'icon' => 'light-bulb'],
            ['title' => 'Liderazgo', 'description' => 'Iniciativa y empatía', 'icon' => 'arrow-trending-up'],
        ];
    }
@endphp
@push('scripts')
<script>
    let valuesItems = @json($rawValues);

    function renderValues() {
        const container = document.getElementById('values-container');
        container.innerHTML = '';

        if (!valuesItems || valuesItems.length === 0) {
            container.innerHTML = '<p class="col-span-full text-sm text-slate-400 italic py-4 text-center">No hay valores configurados.</p>';
            return;
        }

        valuesItems.forEach((val, index) => {
            const card = document.createElement('div');
            card.className = 'p-4 rounded-xl border border-slate-200 bg-slate-50/50 space-y-3 relative group';

            card.innerHTML = `
                <div class="flex items-center justify-between">
                    <span class="text-xs font-mono font-bold text-slate-400">#${index + 1}</span>
                    <button type="button" onclick="removeValue(${index})" class="text-red-400 hover:text-red-600 p-1 cursor-pointer" title="Eliminar">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    </button>
                </div>
                <div class="space-y-1">
                    <label class="block text-[10px] font-bold text-slate-600 uppercase">Título del Valor</label>
                    <input type="text" value="${escapeHtml(val.title || '')}" onchange="updateValue(${index}, 'title', this.value)" class="w-full px-3 py-1.5 rounded-lg border border-slate-200 text-xs bg-white focus:ring-2 focus:ring-vm-blue focus:outline-none font-bold" placeholder="Ej: Excelencia">
                </div>
                <div class="space-y-1">
                    <label class="block text-[10px] font-bold text-slate-600 uppercase">Descripción Breve</label>
                    <input type="text" value="${escapeHtml(val.description || '')}" onchange="updateValue(${index}, 'description', this.value)" class="w-full px-3 py-1.5 rounded-lg border border-slate-200 text-xs bg-white focus:ring-2 focus:ring-vm-blue focus:outline-none" placeholder="Ej: Superación constante">
                </div>
                <div class="space-y-1">
                    <label class="block text-[10px] font-bold text-slate-600 uppercase">Ícono (Identificador)</label>
                    <input type="text" value="${escapeHtml(val.icon || 'sparkles')}" onchange="updateValue(${index}, 'icon', this.value)" class="w-full px-3 py-1.5 rounded-lg border border-slate-200 text-xs bg-white focus:ring-2 focus:ring-vm-blue focus:outline-none font-mono text-slate-600" placeholder="sparkles, heart, clock, etc.">
                </div>
            `;
            container.appendChild(card);
        });

        syncJson();
    }

    function addValue() {
        valuesItems.push({
            title: 'Nuevo Valor',
            description: 'Descripción breve del principio institucional',
            icon: 'sparkles'
        });
        renderValues();
    }

    function removeValue(index) {
        if (confirm('¿Eliminar este valor institucional?')) {
            valuesItems.splice(index, 1);
            renderValues();
        }
    }

    function updateValue(index, field, val) {
        valuesItems[index][field] = val;
        syncJson();
    }

    function syncJson() {
        document.getElementById('input_values_items').value = JSON.stringify(valuesItems);
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    document.getElementById('institutional-form').addEventListener('submit', function () {
        syncJson();
    });

    document.addEventListener('DOMContentLoaded', renderValues);
</script>
@endpush
@endsection