@extends('layouts.app')
@section('title', 'Calendario de Eventos — Actividades y Ceremonias')
@section('content')
    <x-breadcrumbs :items="['Eventos' => '']" />
    <!-- Header Banner -->
    <section class="py-20 bg-vm-red bg-gradient-to-b from-vm-red-dark via-vm-red/90 to-vm-red-dark text-white relative overflow-hidden">
        
        <!-- Imagen de fondo administrable desde Galería con degradado institucional -->
        <div class="absolute inset-0 pointer-events-none overflow-hidden">
            @php
                $bgUrl = $bannerImage?->image_url ?? 'https://images.unsplash.com/photo-1511578314322-379afb476865?auto=format&fit=crop&w=1920&q=80';
            @endphp
            <img src="{{ $bgUrl }}" alt="{{ $bannerImage?->title ?? 'Eventos y Calendario — Colegio Villa María' }}" class="w-full h-full object-cover opacity-50 scale-105 filter brightness-90">
            <div class="absolute inset-0 bg-gradient-to-t from-vm-red-dark/95 via-vm-red/60 to-vm-red-dark/85"></div>
            <div class="absolute -top-32 -left-32 w-[500px] h-[500px] bg-gradient-to-br from-vm-red/20 via-vm-red-dark/10 to-transparent rounded-full blur-[120px] pointer-events-none"></div>
            <div class="absolute -bottom-32 -right-32 w-[500px] h-[500px] bg-white/10 rounded-full blur-[100px] pointer-events-none"></div>
        </div>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="max-w-3xl space-y-4 reveal">
                <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/15 border border-white/30 text-white text-xs font-black uppercase tracking-widest">Vida Institucional</span>
                <h1 class="text-4xl sm:text-6xl font-black tracking-tight uppercase">Eventos y Actividades</h1>
                <p class="text-slate-200 text-lg sm:text-xl font-light leading-relaxed">Entérate de las actividades académicas, deportivas, cívicas y culturales programadas en nuestra comunidad.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-vm-red/[0.08] text-slate-900 relative overflow-hidden">
        <div class="absolute -top-32 -right-32 w-[500px] h-[500px] bg-vm-red/5 rounded-full blur-[120px] pointer-events-none"></div>
        <div class="absolute -bottom-32 -left-32 w-[450px] h-[450px] bg-vm-blue-light/30 rounded-full blur-[100px] pointer-events-none"></div>
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-center justify-center gap-2 mb-12 reveal">
                <a href="{{ route('events', ['category' => 'all']) }}" class="px-5 py-2.5 rounded-full text-xs font-bold transition-all {{ $category === 'all' ? 'bg-vm-red text-white shadow-md' : 'bg-white text-slate-700 hover:bg-slate-100 border border-slate-200' }}">Todos</a>
                <a href="{{ route('events', ['category' => 'academico']) }}" class="px-5 py-2.5 rounded-full text-xs font-bold transition-all {{ $category === 'academico' ? 'bg-vm-red text-white shadow-md' : 'bg-white text-slate-700 hover:bg-slate-100 border border-slate-200' }}">Académicos</a>
                <a href="{{ route('events', ['category' => 'deportivo']) }}" class="px-5 py-2.5 rounded-full text-xs font-bold transition-all {{ $category === 'deportivo' ? 'bg-vm-red text-white shadow-md' : 'bg-white text-slate-700 hover:bg-slate-100 border border-slate-200' }}">Deportes</a>
                <a href="{{ route('events', ['category' => 'cultural']) }}" class="px-5 py-2.5 rounded-full text-xs font-bold transition-all {{ $category === 'cultural' ? 'bg-vm-red text-white shadow-md' : 'bg-white text-slate-700 hover:bg-slate-100 border border-slate-200' }}">Culturales</a>
                <a href="{{ route('events', ['category' => 'institucional']) }}" class="px-5 py-2.5 rounded-full text-xs font-bold transition-all {{ $category === 'institucional' ? 'bg-vm-red text-white shadow-md' : 'bg-white text-slate-700 hover:bg-slate-100 border border-slate-200' }}">Institucionales</a>
            </div>

            <div data-stagger-grid class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @forelse($events as $index => $event)
                    <div class="vm-card p-6 sm:p-8 flex flex-col justify-between">
                        <div class="space-y-4">
                            <div class="flex items-center justify-between">
                                <span class="vm-badge">{{ $event->category }}</span>
                                <span class="text-xs font-mono text-slate-500 font-bold">{{ $event->event_date ? $event->event_date->format('d/m/Y') : '' }}</span>
                            </div>
                            <h3 class="text-xl font-bold text-vm-red tracking-tight">{{ $event->title }}</h3>
                            <p class="text-slate-600 text-sm leading-relaxed line-clamp-3">{{ $event->content }}</p>
                            <div class="space-y-2 pt-3 border-t border-slate-100 text-xs text-slate-600 font-medium">
                                @if($event->location)<p class="flex items-center gap-2"><span class="vm-icon-badge vm-icon-red w-5 h-5 text-[10px]">📍</span> <span>{{ $event->location }}</span></p>@endif
                                @if($event->event_date)<p class="flex items-center gap-2"><span class="vm-icon-badge vm-icon-blue w-5 h-5 text-[10px]">⏰</span> <span>{{ $event->event_date->format('H:i A') }}</span></p>@endif
                            </div>
                        </div>
                        <div class="pt-6 border-t border-slate-100 mt-6">
                            <a href="{{ route('contact') }}" class="block w-full py-3 text-center rounded-xl bg-vm-red hover:bg-vm-red-dark text-white text-xs font-bold uppercase tracking-wider transition-colors shadow-sm">Consultar Asistencia</a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 text-center py-16 text-slate-400">No hay eventos programados en esta categoría.</div>
                @endforelse
            </div>
        </div>
    </section>
    <x-cta-admission />
@endsection

