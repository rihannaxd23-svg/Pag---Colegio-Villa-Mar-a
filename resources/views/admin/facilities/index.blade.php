@extends('layouts.admin')

@section('title', 'Infraestructura')
@section('header', 'Espacios e Infraestructura')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <p class="text-sm text-slate-500">Administra los ambientes educativos, laboratorios, canchas y bibliotecas.</p>
        <a href="{{ route('admin.facilities.create') }}" class="px-4 py-2.5 rounded-xl bg-vm-red hover:bg-vm-red-dark text-white text-xs font-bold flex items-center gap-2 shadow-xs transition-colors cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span>Nuevo Espacio</span>
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach ($facilities as $facility)
            <div class="bg-white border border-slate-200/80 rounded-2xl overflow-hidden shadow-xs hover:border-slate-300 hover:shadow-sm transition-all flex flex-col justify-between">
                <div>
                    <div class="h-44 bg-slate-100 relative overflow-hidden">
                        @if ($facility->cover_image)
                            <img src="{{ $facility->cover_image_url }}" alt="{{ $facility->name }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-slate-400 text-xs font-medium">Sin foto</div>
                        @endif
                        <span class="absolute top-3 left-3 px-3 py-1 rounded-full text-xs font-bold bg-white/95 text-slate-800 backdrop-blur-sm border border-slate-200 shadow-xs">
                            {{ $facility->category }}
                        </span>
                        <span class="absolute top-3 right-3 px-3 py-1 rounded-full text-xs font-bold bg-vm-red text-white shadow-xs">
                            {{ $facility->images_count }} fotos
                        </span>
                    </div>

                    <div class="p-6 space-y-2">
                        <div class="flex items-center justify-between">
                            <h3 class="text-base font-black text-slate-900">{{ $facility->name }}</h3>
                            <span class="text-xs text-slate-400 font-mono">#{{ $facility->order }}</span>
                        </div>
                        <p class="text-xs text-slate-500 line-clamp-3 leading-relaxed">{{ $facility->description }}</p>
                    </div>
                </div>

                <div class="p-6 pt-0 flex items-center justify-between gap-3 border-t border-slate-100 mt-4">
                    <a href="{{ route('admin.facilities.edit', $facility) }}" class="flex-1 py-2 rounded-lg bg-slate-100 hover:bg-vm-red hover:text-white text-slate-700 border border-slate-200 text-xs font-bold text-center transition-colors">
                        Editar & Galería
                    </a>
                    <form method="POST" action="{{ route('admin.facilities.destroy', $facility) }}" onsubmit="return confirm('¿Eliminar este espacio y sus fotos?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="p-2 rounded-lg text-slate-400 hover:text-vm-red hover:bg-slate-50 transition-colors cursor-pointer" title="Eliminar espacio">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection