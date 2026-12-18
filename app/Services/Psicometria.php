<?php

namespace App\Services;

use App\Models\Instrumento;
use Illuminate\Support\Facades\DB;

/**
 * Análisis psicométrico y descriptivo de las respuestas Likert.
 * Puntuación de dimensión = media de sus ítems (los ítems invertidos se recodifican).
 */
class Psicometria
{
    private array $items = [];      // id => [codigo, dimension_id, invertido, enunciado]
    private array $dimensiones = []; // id => [codigo, nombre, items[]]
    private array $matriz = [];     // participante_id => [item_id => valor]
    private array $grupos = [];     // participante_id => grupo_edad
    private int $min = 1;
    private int $max = 5;

    public function __construct(private Instrumento $instrumento, ?int $aplicacionId = null, array $estados = ['valido'])
    {
        $esc = $instrumento->escala()->pluck('valor');
        if ($esc->isNotEmpty()) { $this->min = (int) $esc->min(); $this->max = (int) $esc->max(); }

        foreach ($instrumento->secciones()->with('dimensiones.items')->get() as $sec) {
            foreach ($sec->dimensiones as $d) {
                $ids = [];
                foreach ($d->items as $it) {
                    if (! $it->activo) continue;
                    $this->items[$it->id] = ['codigo' => $it->codigo, 'dimension_id' => $d->id, 'invertido' => $it->invertido, 'enunciado' => $it->enunciado];
                    $ids[] = $it->id;
                }
                $this->dimensiones[$d->id] = ['codigo' => $d->codigo, 'nombre' => $d->nombre, 'seccion' => $sec->codigo, 'items' => $ids];
            }
        }

        $q = DB::table('respuestas as r')
            ->join('participantes as p', 'p.id', '=', 'r.participante_id')
            ->join('aplicaciones as a', 'a.id', '=', 'p.aplicacion_id')
            ->where('a.instrumento_id', $instrumento->id)
            ->whereIn('p.estado', $estados)
            ->select('r.participante_id', 'r.item_id', 'r.valor', 'p.grupo_edad');
        if ($aplicacionId) $q->where('p.aplicacion_id', $aplicacionId);

        foreach ($q->cursor() as $r) {
            if (! isset($this->items[$r->item_id])) continue;
            $v = (int) $r->valor;
            if ($this->items[$r->item_id]['invertido']) $v = $this->min + $this->max - $v;
            $this->matriz[$r->participante_id][$r->item_id] = $v;
            $this->grupos[$r->participante_id] = $r->grupo_edad;
        }
    }

    public function n(): int { return count($this->matriz); }
    public function rango(): array { return [$this->min, $this->max]; }

    /** Descriptivos y distribución por ítem. */
    public function items(): array
    {
        $out = [];
        foreach ($this->items as $id => $it) {
            $vals = [];
            foreach ($this->matriz as $fila) if (isset($fila[$id])) $vals[] = $fila[$id];
            $dist = array_fill($this->min, $this->max - $this->min + 1, 0);
            foreach ($vals as $v) if (isset($dist[$v])) $dist[$v]++;
            $out[$id] = $it + [
                'n' => count($vals),
                'media' => self::media($vals),
                'de' => self::de($vals),
                'distribucion' => $dist,
                'acuerdo' => count($vals) ? (($dist[$this->max] ?? 0) + ($dist[$this->max - 1] ?? 0)) / count($vals) : null,
            ];
        }
        return $out;
    }

    /** Puntuaciones de dimensión por participante (solo casos completos en la dimensión). */
    public function puntuaciones(): array
    {
        $p = [];
        foreach ($this->dimensiones as $did => $d) {
            foreach ($this->matriz as $pid => $fila) {
                $vals = [];
                foreach ($d['items'] as $iid) { if (! isset($fila[$iid])) { $vals = null; break; } $vals[] = $fila[$iid]; }
                if ($vals) $p[$did][$pid] = array_sum($vals) / count($vals);
            }
        }
        return $p;
    }

