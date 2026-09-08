@extends('layouts.admin')

@section('title', 'Academia Villa María')
@section('header', 'Cursos de Academia Villa María')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <p class="text-sm text-slate-500">Programa de cursos de extensión cultural, idiomas y formación continua.</p>
        <a href="{{ route('admin.academy.create') }}" class="px-4 py-2.5 rounded-xl bg-vm-red hover:bg-vm-red-dark text-white text-xs font-bold flex items-center gap-2 shadow-xs transition-colors shrink-0 cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span>Nuevo Curso</span>
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach ($courses as $course)
            <div class="bg-white border border-slate-200/80 rounded-2xl overflow-hidden shadow-xs hover:border-slate-300 hover:shadow-sm transition-all flex flex-col justify-between">
                <div>
                    <div class="h-36 bg-slate-100 relative overflow-hidden">
                        @if ($course->image)
                            <img src="{{ $course->image_url }}" alt="{{ $course->title }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-slate-400 text-xs font-medium">Sin imagen</div>
                        @endif
                        <span class="absolute top-2 left-2 px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-vm-red text-white shadow-xs">
                            {{ $course->modality }}
                        </span>
                        @if ($course->price)
                            <span class="absolute top-2 right-2 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 shadow-xs">
                                S/ {{ number_format($course->price, 2) }}
                            </span>
                        @endif
                    </div>

                    <div class="p-5 space-y-2">
                        <h4 class="font-bold text-sm text-slate-900">{{ $course->title }}</h4>
                        @if ($course->schedule)
                            <p class="text-[11px] text-slate-500 font-medium"><x-heroicon-o-calendar-days class="w-3.5 h-3.5 inline mr-1 text-slate-400" /> {{ $course->schedule }}</p>
                        @endif
                        @if ($course->duration)
                            <p class="text-[11px] text-slate-500 font-medium"><x-heroicon-o-clock class="w-3.5 h-3.5 inline mr-1 text-slate-400" /> {{ $course->duration }}</p>
                        @endif
                        @if ($course->description)
                            <p class="text-xs text-slate-500 line-clamp-2 leading-relaxed">{{ $course->description }}</p>
                        @endif
                    </div>
                </div>

                <div class="p-5 pt-0 flex items-center gap-2 border-t border-slate-100 mt-4">
                    <a href="{{ route('admin.academy.edit', $course) }}" class="flex-1 py-2 rounded-lg bg-slate-100 hover:bg-vm-red hover:text-white text-slate-700 border border-slate-200 text-xs font-bold text-center transition-colors">Editar</a>
                    <form method="POST" action="{{ route('admin.academy.destroy', $course) }}" onsubmit="return confirm('¿Eliminar este curso?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="p-2 rounded-lg text-slate-400 hover:text-vm-red hover:bg-slate-50 transition-colors cursor-pointer" title="Eliminar curso">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
    <div>{{ $courses->links() }}</div>
</div>
@endsection