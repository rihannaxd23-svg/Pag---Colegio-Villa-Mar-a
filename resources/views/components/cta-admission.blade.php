<section class="group relative overflow-hidden text-white py-24 sm:py-32 border-y border-white/15 bg-vm-red">
    <div class="absolute inset-0 pointer-events-none" style="background: linear-gradient(135deg, #ED1C24 0%, #D4141B 50%, #B00E14 100%);"></div>
    <div class="absolute inset-y-[-18%] right-[-16%] w-[48%] min-w-[320px] rounded-l-[48%] pointer-events-none transition-transform duration-700 ease-out group-hover:-translate-x-6" style="background: radial-gradient(circle at 22% 50%, #0A1B63 0%, #061142 66%, #061142 100%); box-shadow: -30px 0 0 rgba(255,255,255,0.86), -54px 0 70px rgba(6,17,66,0.28);"></div>
    <div class="absolute inset-y-[-10%] right-[7%] w-[18%] min-w-[120px] rounded-l-full pointer-events-none opacity-35 transition-transform duration-700 ease-out group-hover:-translate-x-3" style="background: rgba(255,255,255,0.18); filter: blur(1px);"></div>
    <div class="absolute inset-0 pointer-events-none opacity-[0.16]" style="background-image: radial-gradient(rgba(255,255,255,0.7) 1px, transparent 1px); background-size: 18px 18px;"></div>
    <div class="absolute inset-0 pointer-events-none opacity-[0.18]" style="background-image: linear-gradient(135deg, rgba(255,255,255,0.45) 0 1px, transparent 1px 16px); background-size: 24px 24px;"></div>
    <div class="absolute inset-y-0 -left-1/2 w-1/2 pointer-events-none opacity-0 group-hover:opacity-100 group-hover:translate-x-[260%] transition-all duration-1000 ease-out" style="background: linear-gradient(100deg, transparent, rgba(255,255,255,0.22), transparent);"></div>
    <div class="absolute inset-0 pointer-events-none" style="background: linear-gradient(180deg, rgba(6,17,66,0.04), rgba(6,17,66,0.42));"></div>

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
        <div class="max-w-5xl mx-auto text-center space-y-8 reveal px-4 sm:px-8 py-10 sm:py-12 border-y border-white/20 transition-transform duration-500 group-hover:scale-[1.015]" style="background: linear-gradient(90deg, rgba(176,14,20,0.20), rgba(176,14,20,0.18), rgba(6,17,66,0.46)); box-shadow: inset 0 1px 0 rgba(255,255,255,0.16), inset 0 -1px 0 rgba(255,255,255,0.10), 0 30px 90px rgba(6,17,66,0.20);">
            @if($ctaBadge)
            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white text-vm-blue-dark border border-white text-xs font-mono uppercase tracking-widest shadow-lg shadow-vm-blue-dark/25">
                <span class="w-2 h-2 rounded-full bg-vm-red animate-ping"></span>
                {{ $ctaBadge }}
            </span>
            @endif

            <h2 class="text-4xl sm:text-6xl md:text-7xl lg:text-8xl font-black uppercase tracking-tight leading-[0.9]">
                @if($ctaTitleSmall)
                <span class="block text-white/80 font-light text-2xl sm:text-4xl lg:text-5xl mb-2 drop-shadow-md">{{ $ctaTitleSmall }}</span>
                @endif
                <span class="block text-white drop-shadow-[0_10px_28px_rgba(6,17,66,0.55)]">{{ $ctaTitleBig }}</span>
            </h2>

            @if($ctaDesc)
            <p class="text-white text-base sm:text-xl font-light leading-relaxed max-w-3xl mx-auto drop-shadow-md">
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
                <a href="{{ $ctaBtn2Url }}" class="px-6 sm:px-10 py-3.5 sm:py-4 rounded-xl bg-vm-blue-dark hover:bg-vm-blue text-white font-bold text-xs sm:text-sm uppercase tracking-wider transition-all border border-white/30 text-center shadow-lg shadow-vm-blue-dark/30">
                    {{ $ctaBtn2Text }}
                </a>
                @endif
            </div>
        </div>
    </div>

</section>
