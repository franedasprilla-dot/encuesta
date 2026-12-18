@extends('layouts.publico')
@section('titulo', $ins->nombre)
@section('contenido')
<header>
    <h1>{{ $ins->nombre }}</h1>
    <div class="pasos"><span class="activo">1. Consentimiento</span><span>2. Cuestionario</span><span>3. Fin</span></div>
</header>
@if(! $abierta)
    <div class="tarjeta"><h2>El cuestionario no está disponible</h2><p>Esta aplicación no está abierta en este momento. Gracias por tu interés.</p></div>
@else
@include('partials.mensajes')
<div class="tarjeta">
    <h2>{{ $ins->titulo_instrucciones }}</h2>
    @foreach(preg_split('/\R+/', trim($ins->instrucciones)) as $l)<p>{{ $l }}</p>@endforeach
    <h3>{{ $ins->titulo_escala }}</h3>
    <div class="escala-guia">@foreach($ins->escala as $op)<div><b>{{ $op->valor }}</b>{{ $op->etiqueta }}</div>@endforeach</div>
</div>
<form class="tarjeta" method="post" action="{{ route('encuesta.consentir', $app->token) }}">
    @csrf
    <h2>Consentimiento informado</h2>
    <div class="consentimiento-texto">{{ $app->consentimiento }}</div>
    @if($app->contacto)<p style="margin-top:.6rem"><b>Contacto:</b> {{ $app->contacto }}</p>@endif

    <div class="campo" style="max-width:220px;margin-top:1rem">
        <label for="edad">¿Cuántos años tienes?</label>
        <input type="number" id="edad" name="edad" min="5" max="99" value="{{ old('edad') }}" required
               data-edad-menor data-min="{{ $app->edad_minima }}" data-max="{{ $app->edad_maxima }}" data-admite="{{ $app->admite_menores ? 1 : 0 }}">
    </div>
    <div id="aviso-edad" class="alerta aviso" hidden></div>

    @if($app->admite_menores)
    <div id="bloque-menor" hidden class="alerta info">
        <b>Eres menor de edad.</b> Necesitamos la autorización de tu madre, padre o representante legal. El investigador la verificará antes de usar tus respuestas; sus datos se guardan cifrados y no se publican.
        <div class="fila-form" style="margin-top:.6rem">
            <div><label>Nombre del representante</label><input type="text" name="representante_nombre" value="{{ old('representante_nombre') }}"></div>
            <div><label>Documento del representante</label><input type="text" name="representante_documento" value="{{ old('representante_documento') }}"></div>
            <div><label>Teléfono o correo del representante</label><input type="text" name="representante_contacto" value="{{ old('representante_contacto') }}"></div>
        </div>
        <label class="check" style="margin-top:.5rem"><input type="checkbox" name="asentimiento" value="1"> Quiero participar y entiendo que puedo retirarme cuando quiera (asentimiento).</label>
    </div>
    @endif

    <label class="check"><input type="checkbox" name="consiente" value="1" required> He leído la información y acepto participar de forma voluntaria.</label>
    <label class="check"><input type="checkbox" name="acepta_sensibles" value="1" @checked(old('acepta_sensibles'))> Acepto responder las afirmaciones sobre identidad y raíces afrodescendientes (datos sensibles). <span class="ayuda">Es opcional: si no lo marcas, esas afirmaciones no se te preguntan.</span></label>
    <button style="margin-top:.8rem">Continuar al cuestionario</button>
</form>
@endif
@endsection
