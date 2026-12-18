<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

abstract class Controller
{
    protected function usuario(): User
    {
        return auth()->user();
    }

    protected function porPagina(Request $request): int
    {
        return max(5, min(100, (int) $request->input('por_pagina', 25)));
    }

    /**
     * Ajusta los datos al territorio del usuario: al líder se le fuerza su comuna;
     * al jefe de zona se le exige que la comuna/barrio estén dentro de su zona.
     */
    protected function forzarTerritorio(array $datos, bool $permitirSinComuna = false): array
    {
        $u = $this->usuario();
        if ($u->porZona()) {
            if ($permitirSinComuna && empty($datos['comuna_id'])) {
                return $datos;
            }
            abort_unless(! empty($datos['comuna_id']) && $u->alcanza($datos['comuna_id'], $datos['barrio_id'] ?? null), 403,
                'La comuna o el barrio están fuera de su zona estratégica.');
            return $datos;
        }
        if ($u->restringidoATerritorio()) {
            abort_unless($u->comuna_id, 403, 'Su usuario no tiene comuna asignada.');
            $datos['comuna_id'] = $u->comuna_id;
        }
        return $datos;
    }

    protected function verificarTerritorio($modelo): void
    {
        if (! $this->usuario()->alcanza($modelo->comuna_id, $modelo->barrio_id ?? null)) {
            abort(403, 'Registro fuera de su territorio.');
        }
    }
}
