@extends('layouts.app')
@section('title', 'Directiva y Docentes — Plana Pedagógica')
@section('content')
    <x-breadcrumbs :items="['Directiva y Docentes' => '']" />
    <!-- Header Banner -->
    <section class="py-20 bg-vm-red bg-gradient-to-b from-vm-red-dark via-vm-red/90 to-vm-red-dark text-white relative overflow-hidden">
        
        <!-- Imagen de fondo administrable desde Galería con degradado institucional -->
        <div class="absolute inset-0 pointer-events-none overflow-hidden">
            @php
                $bgUrl = $bannerImage?->image_url ?? 'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?auto=format&fit=crop&w=1920&q=80';
            @endphp
            <img src="{{ $bgUrl }}" alt="{{ $bannerImage?->title ?? 'Directiva y Docentes — Colegio Villa María' }}" class="w-full h-full object-cover opacity-50 scale-105 filter brightness-90">
            <div class="absolute inset-0 bg-gradient-to-t from-vm-red-dark/95 via-vm-red/60 to-vm-red-dark/85"></div>
            <div class="absolute -top-32 -left-32 w-[500px] h-[500px] bg-gradient-to-br from-vm-red/20 via-vm-red-dark/10 to-transparent rounded-full blur-[120px] pointer-events-none"></div>
            <div class="absolute -bottom-32 -right-32 w-[500px] h-[500px] bg-white/10 rounded-full blur-[100px] pointer-events-none"></div>
        </div>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="max-w-3xl space-y-4 reveal">
                <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/15 border border-white/30 text-white text-xs font-black uppercase tracking-widest">Excelencia Profesional</span>
                <h1 class="text-4xl sm:text-6xl font-black tracking-tight uppercase">Directiva y Docentes</h1>
                <p class="text-slate-200 text-lg sm:text-xl font-light leading-relaxed">Un equipo pedagógico altamente calificado, comprometido con la vocación docente y la formación integral.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-vm-red/[0.08] text-slate-900 relative overflow-hidden">
        <div class="absolute -top-32 -right-32 w-[500px] h-[500px] bg-vm-red/5 rounded-full blur-[120px] pointer-events-none"></div>
        <div class="absolute -bottom-32 -left-32 w-[450px] h-[450px] bg-vm-blue-light/30 rounded-full blur-[100px] pointer-events-none"></div>
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Filtros -->
            <div class="flex flex-wrap items-center justify-center gap-2 mb-12 reveal">
                <a href="{{ route('teachers', ['type' => 'all']) }}" class="px-5 py-2.5 rounded-full text-xs font-bold transition-all {{ $type === 'all' ? 'bg-vm-red text-white shadow-md' : 'bg-white text-slate-700 hover:bg-slate-100 border border-slate-200' }}">Todos ({{ $counts['all'] ?? 0 }})</a>
                <a href="{{ route('teachers', ['type' => 'directiva']) }}" class="px-5 py-2.5 rounded-full text-xs font-bold transition-all {{ $type === 'directiva' ? 'bg-vm-red text-white shadow-md' : 'bg-white text-slate-700 hover:bg-slate-100 border border-slate-200' }}">Directiva ({{ $counts['directiva'] ?? 0 }})</a>
                <a href="{{ route('teachers', ['type' => 'estimulacion']) }}" class="px-5 py-2.5 rounded-full text-xs font-bold transition-all {{ $type === 'estimulacion' ? 'bg-vm-red text-white shadow-md' : 'bg-white text-slate-700 hover:bg-slate-100 border border-slate-200' }}">Estimulación ({{ $counts['estimulacion'] ?? 0 }})</a>
                <a href="{{ route('teachers', ['type' => 'inicial']) }}" class="px-5 py-2.5 rounded-full text-xs font-bold transition-all {{ $type === 'inicial' ? 'bg-vm-red text-white shadow-md' : 'bg-white text-slate-700 hover:bg-slate-100 border border-slate-200' }}">Inicial ({{ $counts['inicial'] ?? 0 }})</a>
                <a href="{{ route('teachers', ['type' => 'primaria']) }}" class="px-5 py-2.5 rounded-full text-xs font-bold transition-all {{ $type === 'primaria' ? 'bg-vm-red text-white shadow-md' : 'bg-white text-slate-700 hover:bg-slate-100 border border-slate-200' }}">Primaria ({{ $counts['primaria'] ?? 0 }})</a>
                <a href="{{ route('teachers', ['type' => 'secundaria']) }}" class="px-5 py-2.5 rounded-full text-xs font-bold transition-all {{ $type === 'secundaria' ? 'bg-vm-red text-white shadow-md' : 'bg-white text-slate-700 hover:bg-slate-100 border border-slate-200' }}">Secundaria ({{ $counts['secundaria'] ?? 0 }})</a>
                <a href="{{ route('teachers', ['type' => 'especialidad']) }}" class="px-5 py-2.5 rounded-full text-xs font-bold transition-all {{ $type === 'especialidad' ? 'bg-vm-red text-white shadow-md' : 'bg-white text-slate-700 hover:bg-slate-100 border border-slate-200' }}">Especialidad ({{ $counts['especialidad'] ?? 0 }})</a>
            </div>

            <!-- Grid Docentes -->
            <div data-stagger-grid class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                @forelse($teachers as $index => $teacher)
                    <div class="vm-card p-6 text-center transition-all flex flex-col items-center justify-between group">
                        <div class="w-full flex flex-col items-center space-y-4">
                            <div class="relative overflow-hidden rounded-full w-28 h-28 border-4 border-slate-50 shadow-md">
                                <img src="{{ $teacher->photo_url }}" alt="{{ $teacher->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                                <span class="absolute bottom-0 right-0 px-2 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider bg-vm-red text-white z-10 shadow-xs">{{ $teacher->type }}</span>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-vm-red leading-snug">{{ $teacher->name }}</h3>
                                <p class="text-xs font-bold text-vm-red uppercase tracking-wider mt-1">{{ $teacher->position }}</p>
                            </div>
                            @if($teacher->bio)<p class="text-xs text-slate-600 leading-relaxed line-clamp-3">{{ $teacher->bio }}</p>@endif
                        </div>
                        @if($teacher->email)
                            <div class="pt-4 border-t border-slate-100 w-full mt-4">
                                <a href="mailto:{{ $teacher->email }}" class="text-[11px] text-slate-500 hover:text-vm-red transition-colors flex items-center justify-center gap-1.5 font-medium"><span>✉️</span> {{ $teacher->email }}</a>
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="col-span-4 text-center py-16 text-slate-400">No se encontraron docentes en esta categoría.</div>
                @endforelse
            </div>
        </div>
    </section>
    <x-cta-admission />
@endsection

