@extends('layouts.admin')

@section('title', 'Talleres & Deportes')
@section('header', 'Talleres Extracurriculares y Deportes')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div class="flex items-center gap-2 overflow-x-auto text-xs pb-1 sm:pb-0">
            <a href="{{ route('admin.workshops.index') }}" class="px-3.5 py-1.5 rounded-xl font-bold border transition-colors {{ !request('type') ? 'bg-vm-red text-white border-vm-red shadow-xs' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50' }}">Todos</a>
            <a href="{{ route('admin.workshops.index', ['type' => 'taller']) }}" class="px-3.5 py-1.5 rounded-xl font-bold border transition-colors {{ request('type') === 'taller' ? 'bg-vm-red text-white border-vm-red shadow-xs' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50' }}">Talleres</a>
            <a href="{{ route('admin.workshops.index', ['type' => 'deporte']) }}" class="px-3.5 py-1.5 rounded-xl font-bold border transition-colors {{ request('type') === 'deporte' ? 'bg-vm-red text-white border-vm-red shadow-xs' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50' }}">Deportes</a>
            <a href="{{ route('admin.workshops.index', ['type' => 'arte']) }}" class="px-3.5 py-1.5 rounded-xl font-bold border transition-colors {{ request('type') === 'arte' ? 'bg-vm-red text-white border-vm-red shadow-xs' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50' }}">Arte</a>
            <a href="{{ route('admin.workshops.index', ['type' => 'tecnologia']) }}" class="px-3.5 py-1.5 rounded-xl font-bold border transition-colors {{ request('type') === 'tecnologia' ? 'bg-vm-red text-white border-vm-red shadow-xs' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50' }}">Tecnología</a>
        </div>
        <a href="{{ route('admin.workshops.create') }}" class="px-4 py-2.5 rounded-xl bg-vm-red hover:bg-vm-red-dark text-white text-xs font-bold flex items-center gap-2 shadow-xs transition-colors shrink-0 cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span>Nuevo Taller</span>
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">
        @foreach ($workshops as $workshop)
            <div class="bg-white border border-slate-200/80 rounded-2xl overflow-hidden shadow-xs hover:border-slate-300 hover:shadow-sm transition-all flex flex-col justify-between">
                <div>
                    <div class="h-36 bg-slate-100 relative overflow-hidden">
                        @if ($workshop->image)
                            <img src="{{ $workshop->image_url }}" alt="{{ $workshop->title }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-slate-400 text-xs font-medium">Sin imagen</div>
                        @endif
                        <span class="absolute top-2 right-2 px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider shadow-xs
                            {{ $workshop->type === 'deporte' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : ($workshop->type === 'arte' ? 'bg-purple-50 text-purple-700 border border-purple-200' : ($workshop->type === 'tecnologia' ? 'bg-blue-50 text-blue-700 border border-blue-200' : 'bg-slate-50 text-vm-red border border-red-200')) }}">
                            {{ $workshop->type }}
                        </span>
                    </div>

                    <div class="p-4 space-y-2">
                        <h4 class="font-bold text-sm text-slate-900 leading-tight">{{ $workshop->title }}</h4>
                        @if ($workshop->schedule)
                            <p class="text-[11px] text-slate-500 font-medium flex items-center gap-1">
                                <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                {{ $workshop->schedule }}
                            </p>
                        @endif
                        @if ($workshop->target_levels)
                            <p class="text-[11px] font-bold text-vm-red">{{ $workshop->target_levels }}</p>
                        @endif
                    </div>
                </div>

                <div class="p-4 pt-0 flex items-center gap-2 border-t border-slate-100 mt-2">
                    <a href="{{ route('admin.workshops.edit', $workshop) }}" class="flex-1 py-1.5 rounded-lg bg-slate-100 hover:bg-vm-red hover:text-white text-slate-700 border border-slate-200 text-xs font-bold text-center transition-colors">Editar</a>
                    <form method="POST" action="{{ route('admin.workshops.destroy', $workshop) }}" onsubmit="return confirm('¿Eliminar este taller?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="p-1.5 rounded-lg text-slate-400 hover:text-vm-red hover:bg-slate-50 transition-colors cursor-pointer" title="Eliminar taller">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
    <div>{{ $workshops->links() }}</div>
</div>
@endsection