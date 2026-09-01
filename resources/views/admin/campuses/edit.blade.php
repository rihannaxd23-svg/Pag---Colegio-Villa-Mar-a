@extends('layouts.admin')

@section('title', 'Editar Sede')
@section('header', 'Editar Sede: ' . $campus->name)

@section('content')
<div class="max-w-4xl space-y-8">
    <div class="bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-8 shadow-xs">
        <form method="POST" action="{{ route('admin.campuses.update', $campus) }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div class="space-y-1.5 sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Nombre de la Sede</label>
                    <input type="text" name="name" value="{{ old('name', $campus->name) }}" required class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all">
                </div>

                <div class="space-y-1.5 sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Dirección</label>
                    <input type="text" name="address" value="{{ old('address', $campus->address) }}" required class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all">
                </div>

                <div class="space-y-1.5">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Teléfono</label>
                    <input type="text" name="phone" value="{{ old('phone', $campus->phone) }}" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all">
                </div>

                <div class="space-y-1.5">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Horario de Atención</label>
                    <input type="text" name="schedule" value="{{ old('schedule', $campus->schedule) }}" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all">
                </div>

                <div class="space-y-1.5 sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Descripción de la Sede</label>
                    <textarea name="description" rows="3" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all">{{ old('description', $campus->description) }}</textarea>
                </div>

                <div class="space-y-1.5 sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">URL de Google Maps</label>
                    <input type="url" name="google_maps_url" value="{{ old('google_maps_url', $campus->google_maps_url) }}" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all">
                </div>

                <div class="space-y-1.5 sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Cambiar Fotografía de Portada</label>
                    <div class="flex items-center gap-4">
                        <img id="preview-cover" src="{{ $campus->cover_image_url }}" alt="{{ $campus->name }}" class="w-24 h-16 object-cover rounded-lg bg-slate-100 border border-slate-200 {{ $campus->cover_image ? '' : 'hidden' }}">
                        <input type="file" name="cover_image" data-preview="preview-cover" accept="image/*" class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3.5 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-vm-red file:text-white hover:file:bg-vm-red-dark file:cursor-pointer cursor-pointer">
                    </div>
                </div>

                <div class="space-y-1.5 sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Agregar Más Fotografías a la Galería</label>
                    <input type="file" name="gallery_images[]" multiple accept="image/*" class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3.5 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200 file:cursor-pointer cursor-pointer">
                </div>

                <div class="space-y-1.5 sm:col-span-2">
                    <label class="flex items-center gap-2 cursor-pointer text-slate-700 text-xs font-bold select-none">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $campus->is_active) ? 'checked' : '' }} class="w-4 h-4 rounded border-slate-300 text-vm-red focus:ring-vm-red">
                        <span>Sede activa y visible</span>
                    </label>
                </div>
            </div>

            <div class="flex justify-between items-center pt-4 border-t border-slate-100">
                <a href="{{ route('admin.campuses.index') }}" class="text-xs font-bold text-slate-500 hover:text-vm-red transition-colors">Cancelar</a>
                <button type="submit" class="py-2.5 px-6 rounded-xl bg-vm-red hover:bg-vm-red-dark text-white font-bold text-xs shadow-md transition-colors cursor-pointer">Actualizar Sede</button>
            </div>
        </form>
    </div>

    @if ($campus->images->count() > 0)
        <div class="bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-8 space-y-4 shadow-xs">
            <h4 class="text-sm font-black text-slate-900 uppercase tracking-wider">Galería de Imágenes ({{ $campus->images->count() }})</h4>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                @foreach ($campus->images as $img)
                    <div class="group relative rounded-xl overflow-hidden bg-slate-100 border border-slate-200 shadow-2xs">
                        <img src="{{ $img->image_url }}" alt="Foto" class="w-full h-28 object-cover">
                        <form method="POST" action="{{ route('admin.campuses.images.destroy', $img) }}" class="absolute top-2 right-2 opacity-0 group-hover:opacity-100 transition-opacity" onsubmit="return confirm('¿Eliminar esta foto?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-1.5 rounded-lg bg-red-600 hover:bg-red-700 text-white shadow-md cursor-pointer" title="Eliminar foto">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection