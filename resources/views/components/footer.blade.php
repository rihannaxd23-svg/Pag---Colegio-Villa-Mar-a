<footer class="bg-vm-red-dark bg-gradient-to-b from-vm-red via-vm-red-mid to-vm-red-dark text-white border-t-4 border-white/20 mt-24">
    <!-- Contenedor Principal -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-10">
            <!-- Columna 1: Identidad Institucional -->
            <div class="lg:col-span-2 space-y-5">
                @php
                    $footerLogoUrl = \App\Models\SiteSetting::get('logo_footer');
                    $schoolName    = \App\Models\SiteSetting::get('school_name', 'Villa María');
                @endphp
                <div class="flex items-center gap-4">
                    @if($footerLogoUrl)
                        <img src="{{ $footerLogoUrl }}"
                             alt="Logo {{ $schoolName }}"
                             class="h-10 md:h-12 w-auto object-contain">
                    @else
                        <div class="w-12 h-12 rounded-xl bg-white flex items-center justify-center text-vm-red font-black text-xl shadow-md">
                            VM
                        </div>
                    @endif
                    <div>
                        <h3 class="font-black text-2xl tracking-tight text-white">{{ $schoolName }}</h3>
                        <p class="text-xs text-white/70 font-bold uppercase tracking-widest">Tradición, Fe y Futuro</p>
                    </div>
                </div>
                <p class="text-white/80 text-sm leading-relaxed max-w-sm">
                    Institución educativa líder en formación integral, bilingüe y tecnológica. Formamos líderes con valores cristianos y excelencia académica desde 1965.
                </p>
                <div class="flex items-center gap-3 pt-2">
                    <span class="px-3 py-1 rounded-full bg-white/10 border border-white/20 text-white/90 text-xs font-bold font-mono">
                        R.D. N° 01245-ED
                    </span>
                    <span class="text-xs text-white/60 font-medium">Paramonga • Lima</span>
                </div>
            </div>

            <!-- Columna 2: Conócenos y Niveles -->
            <div class="space-y-4">
                <h4 class="text-xs font-black text-white uppercase tracking-widest">Institución</h4>
                <ul class="space-y-2.5 text-sm text-white/80 font-medium">
                    <li><a href="{{ route('about') }}" class="hover:text-white transition-colors">Nuestra Historia</a></li>
                    <li><a href="{{ route('teachers') }}" class="hover:text-white transition-colors">Plana Docente</a></li>
                    <li><a href="{{ route('levels') }}" class="hover:text-white transition-colors">Niveles Educativos</a></li>
                    <li><a href="{{ route('facilities') }}" class="hover:text-white transition-colors">Infraestructura</a></li>
                    <li><a href="{{ route('campuses') }}" class="hover:text-white transition-colors">Nuestras Sedes</a></li>
                </ul>
            </div>

            <!-- Columna 3: Programas y Vida Escolar -->
            <div class="space-y-4">
                <h4 class="text-xs font-black text-white uppercase tracking-widest">Vida Escolar</h4>
                <ul class="space-y-2.5 text-sm text-white/80 font-medium">
                    <li><a href="{{ route('workshops') }}" class="hover:text-white transition-colors">Talleres & Deportes</a></li>
                    <li><a href="{{ route('events') }}" class="hover:text-white transition-colors">Calendario de Eventos</a></li>
                    <li><a href="{{ route('gallery') }}" class="hover:text-white transition-colors">Galería Institucional</a></li>
                    <li><a href="{{ route('news.index') }}" class="hover:text-white transition-colors">Noticias & Comunicados</a></li>
                    <li><a href="{{ route('academy') }}" class="hover:text-white transition-colors">Academia Villa María</a></li>
                    <li><a href="{{ route('admissions') }}" class="hover:text-white transition-colors">Admisión 2026</a></li>
                </ul>
            </div>

            <!-- Columna 4: Canales de Atención -->
            <div class="space-y-4">
                <h4 class="text-xs font-black text-white uppercase tracking-widest">Atención</h4>
                <ul class="space-y-3 text-xs text-white/80">
                    <li class="flex items-start gap-2.5">
                        <svg class="w-4 h-4 text-white/70 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <span>Av. Principal Villa María 123, Paramonga</span>
                    </li>
                    <li class="flex items-center gap-2.5">
                        <svg class="w-4 h-4 text-white/70 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        <span>(01) 555-0199 / 987 654 321</span>
                    </li>
                    <li class="flex items-center gap-2.5">
                        <svg class="w-4 h-4 text-white/70 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        <a href="mailto:contacto@colegiovillamaria.edu.pe" class="hover:text-white transition-colors">contacto@colegiovillamaria.edu.pe</a>
                    </li>
                </ul>

                <div class="pt-2">
                    <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 text-xs font-bold text-white/80 hover:text-white transition-colors underline">
                        <span>Ver todas nuestras sedes & mapa</span> →
                    </a>
                </div>
            </div>
        </div>

        <!-- Barra Inferior -->
        <div class="mt-14 pt-8 border-t border-white/15 flex flex-col sm:flex-row justify-between items-center gap-4 text-xs text-white/60">
            <p class="flex items-center gap-3">
                <span>&copy; {{ date('Y') }} Colegio Villa María. Todos los derechos reservados.</span>
                <a href="{{ route('admin.login') }}"
                   class="text-white/25 hover:text-white/50 transition-colors duration-300"
                   title="Acceso staff">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                </a>
            </p>
            <p class="text-white/50">Plataforma web institucional desarrollada con Laravel 12 &amp; Tailwind CSS</p>
        </div>
    </div>
</footer>