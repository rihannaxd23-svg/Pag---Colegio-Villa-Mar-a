@extends('layouts.app')
@section('title', 'Noticias y Comunicados — Portal Informativo')
@section('content')
    <x-breadcrumbs :items="['Noticias' => '']" />
    <!-- Header Banner -->
    <section class="py-20 bg-vm-red bg-gradient-to-b from-vm-red-dark via-vm-red/90 to-vm-red-dark text-white relative overflow-hidden">
        
        <!-- Imagen de fondo administrable desde Galería con degradado institucional -->
        <div class="absolute inset-0 pointer-events-none overflow-hidden">
            @php
                $bgUrl = $bannerImage?->image_url ?? 'https://images.unsplash.com/photo-1504711434969-e33886168f5c?auto=format&fit=crop&w=1920&q=80';
            @endphp
            <img src="{{ $bgUrl }}" alt="{{ $bannerImage?->title ?? 'Noticias y Comunicados — Colegio Villa María' }}" class="w-full h-full object-cover opacity-50 scale-105 filter brightness-90">
            <div class="absolute inset-0 bg-gradient-to-t from-vm-red-dark/95 via-vm-red/60 to-vm-red-dark/85"></div>
            <div class="absolute -top-32 -left-32 w-[500px] h-[500px] bg-gradient-to-br from-vm-red/20 via-vm-red-dark/10 to-transparent rounded-full blur-[120px] pointer-events-none"></div>
            <div class="absolute -bottom-32 -right-32 w-[500px] h-[500px] bg-white/10 rounded-full blur-[100px] pointer-events-none"></div>
        </div>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="max-w-3xl space-y-4 reveal">
                <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/15 border border-white/30 text-white text-xs font-black uppercase tracking-widest">Portal Informativo</span>
                <h1 class="text-4xl sm:text-6xl font-black tracking-tight uppercase">Noticias y Comunicados</h1>
                <p class="text-slate-200 text-lg sm:text-xl font-light leading-relaxed">Mantente al día con los logros académicos, circulares oficiales y actividades de la comunidad Villa María.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-vm-red/[0.08] text-slate-900 relative overflow-hidden">
        <div class="absolute -top-32 -right-32 w-[500px] h-[500px] bg-vm-red/5 rounded-full blur-[120px] pointer-events-none"></div>
        <div class="absolute -bottom-32 -left-32 w-[450px] h-[450px] bg-vm-blue-light/30 rounded-full blur-[100px] pointer-events-none"></div>
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row justify-between items-center gap-6 mb-12 reveal">
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('news.index', ['category' => 'all']) }}" class="px-4 py-2 rounded-full text-xs font-bold transition-all {{ $category === 'all' ? 'bg-vm-red text-white shadow-md' : 'bg-white text-slate-700 hover:bg-slate-100 border border-slate-200' }}">Todas</a>
                    <a href="{{ route('news.index', ['category' => 'institucional']) }}" class="px-4 py-2 rounded-full text-xs font-bold transition-all {{ $category === 'institucional' ? 'bg-vm-red text-white shadow-md' : 'bg-white text-slate-700 hover:bg-slate-100 border border-slate-200' }}">Institucionales</a>
                    <a href="{{ route('news.index', ['category' => 'academico']) }}" class="px-4 py-2 rounded-full text-xs font-bold transition-all {{ $category === 'academico' ? 'bg-vm-red text-white shadow-md' : 'bg-white text-slate-700 hover:bg-slate-100 border border-slate-200' }}">Académicas</a>
                    <a href="{{ route('news.index', ['category' => 'deportes']) }}" class="px-4 py-2 rounded-full text-xs font-bold transition-all {{ $category === 'deportes' ? 'bg-vm-red text-white shadow-md' : 'bg-white text-slate-700 hover:bg-slate-100 border border-slate-200' }}">Deportes</a>
                    <a href="{{ route('news.index', ['category' => 'comunicado']) }}" class="px-4 py-2 rounded-full text-xs font-bold transition-all {{ $category === 'comunicado' ? 'bg-vm-red text-white shadow-md' : 'bg-white text-slate-700 hover:bg-slate-100 border border-slate-200' }}">Comunicados</a>
                </div>
                <form action="{{ route('news.index') }}" method="GET" class="w-full md:w-72">
                    <div class="relative">
                        <input type="text" name="search" value="{{ $search }}" placeholder="Buscar noticia..." class="w-full px-4 py-2.5 pl-10 rounded-xl bg-white border border-slate-200 text-xs font-medium focus:outline-none focus:ring-2 focus:ring-vm-red shadow-xs">
                        <svg class="w-4 h-4 text-slate-400 absolute left-3 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                </form>
            </div>

            <div data-stagger-grid class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @forelse($news as $index => $item)
                    <article class="vm-card overflow-hidden flex flex-col justify-between group">
                        <div>
                            @if($item->image_url)
                                <div class="h-52 overflow-hidden relative">
                                    <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                    <span class="absolute top-3 left-3 vm-badge vm-badge-solid shadow-sm">{{ $item->category }}</span>
                                </div>
                            @endif

                            <div class="p-6 space-y-3">
                                <div class="flex items-center gap-2 text-xs font-semibold text-slate-400 font-mono">
                                    <span>📅 {{ $item->published_at ? $item->published_at->format('d M, Y') : '' }}</span>
                                </div>
                                <h3 class="text-xl font-bold text-vm-red line-clamp-2 group-hover:text-vm-red transition-colors">
                                    <a href="{{ route('news.show', $item->slug) }}">{{ $item->title }}</a>
                                </h3>
                                <p class="text-slate-600 text-xs leading-relaxed line-clamp-3">{{ $item->excerpt }}</p>
                            </div>
                        </div>
                        <div class="p-6 pt-0">
                            <a href="{{ route('news.show', $item->slug) }}" class="text-xs font-bold text-vm-red hover:text-vm-red-dark transition-colors flex items-center gap-1">
                                <span>Leer noticia completa</span> →
                            </a>
                        </div>
                    </article>
                @empty
                    <div class="col-span-3 text-center py-16 text-slate-400">No se encontraron noticias que coincidan con la búsqueda.</div>
                @endforelse
            </div>
            <div class="mt-12">{{ $news->links() }}</div>
        </div>
    </section>
    <x-cta-admission />
@endsection

