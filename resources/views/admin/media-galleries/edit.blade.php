@extends('layouts.admin')

@section('title', 'Editar Fotografía de Galería')
@section('header', 'Editar Imagen: ' . $mediaGallery->title)

@section('content')
<div class="max-w-2xl bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-8 space-y-6 shadow-xs">
    <form method="POST" action="{{ route('admin.media-galleries.update', $mediaGallery) }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <!-- Módulo / Sección -->
            <div class="space-y-1.5 sm:col-span-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Módulo / Sección Destino *</label>
                <select name="module" required class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all">
                    @foreach ($availableModules as $key => $label)
                        <option value="{{ $key }}" {{ old('module', $mediaGallery->module) === $key ? 'selected' : '' }}>
                            {{ $label }} ({{ $key }})
                        </option>
                    @endforeach
                    @if (!array_key_exists($mediaGallery->module, $availableModules))
                        <option value="{{ $mediaGallery->module }}" selected>
                            {{ ucfirst($mediaGallery->module) }} (Personalizado)
                        </option>
                    @endif
                </select>
                @error('module') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Título de la Imagen -->
            <div class="space-y-1.5 sm:col-span-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Título de la Fotografía *</label>
                <input type="text" name="title" value="{{ old('title', $mediaGallery->title) }}" required class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all">
                @error('title') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Pie de Foto / Descripción -->
            <div class="space-y-1.5 sm:col-span-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Pie de Foto / Descripción (Opcional)</label>
                <textarea name="caption" rows="3" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all">{{ old('caption', $mediaGallery->caption) }}</textarea>
                @error('caption') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Archivo de Imagen -->
            <div class="space-y-1.5 sm:col-span-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Fotografía (Dejar vacío para conservar la actual)</label>
                <div class="flex items-center gap-4">
                    <img id="preview-image" src="{{ $mediaGallery->image_url }}" alt="{{ $mediaGallery->title }}" class="w-24 h-16 rounded-lg object-cover bg-slate-100 border border-slate-200 shadow-2xs">
                    <input type="file" name="image" data-preview="preview-image" accept="image/jpeg,image/png,image/webp" class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3.5 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-vm-red file:text-white hover:file:bg-vm-red-dark file:cursor-pointer cursor-pointer">
                </div>
                @error('image') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Orden -->
            <div class="space-y-1.5">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Orden de Aparición</label>
                <input type="number" name="order" value="{{ old('order', $mediaGallery->order) }}" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all">
                @error('order') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Estado Activo -->
            <div class="space-y-1.5 flex items-center pt-6">
                <label class="flex items-center gap-2.5 cursor-pointer text-slate-700 text-xs font-bold select-none">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $mediaGallery->is_active) ? 'checked' : '' }} class="w-4 h-4 rounded border-slate-300 text-vm-red focus:ring-vm-red">
                    <span>Imagen visible públicamente</span>
                </label>
            </div>
        </div>

        <div class="flex justify-between items-center pt-4 border-t border-slate-100">
            <a href="{{ route('admin.media-galleries.index') }}" class="text-xs font-bold text-slate-500 hover:text-vm-red transition-colors">Cancelar</a>
            <button type="submit" class="py-2.5 px-6 rounded-xl bg-vm-red hover:bg-vm-red-dark text-white font-bold text-xs shadow-md transition-colors cursor-pointer">
                Actualizar Fotografía
            </button>
        </div>
    </form>
</div>
@endsection
