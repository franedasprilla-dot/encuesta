<?php

namespace App\Http\Controllers;

use App\Models\Auditoria;
use App\Models\Fragmento;
use App\Models\Guia;
use App\Models\GuiaCategoria;
use App\Models\RegistroCampo;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CampoController extends Controller
{
    public function index()
    {
        $registros = RegistroCampo::with('guia:id,codigo,nombre')->withCount(['fragmentos', 'evidencias'])
            ->orderByRaw("estado = 'no_recuperable'")->orderByRaw('COALESCE(fecha, \'9999-12-31\')')->get();
        $guias = Guia::orderBy('orden')->get(['id', 'codigo', 'nombre']);
        // Matriz categoría × registro (fragmentos codificados)
        $matriz = Fragmento::query()->join('guia_categorias as c', 'c.id', '=', 'fragmentos.categoria_id')
            ->selectRaw('c.nombre categoria, fragmentos.registro_id, COUNT(*) n')
            ->groupBy('c.nombre', 'fragmentos.registro_id')->get()->groupBy('categoria');
        $emergentes = Fragmento::whereNotNull('categoria_emergente')->selectRaw('categoria_emergente categoria, registro_id, COUNT(*) n')
            ->groupBy('categoria_emergente', 'registro_id')->get()->groupBy('categoria');
        return view('campo.index', compact('registros', 'guias', 'matriz', 'emergentes'));
    }

    public function show(RegistroCampo $registro)
    {
        $registro->load('guia', 'fragmentos.categoria', 'evidencias');
        $categorias = GuiaCategoria::with('guia:id,codigo')->orderBy('guia_id')->orderBy('orden')->get();
        $guias = Guia::orderBy('orden')->get(['id', 'codigo', 'nombre']);
        return view('campo.show', compact('registro', 'categorias', 'guias'));
    }

    public function guardar(Request $r, ?RegistroCampo $registro = null)
    {
        $d = $r->validate([
            'codigo' => ['required', 'string', 'max:20', Rule::unique('registros_campo')->ignore($registro?->id)],
            'guia_id' => 'nullable|exists:guias,id', 'participante' => 'required|string|max:255', 'perfil' => 'nullable|string|max:255',
            'fecha' => 'nullable|date', 'fecha_texto' => 'nullable|string|max:40', 'tecnica' => 'required|string|max:255',
            'soporte' => 'nullable|string|max:255', 'transcripcion' => 'nullable|string|max:255', 'autorizacion' => 'nullable|string|max:255', 'convocatoria' => 'nullable|string',
            'estado' => 'required|in:conservado,no_recuperable', 'categorias_aplicadas' => 'nullable|string',
            'uso_analitico' => 'nullable|string', 'notas' => 'nullable|string',
            'ratificacion' => 'required|in:ratificada,por_confirmar,sin_ratificacion,no_aplica', 'herramienta_transcripcion' => 'nullable|string|max:255',
        ]);
        $d['nombre_autorizado'] = $r->boolean('nombre_autorizado');
        $d['evidencia'] = $d['estado'] === 'conservado' && $r->boolean('evidencia');
        $registro ? $registro->update($d) : $registro = RegistroCampo::create($d);
        Auditoria::registrar('registro_campo', $registro);
        return redirect()->route('campo.show', $registro)->with('ok', "Registro {$registro->codigo} guardado.");
    }

    public function eliminar(RegistroCampo $registro)
    {
        $fr = $registro->fragmentos()->count();
        $ev = \App\Models\Evidencia::where('registro_id', $registro->id)->count();
        if ($fr || $ev) {
            return back()->withErrors("No se puede eliminar {$registro->codigo}: tiene {$fr} fragmento(s) codificado(s) y {$ev} evidencia(s). Elimínelos primero, uno por uno, si de verdad no corresponden.");
        }
        $registro->delete();
        Auditoria::registrar('registro_campo_eliminado', null, $registro->codigo);
        return redirect()->route('campo')->with('ok', 'Registro eliminado.');
    }

    public function guardarFragmento(Request $r, RegistroCampo $registro)
    {
        $d = $r->validate([
            'categoria_id' => 'nullable|exists:guia_categorias,id', 'categoria_emergente' => 'nullable|string|max:255',
            'texto' => 'required|string', 'ubicacion' => 'nullable|string|max:60',
        ]);
        if (empty($d['categoria_id']) && empty($d['categoria_emergente'])) {
            return back()->withInput()->withErrors('Asigne una categoría de la guía o escriba una categoría emergente.');
        }
        $d['cita_autorizada'] = $registro->nombre_autorizado && $registro->ratificacion === 'ratificada' && $r->boolean('cita_autorizada');
        $registro->fragmentos()->create($d);
        return back()->with('ok', 'Fragmento codificado.');
    }

    /** Asigna o cambia la categoría de un fragmento ya cargado. */
    public function actualizarFragmento(Request $r, Fragmento $fragmento)
    {
        $d = $r->validate(['categoria_id' => 'nullable|exists:guia_categorias,id', 'categoria_emergente' => 'nullable|string|max:255']);
        if (empty($d['categoria_id']) && empty($d['categoria_emergente'])) {
            return back()->withErrors('Asigne una categoría de la guía o escriba una categoría emergente.');
        }
        $fragmento->update($d);
        return redirect(url()->previous().'#frag-'.$fragmento->id)->with('ok', 'Categoría del fragmento actualizada.');
    }

    public function eliminarFragmento(Fragmento $fragmento)
    {
        $fragmento->delete();
        return back()->with('ok', 'Fragmento eliminado.');
    }
}
