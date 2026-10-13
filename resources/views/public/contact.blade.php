@extends('layouts.app')
@section('title', 'Contáctanos — Colegio Villa María')
@section('content')
    <x-breadcrumbs :items="['Contáctanos' => '']" />
        <!-- Header Banner Estandarizado -->
    @php
        $bannerSetting = $siteSettings['banner_contact']->value ?? ($settings['banner_contact']->value ?? null);
        $bgUrl = $bannerSetting
            ? (str_starts_with($bannerSetting, 'http') ? $bannerSetting : asset('storage/' . $bannerSetting))
            : ($bannerImage?->image_url ?? 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1920&q=80');
        $headerBadge = $siteSettings['contact_banner_badge']->value ?? ($settings['contact_banner_badge']->value ?? 'Canales de Atención');
        $headerTitle = $siteSettings['contact_banner_title']->value ?? ($settings['contact_banner_title']->value ?? 'Contáctanos');
        $headerDesc  = $siteSettings['contact_banner_desc']->value ?? ($settings['contact_banner_desc']->value ?? 'Estamos a tu disposición para atender tus consultas, visitas guiadas y solicitudes de información institucional.');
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
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
                <div class="lg:col-span-5 space-y-6 reveal-left">
                    <div class="space-y-2">
                        <span class="vm-section-label">Ubicación y Canales</span>
                        <h2 class="text-3xl font-bold text-vm-red tracking-tight">Nuestras Sedes</h2>
                    </div>
                    <div class="space-y-5">
                        @foreach($campuses as $index => $campus)
                            <div class="vm-card p-6 space-y-4">
                                <div class="flex items-center justify-between">
                                    <h3 class="font-bold text-lg text-vm-red">{{ $campus->name }}</h3>
                                    <span class="vm-badge">Sede {{ $index + 1 }}</span>
                                </div>
                                <div class="space-y-3 text-xs text-slate-600">
                                    <p class="flex items-start gap-2.5"><span class="vm-icon-badge vm-icon-red w-6 h-6 shrink-0"><x-heroicon-o-map-pin class="w-3.5 h-3.5" /></span><span>{{ $campus->address }}</span></p>
                                    @if($campus->phone)<p class="flex items-center gap-2.5"><span class="vm-icon-badge vm-icon-blue w-6 h-6 shrink-0"><x-heroicon-o-phone class="w-3.5 h-3.5" /></span><span>{{ $campus->phone }}</span></p>@endif
                                    @if($campus->schedule)<p class="flex items-center gap-2.5"><span class="vm-icon-badge vm-icon-blue w-6 h-6 shrink-0"><x-heroicon-o-clock class="w-3.5 h-3.5" /></span><span>{{ $campus->schedule }}</span></p>@endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="vm-card p-6 space-y-3 bg-gradient-to-br from-slate-900 to-vm-red-dark text-white">
                        <div class="flex items-center gap-3">
                            <div class="vm-icon-badge vm-icon-blue"><x-heroicon-o-envelope class="w-5 h-5" /></div>
                            <h4 class="font-bold text-sm text-white uppercase tracking-wider">Correo Central</h4>
                        </div>
                        <p class="text-sm font-mono text-slate-200">{{ $siteSettings['school_email']->value ?? 'contacto@colegiovillamaria.edu.pe' }}</p>
                        <p class="text-xs text-slate-300">{{ $siteSettings['office_hours']->value ?? 'Atención telefónica de Lunes a Viernes de 8:00 am a 4:00 pm' }}</p>
                    </div>
                </div>

                <div class="lg:col-span-7 vm-card p-5 sm:p-8 md:p-10 reveal-right">
                    <div class="space-y-2 mb-6">
                        <span class="vm-section-label">Mensaje Directo</span>
                        <h3 class="text-2xl font-bold text-vm-red tracking-tight">Envíanos un Mensaje</h3>
                        <p class="text-xs text-slate-500">Completa el formulario y te responderemos a la brevedad posible.</p>
                    </div>
                    <form action="{{ route('contact.store') }}" method="POST" data-loading class="space-y-4">
                        @csrf
                        <div class="hidden" aria-hidden="true"><input type="text" name="website" tabindex="-1" autocomplete="off"></div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Nombre Completo *</label>
                            <input type="text" name="name" value="{{ old('name') }}" required class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red bg-slate-50/50">
                            @error('name') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Correo Electrónico *</label>
                                <input type="email" name="email" value="{{ old('email') }}" required class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red bg-slate-50/50">
                                @error('email') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Teléfono</label>
                                <input type="tel" name="phone" value="{{ old('phone') }}" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red bg-slate-50/50">
                                @error('phone') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Asunto</label>
                            <input type="text" name="subject" value="{{ old('subject') }}" placeholder="Ej: Consulta de vacantes, información de matrículas, etc." class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red bg-slate-50/50">
                            @error('subject') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Mensaje o Consulta *</label>
                            <textarea name="message" rows="5" required class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red bg-slate-50/50" placeholder="Escriba aquí su consulta...">{{ old('message') }}</textarea>
                            @error('message') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="pt-4">
                            <button type="submit" class="w-full py-4 rounded-xl bg-vm-red hover:bg-vm-red-dark text-white font-bold text-sm uppercase tracking-wider transition-all transform hover:-translate-y-0.5 shadow-lg shadow-vm-red/30">Enviar Consulta</button>
                        </div>
                    </form>
                </div>
            </div>

            @php
                $mapLocations = [
                    [
                        'label' => 'I.E.P. Villa María',
                        'address' => '763W+36G, Barranca 15169, Perú',
                        'title' => 'Sede Principal en Google Maps',
                    ],
                    [
                        'label' => 'Colegio Villa María Barranca–Inicial',
                        'address' => 'Pje. 4 N.º 37, Barranca 15169, Perú · 763V+MW',
                        'title' => 'Sede Inicial en Google Maps',
                    ],
                ];
            @endphp

            @foreach($mapLocations as $mapIndex => $mapLocation)
                @php
                    $mapQuery = rawurlencode($mapLocation['label'] . ', ' . $mapLocation['address']);
                @endphp
                <div class="{{ $mapIndex === 0 ? 'mt-12 sm:mt-16' : 'mt-6' }} reveal">
                    <div class="vm-card overflow-hidden">
                        <div class="flex flex-col gap-3 border-b border-slate-100 px-5 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-7">
                            <div>
                                <span class="vm-section-label">Cómo llegar</span>
                                <h3 class="mt-2 text-xl font-bold tracking-tight text-vm-red sm:text-2xl">{{ $mapLocation['title'] }}</h3>
                                <p class="mt-1 text-xs leading-relaxed text-slate-500 sm:text-sm">{{ $mapLocation['label'] }} · {{ $mapLocation['address'] }}</p>
                            </div>
                            <span class="inline-flex items-center gap-2 self-start rounded-full bg-vm-red px-4 py-2 text-xs font-black uppercase tracking-wider text-white shadow-md shadow-vm-red/20 sm:self-center">
                                <x-heroicon-o-map-pin class="h-4 w-4" />
                                Toca el mapa para abrirlo
                            </span>
                        </div>

                        <div class="group relative h-72 overflow-hidden bg-slate-100 sm:h-96 lg:h-[430px]">
                            <iframe
                                src="https://www.google.com/maps?q={{ $mapQuery }}&amp;output=embed"
                                title="Mapa de {{ $mapLocation['label'] }}"
                                class="h-full w-full border-0 transition duration-500 group-hover:scale-[1.015]"
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"
                                tabindex="-1"
                                aria-hidden="true"></iframe>

                            <a href="https://www.google.com/maps/search/?api=1&amp;query={{ $mapQuery }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               aria-label="Abrir la ubicación de {{ $mapLocation['label'] }} en Google Maps"
                               class="absolute inset-0 flex items-end justify-end p-4 focus:outline-none focus-visible:ring-4 focus-visible:ring-inset focus-visible:ring-vm-red/70 sm:p-6">
                                <span class="inline-flex items-center gap-2 rounded-xl bg-white/95 px-4 py-3 text-xs font-black uppercase tracking-wider text-vm-blue shadow-xl backdrop-blur-sm transition group-hover:-translate-y-1 group-hover:text-vm-red">
                                    Abrir en Google Maps
                                    <x-heroicon-o-arrow-top-right-on-square class="h-4 w-4" />
                                </span>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
@endsection
