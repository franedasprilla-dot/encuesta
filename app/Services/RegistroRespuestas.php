<?php

namespace App\Services;

use App\Models\Aplicacion;
use App\Models\Item;
use App\Models\Participante;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/** Valida y guarda un cuestionario completo (formulario público o digitación de un formato en papel). */
class RegistroRespuestas
{
    /** @return array<int,int> item_id => valor */
    public function validar(Aplicacion $app, array $entrada, bool $aceptaSensibles): array
    {
        $items = $app->instrumento->itemsOrdenados();
        $escala = $app->instrumento->escala()->pluck('valor')->all();
        $faltan = [];
        $vals = [];
        foreach ($items as $it) {
            $v = $entrada[$it->id] ?? null;
            if ($it->sensible && ! $aceptaSensibles) continue; // no se guardan si no autorizó datos sensibles
            if ($v === null || $v === '') {
                if (! $it->sensible) $faltan[] = $it->codigo;
                continue;
            }
            if (! in_array((int) $v, $escala, true)) $faltan[] = $it->codigo;
            else $vals[$it->id] = (int) $v;
        }
        if ($faltan) {
            throw ValidationException::withMessages(['respuestas' => 'Faltan respuestas válidas en: '.implode(', ', $faltan).'.']);
        }
        return $vals;
    }

    public function guardar(Participante $p, array $vals): void
    {
        DB::transaction(function () use ($p, $vals) {
            $p->respuestas()->delete();
            DB::table('respuestas')->insert(array_map(
                fn ($iid, $v) => ['participante_id' => $p->id, 'item_id' => $iid, 'valor' => $v],
                array_keys($vals), $vals
            ));
            $p->update(['completado_at' => now()]);
        });
    }

    /** Estado según los criterios de inclusión (apartado 3.2.4). */
    public static function estadoInicial(Aplicacion $app, ?int $edad, string $autorizacion): array
    {
        if ($edad === null) return ['pendiente', 'Edad sin registrar'];
        if ($edad < 14) return ['excluido', 'Menor de 14 años'];
        if ($edad <= 17) {
            return $autorizacion === 'verificada'
                ? ['valido', 'Menor con autorización verificada del representante']
                : ['pendiente', 'Menor de edad: falta verificar la autorización del representante'];
        }
        if ($edad > $app->edad_maxima) return ['contraste', "Mayor de {$app->edad_maxima} años: solo análisis de contraste"];
        if ($edad < $app->edad_minima) return ['excluido', 'Fuera del rango de edad de la aplicación'];
        return ['valido', 'Cumple los criterios de inclusión'];
    }
}
