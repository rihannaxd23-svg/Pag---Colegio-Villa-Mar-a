@extends('layouts.admin')

@section('title', 'Nuevo Usuario')
@section('header', 'Crear Nuevo Usuario')

@section('content')
<div class="max-w-4xl">
    <div class="bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-8 shadow-xs space-y-6">
        <div class="flex items-center justify-between border-b border-slate-100 pb-4">
            <div>
                <h3 class="text-base font-black text-slate-900">Datos de la Cuenta</h3>
                <p class="text-xs text-slate-500 mt-0.5">Ingresa los datos personales y credenciales de acceso institucional.</p>
            </div>
            <a href="{{ route('admin.users.index') }}" class="px-3.5 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-colors">
                ← Volver al Listado
            </a>
        </div>

        <form method="POST" action="{{ route('admin.users.store') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <!-- Nombre Completo -->
                <div class="space-y-1.5 sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                        Nombre Completo <span class="text-vm-red">*</span>
                    </label>
                    <input type="text" name="name" value="{{ old('name') }}" required placeholder="Ej: María Rodríguez Flores" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all">
                </div>

                <!-- Correo Electrónico -->
                <div class="space-y-1.5">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                        Correo Institucional <span class="text-vm-red">*</span>
                    </label>
                    <input type="email" name="email" value="{{ old('email') }}" required placeholder="usuario@villamaria.edu.pe" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all">
                </div>

                <!-- Rol de Acceso -->
                <div class="space-y-1.5">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                        Rol de Acceso <span class="text-vm-red">*</span>
                    </label>
                    <select name="role_id" required class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all cursor-pointer">
                        <option value="">Selecciona un rol...</option>
                        @foreach ($roles as $role)
                            <option value="{{ $role->id }}" {{ old('role_id') == $role->id ? 'selected' : '' }}>
                                {{ $role->name }} — ({{ $role->description }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Contraseña -->
                <div class="space-y-1.5">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                        Contraseña <span class="text-vm-red">*</span>
                    </label>
                    <input type="password" name="password" required minlength="6" placeholder="Mínimo 6 caracteres" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all">
                </div>

                <!-- Confirmación de Contraseña -->
                <div class="space-y-1.5">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                        Confirmar Contraseña <span class="text-vm-red">*</span>
                    </label>
                    <input type="password" name="password_confirmation" required minlength="6" placeholder="Repite la contraseña" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all">
                </div>

                <!-- Avatar / Foto de Perfil -->
                <div class="space-y-1.5 sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                        Foto de Perfil (Opcional)
                    </label>
                    <div class="flex items-center gap-4 mb-2"><img id="preview-user-avatar" src="https://ui-avatars.com/api/?name=User&background=002F6C&color=ffffff" class="w-12 h-12 rounded-full object-cover border border-slate-200 shrink-0 shadow-xs hidden"></div><input type="file" name="avatar" data-preview="preview-user-avatar" accept="image/*" class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3.5 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-vm-red file:text-white hover:file:bg-vm-red-dark file:cursor-pointer cursor-pointer">
                    <p class="text-[11px] text-slate-400">Formatos recomendados: JPG, PNG o WEBP (máx. 2MB). Si no se sube ninguna, se generará un avatar con sus iniciales.</p>
                </div>

                <!-- Estado Activo -->
                <div class="sm:col-span-2 pt-2">
                    <label class="inline-flex items-center gap-3 cursor-pointer select-none">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', '1') == '1' ? 'checked' : '' }} class="w-4 h-4 rounded border-slate-300 text-vm-red focus:ring-vm-red focus:ring-offset-0">
                        <div>
                            <span class="text-xs font-bold text-slate-800 block">Cuenta de usuario activa</span>
                            <span class="text-[11px] text-slate-400 block">Si se desmarca, el usuario no podrá iniciar sesión en el panel.</span>
                        </div>
                    </label>
                </div>
            </div>

            <!-- Botones de Acción -->
            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('admin.users.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 text-slate-700 text-xs font-bold hover:bg-slate-50 transition-colors">
                    Cancelar
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-vm-red hover:bg-vm-red-dark text-white text-xs font-black uppercase tracking-wider shadow-sm transition-all cursor-pointer">
                    Guardar Usuario
                </button>
            </div>
        </form>
    </div>
</div>
@endsection