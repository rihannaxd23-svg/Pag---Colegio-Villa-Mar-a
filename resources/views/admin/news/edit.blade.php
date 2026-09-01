@extends('layouts.admin')

@section('title', 'Editar Noticia')
@section('header', 'Editar Noticia: ' . $news->title)

@section('content')
<div class="max-w-3xl bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-8 space-y-6 shadow-xs">
    <form method="POST" action="{{ route('admin.news.update', $news) }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div class="space-y-1.5 sm:col-span-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Título de la Noticia</label>
                <input type="text" name="title" value="{{ old('title', $news->title) }}" required class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all">
            </div>

            <div class="space-y-1.5">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Categoría</label>
                <select name="category" required class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all">
                    <option value="institucional" {{ old('category', strtolower($news->category)) === 'institucional' ? 'selected' : '' }}>Institucional</option>
                    <option value="academico" {{ old('category', strtolower($news->category)) === 'academico' ? 'selected' : '' }}>Académico</option>
                    <option value="deportes" {{ old('category', strtolower($news->category)) === 'deportes' ? 'selected' : '' }}>Deportes</option>
                    <option value="cultural" {{ old('category', strtolower($news->category)) === 'cultural' ? 'selected' : '' }}>Cultural</option>
                    <option value="comunicado" {{ old('category', strtolower($news->category)) === 'comunicado' ? 'selected' : '' }}>Comunicado</option>
                </select>
            </div>

            <div class="space-y-1.5">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Fecha de Publicación</label>
                <input type="date" name="published_at" value="{{ old('published_at', $news->published_at?->format('Y-m-d')) }}" required class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all">
            </div>

            <div class="space-y-1.5 sm:col-span-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Extracto / Resumen Corto</label>
                <textarea name="excerpt" rows="2" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all">{{ old('excerpt', $news->excerpt) }}</textarea>
            </div>

            <div class="space-y-1.5 sm:col-span-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Contenido Completo de la Noticia</label>
                <textarea name="content" rows="6" required class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all">{{ old('content', $news->content) }}</textarea>
            </div>

            <div class="space-y-1.5 sm:col-span-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Fotografía Principal / Portada</label>
                <div class="flex items-center gap-4">
                    <img id="preview-image" src="{{ $news->image_url }}" alt="{{ $news->title }}" class="w-24 h-16 object-cover rounded-lg bg-slate-100 border border-slate-200 {{ $news->image ? '' : 'hidden' }}">
                    <input type="file" name="image" data-preview="preview-image" accept="image/*" class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3.5 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-vm-red file:text-white hover:file:bg-vm-red-dark file:cursor-pointer cursor-pointer">
                </div>
            </div>

            <div class="space-y-1.5 sm:col-span-2 flex items-center gap-6">
                <label class="flex items-center gap-2 cursor-pointer text-slate-700 text-xs font-bold select-none">
                    <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $news->is_featured) ? 'checked' : '' }} class="w-4 h-4 rounded border-slate-300 text-vm-red focus:ring-vm-red">
                    <span>Destacar en portada principal</span>
                </label>
                <label class="flex items-center gap-2 cursor-pointer text-slate-700 text-xs font-bold select-none">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $news->is_active) ? 'checked' : '' }} class="w-4 h-4 rounded border-slate-300 text-vm-red focus:ring-vm-red">
                    <span>Noticia activa y pública</span>
                </label>
            </div>
        </div>

        <div class="flex justify-between items-center pt-4 border-t border-slate-100">
            <a href="{{ route('admin.news.index') }}" class="text-xs font-bold text-slate-500 hover:text-vm-red transition-colors">Cancelar</a>
            <button type="submit" class="py-2.5 px-6 rounded-xl bg-vm-red hover:bg-vm-red-dark text-white font-bold text-xs shadow-md transition-colors cursor-pointer">Actualizar Noticia</button>
        </div>
    </form>
</div>
@endsection