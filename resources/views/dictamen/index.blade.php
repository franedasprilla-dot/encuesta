@extends('layouts.app')
@section('titulo', 'Dictamen del Comité de Ética')
@section('subtitulo', 'Condiciones, aviso a los participantes, conservación de datos y ratificaciones')
@php($editar = auth()->user()->puedeEditar())
@section('contenido')

@if(! $dictamen)
    <div class="alerta aviso">No hay ningún dictamen registrado. Mientras no exista un dictamen favorable que autorice la recolección, la app no permite abrir aplicaciones nuevas.</div>
@else
@php($cond = $dictamen->condiciones)
@php($cumplidas = $cond->whereIn('estado', ['cumplida', 'no_aplica'])->count())
@php($dias = $dictamen->diasHabilesRestantes())
<div class="rejilla r4">
    <div class="kpi"><div class="e">Resultado</div><div class="v" style="font-size:1.05rem">{{ \App\Models\Dictamen::RESULTADOS[$dictamen->resultado] }}</div><div class="d">{{ $dictamen->folio }} · riesgo {{ $dictamen->riesgo ?? '—' }}</div></div>
    <div class="kpi"><div class="e">Condiciones atendidas</div><div class="v">{{ $cumplidas }} / {{ $cond->count() }}</div></div>
    <div class="kpi"><div class="e">Plazo</div><div class="v" style="font-size:1.05rem">{{ $dictamen->fecha_limite?->format('d/m/Y') ?? 'Por definir' }}</div>
        <div class="d">@if($dias === null) Registre la fecha de notificación y el límite @elseif($dias >= 0) {{ $dias }} días hábiles restantes @else <span class="etq excluido">Vencido hace {{ -$dias }} días hábiles</span> @endif</div></div>
    <div class="kpi"><div class="e">Nuevas recolecciones</div><div class="v" style="font-size:1.05rem">{{ $permite ? 'Autorizadas' : 'Bloqueadas' }}</div><div class="d">{{ $permite ? 'El dictamen vigente lo permite' : 'No se puede abrir ninguna aplicación' }}</div></div>
</div>

<div class="tarjeta">
    <div class="titulo"><h2>{{ $dictamen->folio }}</h2>
        @if($dictamen->archivo)<a class="boton sec mini" href="{{ route('dictamen.archivo', $dictamen) }}" target="_blank">Ver documento ↗</a>@endif</div>
    <dl class="ficha">
        <dt>Emisión / notificación</dt><dd>{{ $dictamen->fecha_emision->format('d/m/Y') }} · {{ $dictamen->fecha_notificacion?->format('d/m/Y') ?? 'notificación sin registrar' }}</dd>
        <dt>Plazo</dt><dd>{{ $dictamen->plazo_dias_habiles ? $dictamen->plazo_dias_habiles.' días hábiles desde la notificación' : '—' }}</dd>
        @if($dictamen->resumen)<dt>Resumen</dt><dd style="white-space:pre-line">{{ $dictamen->resumen }}</dd>@endif
    </dl>
    @if(auth()->user()->esAdmin())
    <details class="editor" id="editar-dictamen"><summary>Editar dictamen</summary>@include('dictamen._form', ['d' => $dictamen])</details>
    @endif
</div>

@include('dictamen._alertas')


<div class="tarjeta">
    <div class="titulo"><h2>Condiciones del dictamen</h2><span class="suave">Estado, cómo se atendió y documentos que se entregan al Comité</span></div>
    @foreach($cond as $c)
        <details class="editor" id="cond-{{ $c->id }}" style="margin-bottom:.6rem;border-left:4px solid {{ ['cumplida'=>'#2e7d4f','no_aplica'=>'#999','en_curso'=>'#d9a441','pendiente'=>'#c0503a'][$c->estado] }}">
            <summary><b>{{ $c->numero }}. {{ $c->titulo }}</b>
                <span class="etq {{ ['cumplida'=>'valido','no_aplica'=>'','en_curso'=>'pendiente','pendiente'=>'excluido'][$c->estado] }}">{{ etiquetaEstado($c->estado) }}</span>
                <span class="suave">· {{ $c->evidencias->count() }} documento(s)@if($c->documentos->isNotEmpty()) · formatos firmados {{ $c->documentos->filter->cargaVigente->count() }}/{{ $c->documentos->count() }}@endif</span></summary>
            <p style="white-space:pre-line">{{ $c->descripcion }}</p>
            @if($editar)
            <form method="post" action="{{ route('dictamen.condicion', $c) }}">@csrf @method('PUT')
                <div class="campo"><label>Cómo se atendió (respuesta al Comité)</label><textarea name="respuesta" rows="4">{{ $c->respuesta }}</textarea></div>
                <div class="fila-form">
                    <div><label>Estado</label><select name="estado">@foreach(['pendiente','en_curso','cumplida','no_aplica'] as $e)<option value="{{ $e }}" @selected($c->estado === $e)>{{ etiquetaEstado($e) }}</option>@endforeach</select></div>
                    <div><label>Fecha de cumplimiento</label><input type="date" name="fecha_cumplimiento" value="{{ $c->fecha_cumplimiento?->format('Y-m-d') }}"></div>
                    <div style="align-self:end"><button class="mini">Guardar condición</button></div>
                </div>
            </form>
            @elseif($c->respuesta)<p><b>Respuesta:</b> {{ $c->respuesta }}</p>@endif
            @if($c->documentos->isNotEmpty())
            <h3 style="margin-top:.8rem">Formatos: imprimir, diligenciar, firmar y cargar</h3>
            @foreach($c->documentos as $doc) @include('dictamen._documento', ['doc' => $doc]) @endforeach
            @endif
            <h3 style="margin-top:.8rem">Documentos</h3>
            @include('partials.evidencias', ['evidencias' => $c->evidencias, 'destino' => ['condicion_id' => $c->id]])
        </details>
    @endforeach
