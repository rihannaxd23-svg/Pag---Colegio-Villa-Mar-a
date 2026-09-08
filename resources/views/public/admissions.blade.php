@extends('layouts.app')
@section('title', 'Admisión 2026 — Colegio Villa María')
@section('content')
    <x-breadcrumbs :items="['Admisión 2026' => '']" />
        <!-- Header Banner Estandarizado -->
    @php
        $bannerSetting = $siteSettings['banner_admissions']->value ?? ($settings['banner_admissions']->value ?? null);
        $bgUrl = $bannerSetting
            ? (str_starts_with($bannerSetting, 'http') ? $bannerSetting : asset('storage/' . $bannerSetting))
            : ($bannerImage?->image_url ?? 'https://images.unsplash.com/photo-1577896851231-70ef18881754?auto=format&fit=crop&w=1920&q=80');
        $headerBadge = $siteSettings['admissions_banner_badge']->value ?? ($settings['admissions_banner_badge']->value ?? 'Convocatoria Oficial');
        $headerTitle = $siteSettings['admissions_banner_title']->value ?? ($settings['admissions_banner_title']->value ?? 'Proceso de Admisión 2026');
        $headerDesc  = $siteSettings['admissions_banner_desc']->value ?? ($settings['admissions_banner_desc']->value ?? 'Te acompañamos paso a paso para formar parte de la prestigiosa familia del Colegio Villa María. Cupos limitados por nivel.');
    @endphp
    <x-banner-header 
        :title="$headerTitle"
        :badge="$headerBadge"
        :description="$headerDesc"
        :bg-url="$bgUrl"
        :bg-alt="$bannerImage?->title ?? $headerTitle"
    />

    <!-- 5 Pasos -->
    <section class="py-20 bg-vm-blue-vivid/[0.06] text-slate-900 border-b border-slate-100 relative overflow-hidden">
        <div class="absolute -top-32 -right-32 w-[500px] h-[500px] bg-vm-blue-vivid/5 rounded-full blur-[120px] pointer-events-none"></div>
        <div class="absolute -bottom-32 -left-32 w-[450px] h-[450px] bg-vm-blue-light/30 rounded-full blur-[100px] pointer-events-none"></div>
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @php
                $rawSteps = $siteSettings['admission_steps']->value ?? ($siteSettings['admission_steps'] ?? null);
                $admissionSteps = is_array($rawSteps)
                    ? $rawSteps
                    : (json_decode($rawSteps ?? '[]', true) ?: [
                        ['number' => '01', 'title' => 'Solicita Info', 'desc' => 'Completa el formulario en línea o comunícate vía WhatsApp.', 'color' => 'vm-icon-red'],
                        ['number' => '02', 'title' => 'Registra Datos', 'desc' => 'Envía los documentos y ficha de postulación del estudiante.', 'color' => 'vm-icon-blue'],
                        ['number' => '03', 'title' => 'Evaluación', 'desc' => 'Entrevista psicopedagógica y evaluación diagnóstica.', 'color' => 'vm-icon-blue'],
                        ['number' => '04', 'title' => 'Confirmación', 'desc' => 'Recepción de carta oficial de vacante otorgada.', 'color' => 'vm-icon-green'],
                        ['number' => '05', 'title' => 'Matrícula', 'desc' => 'Pago de matrícula y entrega final de documentos.', 'color' => 'vm-icon-red'],
                    ]);
            @endphp
            <div class="text-center max-w-3xl mx-auto space-y-3 mb-16 reveal">
                <span class="vm-section-label">{{ $siteSettings['admission_section_badge']->value ?? ($siteSettings['admission_section_badge'] ?? 'Ruta de Postulación') }}</span>
                <h2 class="text-3xl sm:text-4xl font-bold text-vm-red tracking-tight">{{ $siteSettings['admission_section_title']->value ?? ($siteSettings['admission_section_title'] ?? 'Proceso de Admisión en 5 Pasos') }}</h2>
                <p class="text-slate-600 text-sm sm:text-base">{{ $siteSettings['admission_section_desc']->value ?? ($siteSettings['admission_section_desc'] ?? 'Un proceso transparente, cálido y estructurado para dar la bienvenida a tu familia.') }}</p>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-5 gap-5">
                @foreach($admissionSteps as $idx => $step)
                    <div class="vm-card p-6 text-center space-y-4 reveal delay-{{ ($idx + 1) * 100 }} flex flex-col items-center">
                        <div class="vm-icon-badge {{ $step['color'] ?? 'vm-icon-blue' }} font-mono font-bold text-base">{{ $step['number'] ?? sprintf('%02d', $idx + 1) }}</div>
                        <h3 class="font-bold text-vm-red text-base">{{ $step['title'] ?? '' }}</h3>
                        <p class="text-xs text-slate-600 leading-relaxed">{{ $step['desc'] ?? '' }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Requisitos y Formulario -->
    <section class="py-20 bg-vm-blue-light text-slate-900 relative overflow-hidden">
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
                <div class="lg:col-span-5 space-y-8 reveal-left">
                    <div class="vm-card p-8 space-y-6 border-t-4 border-t-vm-blue">
                        <div class="space-y-2">
                            <span class="vm-section-label">Documentación</span>
                            <h2 class="text-2xl sm:text-3xl font-bold text-vm-red tracking-tight">Requisitos Principales</h2>
                        </div>
                        @php
                            $rawReqs = $siteSettings['admission_requirements']->value ?? ($siteSettings['admission_requirements'] ?? null);
                            $admissionReqs = is_array($rawReqs)
                                ? $rawReqs
                                : (json_decode($rawReqs ?? '[]', true) ?: [
                                    'Copia del DNI del estudiante y ambos padres.',
                                    'Libreta de notas del año anterior.',
                                    'Constancia de no adeudo del colegio previo.',
                                    'Ficha única de matrícula SIAGIE.'
                                ]);
                        @endphp
                        <ul class="space-y-3.5 text-sm text-slate-700">
                            @foreach($admissionReqs as $req)
                                @if(!empty($req))
                                    <li class="flex items-start gap-3">
                                        <div class="vm-icon-badge vm-icon-blue w-6 h-6 text-xs shrink-0">✓</div>
                                        <span>{{ $req }}</span>
                                    </li>
                                @endif
                            @endforeach
                        </ul>
                    </div>
                    <div class="vm-card p-6 space-y-3 bg-gradient-to-br from-emerald-50 to-white border-emerald-100">
                        <div class="flex items-center gap-3">
                            <div class="vm-icon-badge vm-icon-green"><x-heroicon-o-chat-bubble-left-right class="w-5 h-5" /></div>
                            <h4 class="text-base font-bold text-slate-900">¿Dudas sobre vacantes?</h4>
                        </div>
                        <p class="text-xs text-slate-600 leading-relaxed">Comunícate directamente con nuestra Secretaría de Admisiones para atención personalizada.</p>
                        @php
                            $rawPhone = ($siteSettings['admission_whatsapp_phone']->value ?? null)
                                ?: ($siteSettings['whatsapp_url']->value ?? null)
                                ?: ($siteSettings['school_phone_secondary']->value ?? null)
                                ?: '51987654321';
                            $cleanPhone = preg_replace('/[^0-9]/', '', (string)$rawPhone);
                        @endphp
                        <a href="https://wa.me/{{ $cleanPhone }}?text={{ urlencode('Hola, deseo información de Admisiones Colegio Villa María 2026') }}" target="_blank" class="inline-flex items-center justify-center gap-2 w-full py-3 text-center rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs transition-colors shadow-sm mt-2">
                            <span>Contactar por WhatsApp</span>
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-7 vm-card p-5 sm:p-8 md:p-10 reveal-right">
                    <div class="space-y-2 mb-6">
                        <span class="vm-section-label">Postulación Online</span>
                        <h3 class="text-2xl font-bold text-vm-red tracking-tight">Formulario de Postulación</h3>
                        <p class="text-xs text-slate-500">Ingresa los datos para registrar tu solicitud y recibir la confirmación.</p>
                    </div>
                    <form action="{{ route('admissions.store') }}" method="POST" data-loading class="space-y-4">
                        @csrf
                        <div class="hidden" aria-hidden="true"><input type="text" name="website" tabindex="-1" autocomplete="off"></div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Nombre Completo del Postulante *</label>
                            <input type="text" name="student_full_name" value="{{ old('student_full_name') }}" required class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red bg-slate-50/50">
                            @error('student_full_name') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Nombre del Apoderado *</label>
                            <input type="text" name="parent_name" value="{{ old('parent_name') }}" required class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red bg-slate-50/50">
                            @error('parent_name') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Correo Electrónico *</label>
                                <input type="email" name="email" value="{{ old('email') }}" required class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red bg-slate-50/50">
                                @error('email') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Teléfono / Celular *</label>
                                <input type="tel" name="phone" value="{{ old('phone') }}" required class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red bg-slate-50/50">
                                @error('phone') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Nivel al que Postula *</label>
                            <select name="education_level_id" required class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red bg-slate-50/50">
                                <option value="">Seleccione un nivel...</option>
                                @foreach($levels as $lvl)
                                    <option value="{{ $lvl->id }}" {{ old('education_level_id') == $lvl->id ? 'selected' : '' }}>{{ $lvl->name }} ({{ $lvl->subtitle ?? 'Nivel Escolar' }})</option>
                                @endforeach
                            </select>
                            @error('education_level_id') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="pt-4">
                            <button type="submit" class="w-full py-4 rounded-xl bg-vm-red hover:bg-vm-red-dark text-white font-bold text-sm uppercase tracking-wider transition-all transform hover:-translate-y-0.5 shadow-lg shadow-vm-red/30">Enviar Solicitud de Admisión</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQs Acordeón -->
    <section class="py-20 bg-vm-blue-vivid/[0.06] text-slate-900 relative overflow-hidden">
        <div class="relative z-10 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center space-y-3 mb-12 reveal">
                <span class="vm-section-label">Preguntas Frecuentes</span>
                <h2 class="text-3xl font-bold text-vm-red tracking-tight">Resolvemos tus Dudas</h2>
            </div>
            @php
                $rawFaqs = $siteSettings['admission_faqs']->value ?? ($siteSettings['admission_faqs'] ?? null);
                $admissionFaqs = is_array($rawFaqs)
                    ? $rawFaqs
                    : (json_decode($rawFaqs ?? '[]', true) ?: [
                        ['question' => '¿Cuáles son los horarios de clases por nivel?', 'answer' => 'Inicial: 8:00 am a 1:00 pm. Primaria: 7:45 am a 2:45 pm. Secundaria: 7:30 am a 3:15 pm. Talleres extracurriculares: 3:30 pm a 5:00 pm.'],
                        ['question' => '¿El colegio cuenta con programa bilingüe?', 'answer' => 'Sí, contamos con un plan curricular intensivo de inglés con preparación para certificaciones internacionales desde primaria.'],
                        ['question' => '¿Existe descuento para hermanos?', 'answer' => 'Sí, ofrecemos beneficios y descuentos progresivos en pensiones a partir del segundo hermano matriculado.'],
                    ]);
            @endphp
            <div class="space-y-4" id="faq-accordion">
                @foreach($admissionFaqs as $idx => $faq)
                    <div class="vm-card overflow-hidden">
                        <button type="button" class="w-full p-6 text-left font-bold text-vm-red hover:bg-slate-50/50 flex justify-between items-center transition-colors faq-btn">
                            <span>{{ $faq['question'] }}</span>
                            <div class="vm-icon-badge {{ $idx % 2 == 0 ? 'vm-icon-red' : 'vm-icon-blue' }} w-8 h-8 text-sm faq-icon">+</div>
                        </button>
                        <div class="px-6 pb-6 text-sm text-slate-600 hidden faq-content border-t border-slate-100 pt-4 leading-relaxed">
                            {{ $faq['answer'] }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
