<?php

namespace App\Http\Controllers;

use App\Models\Auditoria;
use App\Models\FaseValidacion;
use App\Models\Instrumento;
use App\Models\Juez;
use App\Models\ValoracionJuez;
use App\Services\Aiken;
use Illuminate\Http\Request;

class ValidacionController extends Controller
{
    public function index()
    {
        $ins = Instrumento::actual() ?? abort(404);
        return view('validacion.index', [
            'ins' => $ins,
            'fases' => $ins->fases()->with('evidencias')->get(),
            'docentes' => $ins->jueces()->where('tipo', 'docente_revisor')->with('evidencias')->orderBy('nombre')->get(),
            'jueces' => $ins->jueces()->where('tipo', 'juez_experto')->with('evidencias')->withCount('valoraciones')->orderBy('nombre')->get(),
            'aiken' => Aiken::tabla($ins),
            'totalDimensiones' => $ins->secciones()->withCount('dimensiones')->get()->sum('dimensiones_count'),
        ]);
    }

    public function guardarFase(Request $r, FaseValidacion $fase)
    {
        $fase->update($r->validate([
            'titulo' => 'required|string|max:255', 'descripcion' => 'nullable|string',
            'fecha_inicio' => 'nullable|date', 'fecha_fin' => 'nullable|date|after_or_equal:fecha_inicio',
            'estado' => 'required|in:pendiente,en_curso,completada',
        ]));
        Auditoria::registrar('fase_validacion', $fase);
        return back()->with('ok', "Fase {$fase->numero} actualizada.");
    }

    public function guardarJuez(Request $r, ?Juez $juez = null)
    {
        $ins = Instrumento::actual();
        $d = $r->validate([
            'tipo' => 'required|in:docente_revisor,juez_experto', 'nombre' => 'required|string|max:255',
            'formacion' => 'nullable|string|max:255', 'institucion' => 'nullable|string|max:255',
            'fecha_valoracion' => 'nullable|date', 'concepto' => 'nullable|string|max:60', 'observaciones' => 'nullable|string',
        ]);
        $d['constancia_firmada'] = $r->boolean('constancia_firmada');
        $juez ? $juez->update($d) : $juez = Juez::create($d + ['instrumento_id' => $ins->id]);
        Auditoria::registrar('juez_guardado', $juez);
        return back()->with('ok', "{$juez->nombre} guardado(a).");
    }

    public function eliminarJuez(Juez $juez)
    {
        $val = \App\Models\ValoracionJuez::where('juez_id', $juez->id)->count();
        $ev = \App\Models\Evidencia::where('juez_id', $juez->id)->count();
        if ($val || $ev) {
            return back()->withErrors("No se puede eliminar a {$juez->nombre}: tiene {$val} valoración(es) que entran en la V de Aiken y {$ev} constancia(s). Si fue un error de digitación, corrija sus datos en lugar de eliminarlo.");
        }
        $juez->delete();
        Auditoria::registrar('juez_eliminado', null, $juez->nombre);
        return back()->with('ok', 'Registro eliminado.');
    }

    public function valoraciones(Juez $juez)
    {
        $ins = Instrumento::actual()->load('secciones.dimensiones');
        $vals = $juez->valoraciones()->get()->keyBy('dimension_id');
        $juez->load('evidencias');
        return view('validacion.valoraciones', compact('ins', 'juez', 'vals'));
    }

    public function guardarValoraciones(Request $r, Juez $juez)
    {
        $r->validate([
            'v' => 'array', 'v.*.claridad' => 'nullable|integer|between:1,4',
            'v.*.coherencia' => 'nullable|integer|between:1,4', 'v.*.pertinencia' => 'nullable|integer|between:1,4',
            'v.*.observacion' => 'nullable|string|max:1000',
        ]);
        foreach ($r->input('v', []) as $dimId => $fila) {
            $vacio = empty($fila['claridad']) && empty($fila['coherencia']) && empty($fila['pertinencia']) && empty($fila['observacion']);
            if ($vacio) { ValoracionJuez::where(['juez_id' => $juez->id, 'dimension_id' => $dimId])->delete(); continue; }
            ValoracionJuez::updateOrCreate(['juez_id' => $juez->id, 'dimension_id' => (int) $dimId], [
                'claridad' => $fila['claridad'] ?: null, 'coherencia' => $fila['coherencia'] ?: null,
                'pertinencia' => $fila['pertinencia'] ?: null, 'observacion' => $fila['observacion'] ?? null,
            ]);
        }
        Auditoria::registrar('valoraciones_juez', $juez);
        return redirect()->route('validacion')->with('ok', "Valoraciones de {$juez->nombre} guardadas. La V de Aiken se recalculó.");
    }
}
