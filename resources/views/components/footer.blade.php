<footer class="bg-vm-red-dark bg-gradient-to-b from-vm-red via-vm-red-mid to-vm-red-dark text-white border-t-4 border-white/20 mt-24">
    <!-- Contenedor Principal -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-10">
            <!-- Columna 1: Identidad Institucional -->
            <div class="lg:col-span-2 space-y-5">
                @php
                    $footerLogoUrl = \App\Models\SiteSetting::get('logo_footer');
                    $schoolName    = \App\Models\SiteSetting::get('school_name', 'Villa María');
                    $footerTagline   = $siteSettings['footer_tagline']->value ?? 'Tradición, Fe y Futuro';
                    $footerDesc      = $siteSettings['footer_description']->value ?? 'Institución educativa líder en formación integral, bilingüe y tecnológica. Formamos líderes con valores cristianos y excelencia académica desde 1965.';
                    $footerRes       = $siteSettings['footer_resolution']->value ?? 'R.D. N° 01245-ED';
                    $footerLoc       = $siteSettings['footer_location']->value ?? 'Paramonga • Lima';
                    $col1Title       = $siteSettings['footer_col1_title']->value ?? 'Institución';
                    $col1Links       = $siteSettings['footer_col1_links']->value ?? [];
                    $col2Title       = $siteSettings['footer_col2_title']->value ?? 'Vida Escolar';
                    $col2Links       = $siteSettings['footer_col2_links']->value ?? [];
                    $col3Title       = $siteSettings['footer_col3_title']->value ?? 'Atención';
                    $col3Address     = $siteSettings['footer_col3_address']->value ?? '';
                    $col3Phone       = $siteSettings['footer_col3_phone']->value ?? '';
                    $col3Email       = $siteSettings['footer_col3_email']->value ?? '';
                    $col3BtnText     = $siteSettings['footer_col3_btn_text']->value ?? 'Ver todas nuestras sedes & mapa';
                    $col3BtnUrl      = $siteSettings['footer_col3_btn_url']->value ?? '/contacto';
                    $col3ShowBtn     = ($siteSettings['footer_col3_show_btn']->value ?? '1') === '1';
                    $copyrightText   = $siteSettings['footer_copyright_text']->value ?? 'Colegio Villa María. Todos los derechos reservados.';
                    $creditsText     = $siteSettings['footer_credits_text']->value ?? 'Plataforma web institucional desarrollada con Laravel 12 & Tailwind CSS';
                    $col1Links = is_array($col1Links) ? $col1Links : [];
                    $col2Links = is_array($col2Links) ? $col2Links : [];
                @endphp
                <div class="flex items-center gap-3">
                    @if($footerLogoUrl)
                        <span class="relative block shrink-0 overflow-hidden" style="width:50px; height:56px;">
                            <img src="{{ $footerLogoUrl }}"
                                 alt="Escudo {{ $schoolName }}"
                                 style="position:absolute; width:105px; height:105px; max-width:none; left:-4px; top:-24px; object-fit:contain;">
                        </span>
                    @else
                        <div class="w-12 h-12 rounded-xl bg-white flex items-center justify-center text-vm-red font-black text-xl shadow-md">
                            VM
                        </div>
                    @endif
                    <div>
                        <h3 class="font-black text-2xl tracking-tight text-white">{{ $schoolName }}</h3>
                        <p class="text-xs text-white/70 font-bold uppercase tracking-widest">{{ $footerTagline }}</p>
                    </div>
                </div>
                <p class="text-white/80 text-sm leading-relaxed max-w-sm">
                    {{ $footerDesc }}
                </p>
                <div class="flex items-center gap-3 pt-2">
                    @if($footerRes)
                    <span class="px-3 py-1 rounded-full bg-white/10 border border-white/20 text-white/90 text-xs font-bold font-mono">
                        {{ $footerRes }}
                    </span>
                    @endif
                    @if($footerLoc)
                    <span class="text-xs text-white/60 font-medium">{{ $footerLoc }}</span>
                    @endif
                </div>
            </div>

            <!-- Columna 2: Institución (dinámica) -->
            <div class="space-y-4">
                <h4 class="text-xs font-black text-white uppercase tracking-widest">{{ $col1Title }}</h4>
                <ul class="space-y-2.5 text-sm text-white/80 font-medium">
                    @foreach(array_filter($col1Links, fn($l) => ($l['is_active'] ?? true)) as $link)
                        <li><a href="{{ $link['url'] ?? '#' }}" class="hover:text-white transition-colors">{{ $link['label'] ?? '' }}</a></li>
                    @endforeach
                </ul>
            </div>

            <!-- Columna 3: Vida Escolar (dinámica) -->
            <div class="space-y-4">
                <h4 class="text-xs font-black text-white uppercase tracking-widest">{{ $col2Title }}</h4>
                <ul class="space-y-2.5 text-sm text-white/80 font-medium">
                    @foreach(array_filter($col2Links, fn($l) => ($l['is_active'] ?? true)) as $link)
                        <li><a href="{{ $link['url'] ?? '#' }}" class="hover:text-white transition-colors">{{ $link['label'] ?? '' }}</a></li>
                    @endforeach
                </ul>
            </div>

            <!-- Columna 4: Canales de Atención (dinámica) -->
            <div class="space-y-4">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-white/60"></span>
                    <h4 class="text-xs font-black text-white uppercase tracking-widest">{{ $col3Title }}</h4>
                </div>
                <ul class="space-y-3 text-xs text-white/80">
                    @if($col3Address)
                    <li class="flex items-start gap-2.5">
                        <svg class="w-4 h-4 text-white/70 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <span>{{ $col3Address }}</span>
                    </li>
                    @endif
                    @if($col3Phone)
                    <li class="flex items-center gap-2.5">
                        <svg class="w-4 h-4 text-white/70 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        <span>{{ $col3Phone }}</span>
                    </li>
                    @endif
                    @if($col3Email)
                    <li class="flex items-center gap-2.5">
                        <svg class="w-4 h-4 text-white/70 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        <a href="mailto:{{ $col3Email }}" class="hover:text-white transition-colors">{{ $col3Email }}</a>
                    </li>
                    @endif
                </ul>

                @if($col3ShowBtn && $col3BtnText)
                <div class="pt-2">
                    <a href="{{ $col3BtnUrl }}" class="inline-flex items-center gap-2 text-xs font-bold text-white/80 hover:text-white transition-colors underline">
                        <span>{{ $col3BtnText }}</span> →
                    </a>
                </div>
                @endif
            </div>
        </div>

        <!-- Barra Inferior -->
        <div class="mt-14 pt-8 border-t border-white/15 flex flex-col sm:flex-row justify-between items-center gap-4 text-xs text-white/60">
            <p class="flex items-center gap-3">
                <span>&copy; {{ date('Y') }} {{ $copyrightText }}</span>
                <a href="{{ route('admin.login') }}"
                   class="text-white/25 hover:text-white/50 transition-colors duration-300"
                   title="Acceso staff">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                </a>
            </p>
            <p class="text-white/50">{{ $creditsText }}</p>
        </div>
    </div>
</footer>
