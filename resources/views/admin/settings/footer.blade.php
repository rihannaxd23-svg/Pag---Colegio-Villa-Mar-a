@extends('layouts.admin')

@section('title', 'Configuración de Pie de Página')
@section('header', 'Configuración del Pie de Página (Footer)')

@section('content')
<form method="POST" action="{{ route('admin.settings.footer.update') }}" id="footer-form" class="space-y-8">
    @csrf
    @method('PUT')

    <!-- SECCIÓN 1: IDENTIDAD DEL FOOTER -->
    <div class="bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-8 space-y-6 shadow-xs">
        <div>
            <h3 class="text-lg font-black text-slate-900 flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-vm-red"></span>
                Identidad y Presentación del Footer
            </h3>
            <p class="text-xs text-slate-500 mt-1">Personaliza los textos del bloque institucional que aparece en la primera columna del pie de página.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Lema Institucional (Tagline)</label>
                <input type="text" name="footer_tagline" value="{{ old('footer_tagline', $settings['footer_tagline']->value ?? 'Tradición, Fe y Futuro') }}" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red bg-slate-50/50" placeholder="Ej: Tradición, Fe y Futuro">
            </div>

            <div class="space-y-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Resolución Directoral</label>
                <input type="text" name="footer_resolution" value="{{ old('footer_resolution', $settings['footer_resolution']->value ?? 'R.D. N° 01245-ED') }}" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red bg-slate-50/50" placeholder="Ej: R.D. N° 01245-ED">
            </div>

            <div class="md:col-span-2 space-y-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Descripción Institucional</label>
                <textarea name="footer_description" rows="3" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red bg-slate-50/50" placeholder="Descripción breve del colegio...">{{ old('footer_description', $settings['footer_description']->value ?? 'Institución educativa líder en formación integral, bilingüe y tecnológica. Formamos líderes con valores cristianos y excelencia académica desde 1965.') }}</textarea>
            </div>

            <div class="space-y-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Ciudad / Ubicación</label>
                <input type="text" name="footer_location" value="{{ old('footer_location', $settings['footer_location']->value ?? 'Paramonga • Lima') }}" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red bg-slate-50/50" placeholder="Ej: Paramonga • Lima">
            </div>
        </div>
    </div>

    <!-- SECCIÓN 2: COLUMNAS DE ENLACES (INSTITUCIÓN & VIDA ESCOLAR) -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Columna 1: Institución -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-8 space-y-5 shadow-xs">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-black text-slate-900 flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-vm-blue"></span>
                        Columna 1: Enlaces
                    </h3>
                    <p class="text-xs text-slate-500 mt-0.5">Agrega, edita o elimina los enlaces de la columna.</p>
                </div>
                <button type="button" onclick="addLink('col1')" class="px-3 py-1.5 rounded-lg bg-vm-blue text-white text-xs font-bold hover:bg-blue-800 transition-colors shadow-2xs cursor-pointer">
                    + Añadir Enlace
                </button>
            </div>

            <div class="space-y-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Título de la Columna</label>
                <input type="text" name="footer_col1_title" value="{{ old('footer_col1_title', $settings['footer_col1_title']->value ?? 'Institución') }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-vm-blue bg-slate-50/50">
            </div>

            <input type="hidden" name="footer_col1_links" id="input_footer_col1_links">
            <div id="container-col1" class="space-y-3 pt-2">
                <!-- Se pobla dinámicamente con JavaScript -->
            </div>
        </div>

        <!-- Columna 2: Vida Escolar -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-8 space-y-5 shadow-xs">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-black text-slate-900 flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-vm-red"></span>
                        Columna 2: Enlaces
                    </h3>
                    <p class="text-xs text-slate-500 mt-0.5">Agrega, edita o elimina los enlaces de la columna.</p>
                </div>
                <button type="button" onclick="addLink('col2')" class="px-3 py-1.5 rounded-lg bg-vm-red text-white text-xs font-bold hover:bg-vm-red-dark transition-colors shadow-2xs cursor-pointer">
                    + Añadir Enlace
                </button>
            </div>

            <div class="space-y-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Título de la Columna</label>
                <input type="text" name="footer_col2_title" value="{{ old('footer_col2_title', $settings['footer_col2_title']->value ?? 'Vida Escolar') }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red bg-slate-50/50">
            </div>

            <input type="hidden" name="footer_col2_links" id="input_footer_col2_links">
            <div id="container-col2" class="space-y-3 pt-2">
                <!-- Se pobla dinámicamente con JavaScript -->
            </div>
        </div>
    </div>

    <!-- SECCIÓN 3: COLUMNA 3 (CANALES DE ATENCIÓN) -->
    <div class="bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-8 space-y-6 shadow-xs">
        <div>
            <h3 class="text-lg font-black text-slate-900 flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-600"></span>
                Columna 3: Canales de Atención
            </h3>
            <p class="text-xs text-slate-500 mt-1">Configura la información de contacto mostrada en la cuarta columna del pie de página.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Título de la Columna</label>
                <input type="text" name="footer_col3_title" value="{{ old('footer_col3_title', $settings['footer_col3_title']->value ?? 'Atención') }}" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-slate-50/50">
            </div>

            <div class="space-y-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Dirección Mostrada</label>
                <input type="text" name="footer_col3_address" value="{{ old('footer_col3_address', $settings['footer_col3_address']->value ?? 'Av. Principal Villa María 123, Paramonga') }}" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-slate-50/50">
            </div>

            <div class="space-y-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Teléfonos de Contacto</label>
                <input type="text" name="footer_col3_phone" value="{{ old('footer_col3_phone', $settings['footer_col3_phone']->value ?? '(01) 555-0199 / 987 654 321') }}" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-slate-50/50">
            </div>

            <div class="space-y-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Correo Electrónico</label>
                <input type="email" name="footer_col3_email" value="{{ old('footer_col3_email', $settings['footer_col3_email']->value ?? 'contacto@colegiovillamaria.edu.pe') }}" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-slate-50/50">
            </div>

            <div class="space-y-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Texto del Enlace / Botón</label>
                <input type="text" name="footer_col3_btn_text" value="{{ old('footer_col3_btn_text', $settings['footer_col3_btn_text']->value ?? 'Ver todas nuestras sedes & mapa') }}" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-slate-50/50">
            </div>

            <div class="space-y-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">URL del Enlace / Botón</label>
                <input type="text" name="footer_col3_btn_url" value="{{ old('footer_col3_btn_url', $settings['footer_col3_btn_url']->value ?? '/contacto') }}" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-slate-50/50">
            </div>

            <div class="md:col-span-2 flex items-center gap-3 pt-2">
                <input type="checkbox" name="footer_col3_show_btn" value="1" id="footer_col3_show_btn" {{ (old('footer_col3_show_btn', $settings['footer_col3_show_btn']->value ?? '1') == '1') ? 'checked' : '' }} class="w-4 h-4 rounded text-vm-red focus:ring-vm-red">
                <label for="footer_col3_show_btn" class="text-xs font-bold text-slate-700 cursor-pointer">Mostrar enlace a mapa y sedes en la columna</label>
            </div>
        </div>
    </div>

    <!-- SECCIÓN 4: REDES SOCIALES (ENLACE Y VISIBILIDAD) -->
    <div class="bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-8 space-y-6 shadow-xs">
        <div>
            <h3 class="text-lg font-black text-slate-900 flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-violet-600"></span>
                Redes Sociales Oficiales
            </h3>
            <p class="text-xs text-slate-500 mt-1">Configura la URL de cada red y activa o desactiva su visibilidad en el sitio web.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Facebook -->
            <div class="bg-slate-50/80 p-4 rounded-xl border border-slate-200 space-y-2">
                <div class="flex items-center justify-between">
                    <label class="text-xs font-bold text-slate-800 uppercase tracking-wider flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-blue-600"></span> Facebook
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer text-xs font-semibold text-slate-600">
                        <input type="checkbox" name="facebook_active" value="1" {{ (old('facebook_active', $settings['facebook_active']->value ?? '1') == '1') ? 'checked' : '' }} class="w-4 h-4 rounded text-blue-600">
                        Activo
                    </label>
                </div>
                <input type="text" name="facebook_url" value="{{ old('facebook_url', $settings['facebook_url']->value ?? 'https://facebook.com/colegiovillamaria') }}" class="w-full px-3.5 py-2 rounded-lg border border-slate-200 text-xs focus:ring-2 focus:ring-blue-600 bg-white" placeholder="https://facebook.com/...">
            </div>

            <!-- Instagram -->
            <div class="bg-slate-50/80 p-4 rounded-xl border border-slate-200 space-y-2">
                <div class="flex items-center justify-between">
                    <label class="text-xs font-bold text-slate-800 uppercase tracking-wider flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-pink-600"></span> Instagram
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer text-xs font-semibold text-slate-600">
                        <input type="checkbox" name="instagram_active" value="1" {{ (old('instagram_active', $settings['instagram_active']->value ?? '1') == '1') ? 'checked' : '' }} class="w-4 h-4 rounded text-pink-600">
                        Activo
                    </label>
                </div>
                <input type="text" name="instagram_url" value="{{ old('instagram_url', $settings['instagram_url']->value ?? 'https://instagram.com/colegiovillamaria') }}" class="w-full px-3.5 py-2 rounded-lg border border-slate-200 text-xs focus:ring-2 focus:ring-pink-600 bg-white" placeholder="https://instagram.com/...">
            </div>

            <!-- TikTok -->
            <div class="bg-slate-50/80 p-4 rounded-xl border border-slate-200 space-y-2">
                <div class="flex items-center justify-between">
                    <label class="text-xs font-bold text-slate-800 uppercase tracking-wider flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-slate-900"></span> TikTok
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer text-xs font-semibold text-slate-600">
                        <input type="checkbox" name="tiktok_active" value="1" {{ (old('tiktok_active', $settings['tiktok_active']->value ?? '1') == '1') ? 'checked' : '' }} class="w-4 h-4 rounded text-slate-900">
                        Activo
                    </label>
                </div>
                <input type="text" name="tiktok_url" value="{{ old('tiktok_url', $settings['tiktok_url']->value ?? 'https://tiktok.com/@colegiovillamaria') }}" class="w-full px-3.5 py-2 rounded-lg border border-slate-200 text-xs focus:ring-2 focus:ring-slate-900 bg-white" placeholder="https://tiktok.com/@...">
            </div>

            <!-- YouTube -->
            <div class="bg-slate-50/80 p-4 rounded-xl border border-slate-200 space-y-2">
                <div class="flex items-center justify-between">
                    <label class="text-xs font-bold text-slate-800 uppercase tracking-wider flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-red-600"></span> YouTube
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer text-xs font-semibold text-slate-600">
                        <input type="checkbox" name="youtube_active" value="1" {{ (old('youtube_active', $settings['youtube_active']->value ?? '1') == '1') ? 'checked' : '' }} class="w-4 h-4 rounded text-red-600">
                        Activo
                    </label>
                </div>
                <input type="text" name="youtube_url" value="{{ old('youtube_url', $settings['youtube_url']->value ?? 'https://youtube.com/@colegiovillamaria') }}" class="w-full px-3.5 py-2 rounded-lg border border-slate-200 text-xs focus:ring-2 focus:ring-red-600 bg-white" placeholder="https://youtube.com/@...">
            </div>

            <!-- WhatsApp -->
            <div class="bg-slate-50/80 p-4 rounded-xl border border-slate-200 space-y-2 md:col-span-2">
                <div class="flex items-center justify-between">
                    <label class="text-xs font-bold text-slate-800 uppercase tracking-wider flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-emerald-600"></span> WhatsApp (Canal / Chat directo)
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer text-xs font-semibold text-slate-600">
                        <input type="checkbox" name="whatsapp_active" value="1" {{ (old('whatsapp_active', $settings['whatsapp_active']->value ?? '1') == '1') ? 'checked' : '' }} class="w-4 h-4 rounded text-emerald-600">
                        Activo
                    </label>
                </div>
                <input type="text" name="whatsapp_url" value="{{ old('whatsapp_url', $settings['whatsapp_url']->value ?? 'https://wa.me/51999888777') }}" class="w-full px-3.5 py-2 rounded-lg border border-slate-200 text-xs focus:ring-2 focus:ring-emerald-600 bg-white" placeholder="https://wa.me/51999888777">
            </div>
        </div>
    </div>

    <!-- SECCIÓN 5: BARRA INFERIOR / COPYRIGHT & CRÉDITOS -->
    <div class="bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-8 space-y-6 shadow-xs">
        <div>
            <h3 class="text-lg font-black text-slate-900 flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-slate-700"></span>
                Barra Inferior, Copyright y Textos Legales
            </h3>
            <p class="text-xs text-slate-500 mt-1">El año se genera automáticamente manteniendo vigencia en todo momento.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Texto de Copyright</label>
                <input type="text" name="footer_copyright_text" value="{{ old('footer_copyright_text', $settings['footer_copyright_text']->value ?? 'Colegio Villa María. Todos los derechos reservados.') }}" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-slate-600 bg-slate-50/50">
            </div>

            <div class="space-y-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Texto de Desarrollo / Créditos</label>
                <input type="text" name="footer_credits_text" value="{{ old('footer_credits_text', $settings['footer_credits_text']->value ?? 'Plataforma web institucional desarrollada con Laravel 12 & Tailwind CSS') }}" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-slate-600 bg-slate-50/50">
            </div>

            <div class="space-y-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Enlace Política de Privacidad (Opcional)</label>
                <input type="text" name="footer_privacy_url" value="{{ old('footer_privacy_url', $settings['footer_privacy_url']->value ?? '') }}" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-slate-600 bg-slate-50/50" placeholder="/privacidad o vacío si no aplica">
            </div>

            <div class="space-y-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Enlace Términos y Condiciones (Opcional)</label>
                <input type="text" name="footer_terms_url" value="{{ old('footer_terms_url', $settings['footer_terms_url']->value ?? '') }}" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-slate-600 bg-slate-50/50" placeholder="/terminos o vacío si no aplica">
            </div>
        </div>
    </div>

    <!-- BOTÓN GUARDAR -->
    <div class="flex justify-end pt-4">
        <button type="submit" class="px-8 py-4 rounded-xl bg-vm-red hover:bg-vm-red-dark text-white font-black text-sm uppercase tracking-wider transition-all transform hover:-translate-y-0.5 shadow-lg shadow-vm-red/30 cursor-pointer">
            Guardar Configuración del Footer
        </button>
    </div>
