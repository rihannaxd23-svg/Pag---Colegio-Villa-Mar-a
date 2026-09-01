@extends('layouts.admin')

@section('title', 'Editar Docente')
@section('header', 'Editar Docente: ' . $teacher->name)

@section('content')
<div class="max-w-2xl bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-8 space-y-6 shadow-xs">
    <form method="POST" action="{{ route('admin.teachers.update', $teacher) }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div class="space-y-1.5 sm:col-span-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Nombre Completo</label>
                <input type="text" name="name" value="{{ old('name', $teacher->name) }}" required class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all">
            </div>

            <div class="space-y-1.5">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Cargo / Especialidad</label>
                <input type="text" name="position" value="{{ old('position', $teacher->position) }}" required class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all">
            </div>

            <div class="space-y-1.5">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Categoría / Nivel</label>
                <select name="type" required class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all">
                    <option value="directiva" {{ old('type', $teacher->type) === 'directiva' ? 'selected' : '' }}>Directiva</option>
                    <option value="estimulacion" {{ old('type', $teacher->type) === 'estimulacion' ? 'selected' : '' }}>Estimulación Temprana</option>
                    <option value="inicial" {{ old('type', $teacher->type) === 'inicial' ? 'selected' : '' }}>Nivel Inicial</option>
                    <option value="primaria" {{ old('type', $teacher->type) === 'primaria' ? 'selected' : '' }}>Nivel Primaria</option>
                    <option value="secundaria" {{ old('type', $teacher->type) === 'secundaria' ? 'selected' : '' }}>Nivel Secundaria</option>
                    <option value="especialidad" {{ old('type', $teacher->type) === 'especialidad' ? 'selected' : '' }}>Especialidad / Deportes</option>
                </select>
            </div>

            <div class="space-y-1.5">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Correo Electrónico</label>
                <input type="email" name="email" value="{{ old('email', $teacher->email) }}" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all">
            </div>

            <div class="space-y-1.5">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Orden</label>
                <input type="number" name="order" value="{{ old('order', $teacher->order) }}" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all">
            </div>

            <div class="space-y-1.5 sm:col-span-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Biografía / Perfil Profesional</label>
                <textarea name="bio" rows="3" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all">{{ old('bio', $teacher->bio) }}</textarea>
            </div>

            <div class="space-y-1.5 sm:col-span-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Fotografía de Perfil</label>
                <div class="flex items-center gap-4">
                    <img id="preview-photo" src="{{ $teacher->photo_url }}" alt="{{ $teacher->name }}" class="w-16 h-16 rounded-full object-cover bg-slate-100 border border-slate-200 shadow-sm">
                    <input type="file" name="photo" data-preview="preview-photo" accept="image/*" class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3.5 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-vm-red file:text-white hover:file:bg-vm-red-dark file:cursor-pointer cursor-pointer">
                </div>
            </div>

            <div class="space-y-1.5 sm:col-span-2">
                <label class="flex items-center gap-2 cursor-pointer text-slate-700 text-xs font-bold select-none">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $teacher->is_active) ? 'checked' : '' }} class="w-4 h-4 rounded border-slate-300 text-vm-red focus:ring-vm-red">
                    <span>Docente activo y visible</span>
                </label>
            </div>
        </div>

        <div class="flex justify-between items-center pt-4 border-t border-slate-100">
            <a href="{{ route('admin.teachers.index') }}" class="text-xs font-bold text-slate-500 hover:text-vm-red transition-colors">Cancelar</a>
            <button type="submit" class="py-2.5 px-6 rounded-xl bg-vm-red hover:bg-vm-red-dark text-white font-bold text-xs shadow-md transition-colors cursor-pointer">Actualizar Docente</button>
        </div>
    </form>
</div>
@endsection