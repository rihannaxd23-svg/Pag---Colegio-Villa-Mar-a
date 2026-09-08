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
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div data-stagger-grid class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($facilities as $index => $facility)
                    <div class="vm-card overflow-hidden flex flex-col justify-between group">
                        <div>
                            <div class="h-64 overflow-hidden relative cursor-pointer lightbox-trigger" data-img="{{ $facility->cover_image_url ?? 'https://images.unsplash.com/photo-1562774053-701939374585?auto=format&fit=crop&w=800&q=80' }}" data-title="{{ $facility->name }}">
                                <img src="{{ $facility->cover_image_url ?? 'https://images.unsplash.com/photo-1562774053-701939374585?auto=format&fit=crop&w=800&q=80' }}" alt="{{ $facility->name }}" class="w-full h-full object-cover {{ $facility->images->count() <= 1 ? 'group-hover:scale-105 transition-transform duration-500' : '' }}">
                                @if($facility->images->count() > 1)
                                    <img src="{{ $facility->images[1]->image_url ?? $facility->cover_image_url ?? 'https://images.unsplash.com/photo-1562774053-701939374585?auto=format&fit=crop&w=800&q=80' }}" alt="{{ $facility->name }}" class="absolute inset-0 w-full h-full object-cover opacity-0 group-hover:opacity-100 transition-opacity duration-500">
                                @endif

                                <span class="absolute top-4 left-4 vm-badge vm-badge-solid shadow-sm">{{ $facility->category ?? 'Ambiente' }}</span>
                            </div>
                            <div class="p-6 space-y-2">
                                <h3 class="text-xl font-bold text-vm-red tracking-tight">{{ $facility->name }}</h3>
                                <p class="text-slate-600 text-sm leading-relaxed">{{ $facility->description }}</p>
                            </div>
                        </div>
                        <div class="p-6 pt-0">
                            <button type="button" class="w-full py-2.5 text-center rounded-xl bg-slate-50 hover:bg-vm-red hover:text-white text-slate-700 text-xs font-bold transition-colors lightbox-trigger border border-slate-100" data-img="{{ $facility->cover_image_url ?? 'https://images.unsplash.com/photo-1562774053-701939374585?auto=format&fit=crop&w=800&q=80' }}" data-title="{{ $facility->name }}">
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

