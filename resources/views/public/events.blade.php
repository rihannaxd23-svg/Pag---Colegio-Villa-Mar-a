@extends('layouts.app')
@section('title', 'Calendario de Eventos — Actividades y Ceremonias')
@section('content')
    <x-breadcrumbs :items="['Eventos' => '']" />
        <!-- Header Banner Estandarizado -->
    @php
        $bannerSetting = $siteSettings['banner_events']->value ?? ($settings['banner_events']->value ?? null);
        $bgUrl = $bannerSetting
            ? (str_starts_with($bannerSetting, 'http') ? $bannerSetting : asset('storage/' . $bannerSetting))
            : ($bannerImage?->image_url ?? 'https://images.unsplash.com/photo-1511578314322-379afb476865?auto=format&fit=crop&w=1920&q=80');
        $headerBadge = $siteSettings['events_banner_badge']->value ?? ($settings['events_banner_badge']->value ?? 'Vida Institucional');
        $headerTitle = $siteSettings['events_banner_title']->value ?? ($settings['events_banner_title']->value ?? 'Eventos y Actividades');
        $headerDesc  = $siteSettings['events_banner_desc']->value ?? ($settings['events_banner_desc']->value ?? 'Entérate de las actividades académicas, deportivas, cívicas y culturales programadas en nuestra comunidad.');
    @endphp
    <x-banner-header 
        :title="$headerTitle"
        :badge="$headerBadge"
        :description="$headerDesc"
        :bg-url="$bgUrl"
        :bg-alt="$bannerImage?->title ?? $headerTitle"
    />

    <section class="py-16 bg-vm-blue-vivid/[0.06] text-slate-900 relative overflow-hidden">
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
                                @if($event->location)<p class="flex items-center gap-2"><span class="vm-icon-badge vm-icon-red w-5 h-5 shrink-0"><x-heroicon-o-map-pin class="w-3 h-3" /></span> <span>{{ $event->location }}</span></p>@endif
                                @if($event->event_date)<p class="flex items-center gap-2"><span class="vm-icon-badge vm-icon-blue w-5 h-5 shrink-0"><x-heroicon-o-clock class="w-3 h-3" /></span> <span>{{ $event->event_date->format('H:i A') }}</span></p>@endif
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

