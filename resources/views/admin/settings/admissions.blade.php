@extends('layouts.admin')

@section('title', 'Página de Admisión')
@section('header', 'Configuración de la Página de Admisión')

@section('content')
<form method="POST" action="{{ route('admin.settings.admissions.update') }}" enctype="multipart/form-data" class="space-y-8">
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
        $stepsRaw = $settings['admission_steps']->value ?? '[]';
        $steps = json_decode($stepsRaw, true) ?: [];
        while (count($steps) < 5) {
            $steps[] = ['number' => sprintf('%02d', count($steps) + 1), 'title' => '', 'desc' => '', 'color' => 'vm-icon-blue'];
        }

        $reqsRaw = $settings['admission_requirements']->value ?? '[]';
        $requirements = json_decode($reqsRaw, true) ?: [];
        while (count($requirements) < 5) {
            $requirements[] = '';
        }

        $faqsRaw = $settings['admission_faqs']->value ?? '[]';
        $faqs = json_decode($faqsRaw, true) ?: [];
        while (count($faqs) < 4) {
            $faqs[] = ['question' => '', 'answer' => ''];
        }
    @endphp

    <!-- SECCIÓN 0: BANNER DE CABECERA DE ADMISIÓN -->
    <div class="bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-8 space-y-6 shadow-xs">
        <div>
            <h3 class="text-lg font-black text-slate-900 flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-vm-red"></span>
                Fotografía de Portada / Banner de Admisión
            </h3>
            <p class="text-xs text-slate-500 mt-1">Imagen fotográfica que se mostrará en el encabezado superior de la página de Admisión.</p>
        </div>

        <div class="space-y-2">
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Imagen de Cabecera (Banner de Fondo)</label>
            <div class="flex items-center gap-4">
                @php
                    $currentBanner = $settings['banner_admissions']->value ?? null;
                    $currentBannerUrl = $currentBanner ? (str_starts_with($currentBanner, 'http') ? $currentBanner : asset('storage/' . $currentBanner)) : 'https://images.unsplash.com/photo-1577896851231-70ef18881754?auto=format&fit=crop&w=1920&q=80';
                @endphp
                <img id="preview-banner-admissions" src="{{ $currentBannerUrl }}" alt="Banner Admisión" class="w-32 h-20 object-cover rounded-xl border border-slate-200 shadow-xs">
                <div class="flex-grow space-y-1">
                    <input type="file" name="banner_admissions" data-preview="preview-banner-admissions" accept="image/*" class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3.5 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-vm-red file:text-white hover:file:bg-vm-red-dark file:cursor-pointer cursor-pointer">
                    <p class="text-[11px] text-slate-400">Recomendado: 1920x600px en JPG, WEBP o PNG. También administrable desde Galería Multimedia (módulo Admisión).</p>
                </div>
            </div>
        </div>
    </div>

    <!-- SECCIÓN 1: CABECERA DE LA SECCIÓN DE PASOS -->
    <div class="bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-8 space-y-6 shadow-xs">
        <div>
            <h3 class="text-lg font-black text-slate-900 flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-vm-red"></span>
                Encabezado de la Ruta de Postulación
            </h3>
            <p class="text-xs text-slate-500 mt-1">Configura el título y descripción que introducen los pasos del proceso en la página pública de admisión.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="space-y-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Badge Superior</label>
                <input type="text" name="admission_section_badge" value="{{ old('admission_section_badge', $settings['admission_section_badge']->value ?? 'Ruta de Postulación') }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red bg-slate-50/50">
            </div>

            <div class="space-y-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Título de la Sección</label>
                <input type="text" name="admission_section_title" value="{{ old('admission_section_title', $settings['admission_section_title']->value ?? 'Proceso de Admisión en 5 Pasos') }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red bg-slate-50/50">
            </div>

            <div class="space-y-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">WhatsApp Admisiones</label>
                <input type="text" name="admission_whatsapp_phone" value="{{ old('admission_whatsapp_phone', $settings['admission_whatsapp_phone']->value ?? '51987654321') }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red bg-slate-50/50" placeholder="Ej: 51987654321">
            </div>

            <div class="md:col-span-3 space-y-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Descripción de la Sección</label>
                <textarea name="admission_section_desc" rows="2" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red bg-slate-50/50">{{ old('admission_section_desc', $settings['admission_section_desc']->value ?? 'Un proceso transparente, cálido y estructurado para dar la bienvenida a tu familia.') }}</textarea>
            </div>
        </div>
    </div>

    <!-- SECCIÓN 2: 5 PASOS DEL PROCESO -->
    <div class="bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-8 space-y-6 shadow-xs">
        <div>
            <h3 class="text-lg font-black text-slate-900 flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-vm-blue"></span>
                Pasos del Proceso de Admisión
            </h3>
            <p class="text-xs text-slate-500 mt-1">Configura cada una de las tarjetas de los pasos que guían a los padres de familia.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
            @foreach($steps as $idx => $step)
                <div class="p-4 rounded-xl bg-slate-50/70 border border-slate-200/70 space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Paso {{ $idx + 1 }}</span>
                        <input type="text" name="admission_steps[{{ $idx }}][number]" value="{{ old("admission_steps.$idx.number", $step['number'] ?? sprintf('%02d', $idx + 1)) }}" class="w-12 text-center px-2 py-1 text-xs font-mono font-bold rounded-lg border border-slate-200 bg-white" placeholder="01">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Título</label>
                        <input type="text" name="admission_steps[{{ $idx }}][title]" value="{{ old("admission_steps.$idx.title", $step['title'] ?? '') }}" class="w-full px-3 py-2 text-xs font-bold rounded-lg border border-slate-200 bg-white focus:ring-1 focus:ring-vm-red" placeholder="Título">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Descripción</label>
                        <textarea name="admission_steps[{{ $idx }}][desc]" rows="3" class="w-full px-3 py-2 text-xs rounded-lg border border-slate-200 bg-white focus:ring-1 focus:ring-vm-red leading-relaxed" placeholder="Descripción">{{ old("admission_steps.$idx.desc", $step['desc'] ?? '') }}</textarea>
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Color del Badge</label>
                        <select name="admission_steps[{{ $idx }}][color]" class="w-full px-2 py-1.5 text-xs rounded-lg border border-slate-200 bg-white">
                            <option value="vm-icon-red" {{ (old("admission_steps.$idx.color", $step['color'] ?? '') == 'vm-icon-red') ? 'selected' : '' }}>Rojo</option>
                            <option value="vm-icon-blue" {{ (old("admission_steps.$idx.color", $step['color'] ?? '') == 'vm-icon-blue') ? 'selected' : '' }}>Azul</option>
                            <option value="vm-icon-green" {{ (old("admission_steps.$idx.color", $step['color'] ?? '') == 'vm-icon-green') ? 'selected' : '' }}>Verde</option>
                        </select>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- SECCIÓN 3: REQUISITOS PRINCIPALES -->
    <div class="bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-8 space-y-6 shadow-xs">
        <div>
            <h3 class="text-lg font-black text-slate-900 flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                Requisitos Principales (Documentación)
            </h3>
            <p class="text-xs text-slate-500 mt-1">Lista de requisitos que se muestran en la columna lateral junto al formulario de postulación.</p>
        </div>

        <div class="space-y-3">
            @foreach($requirements as $idx => $req)
                <div class="flex items-center gap-3">
                    <span class="w-7 h-7 rounded-lg bg-vm-blue/10 text-vm-blue text-xs font-bold flex items-center justify-center shrink-0">✓</span>
                    <input type="text" name="admission_requirements[{{ $idx }}]" value="{{ old("admission_requirements.$idx", $req) }}" class="flex-1 px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red bg-slate-50/50" placeholder="Requisito #{{ $idx + 1 }} (dejar vacío si no aplica)">
                </div>
            @endforeach
        </div>
    </div>

    <!-- SECCIÓN 4: PREGUNTAS FRECUENTES (FAQs) -->
    <div class="bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-8 space-y-6 shadow-xs">
        <div>
            <h3 class="text-lg font-black text-slate-900 flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
                Preguntas Frecuentes (Acordeón de Admisiones)
            </h3>
            <p class="text-xs text-slate-500 mt-1">Preguntas y respuestas que aparecen en el acordeón interactivo al final de la página.</p>
        </div>

        <div class="space-y-4">
            @foreach($faqs as $idx => $faq)
                <div class="p-5 rounded-xl bg-slate-50/70 border border-slate-200/70 space-y-3">
                    <div class="flex items-center gap-2">
                        <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Pregunta {{ $idx + 1 }}</span>
                    </div>
                    <div class="space-y-2">
                        <input type="text" name="admission_faqs[{{ $idx }}][question]" value="{{ old("admission_faqs.$idx.question", $faq['question'] ?? '') }}" class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm font-bold text-slate-800 bg-white focus:ring-2 focus:ring-vm-red" placeholder="¿Cuál es la pregunta?">
                    </div>
                    <div class="space-y-2">
                        <textarea name="admission_faqs[{{ $idx }}][answer]" rows="2" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm bg-white focus:ring-2 focus:ring-vm-red leading-relaxed" placeholder="Respuesta detallada...">{{ old("admission_faqs.$idx.answer", $faq['answer'] ?? '') }}</textarea>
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
            Guardar Configuración de Admisión
        </button>
    </div>
</form>
@endsection
