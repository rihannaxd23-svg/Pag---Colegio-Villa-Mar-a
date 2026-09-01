@extends('layouts.admin')

@section('title', 'Nuevo Curso de Academia')
@section('header', 'Registrar Curso de Academia Villa María')

@section('content')
<div class="max-w-2xl bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-8 shadow-xs">
    <form method="POST" action="{{ route('admin.academy.store') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div class="space-y-1.5 sm:col-span-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Nombre del Curso</label>
                <input type="text" name="title" value="{{ old('title') }}" required placeholder="Ej: Curso Intensivo de Inglés B2" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all">
            </div>

            <div class="space-y-1.5">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Modalidad</label>
                <select name="modality" required class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all">
                    <option value="Presencial" {{ old('modality') === 'Presencial' ? 'selected' : '' }}>Presencial</option>
                    <option value="Virtual" {{ old('modality') === 'Virtual' ? 'selected' : '' }}>Virtual</option>
                    <option value="Híbrido" {{ old('modality', 'Híbrido') === 'Híbrido' ? 'selected' : '' }}>Híbrido</option>
                </select>
            </div>

            <div class="space-y-1.5">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Precio (S/)</label>
                <input type="number" step="0.01" name="price" value="{{ old('price') }}" placeholder="Ej: 350.00" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all">
            </div>

            <div class="space-y-1.5">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Horario</label>
                <input type="text" name="schedule" value="{{ old('schedule') }}" placeholder="Lun-Mié-Vie: 7:00pm - 9:00pm" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all">
            </div>

            <div class="space-y-1.5">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Duración</label>
                <input type="text" name="duration" value="{{ old('duration') }}" placeholder="Ej: 3 meses / 48 horas" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all">
            </div>

            <div class="space-y-1.5 sm:col-span-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Descripción del Curso</label>
                <textarea name="description" rows="3" placeholder="Describe los contenidos, certificación y público objetivo..." class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all">{{ old('description') }}</textarea>
            </div>

            <div class="space-y-1.5 sm:col-span-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Imagen del Curso</label>
                <div class="flex items-center gap-4">
                    <img id="preview-image" src="#" alt="Previsualización" class="w-20 h-14 object-cover rounded-lg bg-slate-100 border border-slate-200 hidden">
                    <input type="file" name="image" data-preview="preview-image" accept="image/*" class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3.5 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-vm-red file:text-white hover:file:bg-vm-red-dark file:cursor-pointer cursor-pointer">
                </div>
            </div>

            <div class="sm:col-span-2">
                <label class="flex items-center gap-2 cursor-pointer text-slate-700 text-xs font-bold select-none">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} class="w-4 h-4 rounded border-slate-300 text-vm-red focus:ring-vm-red">
                    <span>Curso activo y publicado</span>
                </label>
            </div>
        </div>

        <div class="flex justify-between items-center pt-4 border-t border-slate-100">
            <a href="{{ route('admin.academy.index') }}" class="text-xs font-bold text-slate-500 hover:text-vm-red transition-colors">Cancelar</a>
            <button type="submit" class="py-2.5 px-6 rounded-xl bg-vm-red hover:bg-vm-red-dark text-white font-bold text-xs shadow-md transition-colors cursor-pointer">Guardar Curso</button>
        </div>
    </form>
</div>
@endsection