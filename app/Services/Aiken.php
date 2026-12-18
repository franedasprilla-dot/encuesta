<?php

namespace App\Services;

use App\Models\Instrumento;
use App\Models\ValoracionJuez;

/**
 * Coeficiente V de Aiken (1985): V = S / (n · (c − 1)), con S = Σ (x − mínimo).
 * Intervalo de confianza por el método score de Penfield y Giacobbi (2004).
 */
class Aiken
{
    public const CRITERIOS = ['claridad' => 'Claridad', 'coherencia' => 'Coherencia', 'pertinencia' => 'Pertinencia'];
    public const MINIMO = 1;
    public const MAXIMO = 4;
    public const ETIQUETAS = [1 => 'No cumple', 2 => 'Nivel bajo', 3 => 'Nivel moderado', 4 => 'Cumple alto'];

    /** V para un conjunto de calificaciones (ignora nulos). */
    public static function v(array $notas, int $min = self::MINIMO, int $max = self::MAXIMO): ?float
    {
        $notas = array_values(array_filter($notas, fn ($x) => $x !== null && $x !== ''));
        $n = count($notas);
        if ($n === 0) return null;
        $s = array_sum(array_map(fn ($x) => $x - $min, $notas));
        return $s / ($n * ($max - $min));
    }

    /** IC (95 % por defecto) de Penfield y Giacobbi para V. */
    public static function intervalo(?float $v, int $n, int $k = self::MAXIMO - self::MINIMO, float $z = 1.96): ?array
    {
        if ($v === null || $n === 0) return null;
        $nk = $n * $k;
        $raiz = $z * sqrt(4 * $nk * $v * (1 - $v) + $z * $z);
        $den = 2 * ($nk + $z * $z);
        return [
            max(0, (2 * $nk * $v + $z * $z - $raiz) / $den),
            min(1, (2 * $nk * $v + $z * $z + $raiz) / $den),
        ];
    }

    /**
     * Tabla por dimensión y criterio. Usa solo las valoraciones de los jueces expertos.
     * @return array{filas: array, global: ?float, por_criterio: array, jueces: int}
     */
    public static function tabla(Instrumento $instrumento): array
    {
        $vals = ValoracionJuez::query()
            ->join('jueces as j', 'j.id', '=', 'valoraciones_juez.juez_id')
            ->where('j.instrumento_id', $instrumento->id)
            ->where('j.tipo', 'juez_experto')
            ->get(['valoraciones_juez.*'])
            ->groupBy('dimension_id');

        $filas = [];
        $todas = array_fill_keys(array_keys(self::CRITERIOS), []);
        $jueces = 0;
        foreach ($instrumento->secciones()->with('dimensiones')->get() as $sec) {
            foreach ($sec->dimensiones as $dim) {
                $grupo = $vals->get($dim->id, collect());
                $fila = ['dimension' => $dim, 'n' => $grupo->count(), 'criterios' => []];
                $jueces = max($jueces, $grupo->count());
                $vs = [];
                foreach (self::CRITERIOS as $c => $etq) {
                    $notas = $grupo->pluck($c)->all();
                    $v = self::v($notas);
                    $n = count(array_filter($notas, fn ($x) => $x !== null));
                    $fila['criterios'][$c] = ['v' => $v, 'ic' => self::intervalo($v, $n)];
                    if ($v !== null) { $vs[] = $v; $todas[$c][] = $v; }
                }
                $fila['media'] = $vs ? array_sum($vs) / count($vs) : null;
                $filas[] = $fila;
            }
        }
        $porCriterio = array_map(fn ($l) => $l ? array_sum($l) / count($l) : null, $todas);
        $validos = array_filter($porCriterio, fn ($x) => $x !== null);
        return [
            'filas' => $filas,
            'por_criterio' => $porCriterio,
            'global' => $validos ? array_sum($validos) / count($validos) : null,
            'jueces' => $jueces,
        ];
    }

    /** Interpretación usual: V ≥ 0,80 aceptable; 0,70–0,79 revisar; < 0,70 deficiente. */
    public static function nivel(?float $v): string
    {
        return match (true) {
            $v === null => 'sin-dato',
            $v >= 0.80 => 'bueno',
            $v >= 0.70 => 'revisar',
            default => 'bajo',
        };
    }
}
