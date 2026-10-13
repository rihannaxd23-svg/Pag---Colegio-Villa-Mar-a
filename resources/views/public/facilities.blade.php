@extends('layouts.app')
@section('title', 'Nuestra Infraestructura — Espacios de Aprendizaje')
@section('content')
    <x-breadcrumbs :items="['Infraestructura' => '']" />
        <!-- Header Banner Estandarizado -->
    @php
        $bannerSetting = $siteSettings['banner_facilities']->value ?? ($settings['banner_facilities']->value ?? null);
        $bgUrl = $bannerSetting
            ? (str_starts_with($bannerSetting, 'http') ? $bannerSetting : asset('storage/' . $bannerSetting))
            : ($bannerImage?->image_url ?? 'https://images.unsplash.com/photo-1562774053-701939374585?auto=format&fit=crop&w=1920&q=80');
        $headerBadge = $siteSettings['facilities_banner_badge']->value ?? ($settings['facilities_banner_badge']->value ?? 'Ambientes de Vanguardia');
        $headerTitle = $siteSettings['facilities_banner_title']->value ?? ($settings['facilities_banner_title']->value ?? 'Nuestra Infraestructura');
        $headerDesc  = $siteSettings['facilities_banner_desc']->value ?? ($settings['facilities_banner_desc']->value ?? '“Espacios diseñados para aprender, crear y crecer.”');
    @endphp
    <x-banner-header 
        :title="$headerTitle"
        :badge="$headerBadge"
        :description="$headerDesc"
        :bg-url="$bgUrl"
        :bg-alt="$bannerImage?->title ?? $headerTitle"
    />

    <section class="py-20 bg-vm-blue-vivid/[0.06] text-slate-900 relative overflow-hidden">
        <div class="absolute -top-32 -right-32 w-[500px] h-[500px] bg-vm-blue-vivid/5 rounded-full blur-[120px] pointer-events-none"></div>
        <div class="absolute -bottom-32 -left-32 w-[450px] h-[450px] bg-vm-blue-light/30 rounded-full blur-[100px] pointer-events-none"></div>
        <style>
            /* Diseño y animaciones exclusivos de las tarjetas de infraestructura. */
            .facility-page-card {
                isolation: isolate;
                position: relative;
                background-image:
                    radial-gradient(circle at 88% 16%, rgba(237, 28, 36, .08), transparent 28%),
                    radial-gradient(rgba(23, 63, 122, .09) 1px, transparent 1px),
                    linear-gradient(135deg, #ffffff, #fbfcff) !important;
                background-size: 100% 100%, 20px 20px, 100% 100%;
                animation: vmFacilityPageBackground 13s linear infinite, vmFacilityPageGlow 5s ease-in-out infinite alternate;
                animation-delay: var(--facility-delay, 0s);
            }

            .facility-page-card::before {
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
                z-index: 30;
                animation: vmFacilityPageBorder 8s linear infinite;
                animation-delay: var(--facility-delay, 0s);
            }

            .facility-page-card::after {
                content: '';
                position: absolute;
                top: -45%;
                left: -45%;
                width: 32%;
                height: 190%;
                background: linear-gradient(90deg, transparent, rgba(255, 255, 255, .58), rgba(237, 28, 36, .08), transparent);
                filter: blur(8px);
                transform: skewX(-18deg);
                pointer-events: none;
                z-index: 20;
                animation: vmFacilityPageShine 7.5s ease-in-out infinite;
                animation-delay: var(--facility-delay, 0s);
            }

            .facility-page-card > * { position: relative; z-index: 1; }

            .facility-page-photo {
                animation: vmFacilityPagePhoto 5.5s ease-in-out infinite alternate;
                animation-delay: var(--facility-delay, 0s);
            }

            .facility-page-badge {
                animation: vmFacilityBadgePulse 3.6s ease-in-out infinite;
                animation-delay: var(--facility-delay, 0s);
            }

            .facility-page-title {
                position: relative;
                width: fit-content;
                padding-bottom: .6rem;
            }

            .facility-page-title::after {
                content: '';
                position: absolute;
                left: 0;
                bottom: 0;
                width: 72%;
                height: 3px;
                border-radius: 999px;
                background: linear-gradient(90deg, #ed1c24, #f5a6ae, #ffffff, #173f7a, #ed1c24);
                background-size: 260% 100%;
                animation: vmFacilityTitleLine 4.8s linear infinite;
                animation-delay: var(--facility-delay, 0s);
            }

            .facility-page-button {
                position: relative;
                overflow: hidden;
                animation: vmFacilityButtonGlow 4.2s ease-in-out infinite alternate;
                animation-delay: var(--facility-delay, 0s);
            }

            .facility-page-button::after {
                content: '';
                position: absolute;
                top: -80%;
                left: -30%;
                width: 18%;
                height: 260%;
                background: rgba(255, 255, 255, .82);
                filter: blur(4px);
                transform: rotate(18deg);
                pointer-events: none;
                animation: vmFacilityButtonShine 5s ease-in-out infinite;
                animation-delay: var(--facility-delay, 0s);
            }

            @keyframes vmFacilityPageBackground {
                to { background-position: 0 0, 20px 20px, 0 0; }
            }

            @keyframes vmFacilityPageGlow {
                to { box-shadow: 0 25px 52px -29px rgba(23, 63, 122, .40), 0 0 30px -15px rgba(237, 28, 36, .42); }
            }

            @keyframes vmFacilityPageBorder {
                to { background-position: 280% 0; }
            }

            @keyframes vmFacilityPageShine {
                0%, 15% { left: -45%; opacity: 0; }
                30% { opacity: .8; }
                66% { left: 115%; opacity: .55; }
                78%, 100% { left: 115%; opacity: 0; }
            }

            @keyframes vmFacilityPagePhoto {
                from { filter: saturate(1) brightness(1); }
                to { filter: saturate(1.08) brightness(1.035); }
            }

            @keyframes vmFacilityBadgePulse {
                0%, 100% { transform: scale(1); box-shadow: 0 4px 12px -8px rgba(237, 28, 36, .35); }
                50% { transform: scale(1.06); box-shadow: 0 0 22px -7px rgba(237, 28, 36, .68); }
            }

            @keyframes vmFacilityTitleLine {
                to { background-position: 260% 0; }
            }

            @keyframes vmFacilityButtonGlow {
                to { border-color: rgba(237, 28, 36, .32); box-shadow: 0 10px 24px -17px rgba(23, 63, 122, .42); }
            }

            @keyframes vmFacilityButtonShine {
                0%, 22% { left: -30%; opacity: 0; }
                38% { opacity: .9; }
                68% { left: 115%; opacity: .6; }
                80%, 100% { left: 115%; opacity: 0; }
            }

            @media (prefers-reduced-motion: reduce) {
                .facility-page-card,
                .facility-page-card::before,
                .facility-page-card::after,
                .facility-page-photo,
                .facility-page-badge,
                .facility-page-title::after,
                .facility-page-button,
                .facility-page-button::after { animation: none; }
            }
        </style>
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div data-stagger-grid class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($facilities as $index => $facility)
                    <div class="vm-card facility-page-card overflow-hidden flex flex-col justify-between group" style="--facility-delay: {{ -($index * 0.9) }}s;">
                        <div>
                            <div class="h-64 overflow-hidden relative cursor-pointer lightbox-trigger" data-img="{{ $facility->cover_image_url ?? 'https://images.unsplash.com/photo-1562774053-701939374585?auto=format&fit=crop&w=800&q=80' }}" data-title="{{ $facility->name }}">
                                <img src="{{ $facility->cover_image_url ?? 'https://images.unsplash.com/photo-1562774053-701939374585?auto=format&fit=crop&w=800&q=80' }}" alt="{{ $facility->name }}" class="facility-page-photo w-full h-full object-cover {{ $facility->images->count() <= 1 ? 'group-hover:scale-105 transition-transform duration-500' : '' }}">
                                @if($facility->images->count() > 1)
                                    <img src="{{ $facility->images[1]->image_url ?? $facility->cover_image_url ?? 'https://images.unsplash.com/photo-1562774053-701939374585?auto=format&fit=crop&w=800&q=80' }}" alt="{{ $facility->name }}" class="facility-page-photo absolute inset-0 w-full h-full object-cover opacity-0 group-hover:opacity-100 transition-opacity duration-500">
                                @endif

                                <span class="facility-page-badge absolute top-4 left-4 vm-badge vm-badge-solid shadow-sm">{{ $facility->category ?? 'Ambiente' }}</span>
                            </div>
                            <div class="p-6 space-y-2">
                                <h3 class="facility-page-title text-xl font-bold text-vm-red tracking-tight">{{ $facility->name }}</h3>
                                <p class="text-slate-600 text-sm leading-relaxed">{{ $facility->description }}</p>
                            </div>
                        </div>
                        <div class="p-6 pt-0">
                            <button type="button" class="facility-page-button w-full py-2.5 text-center rounded-xl bg-slate-50 hover:bg-vm-red hover:text-white text-slate-700 text-xs font-bold transition-colors lightbox-trigger border border-slate-100" data-img="{{ $facility->cover_image_url ?? 'https://images.unsplash.com/photo-1562774053-701939374585?auto=format&fit=crop&w=800&q=80' }}" data-title="{{ $facility->name }}">
                                <x-heroicon-o-magnifying-glass class="w-4 h-4 inline mr-1" /> Ver en Pantalla Completa
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 text-center py-16 text-slate-400">Galería en proceso de actualización.</div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Modal Lightbox -->
    <div id="lightbox-modal" class="fixed inset-0 z-50 bg-black/90 backdrop-blur-md hidden flex items-center justify-center p-4">
        <button id="lightbox-close" class="absolute top-6 right-6 text-white text-3xl font-bold hover:text-vm-red transition-colors">&times;</button>
        <div class="max-w-4xl w-full text-center space-y-4">
            <img id="lightbox-img" src="" alt="Infraestructura" class="max-h-[75vh] mx-auto rounded-2xl shadow-2xl object-contain border border-slate-800">
            <h3 id="lightbox-caption" class="text-white text-lg font-bold"></h3>
        </div>
    </div>
    <x-cta-admission />
@endsection
