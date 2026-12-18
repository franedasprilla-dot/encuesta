<?php

namespace App\Services;

use App\Models\Aplicacion;
use App\Models\Instrumento;
use App\Models\Participante;
use Illuminate\Support\Facades\DB;
use RuntimeException;

/**
 * Importa la base seudonimizada (códigos EVN, edad, grupo de edad y 50 ítems).
 * No importa ni necesita datos de identificación.
 *  - Hoja «muestra_principal_n362»  → estado «valido» (muestra principal 18–28).
 *  - Hoja «contraste_mayores28_n130» → estado «contraste» (fuera de la muestra principal).
 */
class ImportadorBase
{
    public const HOJAS = [
        'muestra_principal_n362' => ['valido', 'Muestra principal (18 a 28 años)'],
        'contraste_mayores28_n130' => ['contraste', 'Mayor de 28 años: solo análisis de contraste'],
    ];

    public function importar(string $ruta, Instrumento $instrumento, Aplicacion $aplicacion): array
    {
        $lector = new LectorXlsx($ruta);
        $items = DB::table('items as i')->join('dimensiones as d', 'd.id', '=', 'i.dimension_id')
            ->join('secciones as s', 's.id', '=', 'd.seccion_id')
            ->where('s.instrumento_id', $instrumento->id)->pluck('i.id', 'i.codigo');
        [$min, $max] = [(int) $instrumento->escala()->min('valor') ?: 1, (int) $instrumento->escala()->max('valor') ?: 5];

        $resumen = ['participantes' => 0, 'respuestas' => 0, 'omitidos' => 0, 'por_hoja' => []];
        DB::transaction(function () use ($lector, $items, $aplicacion, $min, $max, &$resumen) {
            foreach (self::HOJAS as $hoja => [$estado, $motivo]) {
                if (! in_array($hoja, $lector->nombresHojas(), true)) continue;
                $n = 0;
                foreach ($lector->filas($hoja) as $f) {
                    $codigo = trim((string) ($f['codigo'] ?? ''));
                    if ($codigo === '') continue;
                    if (Participante::where('codigo', $codigo)->exists()) { $resumen['omitidos']++; continue; }
                    $edad = is_numeric($f['edad'] ?? null) ? (int) $f['edad'] : null;
                    $p = Participante::create([
                        'aplicacion_id' => $aplicacion->id,
                        'codigo' => $codigo,
                        'edad' => $edad,
                        'grupo_edad' => $f['grupo_edad'] ?? Participante::grupoEdad($edad),
                        'estado' => $estado,
                        'motivo_estado' => $motivo,
                        'origen' => 'importado',
                        'autorizacion_representante' => 'no_aplica',
                        'completado_at' => now(),
                    ]);
                    $filas = [];
                    foreach ($items as $cod => $iid) {
                        $v = $f[$cod] ?? null;
                        if (is_numeric($v) && (int) $v >= $min && (int) $v <= $max) {
                            $filas[] = ['participante_id' => $p->id, 'item_id' => $iid, 'valor' => (int) $v];
                        }
                    }
                    DB::table('respuestas')->insert($filas);
                    $resumen['respuestas'] += count($filas);
                    $n++;
                }
                $resumen['participantes'] += $n;
                $resumen['por_hoja'][$hoja] = $n;
            }
        });
        if ($resumen['participantes'] === 0 && $resumen['omitidos'] === 0) {
            throw new RuntimeException('El archivo no tiene las hojas esperadas: '.implode(', ', array_keys(self::HOJAS)));
        }
        return $resumen;
    }
}
