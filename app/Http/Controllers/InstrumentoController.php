<?php

namespace App\Http\Controllers;

use App\Models\Auditoria;
use App\Models\Dimension;
use App\Models\Instrumento;
use App\Models\Item;
use App\Models\Seccion;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class InstrumentoController extends Controller
{
    private function instrumento(): Instrumento
    {
        return Instrumento::actual() ?? abort(404, 'No hay instrumento cargado. Ejecute el seeder.');
    }

    public function show()
    {
        $ins = $this->instrumento()->load('escala', 'secciones.dimensiones.items');
        $tieneRespuestas = \App\Models\Respuesta::exists();
        return view('instrumento.show', compact('ins', 'tieneRespuestas'));
    }

    public function vistaPrevia()
    {
        $ins = $this->instrumento()->load('escala', 'secciones.dimensiones.items');
        return view('instrumento.vista_previa', compact('ins'));
    }

    public function actualizar(Request $r)
    {
        $ins = $this->instrumento();
        $d = $r->validate([
            'nombre' => 'required|string|max:255', 'version' => 'required|string|max:30',
            'objetivo' => 'nullable|string', 'titulo_instrucciones' => 'required|string|max:255',
            'instrucciones' => 'required|string', 'titulo_escala' => 'required|string|max:255',
            'estado' => 'required|in:borrador,validacion,aplicacion,cerrado',
            'escala' => 'required|array|min:2', 'escala.*' => 'required|string|max:80',
        ]);
        $ins->update(collect($d)->except('escala')->all());
        foreach ($d['escala'] as $valor => $etq) {
            $ins->escala()->updateOrCreate(['valor' => (int) $valor], ['etiqueta' => $etq]);
        }
        Auditoria::registrar('instrumento_actualizado', $ins);
        return back()->with('ok', 'Instrumento, instrucciones y escala actualizados.');
    }

    // ---- Secciones ----
    public function guardarSeccion(Request $r, ?Seccion $seccion = null)
    {
        $ins = $this->instrumento();
        $d = $r->validate([
            'codigo' => ['required', 'string', 'max:10', Rule::unique('secciones')->where('instrumento_id', $ins->id)->ignore($seccion?->id)],
            'nombre' => 'required|string|max:255', 'variable' => 'nullable|string|max:255', 'orden' => 'nullable|integer|min:0',
        ]);
        $d['orden'] ??= ($ins->secciones()->max('orden') + 1);
        $seccion ? $seccion->update($d) : $seccion = $ins->secciones()->create($d);
        Auditoria::registrar('seccion_guardada', $seccion);
        return back()->with('ok', "Sección {$seccion->codigo} guardada.");
    }

    public function eliminarSeccion(Seccion $seccion)
    {
        if ($seccion->dimensiones()->exists()) return back()->withErrors('La sección tiene dimensiones; elimínelas primero.');
        $seccion->delete();
        return back()->with('ok', 'Sección eliminada.');
    }

    // ---- Dimensiones ----
    public function guardarDimension(Request $r, ?Dimension $dimension = null)
    {
        $d = $r->validate([
            'seccion_id' => 'required|exists:secciones,id', 'codigo' => 'required|string|max:10',
            'nombre' => 'required|string|max:255', 'constructo' => 'nullable|string|max:255', 'orden' => 'nullable|integer|min:0',
        ]);
        $d['orden'] ??= (Dimension::where('seccion_id', $d['seccion_id'])->max('orden') + 1);
        $dimension ? $dimension->update($d) : $dimension = Dimension::create($d);
        Auditoria::registrar('dimension_guardada', $dimension);
        return back()->with('ok', "Dimensión {$dimension->codigo} guardada.");
    }

    public function eliminarDimension(Dimension $dimension)
    {
        if ($dimension->items()->exists()) return back()->withErrors('La dimensión tiene ítems; elimínelos o muévalos primero.');
        $dimension->delete();
        return back()->with('ok', 'Dimensión eliminada.');
    }

    // ---- Ítems ----
    public function guardarItem(Request $r, ?Item $item = null)
    {
        $d = $r->validate([
            'dimension_id' => 'required|exists:dimensiones,id',
            'codigo' => ['required', 'string', 'max:12', 'regex:/^[A-Za-z0-9_.-]+$/', Rule::unique('items')->ignore($item?->id)],
            'enunciado' => 'required|string|max:1000', 'orden' => 'nullable|integer|min:0',
        ]);
        $d['invertido'] = $r->boolean('invertido');
        $d['sensible'] = $r->boolean('sensible');
        $d['activo'] = $item ? $r->boolean('activo') : true;
        $d['orden'] ??= (Item::where('dimension_id', $d['dimension_id'])->max('orden') + 1);
        $item ? $item->update($d) : $item = Item::create($d);
        Auditoria::registrar('item_guardado', $item, $item->codigo);
        return back()->with('ok', "Ítem {$item->codigo} guardado.");
    }

    public function eliminarItem(Item $item)
    {
        if (\App\Models\Respuesta::where('item_id', $item->id)->exists()) {
            $item->update(['activo' => false]);
            return back()->with('ok', "El ítem {$item->codigo} tiene respuestas: se desactivó en lugar de eliminarse.");
        }
        $item->delete();
        Auditoria::registrar('item_eliminado', null, $item->codigo);
        return back()->with('ok', 'Ítem eliminado.');
    }
}
