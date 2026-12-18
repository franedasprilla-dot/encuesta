@extends('layouts.app')
@section('titulo', 'Instrumento y escala')
@section('subtitulo', $ins->nombre.' · versión '.$ins->version)
@php($editar = auth()->user()->puedeEditar())
@php($colores = ['var(--l1)', 'var(--l2)', 'var(--l3)', 'var(--l4)', 'var(--l5)'])
@section('contenido')
<div class="acciones" style="margin:-.4rem 0 1rem">
    <a class="boton sec" href="{{ route('instrumento.vista') }}" target="_blank">Vista del encuestado / imprimir</a>
    <span class="etq {{ $ins->estado }}">{{ etiquetaEstado($ins->estado) }}</span>
</div>
@if($tieneRespuestas)
    <div class="alerta info">El instrumento ya tiene respuestas registradas. Cambiar el enunciado o la dimensión de un ítem afecta la comparabilidad: documente el cambio como nueva versión. Los ítems con respuestas no se borran, se desactivan.</div>
@endif

<div class="rejilla r2">
    <div class="tarjeta">
        <h2>{{ $ins->titulo_instrucciones }}</h2>
        <ul>@foreach(preg_split('/\R+/', trim($ins->instrucciones)) as $l)<li>{{ $l }}</li>@endforeach</ul>
        @if($ins->objetivo)<p class="suave"><b>Objetivo:</b> {{ $ins->objetivo }}</p>@endif
    </div>
    <div class="tarjeta">
        <h2>{{ $ins->titulo_escala }}</h2>
        @foreach($ins->escala as $i => $op)
            <div class="escala-fila"><span class="val" style="background: {{ $colores[$i] ?? 'var(--primario)' }}">{{ $op->valor }}</span><span>{{ $op->etiqueta }}</span></div>
        @endforeach
    </div>
</div>

@if($editar)
<details class="editor tarjeta">
    <summary>Editar datos generales, instrucciones al encuestado y escala</summary>
    <form method="post" action="{{ route('instrumento.actualizar') }}">
        @csrf @method('PUT')
        <div class="fila-form">
            <div class="campo" style="grid-column: span 2"><label>Nombre del instrumento</label><input type="text" name="nombre" value="{{ old('nombre', $ins->nombre) }}" required></div>
            <div class="campo"><label>Versión</label><input type="text" name="version" value="{{ old('version', $ins->version) }}" required></div>
            <div class="campo"><label>Estado</label><select name="estado">@foreach(['borrador','validacion','aplicacion','cerrado'] as $e)<option value="{{ $e }}" @selected($ins->estado === $e)>{{ etiquetaEstado($e) }}</option>@endforeach</select></div>
        </div>
        <div class="campo"><label>Objetivo</label><textarea name="objetivo" rows="2">{{ old('objetivo', $ins->objetivo) }}</textarea></div>
        <div class="rejilla r2">
            <div>
                <div class="campo"><label>Título de las instrucciones</label><input type="text" name="titulo_instrucciones" value="{{ $ins->titulo_instrucciones }}" required></div>
                <div class="campo"><label>Instrucciones al encuestado <span class="ayuda">(una por línea)</span></label><textarea name="instrucciones" rows="5" required>{{ old('instrucciones', $ins->instrucciones) }}</textarea></div>
            </div>
            <div>
                <div class="campo"><label>Título de la escala</label><input type="text" name="titulo_escala" value="{{ $ins->titulo_escala }}" required></div>
                @foreach($ins->escala as $op)
                    <div class="campo"><label>Valor {{ $op->valor }}</label><input type="text" name="escala[{{ $op->valor }}]" value="{{ $op->etiqueta }}" required></div>
                @endforeach
            </div>
        </div>
        <button>Guardar cambios</button>
    </form>
</details>
@endif

