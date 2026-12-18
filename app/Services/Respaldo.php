<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use RuntimeException;
use Symfony\Component\Process\Process;
use ZipArchive;

/**
 * Copia de seguridad completa: base de datos (mysqldump), archivos de soporte (storage/app/private)
 * y el archivo .env (contiene APP_KEY, sin la cual no se pueden descifrar los datos de identidad).
 */
class Respaldo
{
    public const CONSERVAR = 30;

    public static function carpeta(): string
    {
        $dir = env('RESPALDO_DIR') ?: dirname(base_path()).DIRECTORY_SEPARATOR.'respaldos';
        if (! is_dir($dir)) mkdir($dir, 0775, true);
        return $dir;
    }

    /** @return array<int, array{nombre:string, ruta:string, tamano:int, fecha:int}> */
    public static function lista(): array
    {
        $r = [];
        foreach (glob(self::carpeta().DIRECTORY_SEPARATOR.'respaldo_*.zip') ?: [] as $f) {
            $r[] = ['nombre' => basename($f), 'ruta' => $f, 'tamano' => filesize($f), 'fecha' => filemtime($f)];
        }
        usort($r, fn ($a, $b) => $b['fecha'] <=> $a['fecha']);
        return $r;
    }

    public static function hayDeHoy(): bool
    {
        return collect(self::lista())->contains(fn ($r) => date('Y-m-d', $r['fecha']) === date('Y-m-d'));
    }

    public function crear(string $motivo = 'manual'): array
    {
        $c = config('database.connections.'.config('database.default'));
        $dump = env('MYSQLDUMP', 'C:\\xampp\\mysql\\bin\\mysqldump.exe');
        if (! is_file($dump)) throw new RuntimeException("No se encontró mysqldump en {$dump}.");

        $tmp = tempnam(sys_get_temp_dir(), 'resp');
        $args = [$dump, '--single-transaction', '--routines', '--triggers', '--default-character-set=utf8mb4',
            '--host='.$c['host'], '--port='.$c['port'], '--user='.$c['username'], '--result-file='.$tmp, $c['database']];
        $env = $c['password'] !== '' && $c['password'] !== null ? ['MYSQL_PWD' => $c['password']] : [];
        $p = new Process($args, null, $env, null, 300);
        $p->run();
        if (! $p->isSuccessful() || filesize($tmp) < 1000) { @unlink($tmp); throw new RuntimeException('mysqldump falló: '.trim($p->getErrorOutput())); }

        // conteo por tabla, para comprobar la restauración
        $conteo = [];
        foreach (DB::select('SHOW TABLES') as $t) { $n = array_values((array) $t)[0]; $conteo[$n] = DB::table($n)->count(); }

        $nombre = 'respaldo_'.date('Y-m-d_His').'.zip';
        $ruta = self::carpeta().DIRECTORY_SEPARATOR.$nombre;
        $z = new ZipArchive();
        if ($z->open($ruta, ZipArchive::CREATE) !== true) throw new RuntimeException("No se pudo crear {$ruta}.");
        $z->addFile($tmp, 'base_datos.sql');
        $privado = storage_path('app/private');
        $archivos = 0;
        $it = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($privado, \FilesystemIterator::SKIP_DOTS));
        foreach ($it as $f) { if ($f->isFile()) { $z->addFile($f->getPathname(), 'archivos/'.str_replace('\\', '/', substr($f->getPathname(), strlen($privado) + 1))); $archivos++; } }
        $z->addFile(base_path('.env'), 'configuracion/.env');
        $manifiesto = ['creado' => date('c'), 'motivo' => $motivo, 'base_de_datos' => $c['database'], 'sha256_sql' => hash_file('sha256', $tmp),
            'tamano_sql' => filesize($tmp), 'archivos_de_soporte' => $archivos, 'filas_por_tabla' => $conteo];
        $z->addFromString('manifiesto.json', json_encode($manifiesto, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
        $z->addFromString('LEEME.txt', "COPIA DE SEGURIDAD · Gestión de la Investigación Doctoral EVN\r\nCreada: ".date('d/m/Y H:i')."\r\n\r\n"
            ."Contiene: base_datos.sql (base completa), archivos/ (soportes, escaneos, dictamen), configuracion/.env (clave APP_KEY).\r\n"
            ."CONFIDENCIAL: incluye la clave para descifrar los datos de identidad. Guárdela en un lugar seguro.\r\n\r\n"
            ."Para restaurar: ejecute restaurar.ps1 (en la carpeta sistema_encuesta) indicando este archivo.\r\n");
        $z->close();
        @unlink($tmp);

        $borrados = 0;
        foreach (array_slice(self::lista(), self::CONSERVAR) as $viejo) { @unlink($viejo['ruta']); $borrados++; }
        \App\Models\Auditoria::registrar('respaldo_creado', null, "$nombre · ".round(filesize($ruta) / 1048576, 1)." MB · $motivo");
        return ['ruta' => $ruta, 'nombre' => $nombre, 'tamano' => filesize($ruta), 'filas' => $conteo, 'archivos' => $archivos, 'eliminados' => $borrados];
    }

    /** Comprueba que el respaldo se puede abrir y que el SQL está completo e intacto. */
    public static function verificar(string $ruta): array
    {
        $z = new ZipArchive();
        if ($z->open($ruta) !== true) return ['ok' => false, 'detalle' => 'No se puede abrir el archivo.'];
        $man = json_decode((string) $z->getFromName('manifiesto.json'), true);
        $sql = $z->getFromName('base_datos.sql');
        $env = $z->getFromName('configuracion/.env');
        $err = [];
        if (! $man) $err[] = 'falta el manifiesto';
        if ($sql === false) $err[] = 'falta base_datos.sql';
        elseif ($man && hash('sha256', $sql) !== $man['sha256_sql']) $err[] = 'la huella del SQL no coincide';
        if ($sql !== false && ! str_contains($sql, '-- Dump completed')) $err[] = 'el SQL está incompleto';
        if ($env === false || ! str_contains($env, 'APP_KEY=base64:')) $err[] = 'falta la clave APP_KEY';
        $tablas = $sql !== false ? preg_match_all('/^CREATE TABLE `/m', $sql) : 0;
        $archivos = 0; for ($i = 0; $i < $z->numFiles; $i++) if (str_starts_with($z->getNameIndex($i), 'archivos/')) $archivos++;
        if ($man && $archivos !== $man['archivos_de_soporte']) $err[] = 'faltan archivos de soporte';
        $z->close();
        return ['ok' => ! $err, 'detalle' => $err ? implode('; ', $err) : "SQL íntegro ({$tablas} tablas), {$archivos} archivos y clave APP_KEY presentes.", 'manifiesto' => $man];
    }
}
