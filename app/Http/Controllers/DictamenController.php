<?php

namespace App\Http\Controllers;

use App\Models\Auditoria;
use App\Models\AvisoParticipantes;
use App\Models\ConservacionDato;
use App\Models\Dictamen;
use App\Models\DictamenCondicion;
use App\Models\DocumentoCarga;
use App\Models\DocumentoSoporte;
use App\Models\RegistroCampo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/** Seguimiento del dictamen del Comité de Ética: condiciones, aviso posterior, conservación y ratificaciones. */
class DictamenController extends Controller
{
    public function index()
    {
        $dictamen = Dictamen::actual()?->load('condiciones.evidencias', 'condiciones.documentos.cargas.usuario', 'condiciones.documentos.cargaVigente', 'aviso.aplicacion');
        return view('dictamen.index', [
            'dictamen' => $dictamen,
            'dictamenes' => Dictamen::orderByDesc('fecha_emision')->get(),
            'conservacion' => ConservacionDato::with('evidencias')->orderBy('orden')->orderBy('id')->get(),
            'registros' => RegistroCampo::withCount('fragmentos')->orderBy('id')->get(),
            'permite' => Dictamen::permiteRecoleccion(),
        ]);
    }

    public function guardar(Request $r, ?Dictamen $dictamen = null)
    {
        $d = $r->validate([
            'folio' => 'required|string|max:60|unique:dictamenes,folio'.($dictamen ? ','.$dictamen->id : ''),
            'fecha_emision' => 'required|date', 'fecha_notificacion' => 'nullable|date',
            'resultado' => 'required|in:'.implode(',', array_keys(Dictamen::RESULTADOS)),
            'riesgo' => 'nullable|string|max:40', 'plazo_dias_habiles' => 'nullable|integer|min:1|max:365',
            'fecha_limite' => 'nullable|date', 'resumen' => 'nullable|string',
            'archivo' => 'nullable|file|max:20480',
        ]);
        $d['autoriza_recoleccion'] = $r->boolean('autoriza_recoleccion') && in_array($d['resultado'], ['favorable', 'favorable_condicionado'], true);
        unset($d['archivo']);
        if ($r->hasFile('archivo')) {
            $d['archivo'] = $r->file('archivo')->store('dictamenes', 'local');
            $d['archivo_nombre'] = $r->file('archivo')->getClientOriginalName();
        }
        $dictamen ? $dictamen->update($d) : $dictamen = Dictamen::create($d);
        Auditoria::registrar('dictamen', $dictamen, "{$dictamen->folio} · {$dictamen->resultado} · recolección ".($dictamen->autoriza_recoleccion ? 'autorizada' : 'no autorizada'));
        return redirect()->route('dictamen')->with('ok', "Dictamen {$dictamen->folio} guardado.");
    }

    public function archivo(Dictamen $dictamen)
    {
        abort_unless($dictamen->archivo && Storage::disk('local')->exists($dictamen->archivo), 404);
        return Storage::disk('local')->response($dictamen->archivo, $dictamen->archivo_nombre);
    }

    public function condicion(Request $r, DictamenCondicion $condicion)
    {
        $d = $r->validate([
            'estado' => 'required|in:pendiente,en_curso,cumplida,no_aplica',
            'respuesta' => 'nullable|string', 'fecha_cumplimiento' => 'nullable|date',
        ]);
        if ($d['estado'] === 'cumplida' && empty($d['fecha_cumplimiento'])) $d['fecha_cumplimiento'] = now()->toDateString();
        $condicion->update($d);
        Auditoria::registrar('condicion_dictamen', $condicion, "Condición {$condicion->numero}: {$d['estado']}");
        return redirect(route('dictamen').'#cond-'.$condicion->id)->with('ok', "Condición {$condicion->numero} actualizada.");
    }

    public function aviso(Request $r, AvisoParticipantes $aviso)
    {
        $d = $r->validate([
            'texto' => 'required|string', 'estado' => 'required|in:borrador,sometido,aprobado,difundido',
            'sometido_at' => 'nullable|date', 'aprobado_at' => 'nullable|date', 'difundido_at' => 'nullable|date', 'canales' => 'nullable|string|max:255',
        ]);
        if ($d['estado'] === 'difundido' && ! $aviso->aprobado_at && empty($d['aprobado_at'])) {
            return back()->withInput()->withErrors('El aviso no puede difundirse antes de que el Comité lo apruebe (condición 4): registre la fecha de aprobación.');
        }
        if (in_array($aviso->estado, ['aprobado', 'difundido'], true) && $d['texto'] !== $aviso->texto) {
            return back()->withInput()->withErrors('El texto ya fue aprobado por el Comité y no puede modificarse. Si hay que cambiarlo, vuelva el estado a «Borrador» y sométalo de nuevo.');
        }
        $aviso->update($d);
        Auditoria::registrar('aviso_participantes', $aviso, $d['estado']);
        return redirect(route('dictamen').'#aviso')->with('ok', 'Aviso posterior actualizado.');
    }

    public function avisoImprimir(AvisoParticipantes $aviso)
    {
        return view('dictamen.aviso', ['aviso' => $aviso->load('dictamen')]);
    }

