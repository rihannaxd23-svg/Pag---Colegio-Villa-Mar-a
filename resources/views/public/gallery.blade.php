@extends('layouts.app')
@section('title', 'Galería Institucional — Momentos, Vida Escolar y Comunidad')
@section('content')
    <x-breadcrumbs :items="['Galería Multimedia' => '']" />

    <!-- Header Banner -->
    <section class="py-20 bg-vm-red bg-gradient-to-b from-vm-red-dark via-vm-red/90 to-vm-red-dark text-white relative overflow-hidden">
        
        <!-- Imagen de fondo administrable desde Galería con degradado institucional -->
        <div class="absolute inset-0 pointer-events-none overflow-hidden">
            @php
                $bgUrl = $bannerImage?->image_url ?? 'https://images.unsplash.com/photo-1492684223066-81342ee5ff30?auto=format&fit=crop&w=1920&q=80';
            @endphp
            <img src="{{ $bgUrl }}" alt="{{ $bannerImage?->title ?? 'Galería Multimedia — Colegio Villa María' }}" class="w-full h-full object-cover opacity-50 scale-105 filter brightness-90">
            <div class="absolute inset-0 bg-gradient-to-t from-vm-red-dark/95 via-vm-red/60 to-vm-red-dark/85"></div>
            <div class="absolute -top-32 -left-32 w-[500px] h-[500px] bg-gradient-to-br from-vm-red/20 via-vm-red-dark/10 to-transparent rounded-full blur-[120px] pointer-events-none"></div>
            <div class="absolute -bottom-32 -right-32 w-[500px] h-[500px] bg-white/10 rounded-full blur-[100px] pointer-events-none"></div>
        </div>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="max-w-3xl space-y-4 reveal">
                <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/15 border border-white/30 text-white text-xs font-black uppercase tracking-widest">Vida en Villa María</span>
                <h1 class="text-4xl sm:text-6xl font-black tracking-tight uppercase">Galería Institucional</h1>
                <p class="text-slate-200 text-lg sm:text-xl font-light leading-relaxed">
                    Revive los momentos más representativos de nuestra comunidad educativa: proyectos académicos, actividades deportivas, talleres artísticos y celebraciones cívicas.
                </p>
            </div>
        </div>
    </section>

    <!-- Galería con Filtros -->
    <section class="py-16 bg-vm-red/[0.08] text-slate-900 relative overflow-hidden">
        <div class="absolute -top-32 -right-32 w-[500px] h-[500px] bg-vm-red/5 rounded-full blur-[120px] pointer-events-none"></div>
        <div class="absolute -bottom-32 -left-32 w-[450px] h-[450px] bg-vm-blue-light/30 rounded-full blur-[100px] pointer-events-none"></div>
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            @php
                $moduleLabels = [
                    'general'         => 'General',
                    'hero'            => 'Portada & Campus',
                    'conocenos'       => 'Conócenos & Historia',
                    'niveles'         => 'Niveles Educativos',
                    'talleres'        => 'Talleres & Deportes',
                    'infraestructura' => 'Infraestructura',
                    'eventos'         => 'Eventos & Actividades',
                    'noticias'        => 'Noticias & Prensa',
                    'sedes'           => 'Sedes',
                    'academia'        => 'Academia',
                    'admision'        => 'Familias & Admisión',
                ];
            @endphp

            <!-- Filtro de Categorías / Módulos -->
            @if (count($modules) > 0)
                <div class="flex flex-wrap items-center justify-center gap-2 mb-12 reveal">
                    <a href="{{ route('gallery', ['module' => 'all']) }}"
                       class="px-5 py-2.5 rounded-full text-xs font-bold transition-all {{ $module === 'all' ? 'bg-vm-red text-white shadow-md' : 'bg-white text-slate-700 hover:bg-slate-100 border border-slate-200' }}">
                        Todas las Fotos ({{ \App\Models\MediaGallery::where('is_active', true)->count() }})
                    </a>
                    @foreach ($modules as $mod)
                        @php
                            $modCount = \App\Models\MediaGallery::where('is_active', true)->where('module', $mod)->count();
                            $label = $moduleLabels[$mod] ?? ucfirst($mod);
                        @endphp
                        <a href="{{ route('gallery', ['module' => $mod]) }}"
                           class="px-5 py-2.5 rounded-full text-xs font-bold transition-all {{ $module === $mod ? 'bg-vm-red text-white shadow-md' : 'bg-white text-slate-700 hover:bg-slate-100 border border-slate-200' }}">
                            {{ $label }} ({{ $modCount }})
                        </a>
                    @endforeach
                </div>
            @endif

            <!-- Grid de Imágenes -->
            <div data-stagger-grid class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @forelse($items as $item)
                    <div class="vm-card overflow-hidden flex flex-col justify-between group">
                        <div>
                            <div class="h-56 overflow-hidden relative cursor-pointer gallery-lightbox-trigger bg-slate-100"
                                 data-img="{{ $item->image_url ?? 'https://images.unsplash.com/photo-1562774053-701939374585?auto=format&fit=crop&w=800&q=80' }}"
                                 data-title="{{ $item->title }}"
                                 data-caption="{{ $item->caption ?? '' }}">
                                @if($item->image_url)
                                <img src="{{ $item->image_url }}"
                                     alt="{{ $item->title }}"
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                @else
                                <div class="w-full h-full flex items-center justify-center bg-slate-100 text-slate-400">
                                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                </div>
                                @endif
                                
                                <span class="absolute top-3 left-3 vm-badge vm-badge-solid shadow-sm">
                                    {{ $moduleLabels[$item->module] ?? ucfirst($item->module) }}
                                </span>

                                <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300 pointer-events-none bg-black/20 backdrop-blur-2xs">
                                    <span class="p-3 rounded-full bg-white text-vm-red shadow-lg transform group-hover:scale-110 transition-transform">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v6m3-3H7"/></svg>
                                    </span>
                                </div>
                            </div>


                            <div class="p-5 space-y-1.5">
                                <h3 class="text-base font-bold text-vm-red leading-snug group-hover:text-vm-red transition-colors line-clamp-1">
                                    {{ $item->title }}
                                </h3>
                                @if ($item->caption)
                                    <p class="text-slate-600 text-xs leading-relaxed line-clamp-2">
                                        {{ $item->caption }}
                                    </p>
                                @endif
                            </div>
                        </div>

                        <div class="px-5 pb-5 pt-0">
                            <button type="button"
                                    class="w-full py-2 text-center rounded-xl bg-slate-50 hover:bg-vm-red hover:text-white text-slate-700 text-xs font-bold border border-slate-100 transition-colors gallery-lightbox-trigger cursor-pointer"
                                    data-img="{{ $item->image_url ?? 'https://images.unsplash.com/photo-1562774053-701939374585?auto=format&fit=crop&w=800&q=80' }}"
                                    data-title="{{ $item->title }}"
                                    data-caption="{{ $item->caption ?? '' }}">
                                Ver Fotografía
                            </button>

                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-20 text-slate-400 space-y-2">
                        <svg class="w-12 h-12 text-slate-300 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <p class="font-bold text-slate-600">No hay fotografías publicadas en esta categoría.</p>
                        <p class="text-xs text-slate-400">Pronto estaremos compartiendo nuevas capturas de nuestra vida institucional.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Modal Lightbox Ampliado -->
    <div id="gallery-lightbox-modal" class="fixed inset-0 z-50 bg-black/90 backdrop-blur-md hidden flex items-center justify-center p-4">
        <button id="gallery-lightbox-close" class="absolute top-6 right-6 text-white text-4xl font-light hover:text-vm-red transition-colors cursor-pointer" aria-label="Cerrar">&times;</button>
        
        <div class="max-w-5xl w-full text-center space-y-4" onclick="event.stopPropagation()">
            <div class="relative inline-block max-h-[80vh] overflow-hidden rounded-2xl border border-white/10 shadow-2xl bg-black/40">
                <img id="gallery-lightbox-img" src="" alt="Fotografía" class="max-h-[75vh] max-w-full mx-auto object-contain">
            </div>
            <div class="space-y-1">
                <h3 id="gallery-lightbox-title" class="text-white text-lg sm:text-xl font-black"></h3>
                <p id="gallery-lightbox-caption" class="text-slate-300 text-sm max-w-2xl mx-auto font-light"></p>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const modal = document.getElementById('gallery-lightbox-modal');
            const modalImg = document.getElementById('gallery-lightbox-img');
            const modalTitle = document.getElementById('gallery-lightbox-title');
            const modalCaption = document.getElementById('gallery-lightbox-caption');
            const closeBtn = document.getElementById('gallery-lightbox-close');

            document.querySelectorAll('.gallery-lightbox-trigger').forEach(trigger => {
                trigger.addEventListener('click', (e) => {
                    e.preventDefault();
                    const img = trigger.getAttribute('data-img');
                    const title = trigger.getAttribute('data-title');
                    const caption = trigger.getAttribute('data-caption');

                    if (img && modal) {
                        modalImg.src = img;
                        modalTitle.textContent = title || '';
                        modalCaption.textContent = caption || '';
                        modal.classList.remove('hidden');
                        document.body.style.overflow = 'hidden';
                    }
                });
            });

            const closeModal = () => {
                if (modal) {
                    modal.classList.add('hidden');
                    modalImg.src = '';
                    document.body.style.overflow = '';
                }
            };

            if (closeBtn) closeBtn.addEventListener('click', closeModal);
            if (modal) modal.addEventListener('click', (e) => {
                if (e.target === modal) closeModal();
            });

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && modal && !modal.classList.contains('hidden')) {
                    closeModal();
                }
            });
        });
    </script>

    <x-cta-admission />
@endsection

