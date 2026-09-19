@extends('layouts.app')
@section('title', 'Admisión 2026 — Colegio Villa María')
@section('content')
    <x-breadcrumbs :items="['Admisión 2026' => '']" />

    @php
        $bannerSetting = $siteSettings['banner_admissions']->value ?? ($settings['banner_admissions']->value ?? null);
        $bgUrl = $bannerSetting
            ? (str_starts_with($bannerSetting, 'http') ? $bannerSetting : asset('storage/' . $bannerSetting))
            : ($bannerImage?->image_url ?? 'https://images.unsplash.com/photo-1577896851231-70ef18881754?auto=format&fit=crop&w=1920&q=80');
        $headerBadge = $siteSettings['admissions_banner_badge']->value ?? ($settings['admissions_banner_badge']->value ?? 'Convocatoria Oficial');
        $headerTitle = $siteSettings['admissions_banner_title']->value ?? ($settings['admissions_banner_title']->value ?? 'Proceso de Admisión 2026');
        $headerDesc  = $siteSettings['admissions_banner_desc']->value ?? ($settings['admissions_banner_desc']->value ?? 'Te acompañamos paso a paso para formar parte de la prestigiosa familia del Colegio Villa María. Cupos limitados por nivel.');
        $rawPhone = ($siteSettings['admission_whatsapp_phone']->value ?? null)
            ?: ($siteSettings['whatsapp_url']->value ?? null)
            ?: ($siteSettings['school_phone_secondary']->value ?? null)
            ?: '51987654321';
        $cleanPhone = preg_replace('/[^0-9]/', '', (string) $rawPhone);
        $whatsappText = rawurlencode('Hola, deseo información de Admisiones Colegio Villa María 2026.');
        $rawSteps = $siteSettings['admission_steps']->value ?? ($siteSettings['admission_steps'] ?? null);
        $admissionSteps = is_array($rawSteps)
            ? $rawSteps
            : (json_decode($rawSteps ?? '[]', true) ?: [
                ['number' => '01', 'title' => 'Solicita Info', 'desc' => 'Completa el formulario en línea o comunícate vía WhatsApp.', 'color' => 'vm-icon-red'],
                ['number' => '02', 'title' => 'Registra Datos', 'desc' => 'Envía los documentos y ficha de postulación del estudiante.', 'color' => 'vm-icon-red'],
                ['number' => '03', 'title' => 'Evaluación', 'desc' => 'Entrevista psicopedagógica y evaluación diagnóstica.', 'color' => 'vm-icon-blue'],
                ['number' => '04', 'title' => 'Confirmación', 'desc' => 'Recepción de carta oficial de vacante otorgada.', 'color' => 'vm-icon-red'],
                ['number' => '05', 'title' => 'Matrícula', 'desc' => 'Pago de matrícula y entrega final de documentos.', 'color' => 'vm-icon-red'],
            ]);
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

    <!-- Hero Admisión -->
    <section class="admission-hero relative min-h-[74vh] flex items-center overflow-hidden text-white py-20 sm:py-28">
        <div class="absolute inset-0 pointer-events-none">
            <img src="{{ $bgUrl }}" alt="{{ $bannerImage?->title ?? $headerTitle }}" class="w-full h-full object-cover object-center opacity-20 saturate-75">
            <div class="absolute inset-0" style="background: linear-gradient(105deg, rgba(176,14,20,0.98) 0%, rgba(237,28,36,0.94) 52%, rgba(176,14,20,0.78) 100%);"></div>
            <div class="absolute inset-y-0 right-0 w-[38%] min-w-[300px] bg-vm-blue-dark/30" style="clip-path: polygon(32% 0, 100% 0, 100% 100%, 0% 100%);"></div>
        </div>

        <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-12 w-full">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">
                <div class="lg:col-span-7 space-y-7 reveal-left">
                    <span class="inline-flex items-center gap-2 rounded-full bg-white/15 border border-white/25 px-4 py-1.5 text-[11px] font-black uppercase tracking-widest shadow-lg backdrop-blur-xs">
                        <span class="w-2 h-2 rounded-full bg-white"></span>
                        {{ $headerBadge }}
                    </span>
                    <div class="space-y-4">
                        <h1 class="text-4xl sm:text-6xl lg:text-7xl font-black tracking-tight uppercase leading-[0.95] text-white drop-shadow-lg">
                            {{ $headerTitle }}
                        </h1>
                        <p class="max-w-2xl text-base sm:text-xl text-white/85 font-light leading-relaxed">
                            {{ $headerDesc }}
                        </p>
                    </div>
                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="#postulacion" class="inline-flex items-center justify-center px-8 py-4 rounded-xl bg-white text-vm-red hover:bg-vm-blue-light font-black text-xs sm:text-sm uppercase tracking-widest transition-all hover:-translate-y-0.5 shadow-xl shadow-vm-red-dark/20">
                            Iniciar postulación
                        </a>
                        <a href="https://wa.me/{{ $cleanPhone }}?text={{ $whatsappText }}" target="_blank" rel="noopener" class="inline-flex items-center justify-center px-8 py-4 rounded-xl bg-vm-blue-dark/75 hover:bg-vm-blue-dark text-white font-black text-xs sm:text-sm uppercase tracking-widest transition-all hover:-translate-y-0.5 border border-white/20">
                            Hablar con admisiones
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-5 reveal-right">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="vm-card p-6 bg-white/95 border-t-4 border-t-vm-red">
                            <p class="text-3xl sm:text-4xl font-black text-vm-red">2026</p>
                            <p class="text-[11px] uppercase tracking-widest font-bold text-slate-500 mt-1">Convocatoria</p>
                        </div>
                        <div class="vm-card p-6 bg-white/95 border-t-4 border-t-vm-red">
                            <p class="text-3xl sm:text-4xl font-black text-vm-red">{{ max($levels->count(), 1) }}</p>
                            <p class="text-[11px] uppercase tracking-widest font-bold text-slate-500 mt-1">Niveles disponibles</p>
                        </div>
                        <div class="col-span-2 vm-card p-6 sm:p-8 bg-white/95 border-l-4 border-l-vm-red">
                            <p class="text-xs font-black uppercase tracking-widest text-vm-red">Acompañamiento cercano</p>
                            <h2 class="text-2xl sm:text-3xl font-black text-slate-950 mt-2">Un proceso claro para tu familia</h2>
                            <p class="text-sm text-slate-600 leading-relaxed mt-3">Desde la consulta inicial hasta la matrícula, el equipo de admisiones guía cada paso con orden, calidez y respuesta rápida.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Pasos -->
    <section class="admission-steps-panel py-24 lg:py-32 text-slate-900 border-b border-vm-red/15 relative overflow-hidden">
        <div class="absolute left-0 top-0 h-full w-2 bg-vm-red pointer-events-none"></div>
        <div class="absolute right-0 bottom-0 h-28 w-full bg-vm-blue-dark/6 pointer-events-none" style="clip-path: polygon(0 100%, 100% 24%, 100% 100%, 0% 100%);"></div>

        <div class="relative z-10 max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-12">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-end mb-16 reveal">
                <div class="lg:col-span-7 space-y-3">
                    <span class="vm-section-label">{{ $siteSettings['admission_section_badge']->value ?? ($siteSettings['admission_section_badge'] ?? 'Ruta de Postulación') }}</span>
                    <h2 class="text-3xl sm:text-5xl lg:text-6xl font-black text-vm-red tracking-tight leading-tight">
                        {{ $siteSettings['admission_section_title']->value ?? ($siteSettings['admission_section_title'] ?? 'Proceso de Admisión en 5 Pasos') }}
                    </h2>
                </div>
                <p class="lg:col-span-5 text-slate-600 text-base sm:text-lg font-light leading-relaxed">
                    {{ $siteSettings['admission_section_desc']->value ?? ($siteSettings['admission_section_desc'] ?? 'Un proceso transparente, cálido y estructurado para dar la bienvenida a tu familia.') }}
                </p>
            </div>

            <div data-stagger-grid class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-5">
                @foreach($admissionSteps as $idx => $step)
                    <div class="vm-card p-6 space-y-5 border-t-4 {{ $idx === 2 ? 'border-t-vm-blue' : 'border-t-vm-red' }} bg-white/95 group">
                        <div class="vm-icon-badge {{ $idx === 2 ? 'vm-icon-blue' : ($step['color'] ?? 'vm-icon-red') }} font-mono font-black text-base">
                            {{ $step['number'] ?? sprintf('%02d', $idx + 1) }}
                        </div>
                        <div class="space-y-2">
                            <p class="text-[10px] font-black uppercase tracking-widest {{ $idx === 2 ? 'text-vm-blue' : 'text-vm-red' }}">Paso {{ sprintf('%02d', $idx + 1) }}</p>
                            <h3 class="font-black text-xl text-slate-950 group-hover:text-vm-red transition-colors">{{ $step['title'] ?? '' }}</h3>
                            <p class="text-sm text-slate-600 leading-relaxed">{{ $step['desc'] ?? '' }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Requisitos y Formulario -->
    <section id="postulacion" class="admission-form-panel py-24 lg:py-32 relative overflow-hidden">
        <div class="absolute left-0 top-0 h-1 w-full bg-vm-blue-dark/40 pointer-events-none"></div>
        <div class="relative z-10 max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-12">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-start">
                <div class="lg:col-span-5 space-y-6 reveal-left">
                    <div class="vm-card p-8 space-y-6 bg-white/95 border-t-4 border-t-vm-red">
                        <div class="space-y-2">
                            <span class="vm-section-label">Documentación</span>
                            <h2 class="text-3xl font-black text-vm-red tracking-tight">Requisitos Principales</h2>
                            <p class="text-sm text-slate-600 leading-relaxed">Ten estos documentos listos para avanzar más rápido cuando nuestro equipo se comunique contigo.</p>
                        </div>
                        <ul class="space-y-3.5 text-sm text-slate-700">
                            @foreach($admissionReqs as $req)
                                @if(!empty($req))
                                    <li class="flex items-start gap-3 rounded-xl bg-vm-red-light/70 px-3.5 py-3">
                                        <div class="vm-icon-badge vm-icon-red w-6 h-6 text-xs shrink-0">✓</div>
                                        <span>{{ $req }}</span>
                                    </li>
                                @endif
                            @endforeach
                        </ul>
                    </div>

                    <div class="vm-card p-7 space-y-4 bg-white/95 border-l-4 border-l-vm-red">
                        <div class="flex items-center gap-3">
                            <div class="vm-icon-badge vm-icon-blue"><x-heroicon-o-chat-bubble-left-right class="w-5 h-5" /></div>
                            <div>
                                <p class="text-[10px] uppercase tracking-widest font-black text-vm-red">Atención directa</p>
                                <h4 class="text-lg font-black text-slate-950">¿Dudas sobre vacantes?</h4>
                            </div>
                        </div>
                        <p class="text-sm text-slate-600 leading-relaxed">Comunícate directamente con Secretaría de Admisiones para recibir orientación personalizada.</p>
                        <a href="https://wa.me/{{ $cleanPhone }}?text={{ $whatsappText }}" target="_blank" rel="noopener" class="inline-flex items-center justify-center gap-2 w-full py-3 rounded-xl bg-vm-red hover:bg-vm-red-dark text-white font-black text-xs uppercase tracking-widest transition-colors shadow-sm">
                            Contactar por WhatsApp
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-7 reveal-right">
                    <div class="vm-card p-5 sm:p-8 md:p-10 bg-white/95 border-t-4 border-t-vm-red">
                        <div class="space-y-2 mb-7">
                            <span class="vm-section-label">Postulación Online</span>
                            <h3 class="text-3xl font-black text-vm-red tracking-tight">Formulario de Postulación</h3>
                            <p class="text-sm text-slate-500">Ingresa los datos para registrar tu solicitud y recibir la confirmación.</p>
                        </div>
                        <form action="{{ route('admissions.store') }}" method="POST" data-loading class="space-y-4">
                            @csrf
                            <div class="hidden" aria-hidden="true"><input type="text" name="website" tabindex="-1" autocomplete="off"></div>
                            <div>
                                <label class="block text-xs font-black uppercase tracking-wider text-slate-700 mb-1">Nombre Completo del Postulante *</label>
                                <input type="text" name="student_full_name" value="{{ old('student_full_name') }}" required class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red bg-slate-50/70">
                                @error('student_full_name') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-xs font-black uppercase tracking-wider text-slate-700 mb-1">Nombre del Apoderado *</label>
                                <input type="text" name="parent_name" value="{{ old('parent_name') }}" required class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red bg-slate-50/70">
                                @error('parent_name') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-black uppercase tracking-wider text-slate-700 mb-1">Correo Electrónico *</label>
                                    <input type="email" name="email" value="{{ old('email') }}" required class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red bg-slate-50/70">
                                    @error('email') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label class="block text-xs font-black uppercase tracking-wider text-slate-700 mb-1">Teléfono / Celular *</label>
                                    <input type="tel" name="phone" value="{{ old('phone') }}" required class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red bg-slate-50/70">
                                    @error('phone') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-black uppercase tracking-wider text-slate-700 mb-1">Nivel al que Postula *</label>
                                <select name="education_level_id" required class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red bg-slate-50/70">
                                    <option value="">Seleccione un nivel...</option>
                                    @foreach($levels as $lvl)
                                        <option value="{{ $lvl->id }}" {{ old('education_level_id') == $lvl->id ? 'selected' : '' }}>{{ $lvl->name }} ({{ $lvl->subtitle ?? 'Nivel Escolar' }})</option>
                                    @endforeach
                                </select>
                                @error('education_level_id') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div class="pt-4">
                                <button type="submit" class="w-full py-4 rounded-xl bg-vm-red hover:bg-vm-red-dark text-white font-black text-sm uppercase tracking-widest transition-all transform hover:-translate-y-0.5 shadow-lg shadow-vm-red/30">Enviar Solicitud de Admisión</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQs -->
    <section class="admission-faq-panel py-24 lg:py-32 text-slate-900 relative overflow-hidden">
        <div class="absolute left-0 top-0 h-full w-1.5 bg-vm-red pointer-events-none"></div>
        <div class="relative z-10 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center space-y-3 mb-12 reveal">
                <span class="vm-section-label">Preguntas Frecuentes</span>
                <h2 class="text-3xl sm:text-5xl font-black text-vm-red tracking-tight">Resolvemos tus Dudas</h2>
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
                    <div class="vm-card overflow-hidden border-l-4 {{ $idx % 2 === 0 ? 'border-l-vm-red' : 'border-l-vm-blue' }}">
                        <button type="button" class="w-full p-6 text-left font-black text-slate-950 hover:bg-vm-red-light/40 flex justify-between items-center gap-4 transition-colors faq-btn">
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
