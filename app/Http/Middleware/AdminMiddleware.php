<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Services\AuditoriaService;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Usuario no autenticado
        if (!auth()->check()) {

            AuditoriaService::security(
                'ACCESO_DENEGADO',
                'warning',
                [
                    'motivo' => 'Usuario no autenticado',
                    'ruta' => $request->path(),
                ]
            );

            abort(403, 'Acceso denegado.');
        }

        // Usuario autenticado pero no administrador
        if (auth()->user()->rol !== 'admin') {

            AuditoriaService::security(
                'ACCESO_DENEGADO',
                'warning',
                [
                    'usuario' => auth()->user()->email,
                    'ruta' => $request->path(),
                ]
            );

            abort(403, 'No tienes permisos para acceder a esta sección.');
        }

        return $next($request);
    }
}