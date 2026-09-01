<header id="main-navbar" class="w-full sticky top-0 z-50 bg-white/95 backdrop-blur-md border-b border-slate-100 shadow-xs transition-all duration-300">
    <!-- Top Bar Institucional (Rojo Ladrillo Profundo) -->
    <div class="w-full bg-vm-red-dark text-white text-xs py-2 shadow-xs">
        <div class="max-w-[1600px] mx-auto px-3 sm:px-4 lg:px-5 flex flex-col sm:flex-row justify-between items-center gap-2 text-white">
            <div class="flex items-center gap-4">
                <span class="inline-flex items-center gap-1.5 font-medium text-white/90">
                    <svg class="w-3.5 h-3.5 text-white/80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    Sede Principal &amp; Sede Campestre
                </span>
                <span class="hidden md:inline text-white/30">|</span>
                <span class="hidden md:inline-flex items-center gap-1.5 font-medium text-white/90">
                    <svg class="w-3.5 h-3.5 text-white/80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                    contacto@colegiovillamaria.edu.pe
                </span>
            </div>
            <div class="flex items-center gap-4 text-xs font-semibold">
                <a href="{{ route('admissions') }}" class="text-white hover:text-vm-red-light transition-colors flex items-center gap-1.5 font-bold">
                    <span class="w-2 h-2 rounded-full bg-white animate-pulse"></span>
                    <span>Admisión 2026 Abierta</span>
                </a>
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
            @endphp
            <a href="{{ route('home') }}" class="flex items-center gap-4 group shrink-0">
                @if($navLogoUrl)
                    <img src="{{ $navLogoUrl }}"
                         alt="Logo {{ $schoolName }}"
                         class="h-10 md:h-12 w-auto object-contain group-hover:scale-105 transition-transform duration-200">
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

            <!-- Desktop Links -->
            <div class="hidden xl:flex items-center gap-5 text-[13px] font-bold text-slate-700 shrink-0">
                <!-- 1. Inicio -->
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'text-vm-red border-b-2 border-vm-red pb-1' : 'hover:text-vm-red transition-colors' }}">Inicio</a>
                
                <!-- 2. Dropdown Conócenos -->
                <div class="relative group/about">
                    <a href="{{ route('about') }}" class="flex items-center gap-1 {{ request()->routeIs('about') || request()->routeIs('institution') || request()->routeIs('teachers') || request()->routeIs('facilities') || request()->routeIs('campuses') ? 'text-vm-red border-b-2 border-vm-red pb-1' : 'hover:text-vm-red transition-colors' }}">
                        <span>Conócenos</span>
                        <svg class="w-3 h-3 text-slate-400 group-hover/about:text-vm-red group-hover/about:rotate-180 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                    </a>
                    <div class="absolute top-full left-0 mt-2 w-56 bg-white/98 backdrop-blur-md rounded-2xl shadow-2xl border border-slate-100 py-2.5 opacity-0 invisible group-hover/about:opacity-100 group-hover/about:visible transition-all duration-200 z-50 transform group-hover/about:translate-y-0 translate-y-1">
                        <a href="{{ route('about') }}" class="flex items-center gap-2.5 px-4 py-2 text-xs font-bold text-slate-700 hover:text-vm-red hover:bg-slate-50/50 transition-colors {{ request()->routeIs('about') || request()->routeIs('institution') ? 'text-vm-red bg-slate-50/60' : '' }}">
                            <span class="w-2 h-2 rounded-full bg-vm-red"></span>
                            <span>Nuestra Historia</span>
                        </a>
                        <a href="{{ route('teachers') }}" class="flex items-center gap-2.5 px-4 py-2 text-xs font-bold text-slate-700 hover:text-vm-red hover:bg-slate-50/50 transition-colors {{ request()->routeIs('teachers') ? 'text-vm-red bg-slate-50/60' : '' }}">
                            <span class="w-2 h-2 rounded-full bg-vm-red"></span>
                            <span>Docentes</span>
                        </a>
                        <a href="{{ route('facilities') }}" class="flex items-center gap-2.5 px-4 py-2 text-xs font-bold text-slate-700 hover:text-vm-red hover:bg-slate-50/50 transition-colors {{ request()->routeIs('facilities') ? 'text-vm-red bg-slate-50/60' : '' }}">
                            <span class="w-2 h-2 rounded-full bg-vm-red"></span>
                            <span>Infraestructura</span>
                        </a>
                        <a href="{{ route('campuses') }}" class="flex items-center gap-2.5 px-4 py-2 text-xs font-bold text-slate-700 hover:text-vm-red hover:bg-slate-50/50 transition-colors {{ request()->routeIs('campuses') ? 'text-vm-red bg-slate-50/60' : '' }}">
                            <span class="w-2 h-2 rounded-full bg-vm-red"></span>
                            <span>Sedes</span>
                        </a>
                        <div class="my-1.5 border-t border-slate-100"></div>
                        <a href="{{ route('about') }}" class="block px-4 py-1.5 text-[11px] font-black text-vm-red uppercase tracking-wider hover:underline">
                            Ver Sobre Nosotros &rarr;
                        </a>
                    </div>
                </div>

                <!-- 3. Dropdown Niveles Educativos -->
                <div class="relative group/levels">
                    <a href="{{ route('levels') }}" class="flex items-center gap-1 {{ request()->routeIs('levels*') || request()->routeIs('academic') ? 'text-vm-red border-b-2 border-vm-red pb-1' : 'hover:text-vm-red transition-colors' }}">
                        <span>Niveles</span>
                        <svg class="w-3 h-3 text-slate-400 group-hover/levels:text-vm-red group-hover/levels:rotate-180 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                    </a>
                    <div class="absolute top-full left-0 mt-2 w-56 bg-white/98 backdrop-blur-md rounded-2xl shadow-2xl border border-slate-100 py-2.5 opacity-0 invisible group-hover/levels:opacity-100 group-hover/levels:visible transition-all duration-200 z-50 transform group-hover/levels:translate-y-0 translate-y-1">
                        <a href="{{ route('levels.stimulation') }}" class="flex items-center gap-2.5 px-4 py-2 text-xs font-bold text-slate-700 hover:text-vm-red hover:bg-slate-50/50 transition-colors {{ request()->routeIs('levels.stimulation*') ? 'text-vm-red bg-slate-50/60' : '' }}">
                            <span class="w-2 h-2 rounded-full bg-vm-red"></span>
                            <span>Estimulación Temprana</span>
                        </a>
                        <a href="{{ route('levels.inicial') }}" class="flex items-center gap-2.5 px-4 py-2 text-xs font-bold text-slate-700 hover:text-vm-red hover:bg-slate-50/50 transition-colors {{ request()->routeIs('levels.inicial') ? 'text-vm-red bg-slate-50/60' : '' }}">
                            <span class="w-2 h-2 rounded-full bg-vm-red"></span>
                            <span>Nivel Inicial</span>
                        </a>
                        <a href="{{ route('levels.primaria') }}" class="flex items-center gap-2.5 px-4 py-2 text-xs font-bold text-slate-700 hover:text-vm-red hover:bg-slate-50/50 transition-colors {{ request()->routeIs('levels.primaria') ? 'text-vm-red bg-slate-50/60' : '' }}">
                            <span class="w-2 h-2 rounded-full bg-vm-red"></span>
                            <span>Nivel Primaria</span>
                        </a>
                        <a href="{{ route('levels.secundaria') }}" class="flex items-center gap-2.5 px-4 py-2 text-xs font-bold text-slate-700 hover:text-vm-red hover:bg-slate-50/50 transition-colors {{ request()->routeIs('levels.secundaria') ? 'text-vm-red bg-slate-50/60' : '' }}">
                            <span class="w-2 h-2 rounded-full bg-vm-red"></span>
                            <span>Nivel Secundaria</span>
                        </a>
                        <div class="my-1.5 border-t border-slate-100"></div>
                        <a href="{{ route('levels') }}" class="block px-4 py-1.5 text-[11px] font-black text-vm-red uppercase tracking-wider hover:underline">
                            Ver Todos los Niveles &rarr;
                        </a>
                    </div>
                </div>

                <!-- 4. Dropdown Vida Estudiantil -->
                <div class="relative group/studentlife">
                    <a href="{{ route('workshops') }}" class="flex items-center gap-1 {{ request()->routeIs('workshops') || request()->routeIs('events') || request()->routeIs('gallery*') ? 'text-vm-red border-b-2 border-vm-red pb-1' : 'hover:text-vm-red transition-colors' }}">
                        <span>Vida Estudiantil</span>
                        <svg class="w-3 h-3 text-slate-400 group-hover/studentlife:text-vm-red group-hover/studentlife:rotate-180 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                    </a>
                    <div class="absolute top-full left-0 mt-2 w-56 bg-white/98 backdrop-blur-md rounded-2xl shadow-2xl border border-slate-100 py-2.5 opacity-0 invisible group-hover/studentlife:opacity-100 group-hover/studentlife:visible transition-all duration-200 z-50 transform group-hover/studentlife:translate-y-0 translate-y-1">
                        <a href="{{ route('workshops') }}" class="flex items-center gap-2.5 px-4 py-2 text-xs font-bold text-slate-700 hover:text-vm-red hover:bg-slate-50/50 transition-colors {{ request()->routeIs('workshops') ? 'text-vm-red bg-slate-50/60' : '' }}">
                            <span class="w-2 h-2 rounded-full bg-vm-red"></span>
                            <span>Talleres & Deportes</span>
                        </a>
                        <a href="{{ route('events') }}" class="flex items-center gap-2.5 px-4 py-2 text-xs font-bold text-slate-700 hover:text-vm-red hover:bg-slate-50/50 transition-colors {{ request()->routeIs('events') ? 'text-vm-red bg-slate-50/60' : '' }}">
                            <span class="w-2 h-2 rounded-full bg-vm-red"></span>
                            <span>Eventos & Calendario</span>
                        </a>
                        <a href="{{ route('gallery') }}" class="flex items-center gap-2.5 px-4 py-2 text-xs font-bold text-slate-700 hover:text-vm-red hover:bg-slate-50/50 transition-colors {{ request()->routeIs('gallery*') ? 'text-vm-red bg-slate-50/60' : '' }}">
                            <span class="w-2 h-2 rounded-full bg-vm-red"></span>
                            <span>Galería de Fotos</span>
                        </a>
                        <div class="my-1.5 border-t border-slate-100"></div>
                        <a href="{{ route('gallery') }}" class="block px-4 py-1.5 text-[11px] font-black text-vm-red uppercase tracking-wider hover:underline">
                            Ver Galería Completa &rarr;
                        </a>
                    </div>
                </div>

                <!-- 5. Academia -->
                <a href="{{ route('academy') }}" class="{{ request()->routeIs('academy') ? 'text-vm-red border-b-2 border-vm-red pb-1' : 'hover:text-vm-red transition-colors' }}">Academia</a>

                <!-- 6. Noticias -->
                <a href="{{ route('news.index') }}" class="{{ request()->routeIs('news.*') ? 'text-vm-red border-b-2 border-vm-red pb-1' : 'hover:text-vm-red transition-colors' }}">Noticias</a>

                <!-- 7. Admisión -->
                <a href="{{ route('admissions') }}" class="{{ request()->routeIs('admissions*') ? 'text-vm-red border-b-2 border-vm-red pb-1' : 'hover:text-vm-red transition-colors' }}">Admisión</a>

                <!-- 8. Contacto -->
                <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'text-vm-red border-b-2 border-vm-red pb-1' : 'hover:text-vm-red transition-colors' }}">Contacto</a>
            </div>

            <!-- Botones de Acción Desktop -->
            <div class="hidden xl:flex items-center gap-2 shrink-0">
                <a href="{{ route('admissions') }}" class="px-4 py-2.5 rounded-xl bg-vm-red hover:bg-vm-red-dark text-white text-xs font-black uppercase tracking-wider transition-all transform hover:-translate-y-0.5 shadow-md shadow-vm-red/20">
                    Admisión 2026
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

        <!-- Menú Móvil Desplegable -->
        <div id="mobile-menu" class="hidden xl:hidden border-t border-slate-100 py-4 px-2 space-y-2 bg-white/98 backdrop-blur-md rounded-b-2xl shadow-xl max-h-[80vh] overflow-y-auto">
            <!-- 1. Inicio -->
            <a href="{{ route('home') }}" class="block px-4 py-2 rounded-xl text-sm font-bold {{ request()->routeIs('home') ? 'bg-vm-red text-white' : 'text-slate-700 hover:bg-slate-50 hover:text-vm-red' }}">Inicio</a>
            
            <!-- 2. Bloque Conócenos Móvil -->
            <div class="space-y-1 bg-slate-50/60 rounded-2xl p-2.5 border border-slate-200">
                <a href="{{ route('about') }}" class="block px-3 py-1.5 rounded-xl text-sm font-black {{ request()->routeIs('about') || request()->routeIs('teachers') || request()->routeIs('facilities') || request()->routeIs('campuses') ? 'text-vm-red' : 'text-slate-800' }}">Conócenos</a>
                <div class="grid grid-cols-2 gap-1.5 pl-2">
                    <a href="{{ route('about') }}" class="block px-2.5 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:text-vm-red hover:bg-white transition-colors {{ request()->routeIs('about') ? 'text-vm-red bg-white font-bold shadow-2xs' : '' }}">🏛️ Historia</a>
                    <a href="{{ route('teachers') }}" class="block px-2.5 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:text-vm-red hover:bg-white transition-colors {{ request()->routeIs('teachers') ? 'text-vm-red bg-white font-bold shadow-2xs' : '' }}">👨‍🏫 Docentes</a>
                    <a href="{{ route('facilities') }}" class="block px-2.5 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:text-vm-red hover:bg-white transition-colors {{ request()->routeIs('facilities') ? 'text-vm-red bg-white font-bold shadow-2xs' : '' }}">🏢 Espacios</a>
                    <a href="{{ route('campuses') }}" class="block px-2.5 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:text-vm-red hover:bg-white transition-colors {{ request()->routeIs('campuses') ? 'text-vm-red bg-white font-bold shadow-2xs' : '' }}">📍 Sedes</a>
                </div>
            </div>

            <!-- 3. Bloque Niveles Educativos Móvil -->
            <div class="space-y-1 bg-slate-50/60 rounded-2xl p-2.5 border border-slate-200">
                <a href="{{ route('levels') }}" class="block px-3 py-1.5 rounded-xl text-sm font-black {{ request()->routeIs('levels*') ? 'text-vm-red' : 'text-slate-800' }}">Niveles Educativos</a>
                <div class="grid grid-cols-2 gap-1.5 pl-2">
                    <a href="{{ route('levels.stimulation') }}" class="block px-2.5 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:text-vm-red hover:bg-white transition-colors {{ request()->routeIs('levels.stimulation*') ? 'text-vm-red bg-white font-bold shadow-2xs' : '' }}">👶 Estimulación</a>
                    <a href="{{ route('levels.inicial') }}" class="block px-2.5 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:text-vm-red hover:bg-white transition-colors {{ request()->routeIs('levels.inicial') ? 'text-vm-red bg-white font-bold shadow-2xs' : '' }}">🎨 Inicial</a>
                    <a href="{{ route('levels.primaria') }}" class="block px-2.5 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:text-vm-red hover:bg-white transition-colors {{ request()->routeIs('levels.primaria') ? 'text-vm-red bg-white font-bold shadow-2xs' : '' }}">📚 Primaria</a>
                    <a href="{{ route('levels.secundaria') }}" class="block px-2.5 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:text-vm-red hover:bg-white transition-colors {{ request()->routeIs('levels.secundaria') ? 'text-vm-red bg-white font-bold shadow-2xs' : '' }}">🎓 Secundaria</a>
                </div>
            </div>

            <!-- 4. Bloque Vida Estudiantil Móvil -->
            <div class="space-y-1 bg-slate-50/60 rounded-2xl p-2.5 border border-slate-200">
                <a href="{{ route('workshops') }}" class="block px-3 py-1.5 rounded-xl text-sm font-black {{ request()->routeIs('workshops') || request()->routeIs('events') || request()->routeIs('gallery*') ? 'text-vm-red' : 'text-slate-800' }}">Vida Estudiantil</a>
                <div class="grid grid-cols-2 gap-1.5 pl-2">
                    <a href="{{ route('workshops') }}" class="block px-2.5 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:text-vm-red hover:bg-white transition-colors {{ request()->routeIs('workshops') ? 'text-vm-red bg-white font-bold shadow-2xs' : '' }}">⚽ Talleres</a>
                    <a href="{{ route('events') }}" class="block px-2.5 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:text-vm-red hover:bg-white transition-colors {{ request()->routeIs('events') ? 'text-vm-red bg-white font-bold shadow-2xs' : '' }}">📅 Eventos</a>
                    <a href="{{ route('gallery') }}" class="col-span-2 block px-2.5 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:text-vm-red hover:bg-white transition-colors {{ request()->routeIs('gallery*') ? 'text-vm-red bg-white font-bold shadow-2xs' : '' }}">📸 Galería Institucional</a>
                </div>
            </div>

            <!-- 5. Academia -->
            <a href="{{ route('academy') }}" class="block px-4 py-2 rounded-xl text-sm font-bold {{ request()->routeIs('academy') ? 'bg-vm-red text-white' : 'text-slate-700 hover:bg-slate-50 hover:text-vm-red' }}">Academia Villa María</a>

            <!-- 6. Noticias -->
            <a href="{{ route('news.index') }}" class="block px-4 py-2 rounded-xl text-sm font-bold {{ request()->routeIs('news.*') ? 'bg-vm-red text-white' : 'text-slate-700 hover:bg-slate-50 hover:text-vm-red' }}">Noticias</a>

            <!-- 7. Admisión -->
            <a href="{{ route('admissions') }}" class="block px-4 py-2 rounded-xl text-sm font-bold {{ request()->routeIs('admissions*') ? 'bg-vm-red text-white' : 'text-slate-700 hover:bg-slate-50 hover:text-vm-red' }}">Admisión</a>

            <!-- 8. Contacto -->
            <a href="{{ route('contact') }}" class="block px-4 py-2 rounded-xl text-sm font-bold {{ request()->routeIs('contact') ? 'bg-vm-red text-white' : 'text-slate-700 hover:bg-slate-50 hover:text-vm-red' }}">Contacto</a>

            <!-- Acciones Móvil -->
            <div class="pt-3 border-t border-slate-100 flex flex-col gap-2">
                <a href="{{ route('admissions') }}" class="w-full py-2.5 text-center rounded-xl bg-vm-red text-white text-xs font-black uppercase tracking-wider shadow-sm">
                    Admisión 2026
                </a>
            </div>
        </div>
    </nav>
</header>