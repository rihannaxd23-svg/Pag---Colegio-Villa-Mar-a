<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Verifica que el usuario autenticado posea cualquier rol valido
 * del sistema administrativo. NO comprueba un rol especifico.
 * Los sub-grupos internos (role:super-admin, role:content-editor, etc.)
 * se encargan del control granular de permisos.
 */
class HasAnyAdminRole
{
    /** Roles reconocidos como parte del equipo administrativo */
    private const VALID_ROLES = [
        'super-admin',
        'admin',
        'content-editor',
        'academic-coordinator',
    ];

    /**
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user || !$user->is_active) {
            abort(403, 'Acceso no autorizado.');
        }

        $roleSlug = $user->role?->slug;

        if (!$roleSlug || !in_array($roleSlug, self::VALID_ROLES, true)) {
            abort(403, 'Tu cuenta no tiene un rol administrativo asignado.');
        }

        return $next($request);
    }
}
