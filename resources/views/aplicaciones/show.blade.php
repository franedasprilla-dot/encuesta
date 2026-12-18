@extends('layouts.app')
@section('miga')<a href="{{ route('aplicaciones') }}">Procedimiento de aplicación</a> ›@endsection
@section('titulo', $aplicacion->nombre)
@php($editar = auth()->user()->puedeEditar())
@section('contenido')
@include('partials.alerta_dictamen')
<div class="rejilla r4" style="margin-bottom:1rem">
    @foreach(['valido','contraste','pendiente','excluido'] as $e)
        <a class="kpi" style="text-decoration:none;color:inherit" href="{{ route('participantes', ['aplicacion' => $aplicacion->id, 'estado' => $e]) }}">
            <div class="e">{{ etiquetaEstado($e) }}</div><div class="v">{{ $conteo[$e] ?? 0 }}</div>
        </a>
    @endforeach
</div>
<div class="tarjeta" style="border-left:4px solid var(--acento)">
    <div class="titulo"><h2>Evidencia del acceso de los participantes</h2>
        <span class="etq {{ $aplicacion->estado }}">{{ etiquetaEstado($aplicacion->estado) }}</span></div>
    @if($conteo->sum() > 0 && $aplicacion->participantes()->where('origen', 'importado')->exists())
        <div class="alerta info">Los cuestionarios de esta aplicación se respondieron en <b>{{ $aplicacion->plataforma ?: 'la plataforma del estudio' }}</b>
        y se importaron después a esta app (origen «Importado»), ya seudonimizados. Esta app no existía durante la recolección: aquí se documenta cómo accedieron los participantes en su momento.</div>
    @endif
    @php($sinFechaCons = $aplicacion->participantes()->whereNull('consentimiento_at')->whereNull('firma_at')->count())
    @if($sinFechaCons > 0)
        <div class="alerta aviso">Consentimientos informados: <b>{{ num($sinFechaCons, 0) }}</b> de {{ num($conteo->sum(), 0) }} registros todavía sin fecha.
            <a href="#cargar-consentimientos">Descargar la plantilla y cargar las fechas ↓</a></div>
    @endif
    <div class="rejilla r2">
        <dl class="ficha" style="margin:0">
            <dt>Plataforma donde respondieron</dt><dd>{{ $aplicacion->plataforma ?: '—' }}</dd>
            <dt>Enlace que recibieron los participantes</dt><dd>@if($aplicacion->enlace_original)<span style="word-break:break-all">{{ enlazar($aplicacion->enlace_original) }}</span>@else<span class="etq pendiente">Por registrar</span>@endif</dd>
            <dt>Canales de difusión del enlace</dt><dd>{{ $aplicacion->canales ?: '—' }}</dd>
            <dt>Periodo en que el enlace estuvo abierto</dt><dd>{{ $aplicacion->fecha_inicio?->format('d/m/Y') ?? '—' }} – {{ $aplicacion->fecha_fin?->format('d/m/Y') ?? '—' }}</dd>
            @if($aplicacion->procedimiento_acceso)<dt>Pasos que siguió cada participante</dt><dd style="white-space:pre-line">{{ $aplicacion->procedimiento_acceso }}</dd>@endif
        </dl>
        <div>
            @if($aplicacion->embudo)
            <h3>Registros en la plataforma y depuración</h3>
            <table><tbody>@foreach($aplicacion->embudo as $f)<tr><td>{{ $f['etapa'] }}</td><td class="n"><b>{{ is_numeric($f['n']) ? number_format($f['n'], 0, ',', '.') : $f['n'] }}</b></td></tr>@endforeach</tbody></table>
            @endif
        </div>
    </div>
    <h3 style="margin-top:1rem">Soportes</h3>
    @include('partials.evidencias', ['evidencias' => $aplicacion->evidencias, 'destino' => ['aplicacion_id' => $aplicacion->id]])
