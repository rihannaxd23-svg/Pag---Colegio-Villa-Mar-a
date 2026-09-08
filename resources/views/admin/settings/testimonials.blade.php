@extends('layouts.admin')

@section('title', 'Testimonios de la Comunidad')
@section('header', 'Testimonios de la Comunidad Educativa')

@section('content')
<form method="POST" action="{{ route('admin.settings.testimonials.update') }}" id="testimonials-form" class="space-y-8">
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

    <!-- SECCIÓN 1: ENCABEZADO DE TESTIMONIOS -->
    <div class="bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-8 space-y-6 shadow-xs">
        <div>
            <h3 class="text-lg font-black text-slate-900 flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-vm-blue"></span>
                Encabezado de la Sección
            </h3>
            <p class="text-xs text-slate-500 mt-1">Configura el título y subtítulo de la sección de testimonios en la portada.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Badge Superior</label>
                <input type="text" name="testimonials_badge" value="{{ old('testimonials_badge', $settings['testimonials_badge']->value ?? '10 / Comunidad Educativa') }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-vm-blue bg-slate-50/50">
            </div>

            <div class="space-y-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Título Principal</label>
                <input type="text" name="testimonials_title" value="{{ old('testimonials_title', $settings['testimonials_title']->value ?? 'Lo que Dice Nuestra Gente') }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-vm-blue bg-slate-50/50">
            </div>

            <div class="md:col-span-2 space-y-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Subtítulo / Bajada Descriptiva</label>
                <textarea name="testimonials_subtitle" rows="2" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-vm-blue bg-slate-50/50">{{ old('testimonials_subtitle', $settings['testimonials_subtitle']->value ?? 'Testimonios de familias y egresados que han experimentado la transformación formativa del Colegio Villa María.') }}</textarea>
            </div>
        </div>
    </div>

    <!-- SECCIÓN 2: LISTA DE TESTIMONIOS -->
    <div class="bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-8 space-y-6 shadow-xs">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h3 class="text-lg font-black text-slate-900 flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-vm-red"></span>
                    Testimonios de Familias y Egresados
                </h3>
                <p class="text-xs text-slate-500 mt-1">Añade o edita las reseñas que se muestran en el carrusel o cuadrícula de testimonios.</p>
            </div>
            <button type="button" onclick="addTestimonial()" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-vm-red text-white text-xs font-bold hover:bg-vm-red-dark transition-colors shadow-xs cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>Añadir Testimonio</span>
            </button>
        </div>

        <input type="hidden" name="testimonials_items" id="input_testimonials_items">
        <div id="testimonials-container" class="space-y-4 pt-2">
            <!-- Cargado dinámicamente con JavaScript -->
        </div>
    </div>

    <!-- BOTONES DE ACCIÓN -->
    <div class="flex items-center justify-end gap-4 pt-4">
        <a href="{{ route('admin.dashboard') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 text-slate-600 text-sm font-semibold hover:bg-slate-50 transition-colors">
            Cancelar
        </a>
        <button type="submit" class="px-8 py-3 rounded-xl bg-vm-red hover:bg-vm-red-dark text-white text-sm font-black uppercase tracking-wider transition-all shadow-md cursor-pointer">
            Guardar Testimonios
        </button>
    </div>
</form>

@php
    $rawTestimonials = $settings['testimonials_items']->value ?? null;
    if (is_string($rawTestimonials)) $rawTestimonials = json_decode($rawTestimonials, true);
    if (!is_array($rawTestimonials) || empty($rawTestimonials)) {
        $rawTestimonials = [
            [
                'author' => 'Familia Rodríguez Salazar',
                'role' => 'Padres de Familia — Promoción 2024',
                'quote' => 'El nivel de exigencia y calidez humana de los profesores en Villa María le dio a mis hijas la seguridad y disciplina necesarias para ingresar con honores a la universidad.',
                'stars' => 5,
                'is_active' => true,
            ],
            [
                'author' => 'Valeria Mendoza Torres',
                'role' => 'Egresada y Estudiante Universitaria',
                'quote' => 'La formación STEAM y los laboratorios despertaron mi vocación por la ingeniería. Siempre agradeceré a mi colegio por impulsarme a ser perseverante y líder.',
                'stars' => 5,
                'is_active' => true,
            ],
            [
                'author' => 'Carlos Morales Paredes',
                'role' => 'Padre de Familia — Inicial y Primaria',
                'quote' => 'Excelente colegio. Mis hijos adoran las actividades deportivas, la disciplina y los valores cristianos que les inculcan día a día en las aulas de Paramonga.',
                'stars' => 5,
                'is_active' => true,
            ],
        ];
    }
