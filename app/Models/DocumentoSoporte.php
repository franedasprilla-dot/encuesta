<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\HtmlString;

/**
 * Documento de soporte en texto con marcas sencillas, para imprimir y firmar:
 *  "# " título · "## " subtítulo · "- " viñeta · "[ ] " casilla · "| a | b |" fila de tabla
 *  "FIRMA: etiqueta" bloque de firma · **negrita** · [corchetes] = dato por completar (se resalta).
 */
class DocumentoSoporte extends Model
{
    protected $table = 'documentos_soporte';
    protected $guarded = ['id'];

    public function cargas() { return $this->hasMany(DocumentoCarga::class, 'documento_id')->latest('id'); }
    public function cargaVigente() { return $this->hasOne(DocumentoCarga::class, 'documento_id')->where('anulada', false)->latestOfMany(); }
    public function condicion() { return $this->belongsTo(DictamenCondicion::class, 'condicion_id'); }

    public function pendientes(): int
    {
        return preg_match_all('/\[(?! \])[^\]\n]{2,}\]/u', $this->contenido);
    }

    /** Lista de los datos entre corchetes que faltan, sin repetir. */
    public function listaPendientes(): array
    {
        preg_match_all('/\[(?! \])([^\]\n]{2,})\]/u', $this->contenido, $m);
        return array_values(array_unique($m[1]));
    }

    /** Contenido con los marcadores dinámicos resueltos ({{CONDICIONES}} arma la respuesta a partir del seguimiento). */
    public function contenidoResuelto(): string
    {
        if (! str_contains($this->contenido, '{{CONDICIONES}}')) return $this->contenido;
        $d = $this->condicion?->dictamen ?? Dictamen::actual();
        if (! $d) return str_replace('{{CONDICIONES}}', '', $this->contenido);
        $estados = ['pendiente' => 'Pendiente', 'en_curso' => 'En curso', 'cumplida' => 'Cumplida', 'no_aplica' => 'No aplica'];
        $t = [];
        $t[] = '## Resumen';
        $t[] = '| Condición | Estado | Soportes firmados |';
        $conds = $d->condiciones()->with(['documentos.cargaVigente', 'evidencias'])->get();
        foreach ($conds as $c) {
            $firm = $c->documentos->filter->cargaVigente->count();
            $t[] = "| {$c->numero}. {$c->titulo} | {$estados[$c->estado]} | {$firm} de {$c->documentos->count()} formatos · ".$c->evidencias->whereNotNull('archivo')->count().' anexos |';
        }
        $t[] = '';
        foreach ($conds as $c) {
            $t[] = "## Condición {$c->numero}. {$c->titulo}";
            $t[] = '**Estado:** '.$estados[$c->estado].($c->fecha_cumplimiento ? ' (cumplida el '.$c->fecha_cumplimiento->format('d/m/Y').')' : '');
            $t[] = '';
            foreach (preg_split('/\r\n|\n/', trim((string) $c->respuesta)) as $l) $t[] = $l === '' ? '' : $l;
            $t[] = '';
            $sop = [];
            foreach ($c->documentos as $doc) {
                $v = $doc->cargaVigente;
                $sop[] = $v ? "- {$doc->codigo} · {$doc->titulo}: firmado el {$v->fecha_firma->format('d/m/Y')}; archivo {$v->archivo_nombre}; SHA-256 ".substr($v->sha256, 0, 16).'…'
                            : "- {$doc->codigo} · {$doc->titulo}: **pendiente de firma**";
            }
            foreach ($c->evidencias->whereNotNull('archivo') as $e) $sop[] = "- Anexo: {$e->titulo} ({$e->archivo_nombre})";
            if ($sop) { $t[] = '**Soportes:**'; array_push($t, ...$sop); }
            $t[] = '';
        }
        return str_replace('{{CONDICIONES}}', implode("\n", $t), $this->contenido);
    }

