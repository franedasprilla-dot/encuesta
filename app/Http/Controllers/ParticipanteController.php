<?php

namespace App\Http\Controllers;

use App\Models\Aplicacion;
use App\Models\Auditoria;
use App\Models\Identidad;
use App\Models\Instrumento;
use App\Models\Participante;
use App\Services\RegistroRespuestas;
use Illuminate\Http\Request;

class ParticipanteController extends Controller
{
    public function index(Request $r)
    {
        $ins = Instrumento::actual() ?? abort(404);
        $q = Participante::query()->with('aplicacion:id,nombre')->withCount('respuestas')
            ->whereHas('aplicacion', fn ($a) => $a->where('instrumento_id', $ins->id));
        if ($r->filled('aplicacion')) $q->where('aplicacion_id', $r->aplicacion);
        if ($r->filled('estado')) $q->where('estado', $r->estado);
        if ($r->filled('grupo')) $q->where('grupo_edad', $r->grupo);
        if ($r->filled('buscar')) $q->where('codigo', 'like', '%'.trim($r->buscar).'%');
        return view('participantes.index', [
            'parts' => $q->orderBy('codigo')->paginate(50)->withQueryString(),
            'apps' => Aplicacion::where('instrumento_id', $ins->id)->get(['id', 'nombre']),
            'grupos' => Participante::query()->distinct()->orderBy('grupo_edad')->pluck('grupo_edad')->filter(),
            'totalItems' => $ins->itemsOrdenados()->count(),
            'conteo' => Participante::whereHas('aplicacion', fn ($a) => $a->where('instrumento_id', $ins->id))
                ->selectRaw('estado, COUNT(*) n')->groupBy('estado')->pluck('n', 'estado'),
        ]);
    }

    public function show(Participante $participante)
    {
        $participante->load('aplicacion.instrumento.escala');
        $ins = $participante->aplicacion->instrumento->load('secciones.dimensiones.items');
        $resp = $participante->respuestas()->pluck('valor', 'item_id');
        $identidad = auth()->user()->esAdmin() ? $participante->identidad : null;
        return view('participantes.show', compact('participante', 'ins', 'resp', 'identidad'));
    }

    /** Constancia individual del registro de consentimiento (sin datos de identidad). */
    public function constancia(Participante $participante)
    {
        return view('participantes.constancia', ['aplicacion' => $participante->aplicacion, 'participantes' => collect([$participante])]);
    }

    public function cambiarEstado(Request $r, Participante $participante)
    {
        $d = $r->validate([
            'estado' => 'required|in:valido,contraste,pendiente,excluido', 'motivo_estado' => 'required|string|max:255',
            'autorizacion_representante' => 'nullable|in:no_aplica,declarada,verificada,rechazada',
        ]);
        if ($participante->edad !== null && $participante->edad <= 17 && $d['estado'] === 'valido'
            && ($d['autorizacion_representante'] ?? $participante->autorizacion_representante) !== 'verificada') {
            return back()->withErrors('Un menor de edad solo puede quedar «válido» con la autorización del representante verificada.');
        }
        if (! auth()->user()->esAdmin()) unset($d['autorizacion_representante']);
        $antes = $participante->estado;
        $participante->update(array_filter($d, fn ($v) => $v !== null));
        Auditoria::registrar('estado_participante', $participante, "{$antes} → {$participante->estado}: {$participante->motivo_estado}");
        return back()->with('ok', "Estado de {$participante->codigo} actualizado.");
    }

    /** Supresión (derecho de los titulares, Ley 1581): borra respuestas e identidad. Solo admin. */
    public function suprimir(Request $r, Participante $participante)
    {
        $r->validate(['confirmar' => 'required|in:'.$participante->codigo], ['confirmar.in' => 'Escriba el código exacto para confirmar.']);
        $codigo = $participante->codigo;
        $participante->delete();
        Auditoria::registrar('supresion_participante', null, $codigo);
        return redirect()->route('participantes')->with('ok', "Se suprimieron los datos de {$codigo} (respuestas e identidad).");
    }

    // ---- Digitación de formatos en papel ----
    public function nuevo(Aplicacion $aplicacion)
    {
        $ins = $aplicacion->instrumento->load('escala', 'secciones.dimensiones.items');
        return view('participantes.digitar', compact('aplicacion', 'ins'));
    }

    public function guardarDigitado(Request $r, Aplicacion $aplicacion, RegistroRespuestas $reg)
    {
        $d = $r->validate(['edad' => 'required|integer|between:5,99', 'consentimiento_verificado' => 'accepted'], [
            'consentimiento_verificado.accepted' => 'Debe verificar que el formato tiene el consentimiento firmado.',
        ]);
        $edad = (int) $d['edad'];
        $acepta = $r->boolean('acepta_sensibles');
        $vals = $reg->validar($aplicacion, (array) $r->input('r', []), $acepta);
        $autorizacion = $edad <= 17 ? 'declarada' : 'no_aplica';
        [$estado, $motivo] = RegistroRespuestas::estadoInicial($aplicacion, $edad, $autorizacion);
        $p = Participante::create([
            'aplicacion_id' => $aplicacion->id, 'codigo' => Participante::siguienteCodigo($aplicacion->prefijo_codigo),
            'edad' => $edad, 'grupo_edad' => Participante::grupoEdad($edad), 'estado' => $estado, 'motivo_estado' => $motivo,
            'origen' => 'digitado', 'consentimiento_at' => now(), 'acepta_datos_sensibles' => $acepta,
            'autorizacion_representante' => $autorizacion,
        ]);
        $reg->guardar($p, $vals);
        Auditoria::registrar('cuestionario_digitado', $p);
        return redirect()->route('participantes.nuevo', $aplicacion)->with('ok', "Cuestionario guardado con el código {$p->codigo} ({$estado}).");
    }

    // ---- Identidad (solo admin) ----
    public function guardarIdentidad(Request $r, Participante $participante)
    {
        $d = $r->validate([
            'nombre' => 'nullable|string|max:150', 'documento' => 'nullable|string|max:30', 'contacto' => 'nullable|string|max:150',
            'representante_nombre' => 'nullable|string|max:150', 'representante_documento' => 'nullable|string|max:30',
            'representante_contacto' => 'nullable|string|max:150',
        ]);
        $d['documento_huella'] = Identidad::huella($d['documento'] ?? null);
        Identidad::updateOrCreate(['participante_id' => $participante->id], $d);
        Auditoria::registrar('identidad_actualizada', $participante);
        return back()->with('ok', 'Datos de identificación guardados (cifrados).');
    }
}