</div>
<div class="rejilla r2">
    <div class="tarjeta">
        <div class="titulo"><h2>Enlace público de esta app</h2><span class="etq {{ $aplicacion->estado }}">{{ etiquetaEstado($aplicacion->estado) }}</span></div>
        @if($aplicacion->estaAbierta())
            <p><code style="word-break:break-all">{{ $aplicacion->enlacePublico() }}</code></p>
            <div class="acciones">
                <button class="mini" data-copiar="{{ $aplicacion->enlacePublico() }}">Copiar enlace</button>
                <a class="boton sec mini" href="{{ $aplicacion->enlacePublico() }}" target="_blank">Abrir formulario</a>
            </div>
            <p class="ayuda">Para recibir respuestas desde otros equipos, el servidor debe estar publicado en una dirección accesible (no 127.0.0.1).</p>
        @else
            <p class="suave">El formulario público solo funciona con la aplicación en estado «Abierta» y dentro del periodo.</p>
        @endif
        <dl class="ficha">
            <dt>Modalidad y canales</dt><dd>{{ ucfirst($aplicacion->modalidad) }} · {{ $aplicacion->canales ?: '—' }}</dd>
            <dt>Periodo</dt><dd>{{ $aplicacion->fecha_inicio?->format('d/m/Y') ?? '—' }} – {{ $aplicacion->fecha_fin?->format('d/m/Y') ?? '—' }}</dd>
            <dt>Población</dt><dd>{{ $aplicacion->edad_minima }} a {{ $aplicacion->edad_maxima }} años{{ $aplicacion->admite_menores ? ' · admite 14–17 con autorización verificada' : ' · no admite menores' }}</dd>
            <dt>Contacto</dt><dd>{{ $aplicacion->contacto ?: '—' }}</dd>
            @if($aplicacion->notas)<dt>Notas</dt><dd>{{ $aplicacion->notas }}</dd>@endif
        </dl>
    </div>
    <div class="tarjeta">
        <h2>Registros por grupo de edad</h2>
        @php($grupos = $porGrupo->groupBy('grupo_edad'))
        <table>
            <thead><tr><th>Grupo</th>@foreach(['valido','contraste','pendiente','excluido'] as $e)<th class="n">{{ etiquetaEstado($e) }}</th>@endforeach</tr></thead>
            <tbody>
            @forelse($grupos as $g => $filas)
                <tr><td>{{ $g ?: 's/d' }}</td>@foreach(['valido','contraste','pendiente','excluido'] as $e)<td class="n">{{ $filas->firstWhere('estado', $e)?->n ?? 0 }}</td>@endforeach</tr>
            @empty <tr><td colspan="5" class="suave">Sin registros.</td></tr>
            @endforelse
            </tbody>
        </table>
        <h3 style="margin-top:1rem">Acciones</h3>
        <div class="acciones">
            @if($editar)
                <a class="boton sec mini" href="{{ route('participantes.nuevo', $aplicacion) }}">Digitar formato en papel</a>
                <a class="boton sec mini" href="{{ route('aplicaciones.exportar', $aplicacion) }}">Exportar válidos (CSV)</a>
                <a class="boton sec mini" href="{{ route('aplicaciones.exportar', ['aplicacion' => $aplicacion, 'estados' => ['valido','contraste','pendiente','excluido']]) }}">Exportar todos (CSV)</a>
            @endif
            <a class="boton sec mini" href="{{ route('analisis', ['aplicacion' => $aplicacion->id]) }}">Analizar esta aplicación</a>
        </div>
        @php($totalP = $conteo->sum())
        @php($conFecha = $aplicacion->participantes()->where(fn ($q) => $q->whereNotNull('consentimiento_at')->orWhereNotNull('firma_at'))->count())
        <h3 style="margin-top:1rem">Consentimientos informados</h3>
        <p style="margin:.2rem 0 .5rem">Registros con fecha de consentimiento: <b>{{ num($conFecha, 0) }}</b> de {{ num($totalP, 0) }}
            @if($totalP && $conFecha < $totalP)<span class="etq pendiente">{{ num($totalP - $conFecha, 0) }} sin fecha</span>@endif</p>
        @if($conFecha)<a class="boton sec mini" href="{{ route('aplicaciones.constancias', $aplicacion) }}" target="_blank">Ver e imprimir constancias ({{ num($conFecha, 0) }}) ↗</a>@endif
        @if(auth()->user()->esAdmin())
            <details class="editor" id="cargar-consentimientos" style="margin-top:.8rem" @if($conFecha < $totalP) open @endif><summary><b>Cargar fechas de consentimiento desde la plataforma original</b></summary>
                <form method="post" action="{{ route('aplicaciones.consentimientos', $aplicacion) }}" enctype="multipart/form-data">@csrf
                    <p class="ayuda">Suba la exportación de la plataforma (.csv o .xlsx) con una columna de identificador (<code>codigo</code> EVN o <code>identificador_unico</code>)
                        y las columnas de fecha y hora del consentimiento y de la firma electrónica (por ejemplo <code>fecha_consentimiento</code>, <code>fecha_firma</code>).
                        Si el archivo trae el identificador de la plataforma y no el código EVN, adjunte también el archivo clave
                        (<code>CONFIDENCIAL_clave_y_supresion_EVN.xlsx</code>): se usa solo para el cruce y no se guarda.
                        Las demás columnas (nombres, documentos, domicilios) se ignoran. Nunca se inventan fechas: un registro sin fecha queda sin fecha.</p>
                    <p><a class="boton sec mini" href="{{ route('aplicaciones.consentimientos.plantilla', $aplicacion) }}">⬇ Descargar plantilla (.csv)</a>
                        <small class="suave">Trae los {{ num($totalP, 0) }} códigos EVN. Copie en cada fila la fecha y hora de la plataforma con el formato <code>16/03/2026 10:15:02</code> y súbala aquí. Deje vacías las que no consten.</small></p>
                    <div class="fila-form">
                        <div><label>Exportación de la plataforma</label><input type="file" name="archivo" accept=".csv,.txt,.xlsx" required></div>
                        <div><label>Archivo clave (opcional)</label><input type="file" name="clave" accept=".xlsx"></div>
                    </div>
                    <button class="mini" style="margin-top:.5rem">Cargar fechas</button>
                </form>
            </details>
            <details class="editor" style="margin-top:.8rem"><summary>Importar base seudonimizada (.xlsx)</summary>
                <form method="post" action="{{ route('aplicaciones.importar', $aplicacion) }}" enctype="multipart/form-data">@csrf
                    <p class="ayuda">Archivo con las hojas <code>muestra_principal_n362</code> (→ válidos) y <code>contraste_mayores28_n130</code> (→ contraste), columnas <code>codigo, edad, grupo_edad</code> y un código de ítem por columna. No suba archivos con datos de identificación.</p>
                    <input type="file" name="archivo" accept=".xlsx" required>
                    <button class="mini" style="margin-top:.5rem">Importar</button>
                </form>
            </details>
        @endif
    </div>
</div>
@if($editar)
<details class="editor tarjeta"><summary>Editar aplicación y consentimiento</summary>
    @include('aplicaciones._form', ['a' => $aplicacion, 'consentimiento' => $aplicacion->consentimiento])
    @if(($conteo->sum() ?? 0) === 0)
        <form method="post" action="{{ route('aplicaciones.eliminar', $aplicacion) }}" data-confirmar="¿Eliminar esta aplicación?" style="margin-top:.6rem">@csrf @method('DELETE')<button class="enlace peligro">Eliminar aplicación</button></form>
    @endif
</details>
@endif
@endsection
