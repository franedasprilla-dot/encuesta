<?php

namespace App\Http\Controllers;

use App\Models\Aplicacion;
use App\Models\Guia;
use App\Models\Instrumento;
use App\Models\Participante;
use App\Models\RegistroCampo;
use App\Services\Aiken;
use App\Services\Psicometria;
use Illuminate\Support\Facades\Cache;

class PanelController extends Controller
{
    public function index()
    {
        $ins = Instrumento::actual();
        if (! $ins) return view('panel', ['ins' => null]);

        $conteo = Participante::query()->join('aplicaciones as a', 'a.id', '=', 'participantes.aplicacion_id')
            ->where('a.instrumento_id', $ins->id)
            ->selectRaw('participantes.estado, COUNT(*) n')->groupBy('participantes.estado')->pluck('n', 'estado');

        $firma = $conteo->sum().'-'.\App\Models\Respuesta::max('id');
        $psico = Cache::remember("panel:{$ins->id}:{$firma}", 3600, function () use ($ins) {
            $p = new Psicometria($ins);
            return ['n' => $p->n(), 'dims' => $p->dimensiones()];
        });

        return view('panel', [
            'ins' => $ins,
            'conteo' => $conteo,
            'psico' => $psico,
            'aiken' => Aiken::tabla($ins),
            'items' => $ins->itemsOrdenados()->count(),
            'dimensiones' => $ins->secciones()->withCount('dimensiones')->get()->sum('dimensiones_count'),
            'aplicaciones' => Aplicacion::where('instrumento_id', $ins->id)->orderByDesc('id')->get(),
            'guias' => Guia::withCount('categorias')->orderBy('orden')->get(),
            'registros' => RegistroCampo::selectRaw('estado, evidencia, COUNT(*) n')->groupBy('estado', 'evidencia')->get(),
        ]);
    }
}
