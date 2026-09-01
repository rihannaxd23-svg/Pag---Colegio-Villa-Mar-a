@extends('layouts.admin')

@section('title', 'Nuevo Espacio')
@section('header', 'Registrar Espacio de Infraestructura')

@section('content')
<div class="max-w-3xl bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-8 space-y-6 shadow-xs">
    <form method="POST" action="{{ route('admin.facilities.store') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div class="space-y-1.5 sm:col-span-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Nombre del Espacio</label>
                <input type="text" name="name" value="{{ old('name') }}" required placeholder="Ej: Laboratorios de Ciencias Experimentales" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all">
            </div>

            <div class="space-y-1.5">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Categoría</label>
                <select name="category" required class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all">
                    <option value="Aulas" {{ old('category') === 'Aulas' ? 'selected' : '' }}>Aulas</option>
                    <option value="Biblioteca" {{ old('category') === 'Biblioteca' ? 'selected' : '' }}>Biblioteca</option>
                    <option value="Laboratorios" {{ old('category') === 'Laboratorios' ? 'selected' : '' }}>Laboratorios</option>
                    <option value="Deportes" {{ old('category') === 'Deportes' ? 'selected' : '' }}>Deportes</option>
                    <option value="Computación" {{ old('category') === 'Computación' ? 'selected' : '' }}>Computación & Robótica</option>
                    <option value="Arte" {{ old('category') === 'Arte' ? 'selected' : '' }}>Arte & Música</option>
                </select>
            </div>

            <div class="space-y-1.5">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Orden</label>
                <input type="number" name="order" value="{{ old('order', 1) }}" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all">
            </div>

            <div class="space-y-1.5 sm:col-span-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Descripción del Espacio</label>
                <textarea name="description" rows="3" placeholder="Describe las comodidades, capacidades y tecnologías del espacio..." class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all">{{ old('description') }}</textarea>
            </div>

            <div class="space-y-1.5 sm:col-span-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Fotografía Principal de Portada</label>
                <div class="flex items-center gap-4">
                    <img id="preview-cover" src="#" alt="Previsualización" class="w-24 h-16 object-cover rounded-lg bg-slate-100 border border-slate-200 hidden">
                    <input type="file" name="cover_image" data-preview="preview-cover" accept="image/*" class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3.5 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-vm-red file:text-white hover:file:bg-vm-red-dark file:cursor-pointer cursor-pointer">
                </div>
            </div>

            <div class="space-y-1.5 sm:col-span-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Galería de Fotografías Secundarias (Múltiples)</label>
                <input type="file" name="gallery_images[]" multiple accept="image/*" class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3.5 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200 file:cursor-pointer cursor-pointer">
            </div>
        </div>

        <div class="flex justify-between items-center pt-4 border-t border-slate-100">
            <a href="{{ route('admin.facilities.index') }}" class="text-xs font-bold text-slate-500 hover:text-vm-red transition-colors">Cancelar</a>
            <button type="submit" class="py-2.5 px-6 rounded-xl bg-vm-red hover:bg-vm-red-dark text-white font-bold text-xs shadow-md transition-colors cursor-pointer">Guardar Espacio</button>
        </div>
    </form>
</div>
@endsection