</div>

@if($dictamen->aviso)
@php($av = $dictamen->aviso)
<div class="tarjeta" id="aviso">
    <div class="titulo"><h2>Aviso posterior a los participantes de la encuesta (condición 4)</h2>
        <span><span class="etq {{ in_array($av->estado, ['aprobado','difundido']) ? 'valido' : 'pendiente' }}">{{ etiquetaEstado($av->estado) }}</span>
        <a class="boton sec mini" href="{{ route('dictamen.aviso.imprimir', $av) }}" target="_blank">Ver / imprimir ↗</a></span></div>
    <p class="ayuda">Debe someterse al Comité <b>antes</b> de difundirlo y difundirse por los mismos canales de captación. La app no deja marcarlo como difundido sin fecha de aprobación, y una vez aprobado el texto queda fijo.</p>
    @if($editar)
    <form method="post" action="{{ route('dictamen.aviso', $av) }}">@csrf @method('PUT')
        <div class="campo"><label>Texto del aviso</label><textarea name="texto" rows="16" @readonly(in_array($av->estado, ['aprobado','difundido']))>{{ old('texto', $av->texto) }}</textarea></div>
        <div class="fila-form">
            <div><label>Estado</label><select name="estado">@foreach(['borrador','sometido','aprobado','difundido'] as $e)<option value="{{ $e }}" @selected($av->estado === $e)>{{ etiquetaEstado($e) }}</option>@endforeach</select></div>
            <div><label>Sometido al Comité</label><input type="date" name="sometido_at" value="{{ $av->sometido_at?->format('Y-m-d') }}"></div>
            <div><label>Aprobado por el Comité</label><input type="date" name="aprobado_at" value="{{ $av->aprobado_at?->format('Y-m-d') }}"></div>
            <div><label>Difundido</label><input type="date" name="difundido_at" value="{{ $av->difundido_at?->format('Y-m-d') }}"></div>
        </div>
        <div class="campo"><label>Canales de difusión</label><input type="text" name="canales" value="{{ $av->canales }}"></div>
        <button class="mini">Guardar aviso</button>
    </form>
    @else <p style="white-space:pre-line">{{ $av->texto }}</p> @endif
</div>
@endif
@endif

<div class="tarjeta" id="ratificaciones">
    <div class="titulo"><h2>Ratificaciones del componente cualitativo (condición 5)</h2><span class="suave">Solo se citan textualmente los fragmentos de registros ratificados</span></div>
    <table>
        <thead><tr><th>Registro</th><th>Participante</th><th>Autorización</th><th class="c">Fragmentos</th><th>Ratificación escrita</th></tr></thead>
        <tbody>
        @foreach($registros as $g)
            <tr>
                <td><a href="{{ route('campo.show', $g) }}"><b>{{ $g->codigo }}</b></a></td>
                <td>{{ $g->participante }}</td>
                <td><small>{{ $g->autorizacion }}</small></td>
                <td class="c">{{ $g->fragmentos_count }}</td>
                <td>@if($editar)
                    <form method="post" action="{{ route('dictamen.ratificacion', $g) }}" class="acciones">@csrf @method('PUT')
                        <select name="ratificacion" onchange="this.form.submit()">@foreach(['ratificada','por_confirmar','sin_ratificacion','no_aplica'] as $e)<option value="{{ $e }}" @selected($g->ratificacion === $e)>{{ etiquetaEstado($e) }}</option>@endforeach</select>
                    </form>
                    @else <span class="etq">{{ etiquetaEstado($g->ratificacion) }}</span> @endif</td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>

<div class="tarjeta" id="conservacion">
    <div class="titulo"><h2>Conservación, supresión y destrucción de datos (condiciones 1, 2 y 7)</h2><span class="suave">Cada dato con su plazo y su acta</span></div>
    @foreach($conservacion as $c)
        <details class="editor" id="cons-{{ $c->id }}" style="margin-bottom:.5rem">
            <summary><b>{{ $c->dato }}</b> @if($c->identifica)<span class="etq excluido">Identifica personas</span>@endif
                <span class="etq {{ ['conservado'=>'','por_suprimir'=>'pendiente','suprimido'=>'valido'][$c->estado] }}">{{ etiquetaEstado($c->estado) }}</span>
                <span class="suave">· {{ $c->plazo ?? 'plazo por definir' }}@if($c->fecha_prevista) · hasta {{ $c->fecha_prevista->format('d/m/Y') }}@endif</span></summary>
            @if($editar)
            <form method="post" action="{{ route('dictamen.conservacion', $c) }}">@csrf @method('PUT')
                @include('dictamen._conservacion', ['c' => $c])
                <button class="mini">Guardar</button>
            </form>
            @else <p>{{ $c->ubicacion }} · {{ $c->responsable }} · {{ $c->notas }}</p> @endif
            <h3 style="margin-top:.6rem">Actas y soportes</h3>
            @include('partials.evidencias', ['evidencias' => $c->evidencias, 'destino' => ['conservacion_id' => $c->id]])
        </details>
    @endforeach
    @if($editar)
    <details class="editor"><summary>+ Agregar dato</summary>
        <form method="post" action="{{ route('dictamen.conservacion.crear') }}">@csrf @include('dictamen._conservacion', ['c' => null]) <button class="mini">Agregar</button></form>
    </details>
    @endif
</div>

@if(auth()->user()->esAdmin())
<details class="editor tarjeta"><summary>Registrar un dictamen nuevo (corrección, renovación o cierre)</summary>@include('dictamen._form', ['d' => null])</details>
@endif
@endsection
