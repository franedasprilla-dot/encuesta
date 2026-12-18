<?php

namespace App\Http\Controllers;

use App\Models\Aplicacion;
use App\Models\Auditoria;
use App\Models\Instrumento;
use App\Services\ImportadorBase;
use Database\Seeders\InstrumentoSeeder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class AplicacionController extends Controller
{
    public function index()
    {
        $ins = Instrumento::actual() ?? abort(404);
        $apps = Aplicacion::where('instrumento_id', $ins->id)->withCount([
            'participantes',
            'participantes as validos_count' => fn ($q) => $q->where('estado', 'valido'),
            'participantes as pendientes_count' => fn ($q) => $q->where('estado', 'pendiente'),
        ])->orderByDesc('id')->get();
        return view('aplicaciones.index', ['ins' => $ins, 'apps' => $apps, 'consentimiento' => InstrumentoSeeder::consentimiento()]);
    }

    public function show(Aplicacion $aplicacion)
    {
        $conteo = $aplicacion->participantes()->selectRaw('estado, COUNT(*) n')->groupBy('estado')->pluck('n', 'estado');
        $porGrupo = $aplicacion->participantes()->selectRaw('grupo_edad, estado, COUNT(*) n')->groupBy('grupo_edad', 'estado')->get();
        $aplicacion->load('evidencias.usuario');
        return view('aplicaciones.show', compact('aplicacion', 'conteo', 'porGrupo'));
    }

    private function reglas(): array
    {
        return [
            'nombre' => 'required|string|max:255', 'modalidad' => 'required|in:digital,presencial,mixta',
            'canales' => 'nullable|string|max:255', 'plataforma' => 'nullable|string|max:255',
            'enlace_original' => 'nullable|string|max:500', 'procedimiento_acceso' => 'nullable|string', 'embudo_texto' => 'nullable|string',
            'fecha_inicio' => 'nullable|date',
            'fecha_fin' => 'nullable|date|after_or_equal:fecha_inicio', 'estado' => 'required|in:preparacion,abierta,cerrada',
            'edad_minima' => 'required|integer|between:14,99', 'edad_maxima' => 'required|integer|between:14,99|gte:edad_minima',
            'consentimiento' => 'required|string|min:50', 'contacto' => 'nullable|string|max:255',
            'prefijo_codigo' => 'required|alpha|max:10', 'notas' => 'nullable|string',
        ];
    }

    public function guardar(Request $r, ?Aplicacion $aplicacion = null)
    {
        $d = $r->validate($this->reglas());
        $d['admite_menores'] = $r->boolean('admite_menores');
        $d['embudo'] = self::leerEmbudo($d['embudo_texto'] ?? '');
        unset($d['embudo_texto']);
        if ($d['admite_menores'] && $d['edad_minima'] > 17) $d['edad_minima'] = 14;
        if (! $d['admite_menores'] && $d['edad_minima'] < 18) {
            return back()->withInput()->withErrors(['edad_minima' => 'Para incluir menores de 18 años active «Admite menores (14–17) con autorización del representante».']);
        }
        $d['prefijo_codigo'] = strtoupper($d['prefijo_codigo']);
        if ($d['estado'] === 'abierta' && ! \App\Models\Dictamen::permiteRecoleccion()) {
            return back()->withInput()->withErrors('No se puede abrir una aplicación: el dictamen vigente del Comité de Ética no autoriza nuevas recolecciones de datos (véase «Dictamen del Comité»).');
        }
        if ($d['estado'] === 'abierta' && empty($d['contacto'])) {
            return back()->withInput()->withErrors(['contacto' => 'Para abrir la aplicación indique el contacto del investigador y del Comité de Ética.']);
        }
        if ($aplicacion) {
            $aplicacion->update($d);
        } else {
            $aplicacion = Aplicacion::create($d + ['instrumento_id' => Instrumento::actual()->id]);
        }
        Auditoria::registrar('aplicacion_guardada', $aplicacion);
        return redirect()->route('aplicaciones.show', $aplicacion)->with('ok', 'Aplicación guardada.');
    }

    /** «Etapa | n» por línea → [[etapa, n], …] */
    private static function leerEmbudo(string $txt): ?array
    {
        $filas = [];
        foreach (preg_split('/\R/', trim($txt)) as $l) {
            if (trim($l) === '') continue;
            [$etapa, $n] = array_pad(array_map('trim', explode('|', $l, 2)), 2, null);
            $filas[] = ['etapa' => $etapa, 'n' => is_numeric($n) ? (int) $n : $n];
        }
        return $filas ?: null;
    }

    public function eliminar(Aplicacion $aplicacion)
    {
        if ($aplicacion->participantes()->exists()) {
            return back()->withErrors('La aplicación tiene participantes. Ciérrela en lugar de eliminarla.');
        }
        $aplicacion->delete();
        return redirect()->route('aplicaciones')->with('ok', 'Aplicación eliminada.');
    }

    /** Importa la base seudonimizada (.xlsx con hojas muestra_principal_n362 y contraste_mayores28_n130). */
    /** Plantilla CSV para cargar las fechas de consentimiento: un código EVN por fila y columnas de fecha vacías. */
    public function plantillaConsentimientos(Aplicacion $aplicacion)
    {
        $codigos = $aplicacion->participantes()->orderByRaw('LENGTH(codigo), codigo')->pluck('codigo');
        $nombre = 'plantilla_consentimientos_'.$aplicacion->id.'.csv';
        return response()->streamDownload(function () use ($codigos) {
            $o = fopen('php://output', 'w');
            fwrite($o, "\xEF\xBB\xBF");
            fputcsv($o, ['codigo', 'fecha_consentimiento', 'fecha_firma'], ';');
            foreach ($codigos as $c) fputcsv($o, [$c, '', ''], ';');
            fclose($o);
        }, $nombre, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /** Carga la fecha real del consentimiento y de la firma desde la exportación de la plataforma original. */
    public function importarConsentimientos(Request $r, Aplicacion $aplicacion, \App\Services\ImportadorConsentimientos $imp)
    {
        $r->validate([
            'archivo' => 'required|file|mimes:csv,txt,xlsx|max:20480',
            'clave' => 'nullable|file|mimes:xlsx|max:5120',
        ]);
        try {
            $res = $imp->importar($r->file('archivo')->getRealPath(), $r->file('archivo')->getClientOriginalName(),
                $r->file('clave')?->getRealPath(), $aplicacion, auth()->user()->usuario);
        } catch (Throwable $e) {
            return back()->withErrors('No se pudieron cargar los consentimientos: '.$e->getMessage());
        }
        Auditoria::registrar('importacion_consentimientos', $aplicacion, json_encode($res, JSON_UNESCAPED_UNICODE));
        $avisos = collect(['sin_cruce' => 'sin código EVN correspondiente', 'no_estan_en_app' => 'no están en esta app (p. ej. suprimidos)',
            'sin_fecha' => 'sin fecha en el archivo', 'fechas_invalidas' => 'fechas que no se pudieron leer',
            'fuera_del_periodo' => 'con fechas fuera del periodo de la aplicación', 'firma_antes_del_consentimiento' => 'con la firma anterior al consentimiento'])
            ->filter(fn ($t, $k) => $res[$k] > 0)->map(fn ($t, $k) => "{$res[$k]} {$t}")->implode('; ');
        return back()->with('ok', "Consentimientos cargados: {$res['actualizados']} de {$res['filas']} filas.".($avisos ? " Revise: {$avisos}." : '')
            ." Columnas usadas: {$res['columnas']['identificador']}, ".($res['columnas']['consentimiento'] ?? '—').', '.($res['columnas']['firma'] ?? '—').'.');
    }

    /** Todas las constancias de consentimiento de la aplicación, para imprimir (una por página). */
    public function constancias(Aplicacion $aplicacion)
    {
        $participantes = $aplicacion->participantes()->where(fn ($q) => $q->whereNotNull('consentimiento_at')->orWhereNotNull('firma_at'))
            ->orderByRaw('LENGTH(codigo), codigo')->get();
        Auditoria::registrar('constancias_consentimiento', $aplicacion, "Generadas {$participantes->count()} constancias");
        return view('participantes.constancia', ['aplicacion' => $aplicacion, 'participantes' => $participantes]);
    }

    public function importar(Request $r, Aplicacion $aplicacion, ImportadorBase $imp)
    {
        $r->validate(['archivo' => 'required|file|mimes:xlsx|max:20480']);
        try {
            $res = $imp->importar($r->file('archivo')->getRealPath(), $aplicacion->instrumento, $aplicacion);
        } catch (Throwable $e) {
            return back()->withErrors('No se pudo importar: '.$e->getMessage());
        }
        Auditoria::registrar('importacion_base', $aplicacion, json_encode($res));
        return back()->with('ok', "Importados {$res['participantes']} participantes y {$res['respuestas']} respuestas (omitidos por código repetido: {$res['omitidos']}).");
    }

    /** Exporta la base seudonimizada en formato ancho (una fila por participante). Nunca incluye identidad. */
    public function exportar(Request $r, Aplicacion $aplicacion)
    {
        $estados = $r->input('estados', ['valido']);
        $items = $aplicacion->instrumento->itemsOrdenados();
        $resp = DB::table('respuestas as r')->join('participantes as p', 'p.id', '=', 'r.participante_id')
            ->where('p.aplicacion_id', $aplicacion->id)->whereIn('p.estado', $estados)
            ->get(['r.participante_id', 'r.item_id', 'r.valor'])->groupBy('participante_id');
        $parts = $aplicacion->participantes()->whereIn('estado', $estados)->orderBy('codigo')->get();
        Auditoria::registrar('exportacion_base', $aplicacion, implode(',', $estados));

        $nombre = 'base_seudonimizada_'.$aplicacion->id.'_'.now()->format('Ymd_His').'.csv';
        return response()->streamDownload(function () use ($parts, $items, $resp) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, array_merge(['codigo', 'edad', 'grupo_edad', 'estado'], $items->pluck('codigo')->all()), ';');
            foreach ($parts as $p) {
                $mapa = collect($resp->get($p->id, []))->pluck('valor', 'item_id');
                $fila = [$p->codigo, $p->edad, $p->grupo_edad, $p->estado];
                foreach ($items as $it) $fila[] = $mapa[$it->id] ?? '';
                fputcsv($out, $fila, ';');
            }
            fclose($out);
        }, $nombre, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
