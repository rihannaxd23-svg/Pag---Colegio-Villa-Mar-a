@extends('layouts.app')
@section('title', 'Talleres y Deportes — Vida Extracurricular')
@section('content')
    <x-breadcrumbs :items="['Talleres y Deportes' => '']" />
    <!-- Header Banner -->
    <section class="py-20 bg-vm-red bg-gradient-to-b from-vm-red-dark via-vm-red/90 to-vm-red-dark text-white relative overflow-hidden">
        
        <!-- Imagen de fondo administrable desde Galería con degradado institucional -->
        <div class="absolute inset-0 pointer-events-none overflow-hidden">
            @php
                $bgUrl = $bannerImage?->image_url ?? 'https://images.unsplash.com/photo-1511632765486-a01980e01a18?auto=format&fit=crop&w=1920&q=80';
            @endphp
            <img src="{{ $bgUrl }}" alt="{{ $bannerImage?->title ?? 'Talleres y Deportes — Colegio Villa María' }}" class="w-full h-full object-cover opacity-50 scale-105 filter brightness-90">
            <div class="absolute inset-0 bg-gradient-to-t from-vm-red-dark/95 via-vm-red/60 to-vm-red-dark/85"></div>
            <div class="absolute -top-32 -left-32 w-[500px] h-[500px] bg-gradient-to-br from-vm-red/20 via-vm-red-dark/10 to-transparent rounded-full blur-[120px] pointer-events-none"></div>
            <div class="absolute -bottom-32 -right-32 w-[500px] h-[500px] bg-white/10 rounded-full blur-[100px] pointer-events-none"></div>
        </div>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="max-w-3xl space-y-4 reveal">
                <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/15 border border-white/30 text-white text-xs font-black uppercase tracking-widest">Desarrollo de Talentos</span>
                <h1 class="text-4xl sm:text-6xl font-black tracking-tight uppercase">Talleres y Deportes</h1>
                <p class="text-slate-200 text-lg sm:text-xl font-light leading-relaxed">Fomentamos la disciplina, el arte, la ciencia y la sana competencia a través de una amplia variedad de disciplinas extracurriculares.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-vm-red/[0.08] text-slate-900 relative overflow-hidden">
        <div class="absolute -top-32 -right-32 w-[500px] h-[500px] bg-vm-red/5 rounded-full blur-[120px] pointer-events-none"></div>
        <div class="absolute -bottom-32 -left-32 w-[450px] h-[450px] bg-vm-blue-light/30 rounded-full blur-[100px] pointer-events-none"></div>
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-center justify-center gap-2 mb-12 reveal">
                <a href="{{ route('workshops', ['type' => 'all']) }}" class="px-5 py-2.5 rounded-full text-xs font-bold transition-all {{ $category === 'all' ? 'bg-vm-red text-white shadow-md' : 'bg-white text-slate-700 hover:bg-slate-100 border border-slate-200' }}">Todos</a>
                <a href="{{ route('workshops', ['type' => 'deporte']) }}" class="px-5 py-2.5 rounded-full text-xs font-bold transition-all {{ $category === 'deporte' ? 'bg-vm-red text-white shadow-md' : 'bg-white text-slate-700 hover:bg-slate-100 border border-slate-200' }}">Deportes</a>
                <a href="{{ route('workshops', ['type' => 'arte']) }}" class="px-5 py-2.5 rounded-full text-xs font-bold transition-all {{ $category === 'arte' ? 'bg-vm-red text-white shadow-md' : 'bg-white text-slate-700 hover:bg-slate-100 border border-slate-200' }}">Arte & Música</a>
                <a href="{{ route('workshops', ['type' => 'tecnologia']) }}" class="px-5 py-2.5 rounded-full text-xs font-bold transition-all {{ $category === 'tecnologia' ? 'bg-vm-red text-white shadow-md' : 'bg-white text-slate-700 hover:bg-slate-100 border border-slate-200' }}">Tecnología & STEAM</a>
                <a href="{{ route('workshops', ['type' => 'taller']) }}" class="px-5 py-2.5 rounded-full text-xs font-bold transition-all {{ $category === 'taller' ? 'bg-vm-red text-white shadow-md' : 'bg-white text-slate-700 hover:bg-slate-100 border border-slate-200' }}">Talleres Formativos</a>
            </div>

            <div data-stagger-grid class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($workshops as $index => $workshop)
                    <div class="vm-card overflow-hidden flex flex-col justify-between">
                        <div>
                            @if($workshop->image_url)
                                <div class="h-48 overflow-hidden relative">
                                    <img src="{{ $workshop->image_url }}" alt="{{ $workshop->title }}" class="w-full h-full object-cover">
                                    <span class="absolute top-3 right-3 vm-badge vm-badge-solid shadow-sm">{{ $workshop->type }}</span>
                                </div>
                            @endif
                            <div class="p-6 space-y-3">
                                <h3 class="text-xl font-bold text-vm-red tracking-tight">{{ $workshop->title }}</h3>
                                <p class="text-slate-600 text-sm leading-relaxed">{{ $workshop->description }}</p>
                                @if($workshop->schedule)
                                    <div class="pt-2 text-xs font-mono text-slate-600 flex items-center gap-2">
                                        <span class="vm-icon-badge vm-icon-gold w-5 h-5 text-[10px]">⏰</span>
                                        <span><strong>Horario:</strong> {{ $workshop->schedule }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="p-6 pt-0">
                            <a href="{{ route('contact') }}" class="block w-full py-3 text-center rounded-xl bg-vm-red hover:bg-vm-red-dark text-white text-xs font-bold uppercase tracking-wider transition-colors shadow-sm">Inscribirse / Más Información</a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 text-center py-16 text-slate-400">No hay talleres registrados en esta categoría.</div>
                @endforelse
            </div>
        </div>
    </section>
    <x-cta-admission />
@endsection

