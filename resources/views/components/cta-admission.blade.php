<section class="relative overflow-hidden bg-vm-red bg-gradient-to-b from-vm-red via-vm-red-mid to-vm-red-dark text-white py-24 sm:py-32 border-t border-red-900/40">
    <!-- Efectos decorativos difuminados de fondo en tonos rojos -->
    <div class="absolute -top-32 -right-32 w-[550px] h-[550px] bg-gradient-to-bl from-vm-red/20 via-vm-red-dark/15 to-transparent rounded-full blur-[130px] pointer-events-none"></div>
    <div class="absolute -bottom-32 -left-32 w-[500px] h-[500px] bg-gradient-to-tr from-red-600/20 to-transparent rounded-full blur-[120px] pointer-events-none"></div>

    @php
        $ctaBadge      = $siteSettings['cta_admission_badge']->value ?? 'Convocatoria Oficial 2026';
        $ctaTitleSmall = $siteSettings['cta_admission_title_small']->value ?? 'FORMA PARTE DE';
        $ctaTitleBig   = $siteSettings['cta_admission_title_big']->value ?? 'VILLA MARÍA';
        $ctaDesc       = $siteSettings['cta_admission_description']->value ?? 'Garantiza una educación de primer nivel con formación bilingüe, excelencia científica STEAM, valores éticos y acompañamiento personalizado. Vacantes limitadas por aula.';
        $ctaBtn1Text   = $siteSettings['cta_admission_btn1_text']->value ?? 'Iniciar Postulación Online';
        $ctaBtn1Url    = $siteSettings['cta_admission_btn1_url']->value ?? route('admissions');
        $ctaBtn2Text   = $siteSettings['cta_admission_btn2_text']->value ?? 'Agendar Visita Guiada';
        $ctaBtn2Url    = $siteSettings['cta_admission_btn2_url']->value ?? route('contact');
    @endphp

    <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-12 relative z-10">
        <div class="max-w-5xl mx-auto text-center space-y-8 reveal">
            @if($ctaBadge)
            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/15 border border-white/30 text-white text-xs font-mono uppercase tracking-widest backdrop-blur-xs">
                <span class="w-2 h-2 rounded-full bg-white animate-ping"></span>
                {{ $ctaBadge }}
            </span>
            @endif

            <h2 class="text-4xl sm:text-6xl md:text-7xl lg:text-8xl font-black uppercase tracking-tight leading-[0.9]">
                @if($ctaTitleSmall)
                <span class="block text-white/50 font-light text-2xl sm:text-4xl lg:text-5xl mb-2">{{ $ctaTitleSmall }}</span>
                @endif
                <span class="block text-white">{{ $ctaTitleBig }}</span>
            </h2>

            @if($ctaDesc)
            <p class="text-slate-100 text-base sm:text-xl font-light leading-relaxed max-w-3xl mx-auto">
                {{ $ctaDesc }}
            </p>
            @endif

            <div class="flex flex-wrap items-center justify-center gap-4 sm:gap-5 pt-4">
                @if($ctaBtn1Text)
                <a href="{{ $ctaBtn1Url }}" class="px-6 sm:px-10 py-3.5 sm:py-4 rounded-xl bg-white hover:bg-slate-100 text-vm-red font-black text-xs sm:text-sm uppercase tracking-widest transition-all transform hover:-translate-y-0.5 shadow-xl text-center">
                    {{ $ctaBtn1Text }}
                </a>
                @endif
                @if($ctaBtn2Text)
                <a href="{{ $ctaBtn2Url }}" class="px-6 sm:px-10 py-3.5 sm:py-4 rounded-xl bg-white/10 hover:bg-white/20 text-white font-bold text-xs sm:text-sm uppercase tracking-wider transition-all border border-white/20 backdrop-blur-xs text-center">
                    {{ $ctaBtn2Text }}
                </a>
                @endif
            </div>
        </div>
    </div>

</section>