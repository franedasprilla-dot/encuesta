<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// php artisan encuesta:importar "C:\ruta\base_seudonimizada_tesis_EVN.xlsx" [--aplicacion=1]
Artisan::command('encuesta:importar {ruta} {--aplicacion=}', function (string $ruta) {
    $ins = \App\Models\Instrumento::actual();
    $app = $this->option('aplicacion') ? \App\Models\Aplicacion::findOrFail($this->option('aplicacion'))
        : \App\Models\Aplicacion::where('instrumento_id', $ins->id)->orderBy('id')->firstOrFail();
    $res = app(\App\Services\ImportadorBase::class)->importar($ruta, $ins, $app);
    $this->info("Aplicación: {$app->nombre}");
    foreach ($res['por_hoja'] as $h => $n) $this->line("  {$h}: {$n} participantes");
    $this->info("Respuestas: {$res['respuestas']} · omitidos por código repetido: {$res['omitidos']}");
})->purpose('Importa la base seudonimizada (.xlsx) de la tesis');

// php artisan encuesta:clave admin   → pide la nueva contraseña sin mostrarla en pantalla
Artisan::command('encuesta:clave {usuario=admin}', function (string $usuario) {
    $u = \App\Models\User::where('usuario', $usuario)->first();
    if (! $u) { $this->error("No existe el usuario «{$usuario}»."); return 1; }
    $clave = $this->secret('Nueva contraseña (mínimo 10 caracteres, no se ve al escribir)');
    if (strlen((string) $clave) < 10) { $this->error('Debe tener al menos 10 caracteres.'); return 1; }
    if ($this->secret('Repítala') !== $clave) { $this->error('Las contraseñas no coinciden.'); return 1; }
    $u->update(['password' => $clave, 'activo' => true]);
    \Illuminate\Support\Facades\RateLimiter::clear('login:'.strtolower($usuario).'|127.0.0.1');
    $this->info("Contraseña de «{$usuario}» actualizada. Ingrese en http://127.0.0.1:8030");
    return 0;
})->purpose('Asigna una contraseña nueva a un usuario');

// php artisan respaldo:crear [--si-no-hay-hoy]  → copia de seguridad completa en ..\respaldos
Artisan::command('respaldo:crear {--si-no-hay-hoy} {--motivo=manual}', function () {
    if ($this->option('si-no-hay-hoy') && \App\Services\Respaldo::hayDeHoy()) { $this->line('Ya hay un respaldo de hoy.'); return 0; }
    try { $r = app(\App\Services\Respaldo::class)->crear($this->option('motivo')); }
    catch (\Throwable $e) { $this->error('No se pudo crear el respaldo: '.$e->getMessage()); return 1; }
    $v = \App\Services\Respaldo::verificar($r['ruta']);
    $this->info("Respaldo creado: {$r['ruta']} (".round($r['tamano'] / 1048576, 1).' MB)');
    $this->line(($v['ok'] ? 'Verificado: ' : 'ATENCIÓN: ').$v['detalle']);
    return $v['ok'] ? 0 : 1;
})->purpose('Crea una copia de seguridad de la base, los archivos de soporte y la clave');

// php artisan respaldo:verificar "C:\ruta\respaldo_xxx.zip"
Artisan::command('respaldo:verificar {ruta}', function (string $ruta) {
    $v = \App\Services\Respaldo::verificar($ruta);
    $v['ok'] ? $this->info($v['detalle']) : $this->error($v['detalle']);
    return $v['ok'] ? 0 : 1;
})->purpose('Comprueba que un respaldo esté completo');