    /** Confiabilidad y descriptivos por dimensión. */
    public function dimensiones(): array
    {
        $punt = $this->puntuaciones();
        $out = [];
        foreach ($this->dimensiones as $did => $d) {
            $completos = [];
            foreach ($this->matriz as $pid => $fila) {
                $ok = true; $v = [];
                foreach ($d['items'] as $iid) { if (! isset($fila[$iid])) { $ok = false; break; } $v[$iid] = $fila[$iid]; }
                if ($ok && $v) $completos[] = $v;
            }
            $k = count($d['items']);
            $alfa = null; $itemTotal = [];
            if ($k >= 2 && count($completos) > 2) {
                $varItems = 0;
                foreach ($d['items'] as $iid) $varItems += self::varianza(array_column($completos, $iid));
                $totales = array_map('array_sum', $completos);
                $varTot = self::varianza($totales);
                $alfa = $varTot > 0 ? ($k / ($k - 1)) * (1 - $varItems / $varTot) : null;
                foreach ($d['items'] as $iid) {
                    $col = array_column($completos, $iid);
                    $resto = array_map(fn ($t, $x) => $t - $x, $totales, $col);
                    $itemTotal[$iid] = self::pearson($col, $resto);
                }
            }
            $vals = array_values($punt[$did] ?? []);
            $out[$did] = $d + [
                'k' => $k, 'n' => count($vals),
                'media' => self::media($vals), 'de' => self::de($vals),
                'alfa' => $alfa, 'item_total' => $itemTotal,
            ];
        }
        return $out;
    }

    /** Matriz de correlaciones de Pearson entre dimensiones (casos completos por par). */
    public function correlaciones(): array
    {
        $punt = $this->puntuaciones();
        $ids = array_keys($this->dimensiones);
        $m = [];
        foreach ($ids as $a) foreach ($ids as $b) {
            if ($a === $b) { $m[$a][$b] = 1.0; continue; }
            if (isset($m[$b][$a])) { $m[$a][$b] = $m[$b][$a]; continue; }
            $comunes = array_intersect_key($punt[$a] ?? [], $punt[$b] ?? []);
            $x = []; $y = [];
            foreach ($comunes as $pid => $_) { $x[] = $punt[$a][$pid]; $y[] = $punt[$b][$pid]; }
            $m[$a][$b] = self::pearson($x, $y);
        }
        return $m;
    }

    /** Media de cada dimensión por grupo de edad. */
    public function porGrupoEdad(): array
    {
        $punt = $this->puntuaciones();
        $out = [];
        foreach ($punt as $did => $porP) {
            $g = [];
            foreach ($porP as $pid => $v) $g[$this->grupos[$pid] ?? 's/d'][] = $v;
            foreach ($g as $grupo => $vals) $out[$grupo][$did] = ['n' => count($vals), 'media' => self::media($vals)];
        }
        ksort($out);
        return $out;
    }

    // ---------- utilidades estadísticas ----------
    public static function media(array $x): ?float { return $x ? array_sum($x) / count($x) : null; }

    public static function varianza(array $x): float
    {
        $n = count($x); if ($n < 2) return 0.0;
        $m = array_sum($x) / $n; $s = 0.0;
        foreach ($x as $v) $s += ($v - $m) ** 2;
        return $s / ($n - 1);
    }

    public static function de(array $x): ?float { return count($x) > 1 ? sqrt(self::varianza($x)) : null; }

    public static function pearson(array $x, array $y): ?float
    {
        $n = count($x); if ($n < 3 || $n !== count($y)) return null;
        $mx = array_sum($x) / $n; $my = array_sum($y) / $n;
        $sxy = $sxx = $syy = 0.0;
        for ($i = 0; $i < $n; $i++) { $dx = $x[$i] - $mx; $dy = $y[$i] - $my; $sxy += $dx * $dy; $sxx += $dx * $dx; $syy += $dy * $dy; }
        return ($sxx > 0 && $syy > 0) ? $sxy / sqrt($sxx * $syy) : null;
    }

    /** Interpretación de alfa (George y Mallery). */
    public static function nivelAlfa(?float $a): string
    {
        return match (true) {
            $a === null => 'sin-dato', $a >= 0.9 => 'excelente', $a >= 0.8 => 'bueno',
            $a >= 0.7 => 'aceptable', $a >= 0.6 => 'cuestionable', default => 'pobre',
        };
    }
}
