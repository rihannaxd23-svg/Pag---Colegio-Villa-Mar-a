@extends('layouts.admin')

@section('title', 'Historia & Timeline')
@section('header', 'Línea de Tiempo Histórica')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <p class="text-sm text-slate-500">Cronología de hitos y logros desde la fundación del colegio.</p>
        <a href="{{ route('admin.history.create') }}" class="px-4 py-2.5 rounded-xl bg-vm-red hover:bg-vm-red-dark text-white text-xs font-bold flex items-center gap-2 shadow-xs transition-colors cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span>Nuevo Hito</span>
        </a>
    </div>

    <div class="space-y-4">
        @foreach ($timelines as $timeline)
            <div class="bg-white border border-slate-200/80 rounded-2xl p-5 sm:p-6 shadow-xs hover:border-slate-300 hover:shadow-sm transition-all flex flex-col md:flex-row items-start md:items-center justify-between gap-5">
                <div class="flex items-start gap-4">
                    @if ($timeline->image)
                        <img src="{{ $timeline->image_url }}" alt="{{ $timeline->title }}" class="w-20 h-16 rounded-xl object-cover border border-slate-200 shrink-0 shadow-2xs">
                    @else
                        <div class="w-20 h-16 rounded-xl bg-slate-100 border border-slate-200 flex items-center justify-center text-slate-400 text-xs shrink-0 font-medium">
                            Sin imagen
                        </div>
                    @endif
                    <div class="space-y-1.5">
                        <span class="inline-block px-3 py-0.5 rounded-full text-xs font-bold bg-slate-50 text-vm-red border border-red-200 font-mono">
                            {{ $timeline->year_label }}
                        </span>
                        <h4 class="font-bold text-base text-slate-900">{{ $timeline->title }}</h4>
                        <p class="text-xs text-slate-500 max-w-2xl leading-relaxed">{{ $timeline->description }}</p>
                    </div>
                </div>

                <div class="flex items-center gap-3 w-full md:w-auto justify-end border-t md:border-t-0 border-slate-100 pt-3 md:pt-0">
                    <span class="text-xs text-slate-400 font-mono hidden sm:inline">Orden: {{ $timeline->order }}</span>
                    <a href="{{ route('admin.history.edit', $timeline) }}" class="py-1.5 px-3.5 rounded-lg bg-slate-100 hover:bg-vm-red hover:text-white text-slate-700 border border-slate-200 text-xs font-bold transition-colors">
                        Editar
                    </a>
                    <form method="POST" action="{{ route('admin.history.destroy', $timeline) }}" onsubmit="return confirm('¿Eliminar este hito histórico?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="p-1.5 rounded-lg text-slate-400 hover:text-vm-red hover:bg-slate-50 transition-colors cursor-pointer" title="Eliminar hito">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection