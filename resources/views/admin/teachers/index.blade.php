@extends('layouts.admin')

@section('title', 'Plana Docente')
@section('header', 'Directivos y Plana Docente')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div class="space-y-2 min-w-0">
            <div>
                <h2 class="text-sm font-black text-slate-900">Organiza a tu equipo</h2>
                <p class="text-xs text-slate-500">Elige un nivel para encontrar y actualizar a cada integrante más rápido.</p>
            </div>
            <div class="flex items-center gap-2 overflow-x-auto text-xs pb-1 sm:pb-0">
            <a href="{{ route('admin.teachers.index') }}" class="px-3.5 py-1.5 rounded-xl font-bold border transition-colors {{ !request('type') ? 'bg-vm-red text-white border-vm-red shadow-xs' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50' }}">Todos</a>
            <a href="{{ route('admin.teachers.index', ['type' => 'directiva']) }}" class="px-3.5 py-1.5 rounded-xl font-bold border transition-colors {{ request('type') === 'directiva' ? 'bg-vm-red text-white border-vm-red shadow-xs' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50' }}">Directiva</a>
            <a href="{{ route('admin.teachers.index', ['type' => 'estimulacion']) }}" class="px-3.5 py-1.5 rounded-xl font-bold border transition-colors {{ request('type') === 'estimulacion' ? 'bg-vm-red text-white border-vm-red shadow-xs' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50' }}">Estimulación</a>
            <a href="{{ route('admin.teachers.index', ['type' => 'inicial']) }}" class="px-3.5 py-1.5 rounded-xl font-bold border transition-colors {{ request('type') === 'inicial' ? 'bg-vm-red text-white border-vm-red shadow-xs' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50' }}">Inicial</a>
            <a href="{{ route('admin.teachers.index', ['type' => 'primaria']) }}" class="px-3.5 py-1.5 rounded-xl font-bold border transition-colors {{ request('type') === 'primaria' ? 'bg-vm-red text-white border-vm-red shadow-xs' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50' }}">Primaria</a>
            <a href="{{ route('admin.teachers.index', ['type' => 'secundaria']) }}" class="px-3.5 py-1.5 rounded-xl font-bold border transition-colors {{ request('type') === 'secundaria' ? 'bg-vm-red text-white border-vm-red shadow-xs' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50' }}">Secundaria</a>
            </div>
        </div>

        <a href="{{ route('admin.teachers.create') }}" class="px-4 py-2.5 rounded-xl bg-vm-red hover:bg-vm-red-dark text-white text-xs font-bold flex items-center gap-2 shadow-xs transition-colors shrink-0 cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span>Nuevo Docente</span>
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @foreach ($teachers as $teacher)
            <div class="min-h-[320px] bg-white border border-slate-200/80 rounded-2xl p-5 shadow-xs hover:border-vm-red/30 hover:shadow-md transition-all flex flex-col justify-between items-center text-center">
                <div class="space-y-3 w-full">
                    <div class="relative w-24 h-24 mx-auto">
                        <img src="{{ $teacher->photo_url }}" alt="{{ $teacher->name }}" class="w-24 h-24 rounded-full object-cover border-2 border-slate-200 mx-auto shadow-sm">
                        <span class="absolute bottom-0 right-1 w-4 h-4 rounded-full border-2 border-white {{ $teacher->is_active ? 'bg-emerald-500' : 'bg-slate-400' }}" title="{{ $teacher->is_active ? 'Activo' : 'Inactivo' }}"></span>
                    </div>

                    <div class="space-y-1">
                        <h4 class="font-bold text-sm text-slate-900 leading-tight">{{ $teacher->name }}</h4>
                        <p class="text-xs font-bold text-vm-red">{{ $teacher->position }}</p>
                    </div>

                    @if ($teacher->bio)
                        <p class="text-xs text-slate-500 line-clamp-2 leading-relaxed">{{ $teacher->bio }}</p>
                    @endif
                </div>

                <div class="w-full flex items-center gap-2 pt-4 mt-4 border-t border-slate-100">
                    <a href="{{ route('admin.teachers.edit', $teacher) }}" class="flex-1 py-1.5 rounded-lg bg-slate-100 hover:bg-vm-red hover:text-white text-slate-700 border border-slate-200 text-xs font-bold transition-colors text-center">
                        Editar
                    </a>
                    <form method="POST" action="{{ route('admin.teachers.destroy', $teacher) }}" onsubmit="return confirm('¿Seguro de eliminar este docente?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="p-1.5 rounded-lg text-slate-400 hover:text-vm-red hover:bg-slate-50 transition-colors cursor-pointer" title="Eliminar docente">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>

    <div class="pt-4">
        {{ $teachers->links() }}
    </div>
</div>
@endsection
