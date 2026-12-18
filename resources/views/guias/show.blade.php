@extends('layouts.app')
@section('miga')<a href="{{ route('guias') }}">Guías cualitativas</a> › {{ $guia->codigo }}@endsection
@section('titulo', $guia->nombre)
@section('subtitulo', $guia->tecnica.' · '.$guia->tiempo_estimado)
@php($editar = auth()->user()->puedeEditar())
@section('contenido')
<div class="acciones" style="margin:-.4rem 0 1rem"><a class="boton sec" href="{{ route('guias.imprimir', $guia) }}" target="_blank">Versión para imprimir</a></div>
<div class="rejilla r2">
    <div class="tarjeta">
        <dl class="ficha" style="margin:0">
            <dt>Perfil de participantes</dt><dd>{{ $guia->perfil }}</dd>
            <dt>Objetivo</dt><dd>{{ $guia->objetivo }}</dd>
            <dt>Tiempo estimado</dt><dd>{{ $guia->tiempo_estimado }}</dd>
            <dt>Consideraciones éticas</dt><dd>{{ $guia->consideraciones_eticas }}</dd>
        </dl>
        @if($editar)<details class="editor"><summary>Editar ficha de la guía</summary>@include('guias._form', ['g' => $guia])
            <form method="post" action="{{ route('guias.eliminar', $guia) }}" data-confirmar="¿Eliminar la guía {{ $guia->codigo }} con sus categorías y preguntas?">@csrf @method('DELETE')<button class="enlace peligro">Eliminar guía</button></form>
        </details>@endif
    </div>
    <div class="tarjeta">
        <h2>Registros de campo orientados por esta guía</h2>
        @forelse($guia->registros as $reg)
            <p><a href="{{ route('campo.show', $reg) }}"><b>{{ $reg->codigo }}</b></a> · {{ $reg->nombreVisible() }} · {{ $reg->tecnica }} · {{ $reg->fecha?->format('d/m/Y') ?? $reg->fecha_texto }}</p>
        @empty <p class="suave">Ninguno.</p>
        @endforelse
    </div>
</div>
<div class="tarjeta">
    <h2>Categorías analíticas y preguntas</h2>
    @foreach($guia->categorias as $cat)
        <div class="guia-cat">
            <div class="titulo"><h3>{{ $cat->orden }}. {{ $cat->nombre }}</h3>
                @if($editar)
                <details class="editor"><summary>Editar categoría</summary>
                    <form method="post" action="{{ route('categorias.actualizar', [$guia, $cat]) }}">@csrf @method('PUT')
                        <div class="fila-form"><div><label>Nombre</label><input type="text" name="nombre" value="{{ $cat->nombre }}" required></div><div><label>Orden</label><input type="number" name="orden" value="{{ $cat->orden }}"></div></div>
                        <button class="mini" style="margin-top:.4rem">Guardar</button>
                    </form>
                    <form method="post" action="{{ route('categorias.eliminar', $cat) }}" data-confirmar="¿Eliminar la categoría y sus preguntas?">@csrf @method('DELETE')<button class="enlace peligro">Eliminar categoría</button></form>
                </details>
                @endif
            </div>
            <b>Preguntas</b>
            <ol>@foreach($cat->preguntas->where('tipo', 'principal') as $p)<li>{{ $p->texto }} @if($editar)@include('guias._pregunta', ['p' => $p])@endif</li>@endforeach</ol>
            <b class="repregunta">Repreguntas</b>
            <ol class="repregunta">@foreach($cat->preguntas->where('tipo', 'repregunta') as $p)<li>{{ $p->texto }} @if($editar)@include('guias._pregunta', ['p' => $p])@endif</li>@endforeach</ol>
            @if($editar)
            <details class="editor"><summary>+ Agregar pregunta</summary>
                <form method="post" action="{{ route('preguntas.crear', $cat) }}">@csrf
                    <div class="fila-form"><div><label>Tipo</label><select name="tipo"><option value="principal">Pregunta</option><option value="repregunta">Repregunta</option></select></div></div>
                    <div class="campo"><label>Texto</label><textarea name="texto" rows="2" required></textarea></div>
                    <button class="mini">Agregar</button>
                </form>
            </details>
            @endif
        </div>
    @endforeach
    @if($editar)
    <details class="editor"><summary>+ Agregar categoría</summary>
        <form method="post" action="{{ route('categorias.crear', $guia) }}">@csrf
            <div class="fila-form"><div><label>Nombre</label><input type="text" name="nombre" required></div><div><button class="mini">Agregar</button></div></div>
        </form>
    </details>
    @endif
</div>
@endsection
