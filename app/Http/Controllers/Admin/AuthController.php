<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'El correo electrónico es requerido.',
            'email.email' => 'Ingrese un correo electrónico válido.',
            'password.required' => 'La contraseña es requerida.',
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt(array_merge($credentials, ['is_active' => true]), $remember)) {
            $request->session()->regenerate();

            ActivityLog::create([
                'user_id' => Auth::id(),
                'action' => 'login',
                'module' => 'auth',
                'description' => 'Inicio de sesión exitoso en el panel administrativo.',
                'ip_address' => $request->ip(),
            ]);

            return redirect()->intended(route('admin.dashboard'))
                ->with('success', '¡Bienvenido al Panel de Control de Colegio Villa María!');
        }

        throw ValidationException::withMessages([
            'email' => 'Las credenciales proporcionadas son incorrectas o el usuario está inactivo.',
        ]);
    }

    public function logout(Request $request)
    {
        $userId = Auth::id();

        if ($userId) {
            ActivityLog::create([
                'user_id' => $userId,
                'action' => 'logout',
                'module' => 'auth',
                'description' => 'Cierre de sesión del panel administrativo.',
                'ip_address' => $request->ip(),
            ]);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')
            ->with('info', 'Has cerrado sesión correctamente.');
    }
}