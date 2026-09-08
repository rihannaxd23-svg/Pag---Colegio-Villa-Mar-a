@extends('layouts.admin')

@section('title', 'Bienvenida Personal')
@section('header', 'Bienvenida Personal — Mensaje de la Directora')

@section('content')
<form method="POST" action="{{ route('admin.settings.welcome.update') }}" enctype="multipart/form-data" class="space-y-8">
    @csrf
    @method('PUT')

    {{-- Flash success --}}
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

    {{-- SECCIÓN: Foto de la Persona --}}
    <div class="bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-8 space-y-6 shadow-xs">
        <div>
            <h3 class="text-lg font-black text-slate-900 flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-vm-red"></span>
                Fotografía de la Directora
            </h3>
            <p class="text-xs text-slate-500 mt-1">Formato retrato/cuadrado, fondo neutro. La foto anterior se reemplaza automáticamente en Storage.</p>
        </div>

        <div class="flex flex-col sm:flex-row gap-6 items-start">
            {{-- Preview --}}
            <div class="shrink-0">
                <div class="w-44 h-52 rounded-2xl overflow-hidden border-2 border-vm-red bg-slate-100 flex items-center justify-center shadow-md">
                    @php $photoVal = \App\Models\SiteSetting::get('welcome_person_photo'); @endphp
                    @if($photoVal)
                        <img id="preview-welcome-photo"
                             src="{{ $photoVal }}"
                             alt="Foto Directora"
                             class="w-full h-full object-cover">
                    @else
                        <img id="preview-welcome-photo"
                             src=""
                             alt="Foto Directora"
                             class="w-full h-full object-cover hidden">
                        <svg class="w-12 h-12 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" id="preview-placeholder">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    @endif
                </div>
            </div>

            <div class="flex-1 space-y-3">
                <input type="file"
                       name="welcome_person_photo"
                       accept="image/*"
                       data-preview="preview-welcome-photo"
                       class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3.5 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-vm-red file:text-white hover:file:bg-vm-red-dark file:cursor-pointer cursor-pointer">
                <p class="text-[11px] text-slate-400">JPG, PNG o WEBP — máx. 3 MB. Recomendado: formato retrato (ej. 400×500 px).</p>
                @if($photoVal)
                    <p class="text-[11px] text-emerald-600 font-semibold">✓ Foto actual cargada — al subir una nueva, la anterior se elimina de Storage automáticamente.</p>
                @endif
            </div>
        </div>
    </div>

    {{-- SECCIÓN: Datos de la Persona --}}
    <div class="bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-8 space-y-6 shadow-xs">
        <div>
            <h3 class="text-lg font-black text-slate-900 flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-vm-red"></span>
                Datos de Identificación
            </h3>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            {{-- Nombre --}}
            <div class="space-y-1.5">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Nombre Completo</label>
                <input type="text"
                       name="welcome_person_name"
                       value="{{ old('welcome_person_name', $settings['welcome_person_name']->value ?? 'Hna. María Elena García Torres') }}"
                       class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all"
                       placeholder="Ej: Hna. María Elena García Torres">
            </div>

            {{-- Cargo --}}
            <div class="space-y-1.5">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Cargo / Rol</label>
                <input type="text"
                       name="welcome_person_role"
                       value="{{ old('welcome_person_role', $settings['welcome_person_role']->value ?? 'Directora General') }}"
                       class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all"
                       placeholder="Ej: Directora General">
            </div>

            {{-- Label de sección --}}
            <div class="space-y-1.5 sm:col-span-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                    Label Superior de la Sección
                    <span class="ml-1 text-slate-400 normal-case font-normal">(texto pequeño en rojo sobre el título)</span>
                </label>
                <input type="text"
                       name="welcome_section_label"
                       value="{{ old('welcome_section_label', $settings['welcome_section_label']->value ?? '02 / NUESTRA COMUNIDAD') }}"
                       class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all"
                       placeholder="Ej: 02 / NUESTRA COMUNIDAD">
                <p class="text-[11px] text-slate-400">Aparece en mayúsculas sobre el bloque de cita en la página de inicio.</p>
            </div>
        </div>
    </div>

    {{-- SECCIÓN: Mensaje de Bienvenida --}}
    <div class="bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-8 space-y-6 shadow-xs">
        <div>
            <h3 class="text-lg font-black text-slate-900 flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                Mensaje de Bienvenida
            </h3>
            <p class="text-xs text-slate-500 mt-1">Este texto aparece como cita principal en la sección de Bienvenida de la página de inicio.</p>
        </div>

        <div class="space-y-1.5">
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Párrafo / Cita de Bienvenida</label>
            <textarea name="welcome_person_message"
                      rows="6"
                      maxlength="2000"
                      class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 text-sm leading-relaxed focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all resize-none"
                      placeholder="Ej: Bienvenidos a nuestra comunidad educativa. En el Colegio Villa María...">{{ old('welcome_person_message', $settings['welcome_person_message']->value ?? '') }}</textarea>
            <p class="text-[11px] text-slate-400">Máximo 2000 caracteres. Redacta en primera persona para mayor cercanía.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 pt-2">
            <div class="space-y-1.5">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Texto del Botón de Acción</label>
                <input type="text"
                       name="welcome_cta_text"
                       value="{{ old('welcome_cta_text', $settings['welcome_cta_text']->value ?? 'Ver Propuesta Educativa') }}"
                       class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all"
                       placeholder="Ej: Ver Propuesta Educativa">
            </div>

            <div class="space-y-1.5">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Enlace del Botón de Acción</label>
                <input type="text"
                       name="welcome_cta_url"
                       value="{{ old('welcome_cta_url', $settings['welcome_cta_url']->value ?? '/conocenos') }}"
                       class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 text-xs font-mono focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all"
                       placeholder="Ej: /conocenos">
            </div>
        </div>
    </div>

    {{-- Preview de cómo se verá --}}
    <div class="bg-vm-red-dark/5 border border-vm-navy/20 rounded-2xl p-6 space-y-3">
        <h4 class="text-xs font-black text-slate-600 uppercase tracking-widest flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
            Vista previa de la sección (referencia de estructura)
        </h4>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-center text-sm text-slate-600">
            <div class="bg-slate-200 rounded-xl aspect-[3/4] max-w-[120px] flex items-center justify-center text-slate-400 text-xs font-bold">FOTO<br>RETRATO</div>
            <div class="space-y-2">
                <span class="block text-[10px] font-mono font-bold text-vm-red uppercase tracking-widest">{{ $settings['welcome_section_label']->value ?? '02 / NUESTRA COMUNIDAD' }}</span>
                <p class="text-lg font-black text-slate-900 leading-tight">Bienvenida a Villa María</p>
                <p class="text-xs text-slate-500 italic">"{{ Str::limit($settings['welcome_person_message']->value ?? 'El mensaje de bienvenida aparecerá aquí...', 100) }}"</p>
                <div class="pt-2 border-t border-slate-200">
                    <p class="text-xs font-black text-slate-900">{{ $settings['welcome_person_name']->value ?? 'Nombre de la Directora' }}</p>
                    <p class="text-[11px] text-vm-red font-bold uppercase tracking-wider">{{ $settings['welcome_person_role']->value ?? 'Cargo' }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Botón guardar --}}
    <div class="flex items-center justify-end gap-4 pt-2">
        <a href="{{ route('admin.dashboard') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 text-slate-600 text-sm font-semibold hover:bg-slate-50 transition-colors">Cancelar</a>
        <button type="submit" class="px-6 py-2.5 rounded-xl bg-vm-red hover:bg-vm-red-dark text-white text-sm font-black uppercase tracking-wider transition-all shadow-md">
            Guardar Bienvenida
        </button>
    </div>
</form>

@push('scripts')
<script>
    // Preview de imagen al seleccionar archivo
    document.querySelectorAll('input[type="file"][data-preview]').forEach(input => {
        input.addEventListener('change', function () {
            const preview = document.getElementById(this.dataset.preview);
            const placeholder = document.getElementById('preview-placeholder');
            const file = this.files[0];
            if (file && preview) {
                const reader = new FileReader();
                reader.onload = e => {
                    preview.src = e.target.result;
                    preview.classList.remove('hidden');
                    if (placeholder) placeholder.classList.add('hidden');
                };
                reader.readAsDataURL(file);
            }
        });
    });
</script>
@endpush
@endsection
