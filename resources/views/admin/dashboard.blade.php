@extends('layouts.admin')

@section('title', 'Dashboard')
@section('header', 'Panel General y Métricas')

@section('content')
<div class="space-y-8">
    
    <!-- Metricas Principales (Tarjetas Blancas con Íconos en Círculos Pastel) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <!-- Tarjeta 1: Solicitudes Pendientes -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-xs hover:border-slate-300 hover:shadow-sm transition-all flex items-center justify-between">
            <div class="space-y-1">
                <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Admisiones Pendientes</p>
                <h3 class="text-3xl font-black text-slate-900">{{ $metrics['pending_admissions'] }}</h3>
                <p class="text-xs text-slate-500">De {{ $metrics['total_admissions'] }} postulaciones totales</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-slate-50 text-vm-red flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            </div>
        </div>

        <!-- Tarjeta 2: Noticias -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-xs hover:border-slate-300 hover:shadow-sm transition-all flex items-center justify-between">
            <div class="space-y-1">
                <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Noticias Publicadas</p>
                <h3 class="text-3xl font-black text-slate-900">{{ $metrics['published_news'] }}</h3>
                <p class="text-xs text-slate-500">Artículos activos en el portal</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-blue-50 text-vm-red flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
            </div>
        </div>

        <!-- Tarjeta 3: Docentes -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-xs hover:border-slate-300 hover:shadow-sm transition-all flex items-center justify-between">
            <div class="space-y-1">
                <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Plana Docente</p>
                <h3 class="text-3xl font-black text-slate-900">{{ $metrics['active_teachers'] }}</h3>
                <p class="text-xs text-slate-500">Profesores y directivos</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
            </div>
        </div>

        <!-- Tarjeta 4: Sedes -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-xs hover:border-slate-300 hover:shadow-sm transition-all flex items-center justify-between">
            <div class="space-y-1">
                <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Sedes Activas</p>
                <h3 class="text-3xl font-black text-slate-900">{{ $metrics['active_campuses'] }}</h3>
                <p class="text-xs text-slate-500">Campuses registrados</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </div>
        </div>
    </div>

    <!-- Accesos Rápidos de Gestión -->
    <div class="bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-8 shadow-xs">
        <h3 class="text-base font-bold text-slate-900 mb-5 flex items-center gap-2">
            <span class="w-2 h-2 rounded-full bg-vm-red"></span>
            Accesos Directos de Administración
        </h3>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-6 gap-3 text-xs">
            <a href="{{ route('admin.settings.identity') }}" class="flex flex-col items-center justify-center p-4 rounded-xl bg-slate-50 hover:bg-slate-100 hover:border-slate-300 border border-slate-200/80 transition-all text-slate-700 hover:text-vm-red text-center gap-2 font-medium">
                <div class="w-10 h-10 rounded-xl bg-blue-50 text-vm-red flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
                <span>Identidad & Logos</span>
            </a>
            <a href="{{ route('admin.news.create') }}" class="flex flex-col items-center justify-center p-4 rounded-xl bg-slate-50 hover:bg-slate-100 hover:border-slate-300 border border-slate-200/80 transition-all text-slate-700 hover:text-vm-red text-center gap-2 font-medium">
                <div class="w-10 h-10 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                </div>
                <span>Nueva Noticia</span>
            </a>
            <a href="{{ route('admin.events.create') }}" class="flex flex-col items-center justify-center p-4 rounded-xl bg-slate-50 hover:bg-slate-100 hover:border-slate-300 border border-slate-200/80 transition-all text-slate-700 hover:text-vm-red text-center gap-2 font-medium">
                <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
                <span>Nuevo Evento</span>
            </a>
            <a href="{{ route('admin.teachers.create') }}" class="flex flex-col items-center justify-center p-4 rounded-xl bg-slate-50 hover:bg-slate-100 hover:border-slate-300 border border-slate-200/80 transition-all text-slate-700 hover:text-vm-red text-center gap-2 font-medium">
                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                </div>
                <span>Nuevo Docente</span>
            </a>
            <a href="{{ route('admin.facilities.create') }}" class="flex flex-col items-center justify-center p-4 rounded-xl bg-slate-50 hover:bg-slate-100 hover:border-slate-300 border border-slate-200/80 transition-all text-slate-700 hover:text-vm-red text-center gap-2 font-medium">
                <div class="w-10 h-10 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                </div>
                <span>Infraestructura</span>
            </a>
            <a href="{{ route('admin.admissions.index') }}" class="flex flex-col items-center justify-center p-4 rounded-xl bg-slate-50 hover:bg-slate-100 hover:border-slate-300 border border-slate-200/80 transition-all text-slate-700 hover:text-vm-red text-center gap-2 font-medium">
                <div class="w-10 h-10 rounded-xl bg-slate-50 text-vm-red flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                </div>
                <span>Postulaciones</span>
            </a>
        </div>
    </div>

    <!-- Tablas de Actividad Reciente (Tarjetas Blancas con Líneas de División Claras) -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        
        <!-- Solicitudes de Admisión Recientes -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-7 shadow-xs space-y-4">
            <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                <h3 class="text-base font-bold text-slate-900">Últimas Solicitudes de Admisión</h3>
                <a href="{{ route('admin.admissions.index') }}" class="text-xs font-bold text-vm-red hover:text-vm-red transition-colors">Ver todas →</a>
            </div>
            
            <div class="divide-y divide-slate-100">
                @forelse ($recentAdmissions as $adm)
                    <div class="py-3.5 flex items-center justify-between text-sm">
                        <div class="space-y-0.5">
                            <p class="font-bold text-slate-900">{{ $adm->student_full_name }}</p>
                            <p class="text-xs text-slate-500">Nivel: <span class="font-medium text-slate-700">{{ $adm->level_applying }}</span> • Apoderado: <span class="text-slate-700">{{ $adm->parent_name }}</span></p>
                        </div>
                        <div>
                            <span class="px-3 py-1 text-xs font-bold rounded-full border
                                @if($adm->status === 'pendiente') bg-amber-50 text-amber-700 border-amber-200
                                @elseif($adm->status === 'en_revision') bg-blue-50 text-blue-700 border-blue-200
                                @elseif($adm->status === 'aprobado') bg-emerald-50 text-emerald-700 border-emerald-200
                                @else bg-slate-100 text-slate-700 border-slate-200 @endif">
                                {{ ucfirst(str_replace('_', ' ', $adm->status)) }}
                            </span>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-slate-500 py-6 text-center">No hay solicitudes registradas.</p>
                @endforelse
            </div>
        </div>

        <!-- Mensajes Recientes -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-7 shadow-xs space-y-4">
            <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                <h3 class="text-base font-bold text-slate-900">Mensajes de Contacto Recientes</h3>
                <a href="{{ route('admin.contact-messages.index') }}" class="text-xs font-bold text-vm-red hover:text-vm-red transition-colors">Ver todos →</a>
            </div>

            <div class="divide-y divide-slate-100">
                @forelse ($recentMessages as $msg)
                    <div class="py-3.5 flex items-center justify-between text-sm gap-4">
                        <div class="truncate max-w-xs space-y-0.5">
                            <p class="font-bold text-slate-900 truncate">{{ $msg->name }} <span class="text-xs text-slate-400 font-normal">({{ $msg->email }})</span></p>
                            <p class="text-xs text-slate-500 truncate">{{ $msg->subject ?? $msg->message }}</p>
                        </div>
                        <div class="shrink-0">
                            <a href="{{ route('admin.contact-messages.show', $msg) }}" class="px-3 py-1.5 text-xs font-bold rounded-lg bg-slate-100 text-slate-700 hover:bg-vm-red hover:text-white border border-slate-200 transition-colors">
                                Ver
                            </a>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-slate-500 py-6 text-center">No hay mensajes recientes.</p>
                @endforelse
            </div>
        </div>

    </div>
</div>
@endsection