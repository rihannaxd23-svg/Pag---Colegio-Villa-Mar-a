@extends('layouts.admin')

@section('title', 'Solicitudes de Admisión')
@section('header', 'Gestión de Postulaciones y Admisiones')

@section('content')
<div class="space-y-6">
    <!-- KPIs de Estado (Tarjetas Pastel Suaves y Elegantes) -->
    <div class="grid grid-cols-2 sm:grid-cols-5 gap-3.5 text-xs">
        @foreach ([
            ['total', 'Total Postulaciones', 'bg-white text-slate-900 border-slate-200/80'],
            ['pendiente', 'Pendientes', 'bg-amber-50/80 text-amber-800 border-amber-200/70'],
            ['en_revision', 'En Revisión', 'bg-blue-50/80 text-blue-800 border-blue-200/70'],
            ['aprobado', 'Aprobados', 'bg-emerald-50/80 text-emerald-800 border-emerald-200/70'],
            ['rechazado', 'Rechazados', 'bg-slate-50/80 text-red-800 border-red-200/70']
        ] as [$key, $label, $cls])
            <a href="{{ route('admin.admissions.index', $key !== 'total' ? ['status' => $key] : []) }}" class="flex flex-col items-center p-4 rounded-2xl border shadow-xs hover:shadow-sm hover:border-slate-300 transition-all {{ request('status') === $key || ($key === 'total' && !request('status')) ? 'ring-2 ring-vm-blue ring-offset-2' : '' }} {{ $cls }}">
                <span class="text-3xl font-black">{{ $statusCounts[$key] }}</span>
                <span class="font-bold mt-1 text-center leading-tight">{{ $label }}</span>
            </a>
        @endforeach
    </div>

    <!-- Barra de Búsqueda -->
    <form method="GET" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
        <div class="relative flex-1">
            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>
            <input 
                type="text" 
                name="search" 
                value="{{ request('search') }}" 
                placeholder="Buscar por nombre, apoderado, correo o teléfono..." 
                class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-white border border-slate-200 text-slate-900 placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red shadow-xs"
            >
        </div>
        @if(request('status'))
            <input type="hidden" name="status" value="{{ request('status') }}">
        @endif
        <div class="flex items-center gap-2">
            <button type="submit" class="py-2.5 px-5 rounded-xl bg-vm-red hover:bg-vm-red-dark text-white text-xs font-bold shadow-xs transition-colors cursor-pointer">
                Buscar
            </button>
            <a href="{{ route('admin.admissions.index') }}" class="py-2.5 px-4 rounded-xl bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 text-xs font-bold shadow-xs transition-colors text-center">
                Limpiar
            </a>
        </div>
    </form>

    <!-- Tabla de Admisiones (Fondo Blanco, Cabeceras Claras, Filas con Separador Sutil) -->
    <div class="bg-white border border-slate-200/80 rounded-2xl overflow-hidden shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50/80">
                        <th class="text-left px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Postulante</th>
                        <th class="text-left px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider hidden md:table-cell">Apoderado</th>
                        <th class="text-left px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider hidden lg:table-cell">Nivel / Grado</th>
                        <th class="text-left px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Estado</th>
                        <th class="text-left px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Fecha</th>
                        <th class="text-right px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($admissions as $adm)
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="px-6 py-4">
                                <p class="font-bold text-slate-900 text-sm">{{ $adm->student_full_name }}</p>
                                <p class="text-xs text-slate-500">{{ $adm->email }}</p>
                            </td>
                            <td class="px-6 py-4 hidden md:table-cell text-xs text-slate-700 font-medium">{{ $adm->parent_name }}</td>
                            <td class="px-6 py-4 hidden lg:table-cell text-xs text-slate-700 font-medium">{{ $adm->level_applying }}</td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded-full text-xs font-bold border
                                    @if($adm->status === 'pendiente') bg-amber-50 text-amber-700 border-amber-200
                                    @elseif($adm->status === 'en_revision') bg-blue-50 text-blue-700 border-blue-200
                                    @elseif($adm->status === 'contactado') bg-purple-50 text-purple-700 border-purple-200
                                    @elseif($adm->status === 'aprobado') bg-emerald-50 text-emerald-700 border-emerald-200
                                    @else bg-slate-50 text-red-700 border-red-200 @endif">
                                    {{ ucfirst(str_replace('_', ' ', $adm->status)) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-xs text-slate-500 font-mono">{{ $adm->created_at->format('d/m/Y') }}</td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('admin.admissions.show', $adm) }}" class="py-1.5 px-3 rounded-lg bg-slate-100 hover:bg-vm-red hover:text-white text-slate-700 border border-slate-200 text-xs font-bold transition-colors">
                                    Ver Detalle
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-12 text-slate-500 text-sm">No se encontraron solicitudes de admisión.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div>{{ $admissions->links() }}</div>
</div>
@endsection