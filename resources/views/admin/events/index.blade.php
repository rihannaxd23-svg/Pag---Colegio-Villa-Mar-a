@extends('layouts.admin')

@section('title', 'Eventos')
@section('header', 'Agenda de Eventos Institucionales')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <p class="text-sm text-slate-500">Planifica y publica eventos, ceremonias, ferias y olimpiadas.</p>
        <a href="{{ route('admin.events.create') }}" class="px-4 py-2.5 rounded-xl bg-vm-red hover:bg-vm-red-dark text-white text-xs font-bold flex items-center gap-2 shadow-xs transition-colors cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span>Nuevo Evento</span>
        </a>
    </div>

    <div class="space-y-4">
        @foreach ($events as $event)
            <div class="bg-white border border-slate-200/80 rounded-2xl p-5 sm:p-6 shadow-xs hover:border-slate-300 hover:shadow-sm transition-all flex flex-col md:flex-row items-start md:items-center justify-between gap-5">
                <div class="flex items-start gap-4">
                    @if ($event->image)
                        <img src="{{ $event->image_url }}" alt="{{ $event->title }}" class="w-24 h-20 rounded-xl object-cover border border-slate-200 shrink-0 shadow-2xs">
                    @else
                        <div class="w-24 h-20 rounded-xl bg-slate-100 border border-slate-200 flex items-center justify-center text-slate-400 text-xs shrink-0 font-medium">
                            Sin foto
                        </div>
                    @endif
                    <div class="space-y-1.5">
                        <div class="flex items-center gap-2">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-slate-100 text-slate-600 border border-slate-200">
                                {{ $event->category }}
                            </span>
                            @if($event->is_featured)
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">Destacado</span>
                            @endif
                        </div>
                        <h4 class="font-bold text-base text-slate-900">{{ $event->title }}</h4>
                        <div class="flex flex-wrap items-center gap-3 text-xs text-slate-500 font-medium">
                            <span class="flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-vm-red" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                {{ $event->event_date?->format('d/m/Y - h:i A') }}
                            </span>
                            <span>•</span>
                            <span class="flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                                {{ $event->location }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="flex items-center gap-2 w-full md:w-auto justify-end border-t md:border-t-0 border-slate-100 pt-3 md:pt-0">
                    <a href="{{ route('admin.events.edit', $event) }}" class="py-1.5 px-3.5 rounded-lg bg-slate-100 hover:bg-vm-red hover:text-white text-slate-700 border border-slate-200 text-xs font-bold transition-colors">
                        Editar
                    </a>
                    <form method="POST" action="{{ route('admin.events.destroy', $event) }}" onsubmit="return confirm('¿Eliminar este evento?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="p-1.5 rounded-lg text-slate-400 hover:text-vm-red hover:bg-slate-50 transition-colors cursor-pointer" title="Eliminar evento">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>

    <div class="pt-4">
        {{ $events->links() }}
    </div>
</div>
@endsection