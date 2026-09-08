<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  ...$roles
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('admin.login');
        }

        // Si es super-admin o tiene alguno de los roles especificados
        if ($user->isAdmin() || $user->hasRole($roles)) {
            return $next($request);
        }

        abort(403, 'Acceso restringido: Tu rol actual (' . ($user->role?->name ?? 'Sin Rol') . ') no cuenta con permisos para acceder a este módulo.');
    }
}
