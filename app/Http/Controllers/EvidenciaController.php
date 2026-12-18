<?php

namespace App\Http\Controllers;

use App\Models\Aplicacion;
use App\Models\Auditoria;
use App\Models\Evidencia;
use App\Models\RegistroCampo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class EvidenciaController extends Controller
{
    public function guardar(Request $r)
    {
        $d = $r->validate([
            'aplicacion_id' => 'nullable|required_without_all:registro_id,juez_id,fase_id,condicion_id,conservacion_id|exists:aplicaciones,id',
            'condicion_id' => 'nullable|exists:dictamen_condiciones,id',
            'conservacion_id' => 'nullable|exists:conservacion_datos,id',
            'fase_id' => 'nullable|exists:fases_validacion,id',
            'registro_id' => 'nullable|exists:registros_campo,id',
            'juez_id' => 'nullable|exists:jueces,id',
            'tipo' => ['required', Rule::in(array_keys(Evidencia::TIPOS))],
            'titulo' => 'required|string|max:255', 'descripcion' => 'nullable|string',
            'fecha' => 'nullable|date', 'referencia' => 'nullable|string|max:255',
            'archivo' => 'nullable|file|max:20480|mimes:png,jpg,jpeg,gif,webp,pdf,docx,xlsx,txt,mp3,m4a,mp4',
        ]);
        unset($d['archivo']);
        if ($r->hasFile('archivo')) {
            $d['archivo'] = $r->file('archivo')->store('evidencias', 'local');
            $d['sha256'] = hash_file('sha256', $r->file('archivo')->getRealPath());
            $d['archivo_nombre'] = $r->file('archivo')->getClientOriginalName();
        }
        $e = Evidencia::create($d + ['user_id' => auth()->id()]);
        Auditoria::registrar('evidencia_agregada', $e, $e->titulo);
        return back()->with('ok', 'Evidencia registrada.');
    }

    public function adjuntar(Request $r, Evidencia $evidencia)
    {
        $r->validate(['archivo' => 'required|file|max:20480|mimes:png,jpg,jpeg,gif,webp,pdf,docx,xlsx,txt,mp3,m4a,mp4']);
        $anterior = $evidencia->archivo ? " (reemplaza a {$evidencia->archivo_nombre} · SHA-256 {$evidencia->sha256} · guardado en {$evidencia->archivo})" : '';
        $evidencia->update([
            'archivo' => $r->file('archivo')->store('evidencias', 'local'),
            'archivo_nombre' => $r->file('archivo')->getClientOriginalName(),
            'sha256' => hash_file('sha256', $r->file('archivo')->getRealPath()),
        ]);
        Auditoria::registrar('evidencia_archivo', $evidencia, $evidencia->archivo_nombre.$anterior);
        return back()->with('ok', $anterior ? 'Archivo reemplazado. El anterior queda registrado en la auditoría.' : 'Archivo adjuntado a la evidencia.');
    }

    /** Quita el archivo pero conserva el soporte como «Por adjuntar», para volver a cargarlo. El archivo anterior no se borra del disco. */
    public function quitarArchivo(Evidencia $evidencia)
    {
        abort_unless($evidencia->archivo, 404);
        Auditoria::registrar('evidencia_archivo_quitado', $evidencia, "{$evidencia->archivo_nombre} · SHA-256 {$evidencia->sha256} · guardado en {$evidencia->archivo}");
        $evidencia->update(['archivo' => null, 'archivo_nombre' => null, 'sha256' => null]);
        return back()->with('ok', 'Archivo quitado. El soporte queda «Por adjuntar»: puede volver a cargarlo cuando quiera.');
    }

    /** Sirve el archivo solo a usuarios autenticados (no queda en una carpeta pública). */
    public function ver(Evidencia $evidencia)
    {
        abort_unless($evidencia->archivo && Storage::disk('local')->exists($evidencia->archivo), 404);
        return Storage::disk('local')->response($evidencia->archivo, $evidencia->archivo_nombre);
    }

    public function eliminar(Evidencia $evidencia)
    {
        // El archivo no se borra del disco: queda registrado en la auditoría por trazabilidad.
        $evidencia->delete();
        Auditoria::registrar('evidencia_eliminada', null, $evidencia->titulo.($evidencia->archivo ? " · archivo {$evidencia->archivo_nombre} · SHA-256 {$evidencia->sha256} · guardado en {$evidencia->archivo}" : ''));
        return back()->with('ok', 'Evidencia eliminada.');
    }
}
