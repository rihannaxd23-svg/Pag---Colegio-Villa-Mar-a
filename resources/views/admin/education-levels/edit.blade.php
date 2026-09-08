@extends('layouts.admin')

@section('title', 'Editar Nivel Educativo')
@section('header', 'Editar Nivel: ' . $educationLevel->name)

@section('content')
<div class="max-w-3xl bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-8 space-y-6 shadow-xs">
    <form method="POST" action="{{ route('admin.education-levels.update', $educationLevel) }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div class="space-y-1.5 sm:col-span-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Nombre del Nivel</label>
                <input type="text" name="name" value="{{ old('name', $educationLevel->name) }}" required class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all">
            </div>

            <div class="space-y-1.5">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Subtítulo / Edades</label>
                <input type="text" name="subtitle" value="{{ old('subtitle', $educationLevel->subtitle) }}" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all">
            </div>

            <div class="space-y-1.5">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Orden</label>
                <input type="number" name="order" value="{{ old('order', $educationLevel->order) }}" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all">
            </div>

            <div class="space-y-1.5 sm:col-span-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Descripción Pedagógica</label>
                <textarea name="description" rows="4" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all">{{ old('description', $educationLevel->description) }}</textarea>
            </div>

            <div class="space-y-1.5 sm:col-span-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Pilares / Características (Una por línea)</label>
                <textarea name="features" rows="4" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all">{{ old('features', is_array($educationLevel->features) ? implode("\n", $educationLevel->features) : '') }}</textarea>
            </div>

            <div class="space-y-1.5 sm:col-span-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Fotografía de Portada</label>
                <div class="flex items-center gap-4">
                    <img id="preview-cover" src="{{ $educationLevel->cover_image_url }}" alt="{{ $educationLevel->name }}" class="w-24 h-16 object-cover rounded-lg bg-slate-100 border border-slate-200 {{ $educationLevel->cover_image ? '' : 'hidden' }}">
                    <input type="file" name="cover_image" data-preview="preview-cover" accept="image/*" class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3.5 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-vm-red file:text-white hover:file:bg-vm-red-dark file:cursor-pointer cursor-pointer">
                </div>
            </div>

            <div class="space-y-1.5 sm:col-span-2">
                <label class="flex items-center gap-2 cursor-pointer text-slate-700 text-xs font-bold select-none">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $educationLevel->is_active) ? 'checked' : '' }} class="w-4 h-4 rounded border-slate-300 text-vm-red focus:ring-vm-red">
                    <span>Nivel activo y visible en la web</span>
                </label>
            </div>

            <!-- Ciclos / Etapas de Aprendizaje -->
            <div class="space-y-4 sm:col-span-2 pt-4 border-t border-slate-100">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-bold text-slate-800">Ciclos / Etapas de Aprendizaje</h3>
                        <p class="text-xs text-slate-500">Tarjetas de grupos de edad o ciclos mostradas en la página del nivel.</p>
                    </div>
                </div>

                @php
                    $cycles = old('cycles', $educationLevel->cycles ?? [
                        ['badge' => '', 'title' => '', 'description' => '', 'icon' => ''],
                        ['badge' => '', 'title' => '', 'description' => '', 'icon' => ''],
                        ['badge' => '', 'title' => '', 'description' => '', 'icon' => ''],
                    ]);
                    while(count($cycles) < 3) {
                        $cycles[] = ['badge' => '', 'title' => '', 'description' => '', 'icon' => ''];
                    }
                @endphp

                <div class="space-y-4">
                    @foreach($cycles as $i => $cycle)
                        <div class="p-4 bg-slate-50 rounded-xl border border-slate-200/80 space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold text-vm-red uppercase tracking-wider">Etapa / Ciclo #{{ $i + 1 }}</span>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-[11px] font-semibold text-slate-600 mb-1">Badge / Edad (ej. "3 Años" o "1° y 2° Grado")</label>
                                    <input type="text" name="cycles[{{ $i }}][badge]" value="{{ $cycle['badge'] ?? '' }}" class="w-full px-3 py-2 rounded-lg bg-white border border-slate-200 text-sm text-slate-900 focus:ring-2 focus:ring-vm-red focus:outline-none">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-semibold text-slate-600 mb-1">Título del Ciclo (ej. "Pequeños Exploradores")</label>
                                    <input type="text" name="cycles[{{ $i }}][title]" value="{{ $cycle['title'] ?? '' }}" class="w-full px-3 py-2 rounded-lg bg-white border border-slate-200 text-sm text-slate-900 focus:ring-2 focus:ring-vm-red focus:outline-none">
                                </div>
                                <div class="sm:col-span-2">
                                    <label class="block text-[11px] font-semibold text-slate-600 mb-1">Descripción</label>
                                    <textarea name="cycles[{{ $i }}][description]" rows="2" class="w-full px-3 py-2 rounded-lg bg-white border border-slate-200 text-sm text-slate-900 focus:ring-2 focus:ring-vm-red focus:outline-none">{{ $cycle['description'] ?? '' }}</textarea>
                                </div>
                                <div class="sm:col-span-2">
                                    <label class="block text-[11px] font-semibold text-slate-600 mb-1">Nombre de Ícono Heroicon (opcional, ej. "face-smile", "paint-brush", "rocket-launch", "book-open", "cpu-chip")</label>
                                    <input type="text" name="cycles[{{ $i }}][icon]" value="{{ $cycle['icon'] ?? '' }}" placeholder="book-open" class="w-full px-3 py-2 rounded-lg bg-white border border-slate-200 text-sm text-slate-900 focus:ring-2 focus:ring-vm-red focus:outline-none">
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Tarjeta Oscura / Resultados / Infraestructura -->
            <div class="space-y-4 sm:col-span-2 pt-4 border-t border-slate-100">
                <div>
                    <h3 class="text-sm font-bold text-slate-800">Tarjeta Oscura de Destacados / Infraestructura</h3>
                    <p class="text-xs text-slate-500">Banner oscuro con métricas y logros específicos del nivel.</p>
                </div>

                <div class="p-4 bg-slate-900 text-white rounded-xl space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-300 mb-1">Badge Superior</label>
                            <input type="text" name="dark_card_badge" value="{{ old('dark_card_badge', $educationLevel->dark_card_badge) }}" placeholder="Ej: Espacios Seguros y Confortables" class="w-full px-3 py-2 rounded-lg bg-slate-800 border border-slate-700 text-sm text-white focus:ring-2 focus:ring-vm-red focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-300 mb-1">Título Principal</label>
                            <input type="text" name="dark_card_title" value="{{ old('dark_card_title', $educationLevel->dark_card_title) }}" placeholder="Ej: Ambientes Diseñados para la Primera Infancia" class="w-full px-3 py-2 rounded-lg bg-slate-800 border border-slate-700 text-sm text-white focus:ring-2 focus:ring-vm-red focus:outline-none">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-[11px] font-semibold text-slate-300 mb-1">Descripción</label>
                            <textarea name="dark_card_desc" rows="3" class="w-full px-3 py-2 rounded-lg bg-slate-800 border border-slate-700 text-sm text-white focus:ring-2 focus:ring-vm-red focus:outline-none">{{ old('dark_card_desc', $educationLevel->dark_card_desc) }}</textarea>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-200 mb-2 uppercase tracking-wider">4 Estadísticas / Métricas Destacadas</label>
                        @php
                            $stats = old('stats', $educationLevel->stats ?? [
                                ['value' => '', 'label' => ''],
                                ['value' => '', 'label' => ''],
                                ['value' => '', 'label' => ''],
                                ['value' => '', 'label' => ''],
                            ]);
                            while(count($stats) < 4) {
                                $stats[] = ['value' => '', 'label' => ''];
                            }
                        @endphp
                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-3">
                            @foreach($stats as $si => $stat)
                                <div class="p-3 bg-slate-800/80 rounded-lg border border-slate-700/60 space-y-2">
                                    <span class="text-[10px] font-bold text-red-400 uppercase">Métrica #{{ $si + 1 }}</span>
                                    <div>
                                        <label class="block text-[10px] text-slate-400">Valor (ej: 100%, 1:15, 6)</label>
                                        <input type="text" name="stats[{{ $si }}][value]" value="{{ $stat['value'] ?? '' }}" class="w-full px-2.5 py-1.5 rounded bg-slate-900 border border-slate-700 text-xs text-white focus:ring-1 focus:ring-vm-red focus:outline-none">
                                    </div>
                                    <div>
                                        <label class="block text-[10px] text-slate-400">Etiqueta (ej: Aulas Climatizadas)</label>
                                        <input type="text" name="stats[{{ $si }}][label]" value="{{ $stat['label'] ?? '' }}" class="w-full px-2.5 py-1.5 rounded bg-slate-900 border border-slate-700 text-xs text-white focus:ring-1 focus:ring-vm-red focus:outline-none">
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex justify-between items-center pt-4 border-t border-slate-100">
            <a href="{{ route('admin.education-levels.index') }}" class="text-xs font-bold text-slate-500 hover:text-vm-red transition-colors">Cancelar</a>
            <button type="submit" class="py-2.5 px-6 rounded-xl bg-vm-red hover:bg-vm-red-dark text-white font-bold text-xs shadow-md transition-colors cursor-pointer">Actualizar Nivel</button>
        </div>
    </form>
</div>
@endsection