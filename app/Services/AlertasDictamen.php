<?php

namespace App\Services;

use App\Models\Dictamen;
use App\Models\DocumentoSoporte;

/**
 * Alertas sobre los soportes que exige el dictamen del Comité.
 * Nivel: critica (impide dar por cumplida una condición o vence el plazo), aviso (falta algo), lista (se puede cerrar).
 */
class AlertasDictamen
{
    public static function calcular(?Dictamen $d = null): array
    {
        $d ??= Dictamen::actual();
        if (! $d) return [];
        $a = [];
        $add = function (string $nivel, ?int $cond, string $texto, string $ancla) use (&$a) {
            $a[] = ['nivel' => $nivel, 'condicion' => $cond, 'texto' => $texto, 'ancla' => $ancla];
        };

        // Plazo
        $dias = $d->diasHabilesRestantes();
        if (! $d->fecha_limite) $add('aviso', null, "Registre la fecha de notificación y la fecha límite del dictamen {$d->folio}: sin ellas la app no puede avisar del vencimiento.", '#editar-dictamen');
        elseif ($dias < 0) $add('critica', null, 'El plazo para responder al Comité venció hace '.(-$dias).' días hábiles ('.$d->fecha_limite->format('d/m/Y').').', '#editar-dictamen');
        elseif ($dias <= 5) $add('critica', null, "Quedan {$dias} días hábiles para responder al Comité (hasta el ".$d->fecha_limite->format('d/m/Y').').', '#editar-dictamen');

        $conds = $d->condiciones()->with(['documentos.cargaVigente', 'documentos.cargas', 'evidencias'])->get();
        foreach ($conds as $c) {
            $docs = $c->documentos;
            $sinFirma = $docs->reject->cargaVigente;
            $evSin = $c->evidencias->whereNull('archivo');
            $n = $c->numero;
            if ($c->estado === 'cumplida' && ($sinFirma->isNotEmpty() || $evSin->isNotEmpty())) {
                $add('critica', $n, "Condición {$n} marcada como cumplida, pero le faltan ".$sinFirma->count().' formato(s) firmado(s) y '.$evSin->count().' anexo(s).', "#cond-{$c->id}");
            }
            if (in_array($c->estado, ['cumplida', 'no_aplica'], true)) continue;
            foreach ($sinFirma as $doc) {
                $pend = $doc->pendientes();
                $anul = $doc->cargas->where('anulada', true)->isNotEmpty();
                $txt = "{$doc->codigo} · {$doc->titulo}: sin soporte firmado cargado".($anul ? ' (la última carga fue anulada)' : '').($pend ? "; tiene {$pend} dato(s) por completar" : '; listo para imprimir y firmar').'.';
                $add('aviso', $n, $txt, "#doc-{$doc->id}");
            }
            foreach ($evSin as $e) $add('aviso', $n, "Anexo «{$e->titulo}» por adjuntar.", "#cond-{$c->id}");
            if ($docs->isNotEmpty() && $sinFirma->isEmpty() && $evSin->isEmpty()) {
                $add('lista', $n, "Condición {$n}: todos sus soportes están firmados y cargados. Revísela y márquela como cumplida.", "#cond-{$c->id}");
            }
            if (str_contains((string) $c->respuesta, 'Pendiente')) {
                $add('aviso', $n, "Condición {$n}: el texto «Cómo se atendió» todavía tiene notas «Pendiente»; la carta de respuesta las copiará tal cual.", "#cond-{$c->id}");
            }
        }

        // Aviso posterior
        $av = $d->aviso;
        if ($av && $av->estado !== 'difundido') $add('aviso', 4, 'Aviso posterior en estado «'.etiquetaEstado($av->estado).'»: debe aprobarlo el Comité antes de difundirlo.', '#aviso');

        // Carta de respuesta
        if ($carta = DocumentoSoporte::where('codigo', 'CRC-01')->with('cargaVigente')->first()) {
            if (! $carta->cargaVigente) $add('aviso', null, 'Carta de respuesta CRC-01 sin versión firmada cargada.', "#doc-{$carta->id}");
        }

        $orden = ['critica' => 0, 'aviso' => 1, 'lista' => 2];
        usort($a, fn ($x, $y) => [$orden[$x['nivel']], $x['condicion'] ?? 0] <=> [$orden[$y['nivel']], $y['condicion'] ?? 0]);
        return $a;
    }

    public static function resumen(?Dictamen $d = null): array
    {
        $a = collect(self::calcular($d));
        return ['critica' => $a->where('nivel', 'critica')->count(), 'aviso' => $a->where('nivel', 'aviso')->count(), 'lista' => $a->where('nivel', 'lista')->count()];
    }
}
