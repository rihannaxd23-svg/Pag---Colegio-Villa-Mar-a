@extends('layouts.admin')

@section('title', 'Detalle Postulación')
@section('header', 'Solicitud de Admisión: ' . $admission->student_full_name)

@section('content')
<div class="max-w-4xl space-y-6">
    <!-- Información del Postulante -->
    <div class="bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-8 space-y-6 shadow-xs">
        <h3 class="text-base font-black text-slate-900 border-b border-slate-100 pb-3 flex items-center gap-2">
            <span class="w-2 h-2 rounded-full bg-vm-red"></span>
            Datos del Estudiante
        </h3>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 text-sm">
            <div>
                <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Nombre Completo</p>
                <p class="text-slate-900 font-bold text-base">{{ $admission->student_full_name }}</p>
            </div>
            <div>
                <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Fecha de Nacimiento</p>
                <p class="text-slate-800 font-semibold">{{ $admission->student_birth_date ? \Carbon\Carbon::parse($admission->student_birth_date)->format('d/m/Y') : 'N/D' }}</p>
            </div>
            <div>
                <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Nivel al que Postula</p>
                <p class="text-slate-800 font-semibold">{{ $admission->level_applying }}</p>
            </div>
            <div>
                <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Año Escolar Anterior</p>
                <p class="text-slate-800 font-semibold">{{ $admission->previous_school ?? 'N/D' }}</p>
            </div>
        </div>
    </div>

    <!-- Datos del Apoderado -->
    <div class="bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-8 space-y-6 shadow-xs">
        <h3 class="text-base font-black text-slate-900 border-b border-slate-100 pb-3 flex items-center gap-2">
            <span class="w-2 h-2 rounded-full bg-vm-red"></span>
            Datos del Apoderado / Padre de Familia
        </h3>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 text-sm">
            <div>
                <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Nombre del Apoderado</p>
                <p class="text-slate-900 font-bold">{{ $admission->parent_name }}</p>
            </div>
            <div>
                <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Correo Electrónico</p>
                <a href="mailto:{{ $admission->email }}" class="text-vm-red hover:text-vm-red transition-colors font-semibold">{{ $admission->email }}</a>
            </div>
            <div>
                <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Teléfono / WhatsApp</p>
                <a href="tel:{{ $admission->phone }}" class="text-slate-900 font-semibold hover:text-vm-red transition-colors">{{ $admission->phone }}</a>
            </div>
            @if ($admission->message)
                <div class="sm:col-span-2">
                    <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Mensaje del Apoderado</p>
                    <p class="text-slate-700 text-sm leading-relaxed bg-slate-50 border border-slate-200 rounded-xl p-4">{{ $admission->message }}</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Cambio de Estado y Notas -->
    <div class="bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-8 space-y-6 shadow-xs">
        <h3 class="text-base font-black text-slate-900 border-b border-slate-100 pb-3">Gestión del Estado de la Solicitud</h3>

        <form method="POST" action="{{ route('admin.admissions.status.update', $admission) }}" class="space-y-5">
            @csrf
            @method('PATCH')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div class="space-y-1.5">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Estado Actual</label>
                    <select name="status" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all">
                        <option value="pendiente" {{ $admission->status === 'pendiente' ? 'selected' : '' }}>⏳ Pendiente</option>
                        <option value="en_revision" {{ $admission->status === 'en_revision' ? 'selected' : '' }}>🔍 En Revisión</option>
                        <option value="contactado" {{ $admission->status === 'contactado' ? 'selected' : '' }}>📞 Contactado</option>
                        <option value="aprobado" {{ $admission->status === 'aprobado' ? 'selected' : '' }}>✅ Aprobado</option>
                        <option value="rechazado" {{ $admission->status === 'rechazado' ? 'selected' : '' }}>❌ Rechazado</option>
                    </select>
                </div>

                <div class="space-y-1.5">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Notas Internas</label>
                    <input type="text" name="notes" value="{{ $admission->notes }}" placeholder="Comentario del equipo de admisiones..." class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all">
                </div>
            </div>

            <div class="flex justify-between items-center pt-2">
                <a href="{{ route('admin.admissions.index') }}" class="text-xs font-bold text-slate-500 hover:text-vm-red transition-colors">← Volver al listado</a>
                <button type="submit" class="py-2.5 px-6 rounded-xl bg-vm-red hover:bg-vm-red-dark text-white font-bold text-xs shadow-md transition-colors cursor-pointer">Actualizar Estado</button>
            </div>
        </form>
    </div>
</div>
@endsection