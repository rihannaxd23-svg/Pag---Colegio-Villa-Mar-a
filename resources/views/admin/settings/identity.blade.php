@extends('layouts.admin')

@section('title', 'Identidad Institucional')
@section('header', 'Identidad, Logos y Configuración Institucional')

@section('content')
<form method="POST" action="{{ route('admin.settings.identity.update') }}" enctype="multipart/form-data" class="space-y-8">
    @csrf
    @method('PUT')

    <!-- SECCIÓN 1: ASSETS DE MARCA Y LOGOS -->
    <div class="bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-8 space-y-6 shadow-xs">
        <div>
            <h3 class="text-lg font-black text-slate-900 flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-vm-red"></span>
                Escudo, Logos y Favicon
            </h3>
            <p class="text-xs text-slate-500 mt-1">Sube y previsualiza los assets oficiales. Las imágenes anteriores se reemplazan automáticamente en Storage.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Logo Navbar -->
            <div class="bg-slate-50 p-5 rounded-2xl border border-slate-200 space-y-4">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Logo Navbar / Cabecera</label>
                <div class="h-32 rounded-xl bg-white border border-slate-200 flex items-center justify-center p-2 overflow-hidden relative group shadow-2xs">
                    <img id="preview-logo-navbar" src="{{ \App\Models\SiteSetting::get('logo_navbar', 'https://placehold.co/300x150?text=Sin+Logo+Navbar') }}" alt="Logo Navbar" class="max-h-full max-w-full object-contain">
                </div>
                <input type="file" name="logo_navbar" data-preview="preview-logo-navbar" accept="image/*" class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3.5 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-vm-red file:text-white hover:file:bg-vm-red-dark file:cursor-pointer cursor-pointer">
                <p class="text-[11px] text-slate-400">Recomendado PNG/SVG con transparencia (máx. 2MB)</p>
            </div>

            <!-- Logo Footer -->
            <div class="bg-slate-50 p-5 rounded-2xl border border-slate-200 space-y-4">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Logo Footer / Pie</label>
                <div class="h-32 rounded-xl bg-slate-900 border border-slate-800 flex items-center justify-center p-2 overflow-hidden relative group shadow-2xs">
                    <img id="preview-logo-footer" src="{{ \App\Models\SiteSetting::get('logo_footer', 'https://placehold.co/300x150?text=Sin+Logo+Footer') }}" alt="Logo Footer" class="max-h-full max-w-full object-contain">
                </div>
                <input type="file" name="logo_footer" data-preview="preview-logo-footer" accept="image/*" class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3.5 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-vm-red file:text-white hover:file:bg-vm-red-dark file:cursor-pointer cursor-pointer">
                <p class="text-[11px] text-slate-400">Recomendado PNG/SVG fondo oscuro (máx. 2MB)</p>
            </div>

            <!-- Favicon -->
            <div class="bg-slate-50 p-5 rounded-2xl border border-slate-200 space-y-4">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Favicon del Navegador</label>
                <div class="h-32 rounded-xl bg-white border border-slate-200 flex items-center justify-center p-2 overflow-hidden relative group shadow-2xs">
                    <img id="preview-favicon" src="{{ \App\Models\SiteSetting::get('favicon', 'https://placehold.co/100x100?text=Favicon') }}" alt="Favicon" class="w-12 h-12 object-contain">
                </div>
                <input type="file" name="favicon" data-preview="preview-favicon" accept="image/*" class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3.5 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-vm-red file:text-white hover:file:bg-vm-red-dark file:cursor-pointer cursor-pointer">
                <p class="text-[11px] text-slate-400">Formato ICO, PNG cuadrado (64x64 px)</p>
            </div>
        </div>

        <!-- Fotografía Hero Principal -->
        <div class="bg-slate-50 p-5 rounded-2xl border border-slate-200 space-y-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Fotografía Principal del Hero (Portada Inicio)</label>
                <p class="text-[11px] text-slate-400">Imagen de bienvenida para la página de inicio (máx. 5MB).</p>
            </div>
            
            <div class="h-48 rounded-xl bg-slate-100 border border-slate-200 flex items-center justify-center overflow-hidden shadow-2xs">
                <img id="preview-hero-main" src="{{ \App\Models\SiteSetting::get('hero_main_image', 'https://placehold.co/800x400?text=Hero+Principal') }}" alt="Hero Principal" class="w-full h-full object-cover">
            </div>

            <input type="file" name="hero_main_image" data-preview="preview-hero-main" accept="image/*" class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3.5 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-vm-red file:text-white hover:file:bg-vm-red-dark file:cursor-pointer cursor-pointer">
        </div>
    </div>

    <!-- SECCIÓN 2: PANTALLA DE LOGIN / ACCESO AL PANEL -->
    <div class="bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-8 space-y-6 shadow-xs">
        <div>
            <h3 class="text-lg font-black text-slate-900 flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-vm-blue"></span>
                Pantalla de Acceso / Login del Panel
            </h3>
            <p class="text-xs text-slate-500 mt-1">Personaliza la columna izquierda y el branding de la pantalla de inicio de sesión de administradores.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Foto de Fondo del Login -->
            <div class="bg-slate-50 p-5 rounded-2xl border border-slate-200 space-y-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Foto de Fondo del Login</label>
                    <p class="text-[11px] text-slate-400">Imagen de fondo con overlay azul marino (máx. 5MB).</p>
                </div>
                
                <div class="h-44 rounded-xl bg-slate-100 border border-slate-200 flex items-center justify-center overflow-hidden shadow-2xs relative">
                    <img id="preview-login-bg" src="{{ \App\Models\SiteSetting::get('login_background', 'https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1600&q=85') }}" alt="Fondo de Login" class="w-full h-full object-cover">
                </div>

                <input type="file" name="login_background" data-preview="preview-login-bg" accept="image/*" class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3.5 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-vm-red file:text-white hover:file:bg-vm-red-dark file:cursor-pointer cursor-pointer">
            </div>

            <!-- Logo Específico del Login -->
            <div class="bg-slate-50 p-5 rounded-2xl border border-slate-200 space-y-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Logo / Escudo del Login</label>
                    <p class="text-[11px] text-slate-400">Logo superior del login (opcional, fallback al logo general).</p>
                </div>
                
                <div class="h-44 rounded-xl bg-slate-900 border border-slate-800 flex items-center justify-center p-3 overflow-hidden shadow-2xs">
                    <img id="preview-login-logo" src="{{ \App\Models\SiteSetting::get('login_logo') ?: asset('images/logo-villamaria.png') }}" alt="Logo Login" class="max-h-full max-w-full object-contain">
                </div>

                <input type="file" name="login_logo" data-preview="preview-login-logo" accept="image/*" class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3.5 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-vm-red file:text-white hover:file:bg-vm-red-dark file:cursor-pointer cursor-pointer">
            </div>
        </div>

        <!-- Textos del Login -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 pt-2 border-t border-slate-100">
            <!-- Badge Superior -->
            <div class="space-y-1.5">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Badge Superior</label>
                <input type="text" name="login_badge_text" value="{{ old('login_badge_text', $settings['login_badge_text']->value ?? 'Portal de Gestión Institucional') }}" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all">
                <p class="text-[11px] text-slate-400">Etiqueta pequeña con pulso en la cabecera del panel izquierdo.</p>
            </div>

            <!-- Línea de Copyright -->
            <div class="space-y-1.5">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Texto de Copyright (Pie Izquierdo)</label>
                <input type="text" name="login_copyright_text" value="{{ old('login_copyright_text', $settings['login_copyright_text']->value ?? 'Colegio Villa María • Paramonga, Perú') }}" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all">
                <p class="text-[11px] text-slate-400">Aparecerá después de "© {{ date('Y') }}".</p>
            </div>

            <!-- Título Principal -->
            <div class="space-y-1.5 sm:col-span-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Título Principal (Soporta salto de línea)</label>
                <textarea name="login_title" rows="2" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all">{{ old('login_title', $settings['login_title']->value ?? "Panel de\nAdministración") }}</textarea>
                <p class="text-[11px] text-slate-400">Título de bienvenida en tamaño grande. Puedes presionar Enter para dividirlo en dos líneas.</p>
            </div>

            <!-- Descripción -->
            <div class="space-y-1.5 sm:col-span-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Descripción Institucional</label>
                <textarea name="login_description" rows="2" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all">{{ old('login_description', $settings['login_description']->value ?? 'Gestiona y administra la información de nuestra comunidad educativa con seguridad, confidencialidad y eficiencia.') }}</textarea>
                <p class="text-[11px] text-slate-400">Párrafo explicativo bajo el título principal.</p>
            </div>
        </div>
    </div>

    <!-- SECCIÓN 2: INFORMACIÓN GENERAL Y CONTACTO -->
    <div class="bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-8 space-y-6 shadow-xs">
        <div>
            <h3 class="text-lg font-black text-slate-900 flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-vm-red"></span>
                Datos Institucionales y Contacto
            </h3>
            <p class="text-xs text-slate-500 mt-1">Estos datos se reflejan automáticamente en el navbar, footer y páginas de contacto.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <!-- Nombre -->
            <div class="space-y-1.5 sm:col-span-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Nombre Oficial del Colegio</label>
                <input type="text" name="school_name" value="{{ old('school_name', $settings['school_name']->value ?? 'Colegio Villa María') }}" required class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all">
            </div>

            <!-- Lema -->
            <div class="space-y-1.5 sm:col-span-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Lema Institucional</label>
                <input type="text" name="school_motto" value="{{ old('school_motto', $settings['school_motto']->value ?? '') }}" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all">
            </div>

            <!-- Teléfono Principal -->
            <div class="space-y-1.5">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Teléfono Principal</label>
                <input type="text" name="school_phone" value="{{ old('school_phone', $settings['school_phone']->value ?? '') }}" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all">
            </div>

            <!-- Teléfono Secundario / WhatsApp -->
            <div class="space-y-1.5">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">WhatsApp / Móvil</label>
                <input type="text" name="school_phone_secondary" value="{{ old('school_phone_secondary', $settings['school_phone_secondary']->value ?? '') }}" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all">
            </div>

            <!-- Correo Contacto -->
            <div class="space-y-1.5">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Correo Electrónico Principal</label>
                <input type="email" name="school_email" value="{{ old('school_email', $settings['school_email']->value ?? '') }}" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all">
            </div>

            <!-- Correo Admisiones -->
            <div class="space-y-1.5">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Correo de Admisiones</label>
                <input type="email" name="admissions_email" value="{{ old('admissions_email', $settings['admissions_email']->value ?? '') }}" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all">
            </div>

            <!-- Dirección -->
            <div class="space-y-1.5">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Dirección Principal</label>
                <input type="text" name="school_address" value="{{ old('school_address', $settings['school_address']->value ?? '') }}" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all">
            </div>

            <!-- Horario de Atención -->
            <div class="space-y-1.5">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Horario de Atención</label>
                <input type="text" name="office_hours" value="{{ old('office_hours', $settings['office_hours']->value ?? '') }}" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all">
            </div>

            <!-- Resumen Histórico -->
            <div class="space-y-1.5 sm:col-span-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Resumen Histórico / Misión</label>
                <textarea name="school_history_summary" rows="3" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all">{{ old('school_history_summary', $settings['school_history_summary']->value ?? '') }}</textarea>
            </div>
        </div>
    </div>

    <!-- SECCIÓN 3: REDES SOCIALES -->
    <div class="bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-8 space-y-6 shadow-xs">
        <div>
            <h3 class="text-lg font-black text-slate-900 flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                Redes Sociales Oficiales
            </h3>
            <p class="text-xs text-slate-500 mt-1">Enlaces a las cuentas institucionales.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div class="space-y-1.5">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">URL Facebook</label>
                <input type="url" name="facebook_url" value="{{ old('facebook_url', $settings['facebook_url']->value ?? '') }}" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all" placeholder="https://facebook.com/colegiovillamaria">
            </div>
            <div class="space-y-1.5">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">URL Instagram</label>
                <input type="url" name="instagram_url" value="{{ old('instagram_url', $settings['instagram_url']->value ?? '') }}" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all" placeholder="https://instagram.com/colegiovillamaria">
            </div>
            <div class="space-y-1.5">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">URL YouTube</label>
                <input type="url" name="youtube_url" value="{{ old('youtube_url', $settings['youtube_url']->value ?? '') }}" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all" placeholder="https://youtube.com/@colegiovillamaria">
            </div>
            <div class="space-y-1.5">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">URL LinkedIn</label>
                <input type="url" name="linkedin_url" value="{{ old('linkedin_url', $settings['linkedin_url']->value ?? '') }}" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all" placeholder="https://linkedin.com/school/colegiovillamaria">
            </div>
        </div>
    </div>

    <!-- Botón Guardar -->
    <div class="flex justify-end pt-4">
        <button type="submit" class="py-3 px-8 rounded-xl bg-vm-red hover:bg-vm-red-dark text-white font-bold text-sm tracking-wide shadow-md hover:shadow-lg shadow-vm-red/20 transition-all duration-200 cursor-pointer flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            <span>Guardar y Aplicar Cambios</span>
        </button>
    </div>
</form>
@endsection