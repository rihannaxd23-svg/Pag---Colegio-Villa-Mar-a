@extends('layouts.admin')

@section('title', 'Configuración de Contacto y Redes')
@section('header', 'Canales de Contacto y Redes Sociales')

@section('content')
<form method="POST" action="{{ route('admin.settings.contact.update') }}" enctype="multipart/form-data" class="space-y-8">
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

    <!-- SECCIÓN 0: BANNER DE CABECERA DE CONTACTO -->
    <div class="bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-8 space-y-6 shadow-xs">
        <div>
            <h3 class="text-lg font-black text-slate-900 flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-vm-blue"></span>
                Fotografía de Portada / Banner de Contacto
            </h3>
            <p class="text-xs text-slate-500 mt-1">Imagen fotográfica que se mostrará en el encabezado superior de la página de Contacto.</p>
        </div>

        <div class="space-y-2">
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Imagen de Cabecera (Banner de Fondo)</label>
            <div class="flex items-center gap-4">
                @php
                    $currentBanner = $settings['banner_contact']->value ?? null;
                    $currentBannerUrl = $currentBanner ? (str_starts_with($currentBanner, 'http') ? $currentBanner : asset('storage/' . $currentBanner)) : 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1920&q=80';
                @endphp
                <img id="preview-banner-contact" src="{{ $currentBannerUrl }}" alt="Banner Contacto" class="w-32 h-20 object-cover rounded-xl border border-slate-200 shadow-xs">
                <div class="flex-grow space-y-1">
                    <input type="file" name="banner_contact" data-preview="preview-banner-contact" accept="image/*" class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3.5 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-vm-blue file:text-white hover:file:bg-vm-blue-dark file:cursor-pointer cursor-pointer">
                    <p class="text-[11px] text-slate-400">Recomendado: 1920x600px en JPG, WEBP o PNG. También administrable desde Galería Multimedia (módulo Contacto).</p>
                </div>
            </div>
        </div>
    </div>

    <!-- SECCIÓN 1: CANALES PRINCIPALES DE ATENCIÓN -->
    <div class="bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-8 space-y-6 shadow-xs">
        <div>
            <h3 class="text-lg font-black text-slate-900 flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-vm-blue"></span>
                Información de Contacto Institucional
            </h3>
            <p class="text-xs text-slate-500 mt-1">Estos datos alimentan los formularios de contacto, tarjetas de atención y datos de cabecera.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Teléfono Principal</label>
                <input type="text" name="school_phone" value="{{ old('school_phone', $settings['school_phone']->value ?? '(01) 555-0199') }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-vm-blue bg-slate-50/50" placeholder="Ej: (01) 555-0199">
            </div>

            <div class="space-y-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Teléfono Secundario / WhatsApp</label>
                <input type="text" name="school_phone_secondary" value="{{ old('school_phone_secondary', $settings['school_phone_secondary']->value ?? '+51 999 888 777') }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-vm-blue bg-slate-50/50" placeholder="Ej: +51 999 888 777">
            </div>

            <div class="space-y-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Correo de Contacto General</label>
                <input type="email" name="school_email" value="{{ old('school_email', $settings['school_email']->value ?? 'contacto@colegiovillamaria.edu.pe') }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-vm-blue bg-slate-50/50" placeholder="Ej: contacto@colegiovillamaria.edu.pe">
            </div>

            <div class="space-y-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Correo de Admisiones</label>
                <input type="email" name="admissions_email" value="{{ old('admissions_email', $settings['admissions_email']->value ?? 'admisiones@colegiovillamaria.edu.pe') }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-vm-blue bg-slate-50/50" placeholder="Ej: admisiones@colegiovillamaria.edu.pe">
            </div>

            <div class="md:col-span-2 space-y-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Dirección Principal</label>
                <input type="text" name="school_address" value="{{ old('school_address', $settings['school_address']->value ?? 'Av. Principal Villa María 123, Lima - Perú') }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-vm-blue bg-slate-50/50" placeholder="Ej: Av. Principal Villa María 123, Paramonga">
            </div>

            <div class="md:col-span-2 space-y-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Horario de Atención al Público</label>
                <input type="text" name="office_hours" value="{{ old('office_hours', $settings['office_hours']->value ?? 'Lunes a Viernes de 7:30 a.m. a 4:30 p.m.') }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-vm-blue bg-slate-50/50" placeholder="Ej: Lunes a Viernes de 7:30 a.m. a 4:30 p.m.">
            </div>
        </div>
    </div>

    <!-- SECCIÓN 2: REDES SOCIALES OFICIALES -->
    <div class="bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-8 space-y-6 shadow-xs">
        <div>
            <h3 class="text-lg font-black text-slate-900 flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-vm-red"></span>
                Redes Sociales Oficiales y Canales Digitales
            </h3>
            <p class="text-xs text-slate-500 mt-1">Configura los enlaces directos y activa o desactiva la visibilidad de cada plataforma en todo el sitio.</p>
        </div>

        <div class="space-y-4">
            <!-- Facebook -->
            <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/50 flex flex-col sm:flex-row items-stretch sm:items-center gap-4">
                <div class="w-32 shrink-0 flex items-center gap-2 font-bold text-xs text-slate-800 uppercase">
                    <span class="w-2.5 h-2.5 rounded-full bg-blue-600"></span>
                    Facebook
                </div>
                <div class="flex-1">
                    <input type="url" name="facebook_url" value="{{ old('facebook_url', $settings['facebook_url']->value ?? 'https://facebook.com/colegiovillamaria') }}" class="w-full px-3 py-2 rounded-lg border border-slate-200 text-xs bg-white focus:ring-2 focus:ring-vm-blue focus:outline-none" placeholder="https://facebook.com/...">
                </div>
                <label class="shrink-0 flex items-center gap-2 text-xs font-semibold text-slate-700 cursor-pointer">
                    <input type="checkbox" name="facebook_active" value="1" {{ old('facebook_active', $settings['facebook_active']->value ?? '1') == '1' ? 'checked' : '' }} class="rounded text-vm-blue focus:ring-vm-blue">
                    <span>Activo</span>
                </label>
            </div>

            <!-- Instagram -->
            <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/50 flex flex-col sm:flex-row items-stretch sm:items-center gap-4">
                <div class="w-32 shrink-0 flex items-center gap-2 font-bold text-xs text-slate-800 uppercase">
                    <span class="w-2.5 h-2.5 rounded-full bg-pink-600"></span>
                    Instagram
                </div>
                <div class="flex-1">
                    <input type="url" name="instagram_url" value="{{ old('instagram_url', $settings['instagram_url']->value ?? 'https://instagram.com/colegiovillamaria') }}" class="w-full px-3 py-2 rounded-lg border border-slate-200 text-xs bg-white focus:ring-2 focus:ring-vm-blue focus:outline-none" placeholder="https://instagram.com/...">
                </div>
                <label class="shrink-0 flex items-center gap-2 text-xs font-semibold text-slate-700 cursor-pointer">
                    <input type="checkbox" name="instagram_active" value="1" {{ old('instagram_active', $settings['instagram_active']->value ?? '1') == '1' ? 'checked' : '' }} class="rounded text-vm-blue focus:ring-vm-blue">
                    <span>Activo</span>
                </label>
            </div>

            <!-- YouTube -->
            <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/50 flex flex-col sm:flex-row items-stretch sm:items-center gap-4">
                <div class="w-32 shrink-0 flex items-center gap-2 font-bold text-xs text-slate-800 uppercase">
                    <span class="w-2.5 h-2.5 rounded-full bg-red-600"></span>
                    YouTube
                </div>
                <div class="flex-1">
                    <input type="url" name="youtube_url" value="{{ old('youtube_url', $settings['youtube_url']->value ?? 'https://youtube.com/@colegiovillamaria') }}" class="w-full px-3 py-2 rounded-lg border border-slate-200 text-xs bg-white focus:ring-2 focus:ring-vm-blue focus:outline-none" placeholder="https://youtube.com/...">
                </div>
                <label class="shrink-0 flex items-center gap-2 text-xs font-semibold text-slate-700 cursor-pointer">
                    <input type="checkbox" name="youtube_active" value="1" {{ old('youtube_active', $settings['youtube_active']->value ?? '1') == '1' ? 'checked' : '' }} class="rounded text-vm-blue focus:ring-vm-blue">
                    <span>Activo</span>
                </label>
            </div>

            <!-- TikTok -->
            <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/50 flex flex-col sm:flex-row items-stretch sm:items-center gap-4">
                <div class="w-32 shrink-0 flex items-center gap-2 font-bold text-xs text-slate-800 uppercase">
                    <span class="w-2.5 h-2.5 rounded-full bg-slate-900"></span>
                    TikTok
                </div>
                <div class="flex-1">
                    <input type="url" name="tiktok_url" value="{{ old('tiktok_url', $settings['tiktok_url']->value ?? 'https://tiktok.com/@colegiovillamaria') }}" class="w-full px-3 py-2 rounded-lg border border-slate-200 text-xs bg-white focus:ring-2 focus:ring-vm-blue focus:outline-none" placeholder="https://tiktok.com/@...">
                </div>
                <label class="shrink-0 flex items-center gap-2 text-xs font-semibold text-slate-700 cursor-pointer">
                    <input type="checkbox" name="tiktok_active" value="1" {{ old('tiktok_active', $settings['tiktok_active']->value ?? '1') == '1' ? 'checked' : '' }} class="rounded text-vm-blue focus:ring-vm-blue">
                    <span>Activo</span>
                </label>
            </div>

            <!-- WhatsApp Directo -->
            <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/50 flex flex-col sm:flex-row items-stretch sm:items-center gap-4">
                <div class="w-32 shrink-0 flex items-center gap-2 font-bold text-xs text-slate-800 uppercase">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                    WhatsApp Link
                </div>
                <div class="flex-1">
                    <input type="text" name="whatsapp_url" value="{{ old('whatsapp_url', $settings['whatsapp_url']->value ?? 'https://wa.me/51999888777') }}" class="w-full px-3 py-2 rounded-lg border border-slate-200 text-xs bg-white focus:ring-2 focus:ring-vm-blue focus:outline-none" placeholder="https://wa.me/51999888777">
                </div>
                <label class="shrink-0 flex items-center gap-2 text-xs font-semibold text-slate-700 cursor-pointer">
                    <input type="checkbox" name="whatsapp_active" value="1" {{ old('whatsapp_active', $settings['whatsapp_active']->value ?? '1') == '1' ? 'checked' : '' }} class="rounded text-vm-blue focus:ring-vm-blue">
                    <span>Activo</span>
                </label>
            </div>
        </div>
    </div>

    <!-- BOTONES DE ACCIÓN -->
    <div class="flex items-center justify-end gap-4 pt-4">
        <a href="{{ route('admin.dashboard') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 text-slate-600 text-sm font-semibold hover:bg-slate-50 transition-colors">
            Cancelar
        </a>
        <button type="submit" class="px-8 py-3 rounded-xl bg-vm-red hover:bg-vm-red-dark text-white text-sm font-black uppercase tracking-wider transition-all shadow-md cursor-pointer">
            Guardar Canales y Redes
        </button>
    </div>
</form>
@endsection