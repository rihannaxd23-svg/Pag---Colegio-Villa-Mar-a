@extends('layouts.admin')

@section('title', 'Banner CTA de Admisión')
@section('header', 'Banner de Llamado a la Acción (CTA de Admisión)')

@section('content')
<form method="POST" action="{{ route('admin.settings.cta.update') }}" class="space-y-8">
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

    <!-- SECCIÓN 1: TEXTOS PRINCIPALES -->
    <div class="bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-8 space-y-6 shadow-xs">
        <div>
            <h3 class="text-lg font-black text-slate-900 flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-vm-red"></span>
                Textos y Mensaje Principal del Banner
            </h3>
            <p class="text-xs text-slate-500 mt-1">Este bloque destaca en la parte inferior de la portada y en páginas interiores para incentivar la postulación.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="space-y-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Badge Superior</label>
                <input type="text" name="cta_admission_badge" value="{{ old('cta_admission_badge', $settings['cta_admission_badge']->value ?? 'Convocatoria Oficial 2026') }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red bg-slate-50/50" placeholder="Ej: Convocatoria Oficial 2026">
            </div>

            <div class="space-y-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Título Pequeño (Línea 1)</label>
                <input type="text" name="cta_admission_title_small" value="{{ old('cta_admission_title_small', $settings['cta_admission_title_small']->value ?? 'FORMA PARTE DE') }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red bg-slate-50/50" placeholder="Ej: FORMA PARTE DE">
            </div>

            <div class="space-y-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Título Grande (Línea 2)</label>
                <input type="text" name="cta_admission_title_big" value="{{ old('cta_admission_title_big', $settings['cta_admission_title_big']->value ?? 'VILLA MARÍA') }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red bg-slate-50/50" placeholder="Ej: VILLA MARÍA">
            </div>

            <div class="md:col-span-3 space-y-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Descripción del Banner</label>
                <textarea name="cta_admission_description" rows="3" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red bg-slate-50/50">{{ old('cta_admission_description', $settings['cta_admission_description']->value ?? 'Garantiza una educación de primer nivel con formación bilingüe, excelencia científica STEAM, valores éticos y acompañamiento personalizado. Vacantes limitadas por aula.') }}</textarea>
            </div>
        </div>
    </div>

    <!-- SECCIÓN 2: BOTONES DE ACCIÓN -->
    <div class="bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-8 space-y-6 shadow-xs">
        <div>
            <h3 class="text-lg font-black text-slate-900 flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-vm-blue"></span>
                Botones de Llamado a la Acción (Enlaces)
            </h3>
            <p class="text-xs text-slate-500 mt-1">Configura las etiquetas y destinos de los dos botones disponibles en el banner.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Botón 1 -->
            <div class="p-5 rounded-xl bg-slate-50/70 border border-slate-200/70 space-y-4">
                <h4 class="text-xs font-black text-slate-800 uppercase tracking-wider flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-vm-red"></span>
                    Botón Principal (Destacado)
                </h4>
                <div class="space-y-2">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Texto del Botón</label>
                    <input type="text" name="cta_admission_btn1_text" value="{{ old('cta_admission_btn1_text', $settings['cta_admission_btn1_text']->value ?? 'Iniciar Postulación Online') }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red bg-white" placeholder="Ej: Iniciar Postulación Online">
                </div>
                <div class="space-y-2">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Enlace del Botón</label>
                    <input type="text" name="cta_admission_btn1_url" value="{{ old('cta_admission_btn1_url', $settings['cta_admission_btn1_url']->value ?? '/admision') }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red bg-white font-mono text-xs" placeholder="Ej: /admision">
                </div>
            </div>

            <!-- Botón 2 -->
            <div class="p-5 rounded-xl bg-slate-50/70 border border-slate-200/70 space-y-4">
                <h4 class="text-xs font-black text-slate-800 uppercase tracking-wider flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-slate-600"></span>
                    Botón Secundario (Borde Blanco)
                </h4>
                <div class="space-y-2">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Texto del Botón</label>
                    <input type="text" name="cta_admission_btn2_text" value="{{ old('cta_admission_btn2_text', $settings['cta_admission_btn2_text']->value ?? 'Agendar Visita Guiada') }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-slate-600 bg-white" placeholder="Ej: Agendar Visita Guiada">
                </div>
                <div class="space-y-2">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Enlace del Botón</label>
                    <input type="text" name="cta_admission_btn2_url" value="{{ old('cta_admission_btn2_url', $settings['cta_admission_btn2_url']->value ?? '/contacto') }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-slate-600 bg-white font-mono text-xs" placeholder="Ej: /contacto">
                </div>
            </div>
        </div>
    </div>

    <!-- BOTONES DE ACCIÓN -->
    <div class="flex items-center justify-end gap-4 pt-4">
        <a href="{{ route('admin.dashboard') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 text-slate-600 text-sm font-semibold hover:bg-slate-50 transition-colors">
            Cancelar
        </a>
        <button type="submit" class="px-8 py-3 rounded-xl bg-vm-red hover:bg-vm-red-dark text-white text-sm font-black uppercase tracking-wider transition-all shadow-md cursor-pointer">
            Guardar Banner CTA
        </button>
    </div>
</form>
@endsection