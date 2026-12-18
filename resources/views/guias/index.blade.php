@extends('layouts.app')
@section('titulo', 'Guías cualitativas')
@section('subtitulo', 'Guías de grupo focal: perfil, objetivo, categorías analíticas, preguntas y repreguntas')
@section('contenido')
<div class="alerta info">Las tres guías se diseñaron para grupos focales; por la disponibilidad de los participantes, el trabajo de campo se realizó de forma individual y por etapas, mediante entrevistas semiestructuradas y diálogos.</div>
<div class="rejilla r3">
@foreach($guias as $g)
    <div class="tarjeta">
        <small class="suave">{{ $g->codigo }} · {{ $g->tecnica }}</small>
        <h2><a href="{{ route('guias.show', $g) }}" style="text-decoration:none">{{ $g->nombre }}</a></h2>
        <p>{{ \Illuminate\Support\Str::limit($g->objetivo, 190) }}</p>
        <p class="suave">{{ $g->categorias->count() }} categorías · {{ $g->categorias->sum(fn($c) => $c->preguntas->where('tipo','principal')->count()) }} preguntas · {{ $g->categorias->sum(fn($c) => $c->preguntas->where('tipo','repregunta')->count()) }} repreguntas · {{ $g->tiempo_estimado }}</p>
        <p class="suave">Registros de campo asociados: {{ $g->registros_count }}</p>
        <div class="acciones"><a class="boton mini" href="{{ route('guias.show', $g) }}">Abrir</a><a class="boton sec mini" href="{{ route('guias.imprimir', $g) }}" target="_blank">Imprimir</a></div>
    </div>
@endforeach
</div>
@if(auth()->user()->puedeEditar())
<details class="editor tarjeta"><summary>+ Nueva guía</summary>@include('guias._form', ['g' => null])</details>
@endif
@endsection
