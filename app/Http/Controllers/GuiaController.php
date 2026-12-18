<?php

namespace App\Http\Controllers;

use App\Models\Auditoria;
use App\Models\Guia;
use App\Models\GuiaCategoria;
use App\Models\GuiaPregunta;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class GuiaController extends Controller
{
    public function index()
    {
        $guias = Guia::with('categorias.preguntas')->withCount('registros')->orderBy('orden')->get();
        return view('guias.index', compact('guias'));
    }

    public function show(Guia $guia)
    {
        $guia->load('categorias.preguntas', 'registros');
        return view('guias.show', compact('guia'));
    }

    public function imprimir(Guia $guia)
    {
        $guia->load('categorias.preguntas');
        return view('guias.imprimir', compact('guia'));
    }

    public function guardar(Request $r, ?Guia $guia = null)
    {
        $d = $r->validate([
            'codigo' => ['required', 'string', 'max:10', Rule::unique('guias')->ignore($guia?->id)],
            'nombre' => 'required|string|max:255', 'tecnica' => 'required|string|max:255',
            'perfil' => 'nullable|string', 'objetivo' => 'nullable|string', 'tiempo_estimado' => 'nullable|string|max:60',
            'consideraciones_eticas' => 'nullable|string',
        ]);
        if ($guia) $guia->update($d);
        else $guia = Guia::create($d + ['orden' => Guia::max('orden') + 1]);
        Auditoria::registrar('guia_guardada', $guia);
        return redirect()->route('guias.show', $guia)->with('ok', 'Guía guardada.');
    }

    public function eliminar(Guia $guia)
    {
        $cat = $guia->categorias()->count();
        $reg = \App\Models\RegistroCampo::where('guia_id', $guia->id)->count();
        if ($cat || $reg) {
            return back()->withErrors("No se puede eliminar la guía {$guia->codigo}: tiene {$cat} categoría(s) y {$reg} registro(s) de campo asociados.");
        }
        $guia->delete();
        \App\Models\Auditoria::registrar('guia_eliminada', null, $guia->codigo);
        return redirect()->route('guias')->with('ok', 'Guía eliminada.');
    }

    public function guardarCategoria(Request $r, Guia $guia, ?GuiaCategoria $categoria = null)
    {
        $d = $r->validate(['nombre' => 'required|string|max:255', 'orden' => 'nullable|integer|min:0']);
        $d['orden'] ??= $guia->categorias()->max('orden') + 1;
        $categoria ? $categoria->update($d) : $guia->categorias()->create($d);
        return back()->with('ok', 'Categoría guardada.');
    }

    public function eliminarCategoria(GuiaCategoria $categoria)
    {
        $pr = $categoria->preguntas()->count();
        $fr = \App\Models\Fragmento::where('categoria_id', $categoria->id)->count();
        if ($pr || $fr) {
            return back()->withErrors("No se puede eliminar la categoría «{$categoria->nombre}»: tiene {$pr} pregunta(s) y {$fr} fragmento(s) codificado(s) con ella.");
        }
        $categoria->delete();
        \App\Models\Auditoria::registrar('categoria_eliminada', null, $categoria->nombre);
        return back()->with('ok', 'Categoría eliminada.');
    }

    public function guardarPregunta(Request $r, GuiaCategoria $categoria, ?GuiaPregunta $pregunta = null)
    {
        $d = $r->validate(['tipo' => 'required|in:principal,repregunta', 'texto' => 'required|string|max:1000', 'orden' => 'nullable|integer|min:0']);
        $d['orden'] ??= $categoria->preguntas()->max('orden') + 1;
        $pregunta ? $pregunta->update($d) : $categoria->preguntas()->create($d);
        return back()->with('ok', 'Pregunta guardada.');
    }

    public function eliminarPregunta(GuiaPregunta $pregunta)
    {
        $pregunta->delete();
        return back()->with('ok', 'Pregunta eliminada.');
    }
}
