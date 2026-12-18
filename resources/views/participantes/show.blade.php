@extends('layouts.app')
@section('miga')<a href="{{ route('participantes') }}">Participantes</a> ›@endsection
@section('titulo', $participante->codigo)
@section('subtitulo', $participante->aplicacion->nombre)
@php($editar = auth()->user()->puedeEditar())
@section('contenido')
<div class="rejilla r2">
    <div class="tarjeta">
        <h2>Registro</h2>
        <dl class="ficha">
            <dt>Estado</dt><dd><span class="etq {{ $participante->estado }}">{{ etiquetaEstado($participante->estado) }}</span> {{ $participante->motivo_estado }} <a href="{{ route('participantes') }}#estados" class="ayuda">¿Qué significa?</a></dd>
            <dt>Edad / grupo</dt><dd>{{ $participante->edad ?? '—' }} años · {{ $participante->grupo_edad ?? '—' }}</dd>
            <dt>Origen</dt><dd>{{ ucfirst($participante->origen) }}{{ $participante->completado_at ? ' · completado el '.$participante->completado_at->format('d/m/Y H:i') : ' · sin terminar' }}</dd>
            <dt>Consentimiento</dt><dd>
                @if($participante->consentimiento_at || $participante->firma_at)
                    Aceptado: {{ $participante->consentimiento_at?->format('d/m/Y H:i:s') ?? '—' }} · firma electrónica: {{ $participante->firma_at?->format('d/m/Y H:i:s') ?? '—' }}
                    <a class="ayuda" href="{{ route('participantes.constancia', $participante) }}" target="_blank">Ver constancia ↗</a>
                    @if($participante->consentimiento_fuente)<br><small class="suave">Fuente: {{ $participante->consentimiento_fuente }}</small>@endif
                @elseif($participante->origen === 'importado')
                    <span class="etq pendiente">Sin fecha cargada</span> <small class="suave">Falta importar el registro de consentimiento de la plataforma original.</small>
                @else — @endif
            </dd>
            <dt>Datos sensibles</dt><dd>{{ $participante->acepta_datos_sensibles ? 'Autorizó responder las afirmaciones sensibles' : 'No autorizó (afirmaciones sensibles sin respuesta)' }}</dd>
            @if($participante->edad !== null && $participante->edad <= 17)
                <dt>Autorización del representante</dt><dd><span class="etq {{ $participante->autorizacion_representante }}">{{ etiquetaEstado($participante->autorizacion_representante) }}</span> · asentimiento: {{ $participante->asentimiento_menor ? 'sí' : 'no' }}</dd>
            @endif
        </dl>
    </div>
    @if($editar)
    <div class="tarjeta">
        <h2>Depuración</h2>
        <form method="post" action="{{ route('participantes.estado', $participante) }}">@csrf @method('PUT')
            <div class="fila-form">
                <div><label>Estado</label><select name="estado">@foreach(['valido','contraste','pendiente','excluido'] as $e)<option value="{{ $e }}" @selected($participante->estado === $e)>{{ etiquetaEstado($e) }}</option>@endforeach</select></div>
                @if(auth()->user()->esAdmin() && $participante->edad !== null && $participante->edad <= 17)
                <div><label>Autorización del representante</label><select name="autorizacion_representante">@foreach(['declarada','verificada','rechazada'] as $e)<option value="{{ $e }}" @selected($participante->autorizacion_representante === $e)>{{ etiquetaEstado($e) }}</option>@endforeach</select></div>
                @endif
            </div>
            <div class="campo" style="margin-top:.6rem"><label>Motivo (queda en la auditoría)</label><input type="text" name="motivo_estado" value="{{ $participante->motivo_estado }}" required></div>
            <button class="mini">Actualizar estado</button>
        </form>
    </div>
    @endif
</div>

@if(auth()->user()->esAdmin())
<div class="tarjeta" style="border-color:#e3c9a5">
    <div class="titulo"><h2>Datos de identificación (cifrados · solo administrador)</h2></div>
    <p class="ayuda">Se guardan aparte de las respuestas y solo para atender autorizaciones, retiros o solicitudes de supresión. No se exportan ni se usan en el análisis.</p>
    <form method="post" action="{{ route('participantes.identidad', $participante) }}">@csrf @method('PUT')
        <div class="fila-form">
            <div><label>Nombre</label><input type="text" name="nombre" value="{{ $identidad?->nombre }}"></div>
            <div><label>Documento</label><input type="text" name="documento" value="{{ $identidad?->documento }}"></div>
            <div><label>Contacto</label><input type="text" name="contacto" value="{{ $identidad?->contacto }}"></div>
        </div>
        <div class="fila-form" style="margin-top:.5rem">
            <div><label>Representante legal</label><input type="text" name="representante_nombre" value="{{ $identidad?->representante_nombre }}"></div>
            <div><label>Documento del representante</label><input type="text" name="representante_documento" value="{{ $identidad?->representante_documento }}"></div>
            <div><label>Contacto del representante</label><input type="text" name="representante_contacto" value="{{ $identidad?->representante_contacto }}"></div>
        </div>
        <button class="mini sec" style="margin-top:.6rem">Guardar identificación</button>
    </form>
    <details class="editor" style="margin-top:1rem"><summary style="color:var(--error)">Suprimir datos de este participante (derecho de supresión)</summary>
        <form method="post" action="{{ route('participantes.suprimir', $participante) }}" data-confirmar="Se borrarán definitivamente las respuestas y la identificación de {{ $participante->codigo }}. ¿Continuar?">@csrf @method('DELETE')
            <p class="ayuda">Borra de forma definitiva las respuestas y la identificación. Escriba <b>{{ $participante->codigo }}</b> para confirmar.</p>
            <div class="fila-form"><div><input type="text" name="confirmar" required></div><div><button class="peligro mini">Suprimir definitivamente</button></div></div>
        </form>
    </details>
</div>
@endif

<div class="tarjeta">
    <h2>Respuestas</h2>
    @php($etq = $ins->escala->pluck('etiqueta', 'valor'))
    @foreach($ins->secciones as $sec)
        @foreach($sec->dimensiones as $dim)
            <h3 style="margin-top:.8rem">{{ $dim->codigo }}. {{ $dim->nombre }}</h3>
            <table>
                <tbody>
                @foreach($dim->items as $it)
                    <tr><td style="width:70px"><b>{{ $it->codigo }}</b></td><td>{{ $it->enunciado }}</td>
                        <td style="width:250px">@if(isset($resp[$it->id]))<b>{{ $resp[$it->id] }}</b> · {{ $etq[$resp[$it->id]] ?? '' }}@else<span class="suave">Sin respuesta</span>@endif</td></tr>
                @endforeach
                </tbody>
            </table>
        @endforeach
    @endforeach
</div>
@endsection
