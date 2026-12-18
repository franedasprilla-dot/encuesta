@extends('layouts.publico')
@section('titulo', 'Gracias')
@section('contenido')
<header><div class="pasos"><span>1. Consentimiento</span><span>2. Cuestionario</span><span class="activo">3. Fin</span></div></header>
<div class="tarjeta" style="text-align:center">
    <h1>¡Gracias por participar!</h1>
    <p>Tus respuestas quedaron guardadas con este código:</p>
    <div class="codigo-grande">{{ $codigo }}</div>
    <p>Guárdalo: si más adelante quieres retirarte o pedir que se borren tus respuestas, indica este código al investigador.</p>
    @if($app->contacto)<p class="suave">Contacto: {{ $app->contacto }}</p>@endif
</div>
@endsection
