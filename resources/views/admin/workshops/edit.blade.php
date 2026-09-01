@extends('layouts.admin')

@section('title', 'Editar Taller')
@section('header', 'Editar Taller: ' . $workshop->title)

@section('content')
<div class="max-w-2xl bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-8 shadow-xs">
    <form method="POST" action="{{ route('admin.workshops.update', $workshop) }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div class="space-y-1.5 sm:col-span-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Nombre del Taller</label>
                <input type="text" name="title" value="{{ old('title', $workshop->title) }}" required class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all">
            </div>

            <div class="space-y-1.5">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Categoría</label>
                <select name="type" required class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all">
                    <option value="taller" {{ old('type', $workshop->type) === 'taller' ? 'selected' : '' }}>Taller</option>
                    <option value="deporte" {{ old('type', $workshop->type) === 'deporte' ? 'selected' : '' }}>Deporte</option>
                    <option value="arte" {{ old('type', $workshop->type) === 'arte' ? 'selected' : '' }}>Arte & Música</option>
                    <option value="tecnologia" {{ old('type', $workshop->type) === 'tecnologia' ? 'selected' : '' }}>Tecnología & Robótica</option>
                </select>
            </div>

            <div class="space-y-1.5">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Horario</label>
                <input type="text" name="schedule" value="{{ old('schedule', $workshop->schedule) }}" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all">
            </div>

            <div class="space-y-1.5 sm:col-span-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Niveles Educativos Dirigidos</label>
                <input type="text" name="target_levels" value="{{ old('target_levels', $workshop->target_levels) }}" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all">
            </div>

            <div class="space-y-1.5 sm:col-span-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Descripción</label>
                <textarea name="description" rows="3" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all">{{ old('description', $workshop->description) }}</textarea>
            </div>

            <div class="space-y-1.5">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Orden</label>
                <input type="number" name="order" value="{{ old('order', $workshop->order) }}" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all">
            </div>

            <div class="space-y-1.5 sm:col-span-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Imagen del Taller</label>
                <div class="flex items-center gap-4">
                    <img id="preview-image" src="{{ $workshop->image_url }}" alt="{{ $workshop->title }}" class="w-20 h-14 object-cover rounded-lg bg-slate-100 border border-slate-200 {{ $workshop->image ? '' : 'hidden' }}">
                    <input type="file" name="image" data-preview="preview-image" accept="image/*" class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3.5 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-vm-red file:text-white hover:file:bg-vm-red-dark file:cursor-pointer cursor-pointer">
                </div>
            </div>

            <div class="sm:col-span-2">
                <label class="flex items-center gap-2 cursor-pointer text-slate-700 text-xs font-bold select-none">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $workshop->is_active) ? 'checked' : '' }} class="w-4 h-4 rounded border-slate-300 text-vm-red focus:ring-vm-red">
                    <span>Taller activo y visible</span>
                </label>
            </div>
        </div>

        <div class="flex justify-between items-center pt-4 border-t border-slate-100">
            <a href="{{ route('admin.workshops.index') }}" class="text-xs font-bold text-slate-500 hover:text-vm-red transition-colors">Cancelar</a>
            <button type="submit" class="py-2.5 px-6 rounded-xl bg-vm-red hover:bg-vm-red-dark text-white font-bold text-xs shadow-md transition-colors cursor-pointer">Actualizar Taller</button>
        </div>
    </form>
</div>
@endsection