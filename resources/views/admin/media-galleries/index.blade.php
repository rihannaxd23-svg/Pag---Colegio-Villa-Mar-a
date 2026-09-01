@extends('layouts.admin')

@section('title', 'Galería Multimedia')
@section('header', 'Gestión de Galería Multimedia')

@section('content')
<div class="space-y-6">
    <!-- Header & Acciones -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <p class="text-sm text-slate-500">Administra las fotografías y recursos visuales institucionales organizados por módulos.</p>
        </div>
        <a href="{{ route('admin.media-galleries.create') }}" class="px-4 py-2.5 rounded-xl bg-vm-red hover:bg-vm-red-dark text-white text-xs font-bold flex items-center gap-2 shadow-xs transition-colors cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span>Nueva Imagen</span>
        </a>
    </div>

    <!-- Filtros de Módulo y Buscador -->
    <div class="bg-white border border-slate-200/80 rounded-2xl p-4 sm:p-5 shadow-xs space-y-4">
        <div class="flex flex-col md:flex-row items-stretch md:items-center justify-between gap-4">
            <!-- Pestañas de módulos comunes -->
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('admin.media-galleries.index', ['search' => request('search')]) }}"
                   class="px-3.5 py-1.5 rounded-lg text-xs font-bold transition-colors {{ $module === 'all' ? 'bg-vm-red text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    Todos ({{ \App\Models\MediaGallery::count() }})
                </a>
                @foreach ($availableModules as $key => $label)
                    @php $count = \App\Models\MediaGallery::where('module', $key)->count(); @endphp
                    @if ($count > 0 || in_array($key, $modulesList))
                        <a href="{{ route('admin.media-galleries.index', ['module' => $key, 'search' => request('search')]) }}"
                           class="px-3 py-1.5 rounded-lg text-xs font-bold transition-colors {{ $module === $key ? 'bg-vm-red text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                            {{ $label }} ({{ $count }})
                        </a>
                    @endif
                @endforeach
            </div>

            <!-- Formulario de búsqueda -->
            <form method="GET" action="{{ route('admin.media-galleries.index') }}" class="flex items-center gap-2 shrink-0">
                @if ($module !== 'all')
                    <input type="hidden" name="module" value="{{ $module }}">
                @endif
                <div class="relative w-full sm:w-64">
                    <input type="text" name="search" value="{{ $search }}" placeholder="Buscar por título..." class="w-full pl-9 pr-4 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-900 focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                <button type="submit" class="py-2 px-3.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl border border-slate-200 transition-colors cursor-pointer">
                    Filtrar
                </button>
            </form>
        </div>
    </div>

    <!-- Grid de Fotografías -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse ($galleries as $item)
            <div class="bg-white border border-slate-200/80 rounded-2xl overflow-hidden shadow-xs hover:border-slate-300 hover:shadow-md transition-all flex flex-col justify-between group">
                <div>
                    <!-- Imagen con Badge de Módulo y Estado -->
                    <div class="relative h-48 bg-slate-100 overflow-hidden">
                        <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        
                        <div class="absolute top-3 left-3 flex flex-wrap gap-1.5">
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-slate-900/80 backdrop-blur-xs text-white border border-white/10 shadow-xs">
                                {{ $availableModules[$item->module] ?? ucfirst($item->module) }}
                            </span>
                        </div>

                        <div class="absolute top-3 right-3">
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold {{ $item->is_active ? 'bg-emerald-500/90 text-white' : 'bg-slate-700/90 text-slate-200' }} shadow-xs">
                                {{ $item->is_active ? 'Activo' : 'Inactivo' }}
                            </span>
                        </div>

                        <div class="absolute bottom-2 right-2 px-2 py-0.5 rounded bg-black/60 text-white font-mono text-[10px]">
                            Orden: {{ $item->order }}
                        </div>
                    </div>

                    <!-- Información -->
                    <div class="p-5 space-y-2">
                        <h4 class="font-bold text-base text-slate-900 group-hover:text-vm-red transition-colors line-clamp-1">
                            {{ $item->title }}
                        </h4>
                        @if ($item->caption)
                            <p class="text-xs text-slate-500 line-clamp-2 leading-relaxed">
                                {{ $item->caption }}
                            </p>
                        @else
                            <p class="text-xs text-slate-400 italic">Sin pie de foto / descripción adicional.</p>
                        @endif
                    </div>
                </div>

                <!-- Footer de Acciones -->
                <div class="px-5 py-3.5 bg-slate-50/70 border-t border-slate-100 flex items-center justify-between">
                    <span class="text-[11px] text-slate-400 font-mono">ID: #{{ $item->id }}</span>
                    
                    <div class="flex items-center gap-2">
                        <a href="{{ route('admin.media-galleries.edit', $item) }}" class="py-1.5 px-3 rounded-lg bg-white hover:bg-vm-red hover:text-white text-slate-700 border border-slate-200 text-xs font-bold transition-colors shadow-2xs">
                            Editar
                        </a>
                        <form method="POST" action="{{ route('admin.media-galleries.destroy', $item) }}" onsubmit="return confirm('¿Eliminar esta fotografía de la galería?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-1.5 rounded-lg text-slate-400 hover:text-vm-red hover:bg-red-50 transition-colors cursor-pointer" title="Eliminar imagen">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white border border-slate-200/80 rounded-2xl p-12 text-center space-y-3">
                <div class="w-12 h-12 rounded-full bg-slate-100 text-slate-400 mx-auto flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
                <p class="text-slate-600 font-bold text-sm">No se encontraron imágenes en este módulo o criterio de búsqueda.</p>
                <p class="text-xs text-slate-400">Puedes subir una nueva imagen utilizando el botón superior.</p>
            </div>
        @endforelse
    </div>

    <!-- Paginación -->
    <div>{{ $galleries->links() }}</div>
</div>
@endsection
