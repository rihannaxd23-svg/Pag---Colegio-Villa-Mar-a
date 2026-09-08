@extends('layouts.admin')

@section('title', 'Configuración de Header y Menú')
@section('header', 'Configuración del Header y Menú de Navegación')

@section('content')
<form method="POST" action="{{ route('admin.settings.navbar.update') }}" id="navbar-form" class="space-y-8">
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

    <!-- SECCIÓN 1: BARRA SUPERIOR (TOPBAR) -->
    <div class="bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-8 space-y-6 shadow-xs">
        <div>
            <h3 class="text-lg font-black text-slate-900 flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-vm-blue"></span>
                Barra Superior (Topbar de Contacto y Sedes)
            </h3>
            <p class="text-xs text-slate-500 mt-1">Configura los textos informativos y correos que aparecen en la barra más alta del portal.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="space-y-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Ubicación / Sede 1</label>
                <input type="text" name="navbar_topbar_location" value="{{ old('navbar_topbar_location', $settings['navbar_topbar_location']->value ?? 'Sede Principal') }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-vm-blue bg-slate-50/50" placeholder="Ej: Sede Principal">
            </div>

            <div class="space-y-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Ubicación / Sede 2</label>
                <input type="text" name="navbar_topbar_location_badge" value="{{ old('navbar_topbar_location_badge', $settings['navbar_topbar_location_badge']->value ?? 'Sede Campestre') }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-vm-blue bg-slate-50/50" placeholder="Ej: Sede Campestre">
            </div>

            <div class="space-y-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Correo Electrónico Superior</label>
                <input type="email" name="navbar_topbar_email" value="{{ old('navbar_topbar_email', $settings['navbar_topbar_email']->value ?? 'contacto@colegiovillamaria.edu.pe') }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-vm-blue bg-slate-50/50" placeholder="Ej: contacto@colegiovillamaria.edu.pe">
            </div>
        </div>
    </div>

    <!-- SECCIÓN 2: BOTONES Y BADGES DESTACADOS -->
    <div class="bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-8 space-y-6 shadow-xs">
        <div>
            <h3 class="text-lg font-black text-slate-900 flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-vm-red"></span>
                Llamados a la Acción en Cabecera (Badge y Botón Principal)
            </h3>
            <p class="text-xs text-slate-500 mt-1">Personaliza el anuncio destacado y el botón de acción principal de la cabecera.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="p-5 rounded-xl bg-slate-50/70 border border-slate-200/70 space-y-4">
                <h4 class="text-xs font-black text-slate-800 uppercase tracking-wider flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                    Badge Destacado Superior
                </h4>
                <div class="space-y-2">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Texto del Badge</label>
                    <input type="text" name="navbar_badge_text" value="{{ old('navbar_badge_text', $settings['navbar_badge_text']->value ?? 'Admisión 2026 Abierta') }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-amber-500 bg-white" placeholder="Ej: Admisión 2026 Abierta">
                </div>
                <div class="space-y-2">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Enlace del Badge</label>
                    <input type="text" name="navbar_badge_url" value="{{ old('navbar_badge_url', $settings['navbar_badge_url']->value ?? '/admision') }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-amber-500 bg-white" placeholder="Ej: /admision">
                </div>
            </div>

            <div class="p-5 rounded-xl bg-slate-50/70 border border-slate-200/70 space-y-4">
                <h4 class="text-xs font-black text-slate-800 uppercase tracking-wider flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-vm-red"></span>
                    Botón de Acción de Cabecera (CTA)
                </h4>
                <div class="space-y-2">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Texto del Botón</label>
                    <input type="text" name="navbar_cta_text" value="{{ old('navbar_cta_text', $settings['navbar_cta_text']->value ?? 'Admisión 2026') }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red bg-white" placeholder="Ej: Admisión 2026">
                </div>
                <div class="space-y-2">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Enlace del Botón</label>
                    <input type="text" name="navbar_cta_url" value="{{ old('navbar_cta_url', $settings['navbar_cta_url']->value ?? '/admision') }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red bg-white" placeholder="Ej: /admision">
                </div>
            </div>
        </div>
    </div>

    <!-- SECCIÓN 3: MENÚ DE NAVEGACIÓN PRINCIPAL -->
    <div class="bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-8 space-y-6 shadow-xs">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h3 class="text-lg font-black text-slate-900 flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-vm-blue"></span>
                    Menú de Navegación Principal
                </h3>
                <p class="text-xs text-slate-500 mt-1">Administra los enlaces visibles en la barra de navegación del sitio web.</p>
            </div>
            <button type="button" onclick="addMenuItem()" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-vm-blue text-white text-xs font-bold hover:bg-blue-800 transition-colors shadow-xs cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>Añadir Enlace</span>
            </button>
        </div>

        <input type="hidden" name="navbar_menu_items" id="input_navbar_menu_items">
        <div id="navbar-menu-container" class="space-y-3 pt-2">
            <!-- Cargado dinámicamente con JavaScript -->
        </div>
    </div>

    <!-- BOTONES DE ACCIÓN -->
    <div class="flex items-center justify-end gap-4 pt-4">
        <a href="{{ route('admin.dashboard') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 text-slate-600 text-sm font-semibold hover:bg-slate-50 transition-colors">
            Cancelar
        </a>
        <button type="submit" class="px-8 py-3 rounded-xl bg-vm-red hover:bg-vm-red-dark text-white text-sm font-black uppercase tracking-wider transition-all shadow-md cursor-pointer">
            Guardar Header y Menú
        </button>
    </div>
