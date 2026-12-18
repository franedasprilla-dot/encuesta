<?php

namespace App\Services;

use App\Models\Aplicacion;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use Throwable;

/**
 * Carga la fecha y hora reales del consentimiento y de la firma electrónica desde la exportación
 * de la plataforma original (vente5.com.co) y las asocia a cada código EVN.
 *
 * - Solo lee la columna del identificador y las columnas de fecha: cualquier otra columna
 *   (nombres, documentos, domicilios) se ignora y nunca se guarda.
 * - Si la exportación trae el identificador de la plataforma y no el código EVN, se usa el archivo
 *   clave (hoja clave_codigo_identificador) solo en memoria para hacer el cruce.
 * - Nunca inventa fechas: un registro sin fecha en el archivo queda sin fecha.
 */
class ImportadorConsentimientos
{
    private const COL_ID = ['codigo', 'codigo_evn', 'identificador_plataforma', 'identificador_unico', 'identificador', 'id_participante', 'participante_id', 'id'];

    public function importar(string $ruta, string $nombre, ?string $rutaClave, Aplicacion $app, string $usuario): array
    {
        $filas = $this->leer($ruta, $nombre);
        if (! $filas) throw new RuntimeException('El archivo no tiene filas.');
        $cols = array_keys($filas[0]);

        $colId = collect(self::COL_ID)->first(fn ($c) => in_array($c, $cols, true))
            ?? throw new RuntimeException('No encontré la columna del identificador (codigo, identificador_unico, identificador_plataforma…). Columnas: '.implode(', ', $cols));
        $colCons = $this->buscar($cols, ['consent', 'acept'], ['fecha', 'hora', 'at', 'momento', 'timestamp']);
        $colFirma = $this->buscar($cols, ['firma'], ['fecha', 'hora', 'at', 'momento', 'timestamp']);
        if (! $colCons && ! $colFirma) {
            throw new RuntimeException('No encontré columnas con la fecha del consentimiento ni de la firma (por ejemplo fecha_consentimiento, fecha_firma). Columnas: '.implode(', ', $cols));
        }
        // Hora en columna aparte (p. ej. fecha_consentimiento + hora_consentimiento)
        $horaCons = $colCons && str_contains($colCons, 'fecha') ? (in_array($h = str_replace('fecha', 'hora', $colCons), $cols, true) ? $h : null) : null;
        $horaFirma = $colFirma && str_contains($colFirma, 'fecha') ? (in_array($h = str_replace('fecha', 'hora', $colFirma), $cols, true) ? $h : null) : null;

        $clave = $rutaClave ? $this->clave($rutaClave) : null;
        $codigos = $app->participantes()->pluck('id', 'codigo');
        $fuente = sprintf('%s · archivo «%s» (SHA-256 %s) · importado el %s por %s',
            $app->plataforma ?: 'Plataforma del estudio', $nombre, substr(hash_file('sha256', $ruta), 0, 16), now()->format('d/m/Y H:i'), $usuario);

        $res = ['filas' => count($filas), 'actualizados' => 0, 'sin_cruce' => 0, 'no_estan_en_app' => 0, 'sin_fecha' => 0,
                'fechas_invalidas' => 0, 'fuera_del_periodo' => 0, 'firma_antes_del_consentimiento' => 0,
                'columnas' => ['identificador' => $colId, 'consentimiento' => $colCons, 'firma' => $colFirma]];
        $ini = $app->fecha_inicio?->copy()->subDay();
        $fin = $app->fecha_fin?->copy()->addDays(2);

        DB::transaction(function () use ($filas, $colId, $colCons, $colFirma, $horaCons, $horaFirma, $clave, $codigos, $fuente, $ini, $fin, &$res) {
            foreach ($filas as $f) {
                $id = trim((string) ($f[$colId] ?? ''));
                $codigo = preg_match('/^[A-Z]{2,5}-\d+$/i', $id) ? strtoupper($id) : ($clave[$id] ?? null);
                if (! $codigo) { $res['sin_cruce']++; continue; }
                if (! isset($codigos[$codigo])) { $res['no_estan_en_app']++; continue; }

                $cons = $this->fecha($colCons ? $f[$colCons] : null, $horaCons ? $f[$horaCons] : null, $res);
                $firma = $this->fecha($colFirma ? $f[$colFirma] : null, $horaFirma ? $f[$horaFirma] : null, $res);
                if (! $cons && ! $firma) { $res['sin_fecha']++; continue; }
                foreach (array_filter([$cons, $firma]) as $d) {
                    if (($ini && $d->lt($ini)) || ($fin && $d->gt($fin))) { $res['fuera_del_periodo']++; break; }
                }
                if ($cons && $firma && $firma->lt($cons)) $res['firma_antes_del_consentimiento']++;

                DB::table('participantes')->where('id', $codigos[$codigo])->update([
                    'consentimiento_at' => $cons, 'firma_at' => $firma, 'consentimiento_fuente' => $fuente, 'updated_at' => now(),
                ]);
                $res['actualizados']++;
            }
        });
        return $res;
    }

