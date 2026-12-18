<?php

/** Número con coma decimal (formato colombiano). */
function num(?float $x, int $dec = 2): string
{
    return $x === null ? '—' : number_format($x, $dec, ',', '.');
}

function pct(?float $x, int $dec = 1): string
{
    return $x === null ? '—' : number_format($x * 100, $dec, ',', '.').' %';
}

function etiquetaEstado(string $e): string
{
    return [
        'valido' => 'Válido', 'contraste' => 'Contraste', 'pendiente' => 'Pendiente', 'excluido' => 'Excluido',
        'preparacion' => 'En preparación', 'abierta' => 'Abierta', 'cerrada' => 'Cerrada',
        'borrador' => 'Borrador', 'validacion' => 'En validación', 'aplicacion' => 'En aplicación', 'cerrado' => 'Cerrado',
        'en_curso' => 'En curso', 'completada' => 'Completada',
        'no_aplica' => 'No aplica', 'declarada' => 'Declarada (sin verificar)', 'verificada' => 'Verificada', 'rechazada' => 'Rechazada',
        'conservado' => 'Conservado', 'no_recuperable' => 'No recuperable',
        'ratificada' => 'Ratificada', 'por_confirmar' => 'Por confirmar', 'sin_ratificacion' => 'Sin ratificación',
        'listo' => 'Listo para firmar', 'firmado' => 'Firmado y adjuntado',
        'cumplida' => 'Cumplida', 'sometido' => 'Sometido al Comité', 'aprobado' => 'Aprobado por el Comité', 'difundido' => 'Difundido',
        'por_suprimir' => 'Por suprimir', 'suprimido' => 'Suprimido',
        'docente_revisor' => 'Docente revisor', 'juez_experto' => 'Juez experto',
        'admin' => 'Administrador', 'investigador' => 'Investigador', 'consulta' => 'Consulta',
    ][$e] ?? ucfirst($e);
}

if (! function_exists('enlazar')) {
    /** Escapa el texto y convierte las direcciones http(s) en enlaces que abren en otra pestaña. */
    function enlazar(?string $texto): \Illuminate\Support\HtmlString
    {
        $seguro = e((string) $texto);
        $html = preg_replace_callback('~https?://[^\s<>"\']+~i', function ($m) {
            $url = rtrim($m[0], '.,;:)');
            $resto = substr($m[0], strlen($url));
            return '<a href="'.$url.'" target="_blank" rel="noopener noreferrer">'.$url.' ↗</a>'.$resto;
        }, $seguro);
        return new \Illuminate\Support\HtmlString($html);
    }
}