</form>

@php
    $rawMenuItems = $settings['navbar_menu_items']->value ?? null;
    if (is_string($rawMenuItems)) {
        $rawMenuItems = json_decode($rawMenuItems, true);
    }
    if (!is_array($rawMenuItems) || empty($rawMenuItems)) {
        $rawMenuItems = [
            ['title' => 'Inicio', 'url' => '/', 'is_active' => true, 'order' => 1],
            ['title' => 'Conócenos', 'url' => '/conocenos', 'is_active' => true, 'order' => 2],
            ['title' => 'Niveles', 'url' => '/niveles', 'is_active' => true, 'order' => 3],
            ['title' => 'Talleres & Deportes', 'url' => '/talleres', 'is_active' => true, 'order' => 4],
            ['title' => 'Academia', 'url' => '/academia', 'is_active' => true, 'order' => 5],
            ['title' => 'Noticias', 'url' => '/noticias', 'is_active' => true, 'order' => 6],
            ['title' => 'Admisión', 'url' => '/admision', 'is_active' => true, 'order' => 7],
            ['title' => 'Contacto', 'url' => '/contacto', 'is_active' => true, 'order' => 8],
        ];
    }
@endphp
@push('scripts')
<script>
    let menuItems = @json($rawMenuItems);

    function renderMenuItems() {
        const container = document.getElementById('navbar-menu-container');
        container.innerHTML = '';

        if (!menuItems || menuItems.length === 0) {
            container.innerHTML = '<p class="text-sm text-slate-400 italic py-4 text-center">No hay enlaces configurados en el menú.</p>';
            return;
        }

        menuItems.forEach((item, index) => {
            const row = document.createElement('div');
            row.className = 'flex flex-col sm:flex-row items-stretch sm:items-center gap-3 p-3.5 rounded-xl border border-slate-200 bg-slate-50/50 hover:bg-slate-50 transition-all';

            const activeChecked = item.is_active !== false ? 'checked' : '';

            row.innerHTML = `
                <div class="flex items-center gap-2 shrink-0">
                    <span class="w-6 h-6 rounded-full bg-slate-200 text-slate-600 text-xs font-mono font-bold flex items-center justify-center">${index + 1}</span>
                    <button type="button" onclick="moveItem(${index}, -1)" ${index === 0 ? 'disabled' : ''} class="p-1 text-slate-400 hover:text-slate-700 disabled:opacity-30 cursor-pointer" title="Subir">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/></svg>
                    </button>
                    <button type="button" onclick="moveItem(${index}, 1)" ${index === menuItems.length - 1 ? 'disabled' : ''} class="p-1 text-slate-400 hover:text-slate-700 disabled:opacity-30 cursor-pointer" title="Bajar">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                </div>
                <div class="flex-1 grid grid-cols-1 sm:grid-cols-2 gap-2">
                    <input type="text" placeholder="Título del Menú (ej: Admisión)" value="${escapeHtml(item.title || '')}" onchange="updateItem(${index}, 'title', this.value)" class="w-full px-3 py-1.5 rounded-lg border border-slate-200 text-xs bg-white focus:ring-2 focus:ring-vm-blue focus:outline-none font-medium">
                    <input type="text" placeholder="URL (ej: /admision)" value="${escapeHtml(item.url || '')}" onchange="updateItem(${index}, 'url', this.value)" class="w-full px-3 py-1.5 rounded-lg border border-slate-200 text-xs bg-white focus:ring-2 focus:ring-vm-blue focus:outline-none font-mono">
                </div>
                <div class="flex items-center justify-between sm:justify-end gap-3 shrink-0 pt-2 sm:pt-0">
                    <label class="flex items-center gap-1.5 text-xs text-slate-600 font-semibold cursor-pointer">
                        <input type="checkbox" ${activeChecked} onchange="updateItem(${index}, 'is_active', this.checked)" class="rounded text-vm-blue focus:ring-vm-blue">
                        <span>Visible</span>
                    </label>
                    <button type="button" onclick="removeItem(${index})" class="p-1.5 text-red-500 hover:text-red-700 hover:bg-red-50 rounded-lg transition-colors cursor-pointer" title="Eliminar">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    </button>
                </div>
            `;
            container.appendChild(row);
        });

        syncJson();
    }

    function addMenuItem() {
        menuItems.push({
            title: 'Nuevo Enlace',
            url: '/',
            is_active: true,
            order: menuItems.length + 1
        });
        renderMenuItems();
    }

    function removeItem(index) {
        if (confirm('¿Eliminar este enlace del menú?')) {
            menuItems.splice(index, 1);
            renderMenuItems();
        }
    }

    function moveItem(index, direction) {
        const targetIndex = index + direction;
        if (targetIndex < 0 || targetIndex >= menuItems.length) return;
        const temp = menuItems[index];
        menuItems[index] = menuItems[targetIndex];
        menuItems[targetIndex] = temp;
        renderMenuItems();
    }

    function updateItem(index, field, value) {
        menuItems[index][field] = value;
        syncJson();
    }

    function syncJson() {
        document.getElementById('input_navbar_menu_items').value = JSON.stringify(menuItems);
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    document.getElementById('navbar-form').addEventListener('submit', function () {
        syncJson();
    });

    document.addEventListener('DOMContentLoaded', renderMenuItems);
</script>
@endpush
@endsection