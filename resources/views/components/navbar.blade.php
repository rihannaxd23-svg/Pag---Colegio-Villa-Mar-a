<header id="main-navbar" class="w-full sticky top-0 z-50 bg-white/95 backdrop-blur-md border-b border-slate-100 shadow-xs transition-all duration-300">
    <!-- Top Bar Institucional (Rojo Ladrillo Profundo - Simétrico y Balanceado) -->
    <div class="w-full bg-vm-red-dark text-white text-xs py-2 sm:py-2.5 shadow-xs border-b border-white/10">
        <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4 text-white">
            <!-- Lado Izquierdo: Sedes Institucionales -->
            <div class="flex items-center gap-3 sm:gap-4 text-xs font-medium text-white/95">
                <span class="inline-flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5 text-white/80 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <span>{{ $siteSettings['navbar_topbar_location']->value ?? 'Sede Principal' }}</span>
                </span>
                @if(!empty($siteSettings['navbar_topbar_location_badge']->value ?? ''))
                    <span class="text-white/40 hidden sm:inline select-none">•</span>
                    <span class="hidden sm:inline-flex items-center gap-1.5 text-white/90">
                        <svg class="w-3.5 h-3.5 text-white/80 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                        <span>{{ $siteSettings['navbar_topbar_location_badge']->value ?? 'Sede Campestre' }}</span>
                    </span>
                @endif
            </div>

            <!-- Lado Derecho: Contacto Directo & Convocatoria de Admisión -->
            <div class="flex items-center gap-3 sm:gap-4 text-xs font-medium text-white/95">
                @if(!empty($siteSettings['navbar_topbar_email']->value ?? ''))
                    <a href="mailto:{{ $siteSettings['navbar_topbar_email']->value ?? 'contacto@colegiovillamaria.edu.pe' }}" class="hidden md:inline-flex items-center gap-1.5 text-white/90 hover:text-white transition-colors">
                        <svg class="w-3.5 h-3.5 text-white/80 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        <span>{{ $siteSettings['navbar_topbar_email']->value ?? 'contacto@colegiovillamaria.edu.pe' }}</span>
                    </a>
                    <span class="text-white/40 hidden md:inline select-none">•</span>
                @endif

                @if(!empty($siteSettings['navbar_badge_text']->value ?? ''))
                    <a href="{{ $siteSettings['navbar_badge_url']->value ?? route('admissions') }}" class="inline-flex items-center gap-1.5 font-bold text-white hover:text-yellow-200 transition-colors">
                        <span class="w-2 h-2 rounded-full bg-yellow-300 animate-pulse shrink-0"></span>
                        <span>{{ $siteSettings['navbar_badge_text']->value ?? 'Admisión 2026 Abierta' }}</span>
                    </a>
                @endif
            </div>
        </div>
    </div>

    <!-- Main Navigation Bar -->
    <nav class="max-w-[1600px] mx-auto px-3 sm:px-4 lg:px-5">
        <div class="flex justify-between h-20 items-center gap-3 nav-inner">
            <!-- Brand / Logo -->
            @php
                $navLogoUrl   = \App\Models\SiteSetting::get('logo_navbar');
                $schoolName   = \App\Models\SiteSetting::get('school_name', 'Villa María');

                $menuItems = $siteSettings['navbar_menu_items'] ?? null;
                if (!is_array($menuItems)) {
                    $menuItems = json_decode((string)$menuItems, true) ?: [];
                }
                if (empty($menuItems)) {
                    $menuItems = [
                        ['title' => 'Inicio', 'url' => '/', 'is_active' => true],
                        ['title' => 'Conócenos', 'url' => '/conocenos', 'is_active' => true, 'children' => [
                            ['title' => 'Nuestra Historia', 'url' => '/conocenos', 'is_active' => true],
                            ['title' => 'Docentes', 'url' => '/docentes', 'is_active' => true],
                            ['title' => 'Infraestructura', 'url' => '/infraestructura', 'is_active' => true],
                            ['title' => 'Sedes', 'url' => '/sedes', 'is_active' => true],
                        ]],
                        ['title' => 'Niveles', 'url' => '/niveles', 'is_active' => true, 'children' => [
                            ['title' => 'Estimulación Temprana', 'url' => '/estimulacion', 'is_active' => true],
                            ['title' => 'Nivel Inicial', 'url' => '/inicial', 'is_active' => true],
                            ['title' => 'Nivel Primaria', 'url' => '/primaria', 'is_active' => true],
                            ['title' => 'Nivel Secundaria', 'url' => '/secundaria', 'is_active' => true],
                        ]],
                        ['title' => 'Vida Estudiantil', 'url' => '/talleres', 'is_active' => true, 'children' => [
                            ['title' => 'Talleres & Deportes', 'url' => '/talleres', 'is_active' => true],
                            ['title' => 'Eventos & Calendario', 'url' => '/eventos', 'is_active' => true],
                            ['title' => 'Galería de Fotos', 'url' => '/galeria', 'is_active' => true],
                        ]],
                        ['title' => 'Academia', 'url' => '/academia', 'is_active' => true],
                        ['title' => 'Noticias', 'url' => '/noticias', 'is_active' => true],
                        ['title' => 'Admisión', 'url' => '/admision', 'is_active' => true],
                        ['title' => 'Contacto', 'url' => '/contacto', 'is_active' => true],
                    ];
                }
            @endphp
            <a href="{{ route('home') }}" class="flex items-center gap-3 group shrink-0">
                @if($navLogoUrl)
                    <span class="relative block shrink-0 overflow-hidden group-hover:scale-105 transition-transform duration-200" style="width:50px; height:56px;">
                        <img src="{{ $navLogoUrl }}"
                             alt="Escudo {{ $schoolName }}"
                             style="position:absolute; width:105px; height:105px; max-width:none; left:-4px; top:-24px; object-fit:contain;">
                    </span>
                @else
                    <div class="w-12 h-12 rounded-xl bg-vm-red flex items-center justify-center text-white font-black text-xl shadow-md group-hover:scale-105 transition-transform duration-200 border-2 border-red-700">
                        VM
                    </div>
                @endif
                <div class="flex flex-col">
                    <span class="font-black text-xl text-slate-900 group-hover:text-vm-red transition-colors leading-tight tracking-tight">{{ $schoolName }}</span>
                    <span class="text-[11px] text-slate-500 font-medium tracking-wide">Colegio &amp; Academia</span>
                </div>
            </a>

            <!-- Desktop Links Dinámicos -->
            <div class="hidden xl:flex items-center gap-5 text-[13px] font-bold text-slate-700 shrink-0">
                @foreach($menuItems as $item)
                    @if(($item['is_active'] ?? true) !== false)
                        @if(!empty($item['children']))
                            @php
                                $isParentActive = request()->is(trim($item['url'], '/')) || (trim($item['url'], '/') !== '' && request()->is(trim($item['url'], '/').'/*'));
                                if (!$isParentActive) {
                                    foreach($item['children'] as $child) {
                                        if (request()->is(trim($child['url'], '/')) || (trim($child['url'], '/') !== '' && request()->is(trim($child['url'], '/').'/*'))) {
                                            $isParentActive = true;
                                            break;
                                        }
                                    }
                                }
                            @endphp
                            <div class="relative group/navdrop">
                                <a href="{{ url($item['url']) }}" class="flex items-center gap-1 {{ $isParentActive ? 'text-vm-red border-b-2 border-vm-red pb-1' : 'hover:text-vm-red transition-colors' }}">
                                    <span>{{ $item['title'] }}</span>
                                    <svg class="w-3 h-3 text-slate-400 group-hover/navdrop:text-vm-red group-hover/navdrop:rotate-180 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                                </a>
                                <div class="absolute top-full left-0 mt-2 w-56 bg-white/98 backdrop-blur-md rounded-2xl shadow-2xl border border-slate-100 py-2.5 opacity-0 invisible group-hover/navdrop:opacity-100 group-hover/navdrop:visible transition-all duration-200 z-50 transform group-hover/navdrop:translate-y-0 translate-y-1">
                                    @foreach($item['children'] as $child)
                                        @if(($child['is_active'] ?? true) !== false)
                                            @php
                                                $isChildActive = request()->is(trim($child['url'], '/')) || (trim($child['url'], '/') !== '' && request()->is(trim($child['url'], '/').'/*'));
                                            @endphp
                                            <a href="{{ url($child['url']) }}" class="flex items-center gap-2.5 px-4 py-2 text-xs font-bold text-slate-700 hover:text-vm-red hover:bg-slate-50/50 transition-colors {{ $isChildActive ? 'text-vm-red bg-slate-50/60' : '' }}">
                                                <span class="w-2 h-2 rounded-full bg-vm-red"></span>
                                                <span>{{ $child['title'] }}</span>
                                            </a>
                                        @endif
                                    @endforeach
                                    <div class="my-1.5 border-t border-slate-100"></div>
                                    <a href="{{ url($item['url']) }}" class="block px-4 py-1.5 text-[11px] font-black text-vm-red uppercase tracking-wider hover:underline">
                                        Ver {{ $item['title'] }} &rarr;
                                    </a>
                                </div>
                            </div>
                        @else
                            @php
                                $isLinkActive = $item['url'] === '/' ? request()->is('/') : (request()->is(trim($item['url'], '/')) || request()->is(trim($item['url'], '/').'/*'));
                            @endphp
                            <a href="{{ url($item['url']) }}" class="{{ $isLinkActive ? 'text-vm-red border-b-2 border-vm-red pb-1' : 'hover:text-vm-red transition-colors' }}">{{ $item['title'] }}</a>
                        @endif
                    @endif
                @endforeach
            </div>

            <!-- Botones de Acción Desktop -->
            <div class="hidden xl:flex items-center gap-2 shrink-0">
                <a href="{{ $siteSettings['navbar_cta_url']->value ?? route('admissions') }}" class="px-4 py-2.5 rounded-xl bg-vm-red hover:bg-vm-red-dark text-white text-xs font-black uppercase tracking-wider transition-all transform hover:-translate-y-0.5 shadow-md shadow-vm-red/20">
                    {{ $siteSettings['navbar_cta_text']->value ?? 'Admisión 2026' }}
                </a>
            </div>

            <!-- Botón Menú Móvil -->
            <div class="flex items-center xl:hidden">
                <button type="button" id="mobile-menu-btn" aria-expanded="false" aria-label="Abrir menú" class="p-2 rounded-xl text-slate-700 hover:text-vm-red hover:bg-slate-50/50 transition-colors focus:outline-none focus:ring-2 focus:ring-vm-red">
                    <svg class="icon-open w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    <svg class="icon-close w-6 h-6 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Menú Móvil Desplegable Dinámico -->
        <div id="mobile-menu" class="hidden xl:hidden border-t border-slate-100 py-4 px-2 space-y-2 bg-white/98 backdrop-blur-md rounded-b-2xl shadow-xl max-h-[80vh] overflow-y-auto">
            @foreach($menuItems as $item)
                @if(($item['is_active'] ?? true) !== false)
                    @if(!empty($item['children']))
                        @php
                            $isParentActive = request()->is(trim($item['url'], '/')) || (trim($item['url'], '/') !== '' && request()->is(trim($item['url'], '/').'/*'));
                            if (!$isParentActive) {
                                foreach($item['children'] as $child) {
                                    if (request()->is(trim($child['url'], '/')) || (trim($child['url'], '/') !== '' && request()->is(trim($child['url'], '/').'/*'))) {
                                        $isParentActive = true;
                                        break;
                                    }
                                }
                            }
                        @endphp
                        <div class="space-y-1 bg-slate-50/60 rounded-2xl p-2.5 border border-slate-200">
                            <a href="{{ url($item['url']) }}" class="block px-3 py-1.5 rounded-xl text-sm font-black {{ $isParentActive ? 'text-vm-red' : 'text-slate-800' }}">{{ $item['title'] }}</a>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-1.5 pl-2">
                                @foreach($item['children'] as $child)
                                    @if(($child['is_active'] ?? true) !== false)
                                        @php
                                            $isChildActive = request()->is(trim($child['url'], '/')) || (trim($child['url'], '/') !== '' && request()->is(trim($child['url'], '/').'/*'));
                                        @endphp
                                        <a href="{{ url($child['url']) }}" class="block px-2.5 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:text-vm-red hover:bg-white transition-colors {{ $isChildActive ? 'text-vm-red bg-white font-bold shadow-2xs' : '' }}">
                                            <span class="w-1.5 h-1.5 rounded-full bg-vm-red inline-block mr-1"></span>
                                            <span>{{ $child['title'] }}</span>
                                        </a>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    @else
                        @php
                            $isLinkActive = $item['url'] === '/' ? request()->is('/') : (request()->is(trim($item['url'], '/')) || request()->is(trim($item['url'], '/').'/*'));
                        @endphp
                        <a href="{{ url($item['url']) }}" class="block px-4 py-2 rounded-xl text-sm font-bold {{ $isLinkActive ? 'bg-vm-red text-white' : 'text-slate-700 hover:bg-slate-50 hover:text-vm-red' }}">{{ $item['title'] }}</a>
                    @endif
                @endif
            @endforeach

            <!-- Acciones Móvil -->
            <div class="pt-3 border-t border-slate-100 flex flex-col gap-2">
                <a href="{{ $siteSettings['navbar_cta_url']->value ?? route('admissions') }}" class="w-full py-2.5 text-center rounded-xl bg-vm-red text-white text-xs font-black uppercase tracking-wider shadow-sm">
                    {{ $siteSettings['navbar_cta_text']->value ?? 'Admisión 2026' }}
                </a>
            </div>
        </div>
    </nav>
</header>
