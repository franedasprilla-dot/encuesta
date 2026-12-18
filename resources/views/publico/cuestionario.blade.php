@extends('layouts.publico')
@section('titulo', $ins->nombre)
@section('contenido')
<header>
    <h1>{{ $ins->nombre }}</h1>
    <div class="pasos"><span>1. Consentimiento</span><span class="activo">2. Cuestionario</span><span>3. Fin</span></div>
</header>
@include('partials.mensajes')
<div class="tarjeta">
    @foreach(preg_split('/\R+/', trim($ins->instrucciones)) as $l)<p>{{ $l }}</p>@endforeach
    <div class="escala-guia">@foreach($ins->escala as $op)<div><b>{{ $op->valor }}</b>{{ $op->etiqueta }}</div>@endforeach</div>
</div>
<form method="post" action="{{ route('encuesta.guardar', $app->token) }}" data-cuestionario data-sensibles="{{ $p->acepta_datos_sensibles ? 1 : 0 }}">
    @csrf
    <div class="progreso"><div class="pista"><div class="relleno"></div></div><small></small></div>
    @if($p->acepta_datos_sensibles)
        @include('partials.likert', ['ins' => $ins])
    @else
        {{-- Sin autorización de datos sensibles: esas afirmaciones no se muestran --}}
        @php($ins->secciones->each(fn($s) => $s->dimensiones->each(fn($d) => $d->setRelation('items', $d->items->where('sensible', false)))))
        @include('partials.likert', ['ins' => $ins])
    @endif
    <button style="width:100%;justify-content:center;padding:.8rem">Enviar mis respuestas</button>
</form>
@endsection
