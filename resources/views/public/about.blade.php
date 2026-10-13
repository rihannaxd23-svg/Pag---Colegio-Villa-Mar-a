@extends('layouts.app')
@section('title', 'Conócenos — Historia, Misión y Valores')
@section('content')
    <x-breadcrumbs :items="['Conócenos' => '']" />
        <!-- Header Banner Estandarizado -->
    @php
        $bannerSetting = $siteSettings['banner_about']->value ?? ($settings['banner_about']->value ?? null);
        $bgUrl = $bannerSetting
            ? (str_starts_with($bannerSetting, 'http') ? $bannerSetting : asset('storage/' . $bannerSetting))
            : ($bannerImage?->image_url ?? 'https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1920&q=80');
        $headerBadge = $siteSettings['about_banner_badge']->value ?? ($settings['about_banner_badge']->value ?? 'Nuestra Identidad & Trayectoria');
        $headerTitle = $siteSettings['about_banner_title']->value ?? ($settings['about_banner_title']->value ?? 'Conócenos');
        $headerDesc  = $siteSettings['about_banner_desc']->value ?? ($settings['about_banner_desc']->value ?? 'Más de 50 años liderando la formación integral, humana y académica de generaciones comprometidas con el Perú.');
    @endphp
    <x-banner-header 
        :title="$headerTitle"
        :badge="$headerBadge"
        :description="$headerDesc"
        :bg-url="$bgUrl"
        :bg-alt="$bannerImage?->title ?? $headerTitle"
    />

    <!-- Misión y Visión -->
    <section class="py-20 bg-vm-blue-light text-slate-900 border-b border-slate-100 relative overflow-hidden">
        <div class="absolute -top-32 -right-32 w-[500px] h-[500px] bg-vm-blue-vivid/5 rounded-full blur-[120px] pointer-events-none"></div>
        <div class="absolute -bottom-32 -left-32 w-[450px] h-[450px] bg-vm-blue-light/30 rounded-full blur-[100px] pointer-events-none"></div>
        <style>
            /* Animación exclusiva de las tarjetas de Misión y Visión. */
            .mission-vision-card {
                isolation: isolate;
                position: relative;
                transition: box-shadow .35s ease;
                background-image:
                    radial-gradient(circle at 88% 18%, rgba(237, 28, 36, .09), transparent 29%),
                    radial-gradient(circle at 12% 88%, rgba(23, 63, 122, .06), transparent 27%),
                    radial-gradient(rgba(237, 28, 36, .11) 1px, transparent 1px),
                    linear-gradient(135deg, #ffffff 0%, #fffafa 100%) !important;
                background-size: 100% 100%, 100% 100%, 22px 22px, 100% 100%;
                animation: vmMissionCardBackground 14s linear infinite;
            }

            .mission-vision-card--delayed {
                background-image:
                    radial-gradient(circle at 88% 18%, rgba(23, 63, 122, .10), transparent 29%),
                    radial-gradient(circle at 12% 88%, rgba(237, 28, 36, .06), transparent 27%),
                    radial-gradient(rgba(23, 63, 122, .10) 1px, transparent 1px),
                    linear-gradient(135deg, #ffffff 0%, #f8fbff 100%) !important;
                animation-direction: reverse;
            }

            .mission-vision-card::before {
                content: '';
                position: absolute;
                inset: 0;
                padding: 3px;
                border-radius: inherit;
                background: linear-gradient(115deg, #ed1c24 0%, #f6a4ac 20%, #ffffff 38%, #173f7a 59%, #c5def4 77%, #ed1c24 100%);
                background-size: 280% 100%;
                -webkit-mask: linear-gradient(#000 0 0) content-box, linear-gradient(#000 0 0);
                -webkit-mask-composite: xor;
                mask-composite: exclude;
                pointer-events: none;
                z-index: 20;
                animation: vmMissionVisionBorderFlow 8s linear infinite;
            }

            .mission-vision-card::after {
                content: '';
                position: absolute;
                top: -35%;
                left: -45%;
                width: 42%;
                height: 170%;
                border-radius: 50%;
                background: linear-gradient(90deg, transparent, rgba(237, 28, 36, .13), rgba(255, 255, 255, .72), rgba(23, 63, 122, .11), transparent);
                filter: blur(10px);
                transform: skewX(-16deg);
                pointer-events: none;
                z-index: 0;
                animation: vmMissionVisionInnerShine 6.5s ease-in-out infinite;
            }

            .mission-vision-card > * {
                position: relative;
                z-index: 1;
            }

            .mission-vision-card--delayed::before { animation-delay: -4s; }
            .mission-vision-card--delayed::after { animation-delay: -3.25s; }

            .mission-vision-card:hover {
                box-shadow: 0 26px 54px -30px rgba(23, 63, 122, .42), 0 0 34px -14px rgba(237, 28, 36, .42) !important;
            }

            .mission-vision-icon {
                animation: vmMissionVisionIconPulse 3.4s ease-in-out infinite;
            }

            .mission-vision-card--delayed .mission-vision-icon { animation-delay: -1.7s; }

            @keyframes vmMissionVisionBorderFlow {
                to { background-position: 280% 0; }
            }

            @keyframes vmMissionVisionIconPulse {
                0%, 100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(237, 28, 36, 0); }
                50% { transform: scale(1.08); box-shadow: 0 0 24px -8px rgba(237, 28, 36, .42); }
            }

            @keyframes vmMissionVisionInnerShine {
                0%, 12% { left: -45%; opacity: 0; }
                28% { opacity: .9; }
                65% { left: 112%; opacity: .65; }
                76%, 100% { left: 112%; opacity: 0; }
            }

            @keyframes vmMissionCardBackground {
                to { background-position: 0 0, 0 0, 22px 22px, 0 0; }
            }

            /* Efectos exclusivos de las tarjetas de valores institucionales. */
            .value-feature-card {
                isolation: isolate;
                position: relative;
                overflow: hidden;
                background-image:
                    radial-gradient(circle at 82% 18%, rgba(237, 28, 36, .08), transparent 31%),
                    radial-gradient(circle at 15% 88%, rgba(23, 63, 122, .08), transparent 28%),
                    radial-gradient(rgba(23, 63, 122, .10) 1px, transparent 1px),
                    linear-gradient(135deg, #ffffff 0%, #fbfcff 100%) !important;
                background-size: 100% 100%, 100% 100%, 18px 18px, 100% 100%;
                animation: vmValueCardBackground 12s linear infinite;
                animation-delay: var(--value-delay, 0s);
            }

            .value-feature-card::before {
                content: '';
                position: absolute;
                inset: 0;
                padding: 2px;
                border-radius: inherit;
                background: linear-gradient(115deg, #ed1c24, #f5a6ae, #ffffff, #173f7a, #c7def4, #ed1c24);
                background-size: 280% 100%;
                -webkit-mask: linear-gradient(#000 0 0) content-box, linear-gradient(#000 0 0);
                -webkit-mask-composite: xor;
                mask-composite: exclude;
                pointer-events: none;
                z-index: 20;
                animation: vmValueBorderFlow 8s linear infinite;
                animation-delay: var(--value-delay, 0s);
            }

            .value-feature-card::after {
                content: '';
                position: absolute;
                top: -45%;
                left: -55%;
                width: 48%;
                height: 190%;
                background: linear-gradient(90deg, transparent, rgba(255, 255, 255, .82), rgba(237, 28, 36, .10), transparent);
                filter: blur(8px);
                transform: skewX(-18deg);
                pointer-events: none;
                z-index: 0;
                animation: vmValueInnerShine 7s ease-in-out infinite;
                animation-delay: var(--value-delay, 0s);
            }

            .value-feature-card > * { position: relative; z-index: 1; }

            .value-feature-icon {
                animation: vmValueIconPulse 3.5s ease-in-out infinite;
                animation-delay: var(--value-delay, 0s);
            }

            @keyframes vmValueCardBackground {
                to { background-position: 0 0, 0 0, 18px 18px, 0 0; }
            }

            @keyframes vmValueBorderFlow {
                to { background-position: 280% 0; }
            }

            @keyframes vmValueInnerShine {
                0%, 14% { left: -55%; opacity: 0; }
                30% { opacity: .9; }
                66% { left: 115%; opacity: .65; }
                78%, 100% { left: 115%; opacity: 0; }
            }

            @keyframes vmValueIconPulse {
                0%, 100% { transform: scale(1); }
                50% { transform: scale(1.1); filter: drop-shadow(0 0 7px rgba(23, 63, 122, .28)); }
            }

            @media (prefers-reduced-motion: reduce) {
                .mission-vision-card,
                .mission-vision-card::before,
                .mission-vision-card::after,
                .mission-vision-icon,
                .value-feature-card,
                .value-feature-card::before,
                .value-feature-card::after,
                .value-feature-icon { animation: none; }
            }
        </style>
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="vm-card mission-vision-card p-8 sm:p-10 space-y-5 reveal delay-100">
                    <div class="vm-icon-badge vm-icon-red mission-vision-icon"><x-heroicon-o-flag class="w-6 h-6" /></div>
                    <div>
                        <h2 class="text-2xl sm:text-3xl font-bold text-vm-red tracking-tight">{{ $siteSettings['mission_title']->value ?? 'Nuestra Misión' }}</h2>
                        <p class="text-slate-600 text-base leading-relaxed mt-3">{{ $siteSettings['mission_text']->value ?? 'Formar estudiantes líderes con sólida formación científica, humanista y cristiana, capaces de transformar su entorno con pensamiento crítico, principios éticos y vocación de servicio.' }}</p>
                    </div>
                </div>
                <div class="vm-card mission-vision-card mission-vision-card--delayed p-8 sm:p-10 space-y-5 reveal delay-200 border-t-4 border-t-vm-blue bg-gradient-to-br from-white to-vm-blue-light/20">
                    <div class="vm-icon-badge vm-icon-blue mission-vision-icon"><x-heroicon-o-eye class="w-6 h-6" /></div>
                    <div>
                        <h2 class="text-2xl sm:text-3xl font-bold text-vm-red tracking-tight">{{ $siteSettings['vision_title']->value ?? 'Nuestra Visión' }}</h2>
                        <p class="text-slate-600 text-base leading-relaxed mt-3">{{ $siteSettings['vision_text']->value ?? 'Ser reconocidos como una institución educativa referente a nivel nacional por nuestra excelencia académica, innovación pedagógica y egresados íntegros que construyen el futuro.' }}</p>
                    </div>
                </div>
            </div>

            <!-- Valores -->
            <div class="mt-20 reveal">
                <div class="text-center max-w-3xl mx-auto space-y-3 mb-12">
                    <span class="vm-section-label">Fundamentos Éticos</span>
                    <h3 class="text-2xl sm:text-3xl font-bold text-vm-red tracking-tight">Valores Institucionales</h3>
                </div>
                @php
                    $valuesList = $siteSettings['values_items']->value ?? [
                        ['title' => 'Excelencia', 'description' => 'Superación constante', 'icon' => 'sparkles'],
                        ['title' => 'Fe y Ética', 'description' => 'Principios cristianos', 'icon' => 'shield-check'],
                        ['title' => 'Solidaridad', 'description' => 'Compromiso social', 'icon' => 'heart'],
                        ['title' => 'Disciplina', 'description' => 'Orden y constancia', 'icon' => 'clock'],
                        ['title' => 'Innovación', 'description' => 'Creatividad STEAM', 'icon' => 'light-bulb'],
                        ['title' => 'Liderazgo', 'description' => 'Iniciativa y empatía', 'icon' => 'arrow-trending-up'],
                    ];
                    $valuesList = is_array($valuesList) ? $valuesList : [];
                @endphp
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
                    @foreach($valuesList as $index => $val)
                    <div class="vm-card value-feature-card p-5 text-center space-y-3 flex flex-col items-center" style="--value-delay: {{ -($index * 0.75) }}s;">
                        <div class="vm-icon-badge vm-icon-blue value-feature-icon">
                            <x-heroicon-o-sparkles class="w-5 h-5" />
                        </div>
                        <h4 class="font-bold text-vm-red text-sm">{{ $val['title'] ?? '' }}</h4>
                        <p class="text-[11px] text-slate-500">{{ $val['description'] ?? '' }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- Línea de Tiempo -->
    <section class="py-24 bg-vm-blue-vivid/[0.06] text-slate-900 border-b border-slate-200 relative overflow-hidden">
        <div class="absolute -top-32 -right-32 w-[500px] h-[500px] bg-vm-blue-vivid/5 rounded-full blur-[120px] pointer-events-none"></div>
        <div class="absolute -bottom-32 -left-32 w-[450px] h-[450px] bg-vm-blue-light/30 rounded-full blur-[100px] pointer-events-none"></div>
        <style>
            /* Animaciones exclusivas de las tarjetas de la historia. */
            .history-timeline-card {
                isolation: isolate;
                position: relative;
                overflow: hidden;
                background-image:
                    radial-gradient(circle at 88% 15%, rgba(237, 28, 36, .08), transparent 28%),
                    radial-gradient(circle at 10% 90%, rgba(23, 63, 122, .07), transparent 27%),
                    radial-gradient(rgba(23, 63, 122, .09) 1px, transparent 1px),
                    linear-gradient(135deg, #ffffff 0%, #fbfcff 100%) !important;
                background-size: 100% 100%, 100% 100%, 22px 22px, 100% 100%;
                animation: vmHistoryCardBackground 14s linear infinite, vmHistoryCardGlow 4.8s ease-in-out infinite alternate;
                animation-delay: var(--history-delay, 0s);
            }

            .history-timeline-card::before {
                content: '';
                position: absolute;
                inset: 0;
                padding: 3px;
                border-radius: inherit;
                background: linear-gradient(115deg, #ed1c24, #f5a6ae, #ffffff, #173f7a, #c7def4, #ed1c24);
                background-size: 280% 100%;
                -webkit-mask: linear-gradient(#000 0 0) content-box, linear-gradient(#000 0 0);
                -webkit-mask-composite: xor;
                mask-composite: exclude;
                pointer-events: none;
                z-index: 20;
                animation: vmHistoryBorderFlow 9s linear infinite;
                animation-delay: var(--history-delay, 0s);
            }

            .history-timeline-card::after {
                content: '';
                position: absolute;
                top: -45%;
                left: -48%;
                width: 38%;
                height: 190%;
                background: linear-gradient(90deg, transparent, rgba(255, 255, 255, .78), rgba(237, 28, 36, .10), transparent);
                filter: blur(10px);
                transform: skewX(-18deg);
                pointer-events: none;
                z-index: 0;
                animation: vmHistoryInnerShine 8s ease-in-out infinite;
                animation-delay: var(--history-delay, 0s);
            }

            .history-timeline-card > * { position: relative; z-index: 1; }

            .history-year-badge {
                animation: vmHistoryYearPulse 3.2s ease-in-out infinite;
                animation-delay: var(--history-delay, 0s);
            }

            .history-timeline-dot {
                transition: background-color .45s ease, border-color .45s ease, box-shadow .45s ease, transform .45s ease;
            }

            .history-timeline-dot.is-reached {
                background-color: #ed1c24 !important;
                border-color: #ffffff !important;
                transform: scale(1.18);
                box-shadow: 0 0 0 4px rgba(237, 28, 36, .20), 0 0 22px rgba(237, 28, 36, .58);
            }

            @keyframes vmHistoryCardBackground {
                to { background-position: 0 0, 0 0, 22px 22px, 0 0; }
            }

            @keyframes vmHistoryBorderFlow {
                to { background-position: 280% 0; }
            }

            @keyframes vmHistoryCardGlow {
                from { box-shadow: 0 14px 34px -28px rgba(237, 28, 36, .32); }
                to { box-shadow: 0 24px 50px -28px rgba(23, 63, 122, .38), 0 0 30px -15px rgba(237, 28, 36, .48); }
            }

            @keyframes vmHistoryYearPulse {
                0%, 100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(237, 28, 36, 0); }
                50% { transform: scale(1.07); box-shadow: 0 0 20px -7px rgba(237, 28, 36, .62); }
            }

            @keyframes vmHistoryInnerShine {
                0%, 14% { left: -48%; opacity: 0; }
                30% { opacity: .9; }
                66% { left: 112%; opacity: .65; }
                78%, 100% { left: 112%; opacity: 0; }
            }

            @media (prefers-reduced-motion: reduce) {
                .history-timeline-card,
                .history-timeline-card::before,
                .history-timeline-card::after,
                .history-year-badge { animation: none; }
            }
        </style>
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto space-y-3 mb-16 reveal">
                <span class="vm-section-label">Nuestra Trayectoria</span>
                <h2 class="text-3xl sm:text-5xl font-bold text-vm-red tracking-tight">Historia del Colegio</h2>
                <p class="text-slate-600 text-base sm:text-lg">Un camino de vocación, crecimiento y trascendencia educativa.</p>
            </div>
            <div class="relative border-l-2 border-slate-200 max-w-3xl mx-auto space-y-12 pl-6 sm:pl-10">
                @forelse($history as $index => $item)
                    <div class="history-timeline-item relative group reveal delay-{{ min(($index + 1) * 100, 500) }}">
                        <!-- Círculo del Timeline -->
                        <div class="history-timeline-dot absolute -left-[31px] sm:-left-[47px] top-1.5 w-6 h-6 rounded-full bg-white border-4 border-vm-red shadow-md"></div>
                        
                        <!-- Tarjeta del Hito -->
                        <div class="vm-card history-timeline-card p-6 sm:p-8 space-y-3" style="--history-delay: {{ -($index * 1.1) }}s;">
                            <span class="vm-badge history-year-badge">{{ $item->year_label }}</span>
                            <h3 class="text-xl sm:text-2xl font-bold text-vm-red tracking-tight">{{ $item->title }}</h3>
                            <p class="text-slate-600 text-sm leading-relaxed">{{ $item->description }}</p>
                            @if($item->image_url)
                                <div class="mt-4 rounded-xl overflow-hidden h-48 border border-slate-100 shadow-sm">
                                    <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="w-full h-full object-cover">
                                </div>
                            @endif

                        </div>
                    </div>
                @empty
                    <p class="text-slate-400 text-center py-8">Hitos históricos en edición.</p>
                @endforelse
            </div>
        </div>
        <script>
            (() => {
                const activateTimelineDots = () => {
                    const items = document.querySelectorAll('.history-timeline-item');
                    if (!items.length) return;

                    if (!('IntersectionObserver' in window)) {
                        items.forEach(item => item.querySelector('.history-timeline-dot')?.classList.add('is-reached'));
                        return;
                    }

                    const observer = new IntersectionObserver((entries) => {
                        entries.forEach(entry => {
                            if (!entry.isIntersecting) return;
                            entry.target.querySelector('.history-timeline-dot')?.classList.add('is-reached');
                            observer.unobserve(entry.target);
                        });
                    }, { threshold: 0.35, rootMargin: '0px 0px -18% 0px' });

                    items.forEach(item => observer.observe(item));
                };

                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', activateTimelineDots, { once: true });
                } else {
                    activateTimelineDots();
                }
            })();
        </script>
    </section>

    <!-- Nuestra Comunidad -->
    <section class="community-showcase-section py-24 bg-vm-blue-light text-slate-900 relative overflow-hidden">
        <div class="absolute -top-32 -right-32 w-[500px] h-[500px] bg-vm-blue-vivid/5 rounded-full blur-[120px] pointer-events-none"></div>
        <div class="absolute -bottom-32 -left-32 w-[450px] h-[450px] bg-vm-blue-light/30 rounded-full blur-[100px] pointer-events-none"></div>
        <style>
            /* Animaciones exclusivas de la sección Nuestra Comunidad. */
            .community-stat-card {
                isolation: isolate;
                position: relative;
                overflow: hidden;
                background-image:
                    radial-gradient(circle at 84% 18%, rgba(237, 28, 36, .08), transparent 30%),
                    radial-gradient(rgba(23, 63, 122, .09) 1px, transparent 1px),
                    linear-gradient(135deg, #ffffff, #fbfcff) !important;
                background-size: 100% 100%, 19px 19px, 100% 100%;
                animation: vmCommunityCardBackground 12s linear infinite, vmCommunityCardGlow 4.8s ease-in-out infinite alternate;
            }

            .community-stat-card--delayed { animation-delay: -6s, -2.4s; }

            .community-stat-card::before {
                content: '';
                position: absolute;
                inset: 0;
                padding: 2px;
                border-radius: inherit;
                background: linear-gradient(115deg, #ed1c24, #f5a6ae, #ffffff, #173f7a, #c7def4, #ed1c24);
                background-size: 280% 100%;
                -webkit-mask: linear-gradient(#000 0 0) content-box, linear-gradient(#000 0 0);
                -webkit-mask-composite: xor;
                mask-composite: exclude;
                pointer-events: none;
                z-index: 20;
                animation: vmCommunityBorderFlow 8s linear infinite;
            }

            .community-stat-card--delayed::before { animation-delay: -4s; }
            .community-stat-card > * { position: relative; z-index: 1; }

            .community-stat-number {
                animation: vmCommunityNumberPulse 3.4s ease-in-out infinite;
                transform-origin: left center;
            }

            .community-stat-card--delayed .community-stat-number { animation-delay: -1.7s; }

            .community-photo {
                animation: vmCommunityPhotoGlow 5s ease-in-out infinite alternate;
            }

            .community-photo--delayed { animation-delay: -2.5s; }

            .community-showcase-section::before {
                content: '';
                position: absolute;
                inset: 0;
                background:
                    radial-gradient(circle at 12% 22%, rgba(237, 28, 36, .11), transparent 28%),
                    radial-gradient(circle at 88% 74%, rgba(23, 63, 122, .10), transparent 30%);
                background-size: 145% 145%;
                pointer-events: none;
                animation: vmCommunityAmbientFlow 10s ease-in-out infinite alternate;
            }

            .community-section-label {
                display: inline-flex;
                padding: .5rem 1rem;
                border: 1px solid rgba(237, 28, 36, .22);
                border-radius: 999px;
                background: rgba(255, 255, 255, .72);
                box-shadow: 0 10px 24px -18px rgba(237, 28, 36, .7);
                backdrop-filter: blur(6px);
            }

            .community-section-title {
                position: relative;
                width: fit-content;
                padding-bottom: .9rem;
            }

            .community-section-title::after {
                content: '';
                position: absolute;
                left: 0;
                bottom: 0;
                width: 68%;
                height: 4px;
                border-radius: 999px;
                background: linear-gradient(90deg, #ed1c24, #f5a6ae, #ffffff, #173f7a, #ed1c24);
                background-size: 260% 100%;
                animation: vmCommunityTitleLine 4.8s linear infinite;
            }

            .community-description {
                padding-left: 1.25rem;
                border-left: 3px solid rgba(237, 28, 36, .72);
            }

            .community-cta {
                position: relative;
                overflow: hidden;
                animation: vmCommunityButtonPulse 4s ease-in-out infinite;
            }

            .community-cta::after {
                content: '';
                position: absolute;
                top: -70%;
                left: -35%;
                width: 24%;
                height: 240%;
                background: rgba(255, 255, 255, .48);
                filter: blur(5px);
                transform: rotate(18deg);
                pointer-events: none;
                animation: vmCommunityButtonShine 4.5s ease-in-out infinite;
            }

            @keyframes vmCommunityCardBackground {
                to { background-position: 0 0, 19px 19px, 0 0; }
            }

            @keyframes vmCommunityCardGlow {
                to { box-shadow: 0 22px 46px -27px rgba(23, 63, 122, .36), 0 0 28px -15px rgba(237, 28, 36, .38); }
            }

            @keyframes vmCommunityBorderFlow {
                to { background-position: 280% 0; }
            }

            @keyframes vmCommunityNumberPulse {
                0%, 100% { transform: scale(1); text-shadow: 0 0 0 transparent; }
                50% { transform: scale(1.045); text-shadow: 0 0 18px rgba(237, 28, 36, .24); }
            }

            @keyframes vmCommunityPhotoGlow {
                from { border-color: rgba(237, 28, 36, .24); box-shadow: 0 14px 30px -25px rgba(237, 28, 36, .35); }
                to { border-color: rgba(23, 63, 122, .52); box-shadow: 0 24px 48px -25px rgba(23, 63, 122, .42), 0 0 24px -14px rgba(237, 28, 36, .38); }
            }

            @keyframes vmCommunityAmbientFlow {
                to { background-position: 12% 8%; opacity: .78; }
            }

            @keyframes vmCommunityTitleLine {
                to { background-position: 260% 0; }
            }

            @keyframes vmCommunityButtonPulse {
                0%, 100% { box-shadow: 0 10px 24px -15px rgba(237, 28, 36, .50); }
                50% { box-shadow: 0 15px 34px -13px rgba(237, 28, 36, .72); }
            }

            @keyframes vmCommunityButtonShine {
                0%, 22% { left: -35%; opacity: 0; }
                38% { opacity: 1; }
                68% { left: 118%; opacity: .7; }
                80%, 100% { left: 118%; opacity: 0; }
            }

            @media (prefers-reduced-motion: reduce) {
                .community-stat-card,
                .community-stat-card::before,
                .community-stat-number,
                .community-photo,
                .community-showcase-section::before,
                .community-section-title::after,
                .community-cta,
                .community-cta::after { animation: none; }
            }
        </style>
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div class="space-y-6 reveal-left">
                    <span class="vm-section-label community-section-label">{{ $siteSettings['about_community_badge'] ?? 'Familia Villa María' }}</span>
                    <h2 class="community-section-title text-3xl sm:text-4xl font-bold text-vm-red tracking-tight leading-tight">{{ $siteSettings['about_community_title'] ?? 'Nuestra Comunidad' }}</h2>
                    <p class="community-description text-slate-600 text-base leading-relaxed">{{ $siteSettings['about_community_desc'] ?? 'Creemos firmemente en la alianza entre la escuela, los padres de familia y los educadores. Juntos creamos un ecosistema formativo cálido, respetuoso y estimulante.' }}</p>
                    <div class="grid grid-cols-2 gap-4 pt-2">
                        <div class="vm-card community-stat-card p-6 space-y-2">
                            <div class="vm-icon-badge vm-icon-red mb-1"><x-heroicon-o-academic-cap class="w-6 h-6" /></div>
                            <p class="community-stat-number text-3xl font-bold text-vm-red">{{ $siteSettings['about_stat_1_number'] ?? '+1,200' }}</p>
                            <p class="text-xs text-slate-500 font-medium">{{ $siteSettings['about_stat_1_label'] ?? 'Estudiantes en formación' }}</p>
                        </div>
                        <div class="vm-card community-stat-card community-stat-card--delayed p-6 space-y-2">
                            <div class="vm-icon-badge vm-icon-blue mb-1"><x-heroicon-o-user-group class="w-6 h-6" /></div>
                            <p class="community-stat-number text-3xl font-bold text-vm-red">{{ $siteSettings['about_stat_2_number'] ?? '+60' }}</p>
                            <p class="text-xs text-slate-500 font-medium">{{ $siteSettings['about_stat_2_label'] ?? 'Docentes especialistas' }}</p>
                        </div>
                    </div>
                    <div class="pt-2">
                        <a href="{{ route('teachers') }}" class="community-cta px-6 py-3 rounded-xl bg-vm-red text-white text-xs font-bold hover:bg-vm-red-dark transition-colors inline-block shadow-sm">{{ $siteSettings['about_teachers_btn_text'] ?? 'Conoce a nuestros docentes →' }}</a>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4 reveal-right">
                    @php
                        $com1 = isset($communityImages) ? $communityImages->get(0) : null;
                        $com2 = isset($communityImages) ? $communityImages->get(1) : null;
                        $com1Url = $com1?->image_url ?? 'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?auto=format&fit=crop&w=600&q=80';
                        $com2Url = $com2?->image_url ?? 'https://images.unsplash.com/photo-1571260899304-425eee4c7efc?auto=format&fit=crop&w=600&q=80';
                    @endphp
                    <img src="{{ $com1Url }}" alt="{{ $com1?->title ?? 'Comunidad Villa María' }}" class="community-photo w-full h-64 object-cover rounded-2xl border border-slate-100 shadow-md">
                    <img src="{{ $com2Url }}" alt="{{ $com2?->title ?? 'Estudiantes en el patio' }}" class="community-photo community-photo--delayed w-full h-64 object-cover rounded-2xl border border-slate-100 shadow-md mt-8">
                </div>
            </div>
        </div>
    </section>
    <x-cta-admission />
@endsection