@endphp
@push('scripts')
<script>
    let testimonials = @json($rawTestimonials);

    function renderTestimonials() {
        const container = document.getElementById('testimonials-container');
        container.innerHTML = '';

        if (!testimonials || testimonials.length === 0) {
            container.innerHTML = '<p class="text-sm text-slate-400 italic py-4 text-center">No hay testimonios configurados.</p>';
            return;
        }

        testimonials.forEach((t, index) => {
            const card = document.createElement('div');
            card.className = 'p-5 rounded-2xl border border-slate-200 bg-slate-50/50 space-y-4';

            const activeChecked = t.is_active !== false ? 'checked' : '';

            card.innerHTML = `
                <div class="flex items-center justify-between gap-3">
                    <div class="flex items-center gap-2">
                        <span class="w-7 h-7 rounded-full bg-vm-blue text-white text-xs font-mono font-bold flex items-center justify-center">${index + 1}</span>
                        <div class="flex items-center gap-1">
                            <label class="text-[10px] font-bold text-slate-500 uppercase mr-1">Estrellas:</label>
                            <select onchange="updateTestimonial(${index}, 'stars', parseInt(this.value))" class="px-2 py-1 rounded border border-slate-200 text-xs bg-white font-bold text-amber-500 focus:outline-none">
                                <option value="5" ${t.stars == 5 ? 'selected' : ''}>★★★★★ (5)</option>
                                <option value="4" ${t.stars == 4 ? 'selected' : ''}>★★★★☆ (4)</option>
                                <option value="3" ${t.stars == 3 ? 'selected' : ''}>★★★☆☆ (3)</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <label class="flex items-center gap-1.5 text-xs text-slate-600 font-semibold cursor-pointer">
                            <input type="checkbox" ${activeChecked} onchange="updateTestimonial(${index}, 'is_active', this.checked)" class="rounded text-vm-blue focus:ring-vm-blue">
                            <span>Visible</span>
                        </label>
                        <button type="button" onclick="removeTestimonial(${index})" class="p-1.5 text-red-500 hover:text-red-700 hover:bg-red-50 rounded-lg transition-colors cursor-pointer" title="Eliminar">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div class="space-y-1">
                        <label class="block text-[10px] font-bold text-slate-600 uppercase">Autor / Familia</label>
                        <input type="text" value="${escapeHtml(t.author || '')}" onchange="updateTestimonial(${index}, 'author', this.value)" class="w-full px-3 py-1.5 rounded-lg border border-slate-200 text-xs bg-white focus:ring-2 focus:ring-vm-blue focus:outline-none font-bold" placeholder="Ej: Familia Rodríguez">
                    </div>
                    <div class="space-y-1">
                        <label class="block text-[10px] font-bold text-slate-600 uppercase">Cargo / Vínculo Institucional</label>
                        <input type="text" value="${escapeHtml(t.role || '')}" onchange="updateTestimonial(${index}, 'role', this.value)" class="w-full px-3 py-1.5 rounded-lg border border-slate-200 text-xs bg-white focus:ring-2 focus:ring-vm-blue focus:outline-none" placeholder="Ej: Padres de Familia — Promoción 2024">
                    </div>
                </div>

                <div class="space-y-1">
                    <label class="block text-[10px] font-bold text-slate-600 uppercase">Testimonio / Opinión</label>
                    <textarea rows="2" onchange="updateTestimonial(${index}, 'quote', this.value)" class="w-full px-3 py-2 rounded-lg border border-slate-200 text-xs bg-white focus:ring-2 focus:ring-vm-blue focus:outline-none leading-relaxed" placeholder="Escribe el testimonio...">${escapeHtml(t.quote || '')}</textarea>
                </div>
            `;
            container.appendChild(card);
        });

        syncJson();
    }

    function addTestimonial() {
        testimonials.push({
            author: 'Nueva Familia / Egresado',
            role: 'Comunidad Villa María',
            quote: 'Excelente formación integral y valores.',
            stars: 5,
            is_active: true
        });
        renderTestimonials();
    }

    function removeTestimonial(index) {
        if (confirm('¿Eliminar este testimonio?')) {
            testimonials.splice(index, 1);
            renderTestimonials();
        }
    }

    function updateTestimonial(index, field, val) {
        testimonials[index][field] = val;
        syncJson();
    }

    function syncJson() {
        document.getElementById('input_testimonials_items').value = JSON.stringify(testimonials);
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    document.getElementById('testimonials-form').addEventListener('submit', function () {
        syncJson();
    });

    document.addEventListener('DOMContentLoaded', renderTestimonials);
</script>
@endpush
@endsection