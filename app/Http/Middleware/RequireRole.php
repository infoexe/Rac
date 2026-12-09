<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/** Uso: ->middleware('perfil:admin,coordenador') */
class RequireRole
{
    public function handle(Request $request, Closure $next, string ...$roles)
    {
        abort_unless($request->user() && in_array($request->user()->role, $roles), 403, 'Não tem permissão para aceder a esta área.');
        return $next($request);
    }
}
