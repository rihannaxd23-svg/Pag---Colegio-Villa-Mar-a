@extends('layouts.app')
@section('title', 'Nuestras Sedes — Sede Principal y Sede Campestre')
@section('content')
    <x-breadcrumbs :items="['Nuestras Sedes' => '']" />
        <!-- Header Banner Estandarizado -->
    @php
        $bannerSetting = $siteSettings['banner_campuses']->value ?? ($settings['banner_campuses']->value ?? null);
        $bgUrl = $bannerSetting
            ? (str_starts_with($bannerSetting, 'http') ? $bannerSetting : asset('storage/' . $bannerSetting))
            : ($bannerImage?->image_url ?? 'https://images.unsplash.com/photo-1541829070764-84a7d30dd3f3?auto=format&fit=crop&w=1920&q=80');
        $headerBadge = $siteSettings['campuses_banner_badge']->value ?? ($settings['campuses_banner_badge']->value ?? 'Presencia e Infraestructura');
        $headerTitle = $siteSettings['campuses_banner_title']->value ?? ($settings['campuses_banner_title']->value ?? 'Nuestras Sedes');
        $headerDesc  = $siteSettings['campuses_banner_desc']->value ?? ($settings['campuses_banner_desc']->value ?? 'Espacios modernos, seguros y diseñados especialmente para la formación académica y recreativa de nuestras estudiantes.');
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
            /* Diseño y animaciones exclusivos de las tarjetas de sedes. */
            .campus-detail-card {
                isolation: isolate;
                position: relative;
                overflow: hidden;
                background-image:
                    radial-gradient(circle at 90% 14%, rgba(23, 63, 122, .09), transparent 29%),
                    radial-gradient(circle at 8% 90%, rgba(237, 28, 36, .08), transparent 27%),
                    repeating-linear-gradient(135deg, rgba(237, 28, 36, .035) 0 1px, transparent 1px 18px),
                    radial-gradient(rgba(23, 63, 122, .08) 1px, transparent 1px),
                    linear-gradient(135deg, #ffffff, #fbfcff) !important;
                background-size: 100% 100%, 100% 100%, 100% 100%, 22px 22px, 100% 100%;
                animation: vmCampusDetailBackground 14s linear infinite, vmCampusDetailGlow 5s ease-in-out infinite alternate;
                animation-delay: var(--campus-delay, 0s);
            }

            .campus-detail-card::before {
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
                animation: vmCampusDetailBorder 9s linear infinite;
                animation-delay: var(--campus-delay, 0s);
            }

            .campus-detail-card::after {
                content: '';
                position: absolute;
                left: 38%;
                bottom: -150px;
                width: 340px;
                height: 340px;
                border-radius: 50%;
                border: 1px solid rgba(237, 28, 36, .11);
                background: conic-gradient(from 45deg, rgba(237, 28, 36, .10), transparent 28%, rgba(23, 63, 122, .09) 52%, transparent 76%, rgba(237, 28, 36, .10));
                box-shadow: inset 0 0 40px rgba(255, 255, 255, .75), 0 0 40px rgba(23, 63, 122, .07);
                pointer-events: none;
                z-index: 0;
                animation: vmCampusBackdropOrbit 16s linear infinite;
                animation-delay: var(--campus-delay, 0s);
            }

            .campus-detail-card > * { position: relative; z-index: 1; }

            .campus-detail-badge,
            .campus-info-icon {
                animation: vmCampusDetailPulse 3.5s ease-in-out infinite;
                animation-delay: var(--campus-delay, 0s);
            }

            .campus-info-panel {
                background-image:
                    radial-gradient(circle at 92% 20%, rgba(237, 28, 36, .08), transparent 31%),
                    linear-gradient(135deg, rgba(248, 250, 252, .92), rgba(239, 246, 255, .82)) !important;
                animation: vmCampusInfoGlow 4.8s ease-in-out infinite alternate;
                animation-delay: var(--campus-delay, 0s);
            }

            .campus-photo-frame {
                isolation: isolate;
                position: relative;
                animation: vmCampusPhotoGlow 5s ease-in-out infinite alternate;
                animation-delay: var(--campus-delay, 0s);
            }

            .campus-photo-frame::before {
                content: '';
                position: absolute;
                inset: 0;
                padding: 3px;
                border-radius: inherit;
                background: linear-gradient(115deg, #ed1c24, #ffffff, #173f7a, #c7def4, #ed1c24);
                background-size: 280% 100%;
                -webkit-mask: linear-gradient(#000 0 0) content-box, linear-gradient(#000 0 0);
                -webkit-mask-composite: xor;
                mask-composite: exclude;
                pointer-events: none;
                z-index: 5;
                animation: vmCampusPhotoBorder 7s linear infinite;
                animation-delay: var(--campus-delay, 0s);
            }

            .campus-visit-button {
                position: relative;
                overflow: hidden;
                animation: vmCampusButtonGlow 4s ease-in-out infinite alternate;
            }

            .campus-visit-button::after {
                content: '';
                position: absolute;
                top: -80%;
                left: -30%;
                width: 20%;
                height: 260%;
                background: rgba(255, 255, 255, .55);
                filter: blur(5px);
                transform: rotate(18deg);
                pointer-events: none;
                animation: vmCampusButtonShine 4.8s ease-in-out infinite;
                animation-delay: var(--campus-delay, 0s);
            }

            @keyframes vmCampusDetailBackground {
                to { background-position: 0 0, 0 0, 18px 18px, 22px 22px, 0 0; }
            }

            @keyframes vmCampusBackdropOrbit {
                to { transform: rotate(360deg); }
            }

            @keyframes vmCampusDetailGlow {
                to { box-shadow: 0 28px 58px -31px rgba(23, 63, 122, .42), 0 0 32px -16px rgba(237, 28, 36, .42); }
            }

            @keyframes vmCampusDetailBorder {
                to { background-position: 280% 0; }
            }

            @keyframes vmCampusPhotoBorder {
                to { background-position: 280% 0; }
            }

            @keyframes vmCampusDetailPulse {
                0%, 100% { transform: scale(1); }
                50% { transform: scale(1.07); filter: drop-shadow(0 0 7px rgba(237, 28, 36, .30)); }
            }

            @keyframes vmCampusInfoGlow {
                to { border-color: rgba(23, 63, 122, .22); box-shadow: 0 18px 38px -28px rgba(23, 63, 122, .42); }
            }

            @keyframes vmCampusPhotoGlow {
                to { box-shadow: 0 26px 52px -27px rgba(23, 63, 122, .48), 0 0 28px -15px rgba(237, 28, 36, .42); }
            }

            @keyframes vmCampusButtonGlow {
                to { box-shadow: 0 14px 30px -13px rgba(237, 28, 36, .62); }
            }

            @keyframes vmCampusButtonShine {
                0%, 22% { left: -30%; opacity: 0; }
                38% { opacity: 1; }
                68% { left: 115%; opacity: .7; }
                80%, 100% { left: 115%; opacity: 0; }
            }

            @media (prefers-reduced-motion: reduce) {
                .campus-detail-card,
                .campus-detail-card::before,
                .campus-detail-card::after,
                .campus-detail-badge,
                .campus-info-icon,
                .campus-info-panel,
                .campus-photo-frame,
                .campus-photo-frame::before,
                .campus-visit-button,
                .campus-visit-button::after { animation: none; }
            }
        </style>
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-16">
            @forelse($campuses as $index => $campus)
                <div class="vm-card campus-detail-card p-6 sm:p-10 reveal {{ $index % 2 == 1 ? 'border-t-4 border-t-vm-blue' : '' }}" style="--campus-delay: {{ -($index * 2.2) }}s;">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                        <div class="lg:col-span-6 space-y-6">
                            <span class="vm-badge campus-detail-badge {{ $index % 2 == 1 ? 'vm-badge-blue' : '' }}">Sede Oficial 0{{ $index + 1 }}</span>
                            <h2 class="text-3xl sm:text-4xl font-bold text-vm-red tracking-tight">{{ $campus->name }}</h2>
                            <p class="text-slate-600 text-base leading-relaxed">{{ $campus->description }}</p>
                            <div class="campus-info-panel space-y-3.5 text-sm text-slate-700 bg-slate-50/70 p-6 rounded-2xl border border-slate-100">
                                <p class="flex items-start gap-3"><span class="campus-info-icon vm-icon-badge vm-icon-red w-7 h-7 shrink-0"><x-heroicon-o-map-pin class="w-4 h-4" /></span><span><strong>Dirección:</strong> {{ $campus->address }}</span></p>
                                @if($campus->phone)<p class="flex items-center gap-3"><span class="campus-info-icon vm-icon-badge vm-icon-blue w-7 h-7 shrink-0"><x-heroicon-o-phone class="w-4 h-4" /></span><span><strong>Teléfono:</strong> {{ $campus->phone }}</span></p>@endif
                                @if($campus->schedule)<p class="flex items-center gap-3"><span class="campus-info-icon vm-icon-badge vm-icon-blue w-7 h-7 shrink-0"><x-heroicon-o-clock class="w-4 h-4" /></span><span><strong>Horario:</strong> {{ $campus->schedule }}</span></p>@endif
                            </div>
                            <div class="flex gap-4 pt-2">
                                <a href="{{ route('contact') }}" class="campus-visit-button px-6 py-3 rounded-xl {{ $index % 2 == 1 ? 'bg-vm-blue hover:bg-vm-blue-dark' : 'bg-vm-red hover:bg-vm-red-dark' }} text-white text-xs font-bold uppercase tracking-wider transition-colors shadow-sm">Agendar Visita</a>
                            </div>
                        </div>
                        <div class="lg:col-span-6">
                            <div class="campus-photo-frame rounded-2xl overflow-hidden h-80 sm:h-96 border border-slate-100 shadow-md">
                                <img src="{{ $campus->cover_image_url ?? 'https://images.unsplash.com/photo-1541829070764-84a7d30dd3f3?auto=format&fit=crop&w=800&q=80' }}" alt="{{ $campus->name }}" class="w-full h-full object-cover">
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-slate-400 text-center py-12">Sedes disponibles próximamente.</p>
            @endforelse
        </div>
    </section>
    <x-cta-admission />
@endsection