</form>

@php
    $c1 = $settings['footer_col1_links']->value ?? null;
    if (is_string($c1)) $c1 = json_decode($c1, true);
    if (!is_array($c1) || empty($c1)) {
        $c1 = [
            ['label' => 'Nuestra Historia', 'url' => '/conocenos', 'is_active' => true],
            ['label' => 'Plana Docente', 'url' => '/docentes', 'is_active' => true],
            ['label' => 'Niveles Educativos', 'url' => '/niveles', 'is_active' => true],
            ['label' => 'Infraestructura', 'url' => '/infraestructura', 'is_active' => true],
            ['label' => 'Nuestras Sedes', 'url' => '/sedes', 'is_active' => true],
        ];
    }

    $c2 = $settings['footer_col2_links']->value ?? null;
    if (is_string($c2)) $c2 = json_decode($c2, true);
    if (!is_array($c2) || empty($c2)) {
        $c2 = [
            ['label' => 'Talleres & Deportes', 'url' => '/talleres', 'is_active' => true],
            ['label' => 'Calendario de Eventos', 'url' => '/eventos', 'is_active' => true],
            ['label' => 'Galería Institucional', 'url' => '/galeria', 'is_active' => true],
            ['label' => 'Noticias & Comunicados', 'url' => '/noticias', 'is_active' => true],
            ['label' => 'Academia Villa María', 'url' => '/academia', 'is_active' => true],
            ['label' => 'Admisión 2026', 'url' => '/admision', 'is_active' => true],
        ];
    }