    /** Filas con encabezados normalizados (minúsculas, sin tildes, con guion bajo). */
    private function leer(string $ruta, string $nombre): array
    {
        $ext = strtolower(pathinfo($nombre, PATHINFO_EXTENSION));
        if ($ext === 'xlsx') {
            $lx = new LectorXlsx($ruta);
            $filas = $lx->filas($lx->nombresHojas()[0]);
        } else {
            $txt = file_get_contents($ruta);
            $txt = preg_replace('/^\xEF\xBB\xBF/', '', $txt);
            if (! mb_check_encoding($txt, 'UTF-8')) $txt = mb_convert_encoding($txt, 'UTF-8', 'Windows-1252');
            $lineas = preg_split('/\r\n|\n|\r/', trim($txt));
            $sep = substr_count($lineas[0], ';') >= substr_count($lineas[0], ',') ? ';' : ',';
            $enc = str_getcsv(array_shift($lineas), $sep);
            $filas = [];
            foreach ($lineas as $l) {
                if (trim($l) === '') continue;
                $v = str_getcsv($l, $sep);
                $filas[] = array_combine($enc, array_pad(array_slice($v, 0, count($enc)), count($enc), null));
            }
        }
        return array_map(function ($f) {
            $o = [];
            foreach ($f as $k => $v) $o[self::norm((string) $k)] = $v;
            return $o;
        }, $filas);
    }

    private function clave(string $ruta): array
    {
        $lx = new LectorXlsx($ruta);
        $hoja = in_array('clave_codigo_identificador', $lx->nombresHojas(), true) ? 'clave_codigo_identificador' : $lx->nombresHojas()[0];
        $map = [];
        foreach ($lx->filas($hoja) as $f) {
            $f = array_combine(array_map(fn ($k) => self::norm((string) $k), array_keys($f)), $f);
            if (! empty($f['identificador_plataforma']) && ! empty($f['codigo'])) $map[trim((string) $f['identificador_plataforma'])] = strtoupper(trim($f['codigo']));
        }
        if (! $map) throw new RuntimeException('El archivo clave no tiene las columnas codigo e identificador_plataforma.');
        return $map;
    }

    private function buscar(array $cols, array $tema, array $tiempo): ?string
    {
        foreach ($cols as $c) {
            if (str_starts_with($c, 'hora')) continue;
            $okTema = collect($tema)->contains(fn ($t) => str_contains($c, $t));
            $okTiempo = collect($tiempo)->contains(fn ($t) => $t === 'at' ? str_ends_with($c, '_at') : str_contains($c, $t));
            if ($okTema && $okTiempo) return $c;
        }
        return null;
    }

    private function fecha($valor, $hora, array &$res): ?Carbon
    {
        $v = trim((string) $valor);
        if ($v === '' || in_array(strtolower($v), ['null', 'nan', '-', 'n/a'], true)) return null;
        if ($hora !== null && trim((string) $hora) !== '') $v .= ' '.trim((string) $hora);
        try {
            if (is_numeric($v)) { // número de serie de Excel
                $utc = Carbon::create(1899, 12, 30, 0, 0, 0, 'UTC')->addSeconds((int) round((float) $v * 86400));
                return Carbon::createFromFormat('Y-m-d H:i:s', $utc->format('Y-m-d H:i:s'), config('app.timezone')); // hora de reloj, sin desfase histórico
            }
            foreach (['d/m/Y H:i:s', 'd/m/Y H:i', 'd/m/Y', 'd-m-Y H:i:s', 'd-m-Y H:i', 'Y-m-d H:i:s', 'Y-m-d H:i', 'Y-m-d\TH:i:s', 'Y-m-d'] as $fmt) {
                $d = \DateTime::createFromFormat('!'.$fmt, $v, new \DateTimeZone(config('app.timezone')));
                $err = \DateTime::getLastErrors();
                if ($d && (! $err || ($err['warning_count'] === 0 && $err['error_count'] === 0))) return Carbon::instance($d);
            }
            // Solo se acepta lo inequívoco: año al principio (ISO). Nunca se adivina día/mes.
            if (preg_match('/^\d{4}-\d{2}-\d{2}/', $v)) return Carbon::parse($v, config('app.timezone'));
            throw new RuntimeException('formato');
        } catch (Throwable) {
            $res['fechas_invalidas']++;
            return null;
        }
    }

    private static function norm(string $s): string
    {
        $s = strtolower(trim(strtr($s, ['á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u', 'Á' => 'a', 'É' => 'e', 'Í' => 'i', 'Ó' => 'o', 'Ú' => 'u', 'ñ' => 'n', 'Ñ' => 'n'])));
        return trim(preg_replace('/[^a-z0-9]+/', '_', $s), '_');
    }
}