<div class="tarjeta">
    <div class="titulo">
        <h2>Cuerpo del cuestionario</h2>
        <input type="text" placeholder="Buscar ítem o dimensión…" data-filtrar="#tabla-items" style="max-width:260px">
    </div>
    <div id="tabla-items">
    @foreach($ins->secciones as $sec)
        <div class="tarjeta seccion-ins" style="box-shadow:none">
            <div class="titulo">
                <div><h2>{{ $sec->codigo }}. {{ $sec->nombre }}</h2><small>{{ $sec->variable }}</small></div>
                @if($editar)
                <details class="editor"><summary>Editar sección</summary>
                    <form method="post" action="{{ route('secciones.actualizar', $sec) }}">@csrf @method('PUT')
                        <div class="fila-form">
                            <div><label>Código</label><input type="text" name="codigo" value="{{ $sec->codigo }}" required></div>
                            <div><label>Nombre</label><input type="text" name="nombre" value="{{ $sec->nombre }}" required></div>
                            <div><label>Orden</label><input type="number" name="orden" value="{{ $sec->orden }}"></div>
                        </div>
                        <div class="campo"><label>Variable que mide</label><input type="text" name="variable" value="{{ $sec->variable }}"></div>
                        <div class="acciones"><button class="mini">Guardar</button></div>
                    </form>
                    <form method="post" action="{{ route('secciones.eliminar', $sec) }}" data-confirmar="¿Eliminar la sección {{ $sec->codigo }}?">@csrf @method('DELETE')<button class="enlace peligro">Eliminar sección</button></form>
                </details>
                @endif
            </div>
            @foreach($sec->dimensiones as $dim)
                <div class="dim">
                    <div class="dim-cab">
                        <div>@if($dim->constructo)<small>{{ $dim->constructo }}</small><br>@endif<b>{{ $dim->codigo }}. Dimensión: {{ $dim->nombre }}</b> <small>({{ $dim->items->where('activo', true)->count() }} ítems)</small></div>
                        @if($editar)
                        <details class="editor"><summary>Editar dimensión</summary>
                            <form method="post" action="{{ route('dimensiones.actualizar', $dim) }}">@csrf @method('PUT')
                                <input type="hidden" name="seccion_id" value="{{ $sec->id }}">
                                <div class="fila-form">
                                    <div><label>Código</label><input type="text" name="codigo" value="{{ $dim->codigo }}" required></div>
                                    <div><label>Nombre</label><input type="text" name="nombre" value="{{ $dim->nombre }}" required></div>
                                    <div><label>Constructo (agrupador)</label><input type="text" name="constructo" value="{{ $dim->constructo }}"></div>
                                    <div><label>Orden</label><input type="number" name="orden" value="{{ $dim->orden }}"></div>
                                </div>
                                <button class="mini" style="margin-top:.5rem">Guardar</button>
                            </form>
                            <form method="post" action="{{ route('dimensiones.eliminar', $dim) }}" data-confirmar="¿Eliminar la dimensión {{ $dim->codigo }}?">@csrf @method('DELETE')<button class="enlace peligro">Eliminar dimensión</button></form>
                        </details>
                        @endif
                    </div>
                    <table>
                        <thead><tr><th>Código</th><th>Afirmación</th><th class="c">Marcas</th>@if($editar)<th></th>@endif</tr></thead>
                        <tbody>
                        @foreach($dim->items as $it)
                            <tr class="{{ $it->activo ? '' : 'inactivo' }}">
                                <td>{{ $it->codigo }}</td>
                                <td>{{ $it->enunciado }}</td>
                                <td class="c">
                                    @if($it->sensible)<span class="etq sensible">Sensible</span>@endif
                                    @if($it->invertido)<span class="etq">Invertido</span>@endif
                                    @if(! $it->activo)<span class="etq excluido">Inactivo</span>@endif
                                </td>
                                @if($editar)
                                <td style="width:90px">
                                    <details class="editor"><summary>Editar</summary>
                                        <form method="post" action="{{ route('items.actualizar', $it) }}" style="min-width:320px">@csrf @method('PUT')
                                            <div class="fila-form">
                                                <div><label>Código</label><input type="text" name="codigo" value="{{ $it->codigo }}" required></div>
                                                <div><label>Orden</label><input type="number" name="orden" value="{{ $it->orden }}"></div>
                                            </div>
                                            <div class="campo"><label>Dimensión</label><select name="dimension_id">
                                                @foreach($ins->secciones as $s2)@foreach($s2->dimensiones as $d2)<option value="{{ $d2->id }}" @selected($d2->id === $dim->id)>{{ $d2->codigo }} {{ $d2->nombre }}</option>@endforeach @endforeach
                                            </select></div>
                                            <div class="campo"><label>Afirmación</label><textarea name="enunciado" rows="2" required>{{ $it->enunciado }}</textarea></div>
                                            <label class="check"><input type="checkbox" name="sensible" value="1" @checked($it->sensible)> Dato sensible (respuesta facultativa)</label>
                                            <label class="check"><input type="checkbox" name="invertido" value="1" @checked($it->invertido)> Ítem de redacción invertida</label>
                                            <label class="check"><input type="checkbox" name="activo" value="1" @checked($it->activo)> Activo</label>
                                            <button class="mini">Guardar</button>
                                        </form>
                                        <form method="post" action="{{ route('items.eliminar', $it) }}" data-confirmar="¿Eliminar el ítem {{ $it->codigo }}? Si tiene respuestas se desactivará.">@csrf @method('DELETE')<button class="enlace peligro">Eliminar</button></form>
                                    </details>
                                </td>
                                @endif
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                    @if($editar)
                    <details class="editor" style="margin:.5rem .8rem .7rem"><summary>+ Agregar ítem a {{ $dim->codigo }}</summary>
                        <form method="post" action="{{ route('items.crear') }}">@csrf
                            <input type="hidden" name="dimension_id" value="{{ $dim->id }}">
                            <div class="fila-form"><div><label>Código</label><input type="text" name="codigo" required placeholder="p. ej. {{ $dim->items->last()?->codigo }}X"></div></div>
                            <div class="campo"><label>Afirmación</label><textarea name="enunciado" rows="2" required></textarea></div>
                            <label class="check"><input type="checkbox" name="sensible" value="1"> Dato sensible (respuesta facultativa)</label>
                            <label class="check"><input type="checkbox" name="invertido" value="1"> Ítem de redacción invertida</label>
                            <button class="mini">Agregar</button>
                        </form>
                    </details>
                    @endif
                </div>
            @endforeach
            @if($editar)
            <details class="editor"><summary>+ Agregar dimensión a la sección {{ $sec->codigo }}</summary>
                <form method="post" action="{{ route('dimensiones.crear') }}">@csrf
                    <input type="hidden" name="seccion_id" value="{{ $sec->id }}">
                    <div class="fila-form">
                        <div><label>Código</label><input type="text" name="codigo" required></div>
                        <div><label>Nombre</label><input type="text" name="nombre" required></div>
                        <div><label>Constructo (opcional)</label><input type="text" name="constructo"></div>
                    </div>
                    <button class="mini" style="margin-top:.5rem">Agregar</button>
                </form>
            </details>
            @endif
        </div>
    @endforeach
    </div>
    @if($editar)
    <details class="editor"><summary>+ Agregar sección</summary>
        <form method="post" action="{{ route('secciones.crear') }}">@csrf
            <div class="fila-form">
                <div><label>Código</label><input type="text" name="codigo" required></div>
                <div><label>Nombre</label><input type="text" name="nombre" required></div>
                <div><label>Variable que mide</label><input type="text" name="variable"></div>
            </div>
            <button class="mini" style="margin-top:.5rem">Agregar</button>
        </form>
    </details>
    @endif
</div>
@endsection