@endphp
<script>
    // Datos iniciales de enlaces
    let col1Links = @json($c1);
    let col2Links = @json($c2);

    // Renderizador de filas dinámicas
    function renderLinks(col) {
        const container = document.getElementById(`container-${col}`);
        const list = col === 'col1' ? col1Links : col2Links;
        container.innerHTML = '';

        if (!list || list.length === 0) {
            container.innerHTML = '<p class="text-xs text-slate-400 italic py-2">No hay enlaces en esta columna. Haz clic en "+ Añadir Enlace".</p>';
            syncHiddenInput(col);
            return;
        }

        list.forEach((item, index) => {
            const row = document.createElement('div');
            row.className = 'flex items-center gap-2 p-3 bg-slate-50 border border-slate-200 rounded-xl';
            row.innerHTML = `
                <div class="flex flex-col gap-1 shrink-0">
                    <button type="button" onclick="moveLink('${col}', ${index}, -1)" ${index === 0 ? 'disabled' : ''} class="text-slate-400 hover:text-slate-700 disabled:opacity-30 text-xs">▲</button>
                    <button type="button" onclick="moveLink('${col}', ${index}, 1)" ${index === list.length - 1 ? 'disabled' : ''} class="text-slate-400 hover:text-slate-700 disabled:opacity-30 text-xs">▼</button>
                </div>
                <div class="flex-1 grid grid-cols-1 sm:grid-cols-2 gap-2">
                    <input type="text" value="${item.label || ''}" placeholder="Texto del enlace" oninput="updateLinkData('${col}', ${index}, 'label', this.value)" class="w-full px-3 py-1.5 rounded-lg border border-slate-200 text-xs bg-white font-medium">
                    <input type="text" value="${item.url || ''}" placeholder="URL del enlace (/ruta)" oninput="updateLinkData('${col}', ${index}, 'url', this.value)" class="w-full px-3 py-1.5 rounded-lg border border-slate-200 text-xs bg-white font-mono">
                </div>
                <label class="flex items-center gap-1.5 text-xs text-slate-600 shrink-0 cursor-pointer">
                    <input type="checkbox" ${item.is_active !== false ? 'checked' : ''} onchange="updateLinkData('${col}', ${index}, 'is_active', this.checked)" class="w-4 h-4 rounded text-vm-red">
                    <span class="hidden sm:inline">Activo</span>
                </label>
                <button type="button" onclick="deleteLink('${col}', ${index})" class="text-red-500 hover:text-red-700 text-sm font-bold p-1 rounded hover:bg-red-50" title="Eliminar enlace">✕</button>
            `;
            container.appendChild(row);
        });

        syncHiddenInput(col);
    }

    function addLink(col) {
        const list = col === 'col1' ? col1Links : col2Links;
        list.push({ label: 'Nuevo Enlace', url: '/', is_active: true });
        renderLinks(col);
    }

    function deleteLink(col, index) {
        const list = col === 'col1' ? col1Links : col2Links;
        list.splice(index, 1);
        renderLinks(col);
    }

    function moveLink(col, index, direction) {
        const list = col === 'col1' ? col1Links : col2Links;
        const target = index + direction;
        if (target >= 0 && target < list.length) {
            const temp = list[index];
            list[index] = list[target];
            list[target] = temp;
            renderLinks(col);
        }
    }

    function updateLinkData(col, index, field, value) {
        const list = col === 'col1' ? col1Links : col2Links;
        if (list[index]) {
            list[index][field] = value;
            syncHiddenInput(col);
        }
    }

    function syncHiddenInput(col) {
        const list = col === 'col1' ? col1Links : col2Links;
        const input = document.getElementById(`input_footer_${col}_links`);
        if (input) {
            input.value = JSON.stringify(list);
        }
    }

    // Inicializar renders al cargar la página
    document.addEventListener('DOMContentLoaded', () => {
        renderLinks('col1');
        renderLinks('col2');
    });

    document.getElementById('footer-form').addEventListener('submit', () => {
        syncHiddenInput('col1');
        syncHiddenInput('col2');
    });
</script>
@endsection
