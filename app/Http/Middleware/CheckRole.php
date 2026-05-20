<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // Si no está logueado, deniega el acceso de inmediato
        if (!auth()->check()) {
            abort(403, 'Unauthorized access.');
        }

        // Si el usuario tiene al menos uno de los roles autorizados, lo deja pasar
        foreach ($roles as $role) {
            if (auth()->user()->hasRole($role)) {
                return $next($request);
            }
        }

        // Si no cumple con ningún rol, lanza error 403
        abort(403, 'Unauthorized access.');
    }
}
