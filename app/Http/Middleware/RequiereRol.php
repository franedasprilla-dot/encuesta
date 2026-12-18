<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/** Uso: ->middleware('rol:admin') o 'rol:admin,investigador'. También expulsa a usuarios inactivos. */
class RequiereRol
{
    public function handle(Request $request, Closure $next, string ...$roles)
    {
        $u = $request->user();
        if (! $u || ! $u->activo) {
            auth()->logout();
            return redirect('/login')->withErrors(['usuario' => 'Su cuenta está inactiva.']);
        }
        if ($u->debe_cambiar_clave && ! $request->routeIs('cuenta')) {
            return redirect()->route('cuenta')->with('aviso', 'Su contraseña es temporal: cámbiela para continuar.');
        }
        if ($roles && ! in_array($u->rol, $roles, true)) {
            abort(403, 'No tiene permiso para esta acción.');
        }
        return $next($request);
    }
}
