@extends('layouts.admin')

@section('title', 'Editar Espacio')
@section('header', 'Editar Espacio: ' . $facility->name)

@section('content')
<div class="max-w-4xl space-y-8">
    <div class="bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-8 space-y-6 shadow-xs">
        <form method="POST" action="{{ route('admin.facilities.update', $facility) }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div class="space-y-1.5 sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Nombre del Espacio</label>
                    <input type="text" name="name" value="{{ old('name', $facility->name) }}" required class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all">
                </div>

                <div class="space-y-1.5">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Categoría</label>
                    <select name="category" required class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all">
                        <option value="Aulas" {{ old('category', $facility->category) === 'Aulas' ? 'selected' : '' }}>Aulas</option>
                        <option value="Biblioteca" {{ old('category', $facility->category) === 'Biblioteca' ? 'selected' : '' }}>Biblioteca</option>
                        <option value="Laboratorios" {{ old('category', $facility->category) === 'Laboratorios' ? 'selected' : '' }}>Laboratorios</option>
                        <option value="Deportes" {{ old('category', $facility->category) === 'Deportes' ? 'selected' : '' }}>Deportes</option>
                        <option value="Computación" {{ old('category', $facility->category) === 'Computación' ? 'selected' : '' }}>Computación & Robótica</option>
                        <option value="Arte" {{ old('category', $facility->category) === 'Arte' ? 'selected' : '' }}>Arte & Música</option>
                    </select>
                </div>

                <div class="space-y-1.5">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Orden</label>
                    <input type="number" name="order" value="{{ old('order', $facility->order) }}" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all">
                </div>

                <div class="space-y-1.5 sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Descripción del Espacio</label>
                    <textarea name="description" rows="3" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all">{{ old('description', $facility->description) }}</textarea>
                </div>

                <div class="space-y-1.5 sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Cambiar Fotografía Principal</label>
                    <div class="flex items-center gap-4">
                        <img id="preview-cover" src="{{ $facility->cover_image_url }}" alt="{{ $facility->name }}" class="w-24 h-16 object-cover rounded-lg bg-slate-100 border border-slate-200 {{ $facility->cover_image ? '' : 'hidden' }}">
                        <input type="file" name="cover_image" data-preview="preview-cover" accept="image/*" class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3.5 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-vm-red file:text-white hover:file:bg-vm-red-dark file:cursor-pointer cursor-pointer">
                    </div>
                </div>

                <div class="space-y-1.5 sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Agregar Más Fotografías a la Galería</label>
                    <input type="file" name="gallery_images[]" multiple accept="image/*" class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3.5 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200 file:cursor-pointer cursor-pointer">
                </div>
            </div>

            <div class="flex justify-between items-center pt-4 border-t border-slate-100">
                <a href="{{ route('admin.facilities.index') }}" class="text-xs font-bold text-slate-500 hover:text-vm-red transition-colors">Cancelar</a>
                <button type="submit" class="py-2.5 px-6 rounded-xl bg-vm-red hover:bg-vm-red-dark text-white font-bold text-xs shadow-md transition-colors cursor-pointer">Actualizar Espacio</button>
            </div>
        </form>
    </div>

    <!-- Galería de fotos existentes con eliminación individual -->
    @if ($facility->images->count() > 0)
        <div class="bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-8 space-y-4 shadow-xs">
            <h4 class="text-sm font-black text-slate-900 uppercase tracking-wider">Galería de Imágenes Asociadas ({{ $facility->images->count() }})</h4>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                @foreach ($facility->images as $img)
                    <div class="group relative rounded-xl overflow-hidden bg-slate-100 border border-slate-200 shadow-2xs">
                        <img src="{{ $img->image_url }}" alt="Foto" class="w-full h-28 object-cover">
                        <form method="POST" action="{{ route('admin.facilities.images.destroy', $img) }}" class="absolute top-2 right-2 opacity-0 group-hover:opacity-100 transition-opacity" onsubmit="return confirm('¿Eliminar esta foto de la galería?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-1.5 rounded-lg bg-red-600 hover:bg-red-700 text-white shadow-md cursor-pointer" title="Eliminar foto">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection