@extends('layouts.admin')

@section('title', 'Editar Usuario')
@section('header', 'Editar Usuario: ' . $user->name)

@section('content')
<div class="max-w-4xl">
    <div class="bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-8 shadow-xs space-y-6">
        <div class="flex items-center justify-between border-b border-slate-100 pb-4">
            <div class="flex items-center gap-3">
                <img id="preview-user-avatar" src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="w-12 h-12 rounded-full object-cover border border-slate-200 shrink-0 shadow-xs">
                <div>
                    <h3 class="text-base font-black text-slate-900 flex items-center gap-2">
                        <span>{{ $user->name }}</span>
                        @if ($user->id === auth()->id())
                            <span class="px-1.5 py-0.5 rounded text-[9px] font-black uppercase bg-blue-50 text-blue-700 border border-blue-200">Tu cuenta actual</span>
                        @endif
                    </h3>
                    <p class="text-xs text-slate-500 font-mono">{{ $user->email }} • ID: #{{ str_pad($user->id, 3, '0', STR_PAD_LEFT) }}</p>
                </div>
            </div>
            <a href="{{ route('admin.users.index') }}" class="px-3.5 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-colors">
                ← Volver al Listado
            </a>
        </div>

        <form method="POST" action="{{ route('admin.users.update', $user) }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <!-- Nombre Completo -->
                <div class="space-y-1.5 sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                        Nombre Completo <span class="text-vm-red">*</span>
                    </label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all">
                </div>

                <!-- Correo Electrónico -->
                <div class="space-y-1.5">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                        Correo Institucional <span class="text-vm-red">*</span>
                    </label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all">
                </div>

                <!-- Rol de Acceso -->
                <div class="space-y-1.5">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                        Rol de Acceso <span class="text-vm-red">*</span>
                    </label>
                    <select name="role_id" required class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all cursor-pointer">
                        @foreach ($roles as $role)
                            <option value="{{ $role->id }}" {{ old('role_id', $user->role_id) == $role->id ? 'selected' : '' }}>
                                {{ $role->name }} — ({{ $role->description }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Contraseña Nueva (Opcional) -->
                <div class="space-y-1.5">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                        Nueva Contraseña <span class="text-slate-400 font-normal">(Opcional)</span>
                    </label>
                    <input type="password" name="password" minlength="6" placeholder="Dejar en blanco para mantener la actual" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all">
                </div>

                <!-- Confirmación de Contraseña Nueva -->
                <div class="space-y-1.5">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                        Confirmar Nueva Contraseña
                    </label>
                    <input type="password" name="password_confirmation" minlength="6" placeholder="Repite la nueva contraseña" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:bg-white transition-all">
                </div>

                <!-- Avatar / Foto de Perfil -->
                <div class="space-y-1.5 sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                        Cambiar Foto de Perfil (Opcional)
                    </label>
                    <input type="file" name="avatar" data-preview="preview-user-avatar" accept="image/*" class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3.5 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-vm-red file:text-white hover:file:bg-vm-red-dark file:cursor-pointer cursor-pointer">
                    <p class="text-[11px] text-slate-400">Si se sube una nueva imagen, se reemplazará la anterior automáticamente.</p>
                </div>

                <!-- Estado Activo -->
                <div class="sm:col-span-2 pt-2">
                    <label class="inline-flex items-center gap-3 cursor-pointer select-none">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $user->is_active) ? 'checked' : '' }} class="w-4 h-4 rounded border-slate-300 text-vm-red focus:ring-vm-red focus:ring-offset-0">
                        <div>
                            <span class="text-xs font-bold text-slate-800 block">Cuenta de usuario activa</span>
                            <span class="text-[11px] text-slate-400 block">Si se desmarca, el usuario no podrá acceder al panel de administración.</span>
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
                    Guardar Cambios
                </button>
            </div>
        </form>
    </div>
</div>
@endsection