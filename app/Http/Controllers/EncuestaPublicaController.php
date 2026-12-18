<?php

namespace App\Http\Controllers;

use App\Models\Aplicacion;
use App\Models\Identidad;
use App\Models\Participante;
use App\Services\RegistroRespuestas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** Formulario público: instrucciones → consentimiento → cuestionario → código de participante. */
class EncuestaPublicaController extends Controller
{
    private function aplicacion(string $token): Aplicacion
    {
        return Aplicacion::where('token', $token)->with('instrumento.escala')->firstOrFail();
    }

    public function inicio(string $token)
    {
        $app = $this->aplicacion($token);
        return view('publico.inicio', ['app' => $app, 'ins' => $app->instrumento, 'abierta' => $app->estaAbierta()]);
    }

    public function consentir(Request $r, string $token)
    {
        $app = $this->aplicacion($token);
        abort_unless($app->estaAbierta(), 403, 'La aplicación no está abierta.');
        $d = $r->validate([
            'edad' => 'required|integer|between:5,99',
            'consiente' => 'accepted',
            'representante_nombre' => 'nullable|string|max:150',
            'representante_documento' => 'nullable|string|max:30',
            'representante_contacto' => 'nullable|string|max:150',
            'asentimiento' => 'nullable',
        ], ['consiente.accepted' => 'Debes aceptar el consentimiento informado para continuar.'], ['edad' => 'edad']);

        $edad = (int) $d['edad'];
        if ($edad < 14) {
            return back()->withErrors(['edad' => 'Este cuestionario está dirigido a personas de 14 años en adelante. Gracias por tu interés.']);
        }
        $menor = $edad <= 17;
        if ($menor && ! $app->admite_menores) {
            return back()->withErrors(['edad' => "Esta aplicación está dirigida a personas de {$app->edad_minima} a {$app->edad_maxima} años. Gracias por tu interés."]);
        }
        if ($menor) {
            $r->validate([
                'representante_nombre' => 'required', 'representante_documento' => 'required',
                'representante_contacto' => 'required', 'asentimiento' => 'accepted',
            ], ['asentimiento.accepted' => 'Debes dar tu asentimiento para continuar.'], [
                'representante_nombre' => 'nombre del representante', 'representante_documento' => 'documento del representante',
                'representante_contacto' => 'contacto del representante',
            ]);
        }

        $p = DB::transaction(function () use ($app, $edad, $menor, $d, $r) {
            $autorizacion = $menor ? 'declarada' : 'no_aplica';
            [$estado, $motivo] = RegistroRespuestas::estadoInicial($app, $edad, $autorizacion);
            $p = Participante::create([
                'aplicacion_id' => $app->id,
                'codigo' => Participante::siguienteCodigo($app->prefijo_codigo),
                'edad' => $edad, 'grupo_edad' => Participante::grupoEdad($edad),
                'estado' => 'pendiente', 'motivo_estado' => 'Cuestionario sin terminar',
                'origen' => 'web', 'consentimiento_at' => now(),
                'acepta_datos_sensibles' => $r->boolean('acepta_sensibles'),
                'asentimiento_menor' => $menor && $r->boolean('asentimiento'),
                'autorizacion_representante' => $autorizacion,
            ]);
            if ($menor) {
                Identidad::create([
                    'participante_id' => $p->id,
                    'representante_nombre' => $d['representante_nombre'],
                    'representante_documento' => $d['representante_documento'],
                    'representante_contacto' => $d['representante_contacto'],
                ]);
            }
            return $p;
        });
        $r->session()->put("encuesta.{$app->id}", $p->id);
        return redirect()->route('encuesta.cuestionario', $token);
    }

    public function cuestionario(Request $r, string $token)
    {
        $app = $this->aplicacion($token);
        $p = Participante::find($r->session()->get("encuesta.{$app->id}"));
        if (! $p || $p->completado_at) return redirect()->route('encuesta.inicio', $token);
        $ins = $app->instrumento->load('secciones.dimensiones.items');
        return view('publico.cuestionario', compact('app', 'ins', 'p'));
    }

    public function guardar(Request $r, string $token, RegistroRespuestas $reg)
    {
        $app = $this->aplicacion($token);
        abort_unless($app->estaAbierta(), 403, 'La aplicación no está abierta.');
        $p = Participante::find($r->session()->get("encuesta.{$app->id}"));
        if (! $p || $p->completado_at) return redirect()->route('encuesta.inicio', $token);

        $vals = $reg->validar($app, (array) $r->input('r', []), $p->acepta_datos_sensibles);
        $reg->guardar($p, $vals);
        [$estado, $motivo] = RegistroRespuestas::estadoInicial($app, $p->edad, $p->autorizacion_representante);
        $p->update(['estado' => $estado, 'motivo_estado' => $motivo]);
        $r->session()->forget("encuesta.{$app->id}");
        $r->session()->put("encuesta.fin.{$app->id}", $p->codigo);
        return redirect()->route('encuesta.gracias', $token);
    }

    public function gracias(Request $r, string $token)
    {
        $app = $this->aplicacion($token);
        $codigo = $r->session()->get("encuesta.fin.{$app->id}");
        if (! $codigo) return redirect()->route('encuesta.inicio', $token);
        return view('publico.gracias', compact('app', 'codigo'));
    }
}
