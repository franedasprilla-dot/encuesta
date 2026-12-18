<?php

namespace App\Http\Controllers;

use App\Models\Auditoria;
use App\Services\Respaldo;

class RespaldoController extends Controller
{
    public function index()
    {
        $lista = Respaldo::lista();
        $verif = $lista ? Respaldo::verificar($lista[0]['ruta']) : null;
        return view('respaldos.index', ['lista' => $lista, 'carpeta' => Respaldo::carpeta(), 'verificacion' => $verif]);
    }

    public function crear()
    {
        @set_time_limit(300);
        try { $r = app(Respaldo::class)->crear('manual desde la app'); }
        catch (\Throwable $e) { return back()->withErrors('No se pudo crear el respaldo: '.$e->getMessage()); }
        $v = Respaldo::verificar($r['ruta']);
        return back()->with($v['ok'] ? 'ok' : 'aviso', "Respaldo {$r['nombre']} creado (".round($r['tamano'] / 1048576, 1).' MB). '.$v['detalle']);
    }

    public function descargar(string $nombre)
    {
        abort_unless(preg_match('/^respaldo_[0-9_-]+\.zip$/', $nombre), 404);
        $ruta = Respaldo::carpeta().DIRECTORY_SEPARATOR.$nombre;
        abort_unless(is_file($ruta), 404);
        Auditoria::registrar('respaldo_descargado', null, $nombre);
        return response()->download($ruta);
    }
}