    public function conservacion(Request $r, ?ConservacionDato $dato = null)
    {
        $d = $r->validate([
            'dato' => 'required|string|max:255', 'ubicacion' => 'nullable|string|max:255', 'responsable' => 'nullable|string|max:255',
            'plazo' => 'nullable|string|max:255', 'fecha_prevista' => 'nullable|date',
            'estado' => 'required|in:conservado,por_suprimir,suprimido', 'suprimido_at' => 'nullable|date', 'notas' => 'nullable|string',
        ]);
        $d['identifica'] = $r->boolean('identifica');
        if ($d['estado'] === 'suprimido' && empty($d['suprimido_at'])) $d['suprimido_at'] = now()->toDateString();
        $dato ? $dato->update($d) : $dato = ConservacionDato::create($d + ['orden' => (int) ConservacionDato::max('orden') + 1]);
        Auditoria::registrar('conservacion_dato', $dato, "{$dato->dato}: {$dato->estado}");
        return redirect(route('dictamen').'#cons-'.$dato->id)->with('ok', 'Registro de conservación guardado.');
    }

    public function ratificacion(Request $r, RegistroCampo $registro)
    {
        $d = $r->validate(['ratificacion' => 'required|in:ratificada,por_confirmar,sin_ratificacion,no_aplica']);
        $registro->update($d);
        Auditoria::registrar('ratificacion', $registro, "{$registro->codigo}: {$d['ratificacion']}");
        return redirect(route('dictamen').'#ratificaciones')->with('ok', "Ratificación de {$registro->codigo} actualizada.");
    }
    public function documento(Request $r, DocumentoSoporte $documento)
    {
        Auditoria::registrar('documento_soporte_ver', $documento, $r->boolean('word') ? 'descarga Word' : 'vista de impresión');
        $vista = view('dictamen.documento', ['doc' => $documento->load('condicion.dictamen'), 'word' => $r->boolean('word')]);
        if (! $r->boolean('word')) return $vista;
        $nombre = \Illuminate\Support\Str::slug($documento->codigo.' '.$documento->titulo).'.doc';
        return response("\xEF\xBB\xBF".$vista->render(), 200, [
            'Content-Type' => 'application/msword; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="'.$nombre.'"',
        ]);
    }

    public function documentoGuardar(Request $r, DocumentoSoporte $documento)
    {
        $d = $r->validate(['contenido' => 'required|string', 'estado' => 'required|in:borrador,listo,firmado']);
        $documento->update($d);
        Auditoria::registrar('documento_soporte', $documento, $d['estado']);
        return redirect(route('dictamen').'#doc-'.$documento->id)->with('ok', "Documento {$documento->codigo} guardado.");
    }
    public function cargar(Request $r, DocumentoSoporte $documento)
    {
        $d = $r->validate([
            'archivo' => 'required|file|max:20480|mimes:pdf,jpg,jpeg,png',
            'fecha_firma' => 'required|date|before_or_equal:today',
            'observaciones' => 'nullable|string|max:2000',
        ], ['archivo.mimes' => 'Suba el formato escaneado en PDF, JPG o PNG.', 'fecha_firma.before_or_equal' => 'La fecha de firma no puede ser futura.']);
        $f = $r->file('archivo');
        $c = $documento->cargas()->create([
            'archivo' => $f->store('soportes_dictamen', 'local'),
            'archivo_nombre' => $f->getClientOriginalName(),
            'sha256' => hash_file('sha256', $f->getRealPath()),
            'tamano' => $f->getSize(),
            'fecha_firma' => $d['fecha_firma'],
            'observaciones' => $d['observaciones'] ?? null,
            'user_id' => auth()->id(),
        ]);
        $documento->update(['estado' => 'firmado']);
        if ($documento->condicion && $documento->condicion->estado === 'pendiente') $documento->condicion->update(['estado' => 'en_curso']);
        Auditoria::registrar('documento_soporte_carga', $documento, "{$c->archivo_nombre} · SHA-256 ".substr($c->sha256, 0, 16).' · firmado '.$c->fecha_firma->format('d/m/Y'));
        return redirect(route('dictamen').'#doc-'.$documento->id)->with('ok', "Soporte firmado de {$documento->codigo} cargado.");
    }

    public function verCarga(DocumentoCarga $carga)
    {
        abort_unless(Storage::disk('local')->exists($carga->archivo), 404);
        Auditoria::registrar('documento_soporte_ver_carga', $carga->documento, $carga->archivo_nombre);
        return Storage::disk('local')->response($carga->archivo, $carga->documento->codigo.' - '.$carga->archivo_nombre);
    }

    public function anularCarga(Request $r, DocumentoCarga $carga)
    {
        $d = $r->validate(['motivo_anulacion' => 'required|string|max:255']);
        $carga->update(['anulada' => true] + $d);
        $doc = $carga->documento;
        if (! $doc->cargaVigente()->exists()) $doc->update(['estado' => 'listo']);
        Auditoria::registrar('documento_soporte_anular', $doc, "{$carga->archivo_nombre}: {$d['motivo_anulacion']}");
        return redirect(route('dictamen').'#doc-'.$doc->id)->with('ok', 'Carga anulada. El archivo se conserva en el historial.');
    }
    public function paquete(Request $r)
    {
        $estado = $r->input('estado');
        $docs = DocumentoSoporte::with('condicion.dictamen', 'cargaVigente')->orderBy('orden')->get();
        $docs = (match ($estado) {
            'listo' => $docs->filter(fn ($d) => ! $d->cargaVigente && ! $d->pendientes()),
            'completar' => $docs->filter(fn ($d) => ! $d->cargaVigente && $d->pendientes()),
            default => $docs->reject->cargaVigente,
        })->values();
        $titulo = ['listo' => 'Formatos listos para firmar', 'completar' => 'Formatos con datos por completar'][$estado] ?? 'Todos los formatos pendientes de firma';
        Auditoria::registrar('documentos_paquete', null, $titulo.' ('.$docs->count().')');
        return view('dictamen.paquete', ['docs' => $docs, 'titulo' => $titulo, 'dictamen' => Dictamen::actual()]);
    }
}
