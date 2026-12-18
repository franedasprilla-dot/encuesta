@extends('layouts.publico')
@section('titulo', 'Vista previa · '.$ins->nombre)
@section('contenido')
<header>
    <h1>{{ $ins->nombre }}</h1>
    <p class="suave">Vista previa del instrumento tal como lo ve el encuestado · <a href="#" onclick="window.print();return false" class="no-imprimir">Imprimir</a></p>
</header>
<div class="tarjeta">
    <h2>{{ $ins->titulo_instrucciones }}</h2>
    @foreach(preg_split('/\R+/', trim($ins->instrucciones)) as $l)<p>{{ $l }}</p>@endforeach
    <h3>{{ $ins->titulo_escala }}</h3>
    <div class="escala-guia">@foreach($ins->escala as $op)<div><b>{{ $op->valor }}</b>{{ $op->etiqueta }}</div>@endforeach</div>
</div>
<form data-cuestionario onsubmit="return false">
    @include('partials.likert', ['ins' => $ins])
</form>
@endsection
