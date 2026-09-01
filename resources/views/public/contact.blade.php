@extends('layouts.app')
@section('title', 'Contáctanos — Colegio Villa María')
@section('content')
    <x-breadcrumbs :items="['Contáctanos' => '']" />
    <!-- Header Banner -->
    <section class="py-20 bg-vm-red bg-gradient-to-b from-vm-red-dark via-vm-red/90 to-vm-red-dark text-white relative overflow-hidden">
        
        <!-- Imagen de fondo administrable desde Galería con degradado institucional -->
        <div class="absolute inset-0 pointer-events-none overflow-hidden">
            @php
                $bgUrl = $bannerImage?->image_url ?? 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1920&q=80';
            @endphp
            <img src="{{ $bgUrl }}" alt="{{ $bannerImage?->title ?? 'Contacto y Sedes — Colegio Villa María' }}" class="w-full h-full object-cover opacity-50 scale-105 filter brightness-90">
            <div class="absolute inset-0 bg-gradient-to-t from-vm-red-dark/95 via-vm-red/60 to-vm-red-dark/85"></div>
            <div class="absolute -top-32 -left-32 w-[500px] h-[500px] bg-gradient-to-br from-vm-red/20 via-vm-red-dark/10 to-transparent rounded-full blur-[120px] pointer-events-none"></div>
            <div class="absolute -bottom-32 -right-32 w-[500px] h-[500px] bg-white/10 rounded-full blur-[100px] pointer-events-none"></div>
        </div>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="max-w-3xl space-y-4 reveal">
                <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/15 border border-white/30 text-white text-xs font-black uppercase tracking-widest">Canales de Atención</span>
                <h1 class="text-4xl sm:text-6xl font-black tracking-tight uppercase">Contáctanos</h1>
                <p class="text-slate-200 text-lg sm:text-xl font-light leading-relaxed">Estamos a tu disposición para atender tus consultas, visitas guiadas y solicitudes de información institucional.</p>
            </div>
        </div>
    </section>

    <section class="py-20 bg-vm-red/[0.08] text-slate-900 relative overflow-hidden">
        <div class="absolute -top-32 -right-32 w-[500px] h-[500px] bg-vm-red/5 rounded-full blur-[120px] pointer-events-none"></div>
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
                                    <p class="flex items-start gap-2.5"><span class="vm-icon-badge vm-icon-red w-6 h-6 text-xs shrink-0">📍</span><span>{{ $campus->address }}</span></p>
                                    @if($campus->phone)<p class="flex items-center gap-2.5"><span class="vm-icon-badge vm-icon-blue w-6 h-6 text-xs shrink-0">📞</span><span>{{ $campus->phone }}</span></p>@endif
                                    @if($campus->schedule)<p class="flex items-center gap-2.5"><span class="vm-icon-badge vm-icon-gold w-6 h-6 text-xs shrink-0">⏰</span><span>{{ $campus->schedule }}</span></p>@endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="vm-card p-6 space-y-3 bg-gradient-to-br from-slate-900 to-vm-red-dark text-white">
                        <div class="flex items-center gap-3">
                            <div class="vm-icon-badge vm-icon-gold text-base">✉️</div>
                            <h4 class="font-bold text-sm text-white uppercase tracking-wider">Correo Central</h4>
                        </div>
                        <p class="text-sm font-mono text-slate-200">contacto@colegiovillamaria.edu.pe</p>
                        <p class="text-xs text-slate-300">Atención telefónica de Lunes a Viernes de 8:00 am a 4:00 pm</p>
                    </div>
                </div>

                <div class="lg:col-span-7 vm-card p-8 sm:p-10 reveal-right">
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
        </div>
    </section>
@endsection