    public function html(): HtmlString
    {
        $out = []; $tabla = []; $lista = []; $parrafo = []; $firmas = []; $sec = 0;
        $flush = function () use (&$out, &$tabla, &$lista, &$parrafo, &$firmas) {
            if ($parrafo) { $out[] = '<p>'.implode('<br>', $parrafo).'</p>'; $parrafo = []; }
            if ($lista) { $out[] = '<ul>'.implode('', $lista).'</ul>'; $lista = []; }
            if ($tabla) {
                $h = '<table class="datos">';
                foreach ($tabla as $i => $f) {
                    $tag = $i === 0 ? 'th' : 'td';
                    $manual = $i && str_contains(implode('', $f), 'renglon');
                    $h .= '<tr class="'.($i && $i % 2 === 0 ? 'par' : '').($manual ? ' manual' : '').'">'.implode('', array_map(fn ($c) => "<$tag>$c</$tag>", $f)).'</tr>';
                }
                $out[] = $h.'</table>'; $tabla = [];
            }
            if ($firmas) {
                // Firmas en tabla de dos columnas (Word respeta tablas, no flex/grid)
                $h = '<table class="firmas">';
                foreach (array_chunk($firmas, 2) as $par) {
                    $h .= '<tr>';
                    foreach ($par as [$nombre, $cargo]) {
                        $h .= '<td><div class="raya">&nbsp;</div><b>'.$nombre.'</b>'.($cargo ? '<br><span class="cargo">'.$cargo.'</span>' : '')
                            .'<br><span class="campo-firma">C. C. n.º ____________________</span><br><span class="campo-firma">Fecha: ____ / ____ / ________</span></td>';
                    }
                    if (count($par) === 1) $h .= '<td></td>';
                    $h .= '</tr>';
                }
                $out[] = $h.'</table>'; $firmas = [];
            }
        };
        foreach (preg_split('/\r\n|\n/', $this->contenidoResuelto()) as $linea) {
            $l = rtrim($linea);
            if ($l === '') { $flush(); continue; }
            if (str_starts_with($l, 'FIRMA:')) {
                if ($parrafo || $lista || $tabla) $flush();
                $p = array_map('trim', explode('·', substr($l, 6), 2));
                $firmas[] = [self::inline($p[0]), isset($p[1]) ? self::inline($p[1]) : ''];
                continue;
            }
            if ($firmas) $flush();
            if (str_starts_with($l, '|')) {
                if ($parrafo || $lista) { $t = $tabla; $tabla = []; $flush(); $tabla = $t; }
                $celdas = array_map('trim', explode('|', trim($l, '| ')));
                if (! preg_match('/^[-: ]+$/', implode('', $celdas))) $tabla[] = array_map([self::class, 'inline'], $celdas);
                continue;
            }
            if ($tabla) $flush();
            if (str_starts_with($l, '# ')) { $flush(); $out[] = '<h1>'.self::inline(substr($l, 2)).'</h1>'; continue; }
            if (str_starts_with($l, '## ')) { $flush(); $out[] = '<h2>'.self::inline(substr($l, 3)).'</h2>'; $sec++; continue; }
            if (str_starts_with($l, '- ')) { if ($parrafo) { $l2 = $lista; $lista = []; $flush(); $lista = $l2; } $lista[] = '<li>'.self::inline(substr($l, 2)).'</li>'; continue; }
            if (str_starts_with($l, '[ ] ')) {
                $flush();
                $out[] = '<table class="casilla"><tr><td class="caja"><span class="box">&nbsp;</span></td><td>'.self::inline(substr($l, 4)).'</td></tr></table>';
                continue;
            }
            if ($lista) $flush();
            $parrafo[] = self::inline($l);
        }
        $flush();
        return new HtmlString(implode("\n", $out));
    }

    private static function inline(string $s): string
    {
        $s = e($s);
        $s = preg_replace('/\*\*(.+?)\*\*/u', '<b>$1</b>', $s);
        $s = str_replace('[ ]', '<span class="box">&nbsp;</span>', $s);
        $s = preg_replace_callback('/_{3,}/', fn ($m) => '<span class="renglon" style="min-width:'.max(1.2, round(strlen($m[0]) * .42, 1)).'em">&nbsp;</span>', $s);
        return preg_replace('/\[(?! \])([^\]\n]{2,})\]/u', '<span class="completar" title="Dato por completar">$1</span>', $s);
    }
}
