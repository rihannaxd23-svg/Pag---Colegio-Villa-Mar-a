@extends('layouts.app')
@section('title', 'Nuestras Sedes — Sede Principal y Sede Campestre')
@section('content')
    <x-breadcrumbs :items="['Nuestras Sedes' => '']" />
    <!-- Header Banner -->
    <section class="py-20 bg-vm-red bg-gradient-to-b from-vm-red-dark via-vm-red/90 to-vm-red-dark text-white relative overflow-hidden">
        
        <!-- Imagen de fondo administrable desde Galería con degradado institucional -->
        <div class="absolute inset-0 pointer-events-none overflow-hidden">
            @php
                $bgUrl = $bannerImage?->image_url ?? 'https://images.unsplash.com/photo-1541829070764-84a7d30dd3f3?auto=format&fit=crop&w=1920&q=80';
            @endphp
            <img src="{{ $bgUrl }}" alt="{{ $bannerImage?->title ?? 'Nuestras Sedes — Colegio Villa María' }}" class="w-full h-full object-cover opacity-50 scale-105 filter brightness-90">
            <div class="absolute inset-0 bg-gradient-to-t from-vm-red-dark/95 via-vm-red/60 to-vm-red-dark/85"></div>
            <div class="absolute -top-32 -left-32 w-[500px] h-[500px] bg-gradient-to-br from-vm-red/20 via-vm-red-dark/10 to-transparent rounded-full blur-[120px] pointer-events-none"></div>
            <div class="absolute -bottom-32 -right-32 w-[500px] h-[500px] bg-white/10 rounded-full blur-[100px] pointer-events-none"></div>
        </div>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="max-w-3xl space-y-4 reveal">
                <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/15 border border-white/30 text-white text-xs font-black uppercase tracking-widest">Presencia e Infraestructura</span>
                <h1 class="text-4xl sm:text-6xl font-black tracking-tight uppercase">Nuestras Sedes</h1>
                <p class="text-slate-200 text-lg sm:text-xl font-light leading-relaxed">Espacios modernos, seguros y diseñados especialmente para la formación académica y recreativa de nuestras estudiantes.</p>
            </div>
        </div>
    </section>

    <section class="py-20 bg-vm-red/[0.08] text-slate-900 relative overflow-hidden">
        <div class="absolute -top-32 -right-32 w-[500px] h-[500px] bg-vm-red/5 rounded-full blur-[120px] pointer-events-none"></div>
        <div class="absolute -bottom-32 -left-32 w-[450px] h-[450px] bg-vm-blue-light/30 rounded-full blur-[100px] pointer-events-none"></div>
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-16">
            @forelse($campuses as $index => $campus)
                <div class="vm-card p-6 sm:p-10 reveal">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                        <div class="lg:col-span-6 space-y-6">
                            <span class="vm-badge">Sede Oficial 0{{ $index + 1 }}</span>
                            <h2 class="text-3xl sm:text-4xl font-bold text-vm-red tracking-tight">{{ $campus->name }}</h2>
                            <p class="text-slate-600 text-base leading-relaxed">{{ $campus->description }}</p>
                            <div class="space-y-3.5 text-sm text-slate-700 bg-slate-50/70 p-6 rounded-2xl border border-slate-100">
                                <p class="flex items-start gap-3"><span class="vm-icon-badge vm-icon-red w-7 h-7 text-xs shrink-0">📍</span><span><strong>Dirección:</strong> {{ $campus->address }}</span></p>
                                @if($campus->phone)<p class="flex items-center gap-3"><span class="vm-icon-badge vm-icon-blue w-7 h-7 text-xs shrink-0">📞</span><span><strong>Teléfono:</strong> {{ $campus->phone }}</span></p>@endif
                                @if($campus->schedule)<p class="flex items-center gap-3"><span class="vm-icon-badge vm-icon-gold w-7 h-7 text-xs shrink-0">⏰</span><span><strong>Horario:</strong> {{ $campus->schedule }}</span></p>@endif
                            </div>
                            <div class="flex gap-4 pt-2">
                                <a href="{{ route('contact') }}" class="px-6 py-3 rounded-xl bg-vm-red hover:bg-vm-red-dark text-white text-xs font-bold uppercase tracking-wider transition-colors shadow-sm">Agendar Visita</a>
                            </div>
                        </div>
                        <div class="lg:col-span-6">
                            <div class="rounded-2xl overflow-hidden h-80 sm:h-96 border border-slate-100 shadow-md">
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

