@extends('layouts.app')
@section('miga')<a href="{{ route('aplicaciones.show', $aplicacion) }}">{{ $aplicacion->nombre }}</a> ›@endsection
@section('titulo', 'Digitar formato en papel')
@section('subtitulo', 'Cada formato recibe un código nuevo. No digite nombres ni documentos en este formulario.')
@section('contenido')
<form method="post" action="{{ route('participantes.digitar', $aplicacion) }}" data-cuestionario>
    @csrf
    <div class="tarjeta">
        <div class="fila-form">
            <div><label>Edad del encuestado</label><input type="number" name="edad" min="5" max="99" value="{{ old('edad') }}" required></div>
            <div><label class="check"><input type="checkbox" name="consentimiento_verificado" value="1" required> El formato tiene el consentimiento informado firmado</label></div>
            <div><label class="check"><input type="checkbox" name="acepta_sensibles" value="1" @checked(old('acepta_sensibles', true))> Autorizó responder las afirmaciones sobre datos sensibles</label></div>
        </div>
        <p class="ayuda">Si el encuestado tiene entre 14 y 17 años el registro queda «pendiente» hasta que el administrador verifique la autorización del representante.</p>
    </div>
    <div class="progreso"><div class="pista"><div class="relleno"></div></div><small></small></div>
    @include('partials.likert', ['ins' => $ins])
    <div class="acciones"><button>Guardar cuestionario</button><a class="boton sec" href="{{ route('aplicaciones.show', $aplicacion) }}">Volver</a></div>
</form>
@endsection
