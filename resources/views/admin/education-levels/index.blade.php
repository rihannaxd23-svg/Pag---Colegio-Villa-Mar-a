@extends('layouts.admin')

@section('title', 'Niveles Educativos')
@section('header', 'Gestión de Niveles Educativos')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <p class="text-sm text-slate-500">Administra la propuesta formativa para Estimulación, Inicial, Primaria y Secundaria.</p>
        <a href="{{ route('admin.education-levels.create') }}" class="px-4 py-2.5 rounded-xl bg-vm-red hover:bg-vm-red-dark text-white text-xs font-bold flex items-center gap-2 shadow-xs transition-colors cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span>Nuevo Nivel</span>
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach ($levels as $level)
            <div class="bg-white border border-slate-200/80 rounded-2xl overflow-hidden shadow-xs hover:border-slate-300 hover:shadow-sm transition-all flex flex-col justify-between">
                <div>
                    <div class="h-44 bg-slate-100 relative overflow-hidden">
                        @if ($level->cover_image)
                            <img src="{{ $level->cover_image_url }}" alt="{{ $level->name }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-slate-400 text-xs font-medium">Sin portada</div>
                        @endif
                        <span class="absolute top-3 right-3 px-3 py-1 rounded-full text-xs font-bold border shadow-xs {{ $level->is_active ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-slate-100 text-slate-600 border-slate-200' }}">
                            {{ $level->is_active ? 'Activo' : 'Inactivo' }}
                        </span>
                    </div>

                    <div class="p-6 space-y-3">
                        <div class="flex items-center justify-between">
                            <h3 class="text-lg font-black text-slate-900">{{ $level->name }}</h3>
                            <span class="text-xs text-slate-400 font-mono">Orden: {{ $level->order }}</span>
                        </div>
                        <p class="text-xs font-bold text-vm-red">{{ $level->subtitle }}</p>
                        <p class="text-xs text-slate-500 line-clamp-3 leading-relaxed">{{ $level->description }}</p>

                        @if (!empty($level->features))
                            <div class="pt-3 border-t border-slate-100">
                                <p class="text-[11px] font-bold text-slate-500 mb-2">Pilares clave ({{ count($level->features) }}):</p>
                                <ul class="text-[11px] text-slate-600 space-y-1.5 font-medium">
                                    @foreach (array_slice($level->features, 0, 3) as $feat)
                                        <li class="flex items-center gap-2 truncate">
                                            <span class="w-1.5 h-1.5 rounded-full bg-vm-red shrink-0"></span>
                                            <span class="truncate">{{ $feat }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="p-6 pt-0 flex items-center justify-between gap-3 border-t border-slate-100 mt-4">
                    <a href="{{ route('admin.education-levels.edit', $level) }}" class="flex-1 py-2 rounded-lg bg-slate-100 hover:bg-vm-red hover:text-white text-slate-700 border border-slate-200 text-xs font-bold text-center transition-colors">
                        Editar
                    </a>
                    <form method="POST" action="{{ route('admin.education-levels.destroy', $level) }}" onsubmit="return confirm('¿Seguro de eliminar este nivel educativo?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="p-2 rounded-lg text-slate-400 hover:text-vm-red hover:bg-slate-50 transition-colors cursor-pointer" title="Eliminar nivel">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection