<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Listado de usuarios del panel con filtros y búsqueda.
     */
    public function index(Request $request)
    {
        $query = User::with('role');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role_id') && $request->role_id !== 'all') {
            $query->where('role_id', $request->role_id);
        }

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('is_active', $request->status === 'active');
        }

        $users = $query->orderBy('name')->paginate(12)->withQueryString();
        $roles = Role::orderBy('name')->get();

        return view('admin.users.index', compact('users', 'roles'));
    }

    /**
     * Formulario de creación de usuario.
     */
    public function create()
    {
        $roles = Role::orderBy('name')->get();
        return view('admin.users.create', compact('roles'));
    }

    /**
     * Almacenar un nuevo usuario.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'      => ['required', 'string', 'max:150'],
            'email'     => ['required', 'string', 'email', 'max:150', 'unique:users,email'],
            'role_id'   => ['required', 'exists:roles,id'],
            'password'  => ['required', 'string', 'min:6', 'confirmed'],
            'avatar'    => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'name.required'      => 'El nombre completo es obligatorio.',
            'email.required'     => 'El correo institucional es obligatorio.',
            'email.email'        => 'Ingrese un correo electrónico válido.',
            'email.unique'       => 'Este correo electrónico ya se encuentra registrado.',
            'role_id.required'   => 'Debe seleccionar un rol de acceso.',
            'role_id.exists'     => 'El rol seleccionado no es válido.',
            'password.required'  => 'La contraseña es obligatoria.',
            'password.min'       => 'La contraseña debe tener al menos 6 caracteres.',
            'password.confirmed' => 'La confirmación de la contraseña no coincide.',
            'avatar.image'       => 'El avatar debe ser una imagen válida.',
            'avatar.max'         => 'El avatar no debe pesar más de 2MB.',
        ]);

        $avatarPath = null;
        if ($request->hasFile('avatar')) {
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
        }

        $user = User::create([
            'name'      => $validated['name'],
            'email'     => $validated['email'],
            'role_id'   => $validated['role_id'],
            'password'  => Hash::make($validated['password']),
            'avatar'    => $avatarPath,
            'is_active' => $request->boolean('is_active', true),
        ]);

        ActivityLog::create([
            'user_id'     => Auth::id(),
            'action'      => 'created',
            'module'      => 'users',
            'description' => "Usuario '{$user->name}' ({$user->email}) creado con rol '{$user->role?->name}'.",
            'ip_address'  => $request->ip(),
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', "Usuario '{$user->name}' creado exitosamente.");
    }

    /**
     * Formulario de edición de usuario.
     */
    public function edit(User $user)
    {
        $roles = Role::orderBy('name')->get();
        return view('admin.users.edit', compact('user', 'roles'));
    }

    /**
     * Actualizar usuario existente con validaciones de seguridad.
     */
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name'      => ['required', 'string', 'max:150'],
            'email'     => ['required', 'string', 'email', 'max:150', Rule::unique('users')->ignore($user->id)],
            'role_id'   => ['required', 'exists:roles,id'],
            'password'  => ['nullable', 'string', 'min:6', 'confirmed'],
            'avatar'    => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'name.required'      => 'El nombre completo es obligatorio.',
            'email.required'     => 'El correo institucional es obligatorio.',
            'email.email'        => 'Ingrese un correo electrónico válido.',
            'email.unique'       => 'Este correo electrónico ya está en uso por otro usuario.',
            'role_id.required'   => 'Debe seleccionar un rol de acceso.',
            'role_id.exists'     => 'El rol seleccionado no es válido.',
            'password.min'       => 'La contraseña debe tener al menos 6 caracteres.',
            'password.confirmed' => 'La confirmación de la contraseña no coincide.',
            'avatar.image'       => 'El avatar debe ser una imagen válida.',
            'avatar.max'         => 'El avatar no debe superar los 2MB.',
        ]);

        $willBeActive = $request->boolean('is_active', true);

        // 1. Un usuario no puede desactivarse a sí mismo mientras está logueado
        if ($user->id === Auth::id() && !$willBeActive) {
            return back()->withInput()->withErrors([
                'is_active' => 'No puedes desactivar tu propia cuenta de usuario mientras tienes la sesión activa.',
            ]);
        }

        // 2. Proteger al único administrador activo del sistema
        $adminRoles = Role::whereIn('slug', ['super-admin', 'admin'])->pluck('id')->toArray();
        $isCurrentAdmin = in_array((int) $user->role_id, $adminRoles, true);
        $willBeAdmin = in_array((int) $validated['role_id'], $adminRoles, true);

        if ($isCurrentAdmin && (!$willBeAdmin || !$willBeActive)) {
            $activeAdminsCount = User::whereIn('role_id', $adminRoles)->where('is_active', true)->count();
            if ($activeAdminsCount <= 1) {
                return back()->withInput()->withErrors([
                    'role_id' => 'No se puede desactivar ni remover el rol de administrador porque es el único administrador activo del sistema.',
                ]);
            }
        }

        // 3. Manejo de Avatar
        if ($request->hasFile('avatar')) {
            if ($user->avatar && !str_starts_with($user->avatar, 'http')) {
                Storage::disk('public')->delete($user->avatar);
            }
            $user->avatar = $request->file('avatar')->store('avatars', 'public');
        }

        // 4. Actualizar datos base
        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->role_id = $validated['role_id'];
        $user->is_active = $willBeActive;

        // 5. Contraseña opcional
        if ($request->filled('password')) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        ActivityLog::create([
            'user_id'     => Auth::id(),
            'action'      => 'updated',
            'module'      => 'users',
            'description' => "Usuario '{$user->name}' ({$user->email}) actualizado.",
            'ip_address'  => $request->ip(),
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', "Usuario '{$user->name}' actualizado correctamente.");
    }

    /**
     * Eliminar usuario con comprobaciones de seguridad.
     */
    public function destroy(Request $request, User $user)
    {
        // 1. No eliminarse a sí mismo
        if ($user->id === Auth::id()) {
            return back()->with('error', 'No puedes eliminar tu propia cuenta de usuario en sesión.');
        }

        // 2. Proteger al único administrador activo
        $adminRoles = Role::whereIn('slug', ['super-admin', 'admin'])->pluck('id')->toArray();
        if (in_array((int) $user->role_id, $adminRoles, true)) {
            $activeAdminsCount = User::whereIn('role_id', $adminRoles)->where('is_active', true)->count();
            if ($activeAdminsCount <= 1) {
                return back()->with('error', 'No puedes eliminar al único administrador activo del sistema.');
            }
        }

        // 3. Borrar avatar físico si existe
        if ($user->avatar && !str_starts_with($user->avatar, 'http')) {
            Storage::disk('public')->delete($user->avatar);
        }

        $userName = $user->name;
        $userEmail = $user->email;
        $user->delete();

        ActivityLog::create([
            'user_id'     => Auth::id(),
            'action'      => 'deleted',
            'module'      => 'users',
            'description' => "Usuario '{$userName}' ({$userEmail}) eliminado del sistema.",
            'ip_address'  => $request->ip(),
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', "Usuario '{$userName}' eliminado exitosamente.");
    }
}