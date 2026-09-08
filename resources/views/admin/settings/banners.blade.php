@extends('layouts.admin')

@section('title', 'Banners de Subpáginas')
@section('header', 'Banners de Cabecera de Subpáginas (100% Administrables)')

@section('content')
<form method="POST" action="{{ route('admin.settings.banners.update') }}" enctype="multipart/form-data" class="space-y-8">
    @csrf
    @method('PUT')

    {{-- Flash messages --}}
    @if(session('success'))
        <div class="flex items-center gap-3 px-5 py-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold">
            <svg class="w-5 h-5 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            {{ session('success') }}
        </div>
    @endif

    @if(isset($errors) && $errors->any())
        <div class="px-5 py-4 rounded-2xl bg-red-50 border border-red-200 text-red-700 text-sm space-y-1">
            @foreach($errors->all() as $e)<p>• {{ $e }}</p>@endforeach
        </div>
    @endif

    {{-- Info banner --}}
    <div class="p-6 rounded-2xl bg-slate-900 text-white flex flex-col md:flex-row items-start md:items-center justify-between gap-4 shadow-sm border border-slate-800">
        <div class="space-y-1">
            <h3 class="font-black text-lg flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-vm-red"></span>
                Fotografías y Textos de Portada de Subpáginas
            </h3>
            <p class="text-xs text-slate-300 max-w-3xl leading-relaxed">
                Cada subpágina cuenta con su fotografía de portada de alta resolución, badge superior, título principal y descripción.
                El frontend aplica automáticamente un degradado semitransparente direccional suave que garantiza 100% de legibilidad tipográfica sin opacar la fotografía.
            </p>
        </div>
        <button type="submit" class="px-6 py-2.5 rounded-xl bg-vm-red hover:bg-vm-red-dark text-white font-bold text-xs uppercase tracking-wider shrink-0 transition-all shadow-md cursor-pointer">
            Guardar Todos los Banners
        </button>
    </div>

    {{-- Grid de subpáginas --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        @foreach($subpages as $key => $data)
            @php
                $settingVal = $settings[$data['setting']]->value ?? null;
                $imageUrl = $settingVal 
                    ? (str_starts_with($settingVal, 'http') ? $settingVal : asset('storage/' . $settingVal)) 
                    : $data['fallback'];
                $prefix = str_replace('banner_', '', $data['setting']);
                $badgeVal = $settings["{$prefix}_banner_badge"]->value ?? '';
                $titleVal = $settings["{$prefix}_banner_title"]->value ?? '';
                $descVal  = $settings["{$prefix}_banner_desc"]->value ?? '';
            @endphp

            <div class="bg-white border border-slate-200/80 rounded-2xl p-5 sm:p-6 space-y-5 shadow-xs hover:border-slate-300 transition-all flex flex-col justify-between">
                {{-- Header de la tarjeta --}}
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <h4 class="font-black text-sm text-slate-900 flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-vm-blue"></span>
                        {{ $data['label'] }}
                    </h4>
                    <a href="{{ $data['route'] }}" target="_blank" class="text-[11px] font-bold text-vm-blue hover:text-vm-blue-dark flex items-center gap-1 transition-colors">
                        <span>Ver en web</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    </a>
                </div>

                {{-- Previsualización y subida de imagen --}}
                <div class="space-y-2">
                    <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider">Fotografía de Fondo</label>
                    <div class="flex items-center gap-4">
                        <div class="relative w-36 h-20 rounded-xl overflow-hidden bg-slate-900 border border-slate-200 shadow-xs shrink-0">
                            <img id="preview-{{ $data['setting'] }}" src="{{ $imageUrl }}" alt="{{ $data['label'] }}" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-r from-slate-950/60 to-transparent pointer-events-none"></div>
                        </div>
                        <div class="flex-grow space-y-1.5">
                            <input type="file" 
                                   name="{{ $data['setting'] }}" 
                                   data-preview="preview-{{ $data['setting'] }}" 
                                   accept="image/*" 
                                   class="block w-full text-xs text-slate-500 file:mr-2.5 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-vm-blue file:text-white hover:file:bg-vm-blue-dark file:cursor-pointer cursor-pointer">
                            <p class="text-[10px] text-slate-400">Resolución sugerida: 1920x600px o superior. JPG, PNG o WebP sin textos incrustados.</p>
                        </div>
                    </div>
                </div>

                {{-- Campos de texto HTML superpuestos --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2">
                    <div class="space-y-1">
                        <label class="block text-[10px] font-bold text-slate-600 uppercase tracking-wider">Badge Superior (Opcional)</label>
                        <input type="text" 
                               name="{{ $prefix }}_banner_badge" 
                               value="{{ old("{$prefix}_banner_badge", $badgeVal) }}" 
                               placeholder="Ej: Admisión 2026" 
                               class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 text-xs focus:outline-none focus:ring-2 focus:ring-vm-blue focus:bg-white transition-all">
                    </div>

                    <div class="space-y-1">
                        <label class="block text-[10px] font-bold text-slate-600 uppercase tracking-wider">Título Principal</label>
                        <input type="text" 
                               name="{{ $prefix }}_banner_title" 
                               value="{{ old("{$prefix}_banner_title", $titleVal) }}" 
                               placeholder="Título H1 de la página" 
                               class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 text-xs focus:outline-none focus:ring-2 focus:ring-vm-blue focus:bg-white transition-all">
                    </div>

                    <div class="sm:col-span-2 space-y-1">
                        <label class="block text-[10px] font-bold text-slate-600 uppercase tracking-wider">Descripción / Lema</label>
                        <textarea name="{{ $prefix }}_banner_desc" 
                                  rows="2" 
                                  placeholder="Texto descriptivo sobre la fotografía..." 
                                  class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 text-xs focus:outline-none focus:ring-2 focus:ring-vm-blue focus:bg-white transition-all leading-relaxed">{{ old("{$prefix}_banner_desc", $descVal) }}</textarea>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Botón Guardar Flotante / Sticky --}}
    <div class="sticky bottom-4 z-20 flex justify-end">
        <button type="submit"
                class="px-8 py-3.5 rounded-xl bg-vm-red hover:bg-vm-red-dark text-white font-bold text-sm shadow-xl hover:shadow-2xl transition-all transform hover:-translate-y-0.5 flex items-center gap-2 cursor-pointer">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            <span>Guardar Todos los Banners de Subpáginas</span>
        </button>
    </div>
</form>
@endsection
