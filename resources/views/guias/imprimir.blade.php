@extends('layouts.publico')
@section('titulo', $guia->codigo.' · '.$guia->nombre)
@section('contenido')
<div class="tarjeta">
    <p class="no-imprimir"><a href="#" onclick="window.print();return false">Imprimir</a> · <a href="{{ route('guias.show', $guia) }}">Volver</a></p>
    <h1>{{ $guia->codigo }}. {{ $guia->nombre }}</h1>
    <dl class="ficha">
        <dt>Perfil de participantes</dt><dd>{{ $guia->perfil }}</dd>
        <dt>Objetivo</dt><dd>{{ $guia->objetivo }}</dd>
        <dt>Técnica</dt><dd>{{ $guia->tecnica }}</dd>
    </dl>
    <h2 style="margin-top:1rem">Categorías analíticas y preguntas</h2>
    @foreach($guia->categorias as $cat)
        <div class="guia-cat">
            <h3>{{ $cat->nombre }}</h3>
            <ol>@foreach($cat->preguntas->where('tipo','principal') as $p)<li>{{ $p->texto }}</li>@endforeach</ol>
            <p style="margin:.2rem 0"><i>Repreguntas</i></p>
            <ol>@foreach($cat->preguntas->where('tipo','repregunta') as $p)<li>{{ $p->texto }}</li>@endforeach</ol>
        </div>
    @endforeach
    <dl class="ficha">
        <dt>Tiempo estimado</dt><dd>{{ $guia->tiempo_estimado }}</dd>
        <dt>Consideraciones éticas</dt><dd>{{ $guia->consideraciones_eticas }}</dd>
    </dl>
</div>
@endsection
