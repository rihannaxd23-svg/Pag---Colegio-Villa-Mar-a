@extends('layouts.admin')

@section('title', 'Sedes & Campuses')
@section('header', 'Sedes y Campuses del Colegio')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <p class="text-sm text-slate-500">Administra las sedes, direcciones, horarios y galerías de cada campus.</p>
        <a href="{{ route('admin.campuses.create') }}" class="px-4 py-2.5 rounded-xl bg-vm-red hover:bg-vm-red-dark text-white text-xs font-bold flex items-center gap-2 shadow-xs transition-colors cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span>Nueva Sede</span>
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @foreach ($campuses as $campus)
            <div class="bg-white border border-slate-200/80 rounded-2xl overflow-hidden shadow-xs hover:border-slate-300 hover:shadow-sm transition-all flex flex-col justify-between">
                <div>
                    <div class="h-48 bg-slate-100 relative overflow-hidden">
                        @if ($campus->cover_image)
                            <img src="{{ $campus->cover_image_url }}" alt="{{ $campus->name }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-slate-400 text-xs font-medium">Sin foto de portada</div>
                        @endif
                        <span class="absolute top-3 right-3 px-3 py-1 rounded-full text-xs font-bold border shadow-xs {{ $campus->is_active ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-slate-100 text-slate-600 border-slate-200' }}">
                            {{ $campus->is_active ? 'Activa' : 'Inactiva' }}
                        </span>
                        <span class="absolute top-3 left-3 px-3 py-1 rounded-full text-xs font-bold bg-vm-red text-white shadow-xs">
                            {{ $campus->images_count }} fotos
                        </span>
                    </div>

                    <div class="p-6 space-y-3">
                        <h3 class="text-lg font-black text-slate-900">{{ $campus->name }}</h3>
                        <div class="space-y-1.5 text-xs text-slate-500 font-medium">
                            <p class="flex items-start gap-2">
                                <svg class="w-3.5 h-3.5 text-vm-red mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <span>{{ $campus->address }}</span>
                            </p>
                            @if ($campus->phone)
                                <p class="flex items-center gap-2">
                                    <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                    <span>{{ $campus->phone }}</span>
                                </p>
                            @endif
                        </div>
                        @if ($campus->description)
                            <p class="text-xs text-slate-500 line-clamp-2 leading-relaxed">{{ $campus->description }}</p>
                        @endif
                    </div>
                </div>

                <div class="p-6 pt-0 flex items-center justify-between gap-3 border-t border-slate-100 mt-4">
                    <a href="{{ route('admin.campuses.edit', $campus) }}" class="flex-1 py-2 rounded-lg bg-slate-100 hover:bg-vm-red hover:text-white text-slate-700 border border-slate-200 text-xs font-bold text-center transition-colors">
                        Editar & Galería
                    </a>
                    <form method="POST" action="{{ route('admin.campuses.destroy', $campus) }}" onsubmit="return confirm('¿Eliminar esta sede y todas sus fotos?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="p-2 rounded-lg text-slate-400 hover:text-vm-red hover:bg-slate-50 transition-colors cursor-pointer" title="Eliminar sede">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection