<?php

namespace App\Http\Controllers;

use App\Models\Aplicacion;
use App\Models\Instrumento;
use App\Services\Psicometria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class AnalisisController extends Controller
{
    public function index(Request $r)
    {
        $ins = Instrumento::actual() ?? abort(404);
        $aplicacionId = $r->integer('aplicacion') ?: null;
        $estados = array_values(array_intersect((array) $r->input('estados', ['valido']), ['valido', 'contraste', 'pendiente', 'excluido'])) ?: ['valido'];
        $firma = md5(json_encode([$ins->id, $aplicacionId, $estados, \App\Models\Respuesta::max('id'), \App\Models\Participante::max('updated_at'), \App\Models\Item::count()]));

        $res = Cache::remember("analisis:{$firma}", 3600, function () use ($ins, $aplicacionId, $estados) {
            $p = new Psicometria($ins, $aplicacionId, $estados);
            return [
                'n' => $p->n(), 'rango' => $p->rango(), 'items' => $p->items(), 'dims' => $p->dimensiones(),
                'corr' => $p->correlaciones(), 'grupos' => $p->porGrupoEdad(),
            ];
        });

        return view('analisis.index', $res + [
            'ins' => $ins->load('escala'),
            'apps' => Aplicacion::where('instrumento_id', $ins->id)->get(['id', 'nombre']),
            'aplicacionId' => $aplicacionId, 'estados' => $estados,
        ]);
    }
}
