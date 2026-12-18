@extends('layouts.app')
@section('miga')<a href="{{ route('validacion') }}">Método de validación</a> › Valoraciones@endsection
@section('titulo', $juez->nombre)
@section('subtitulo', etiquetaEstado($juez->tipo).' · '.$juez->formacion.' · '.$juez->institucion)
@php($editar = auth()->user()->puedeEditar())
@section('contenido')
<div class="tarjeta"><b>Constancia firmada:</b> @include('validacion._constancias', ['j' => $juez])</div>
<div class="alerta info">Escala: @foreach(\App\Services\Aiken::ETIQUETAS as $v => $e)<b>{{ $v }}</b> = {{ $e }}@if(!$loop->last) · @endif @endforeach. Digite las calificaciones tal como aparecen en la constancia del juez; deje en blanco lo que no valoró.</div>
<form method="post" action="{{ route('validacion.guardar', $juez) }}" class="tarjeta">
    @csrf
    <table>
        <thead><tr><th>Dimensión</th>@foreach(\App\Services\Aiken::CRITERIOS as $etq)<th class="c" style="width:120px">{{ $etq }}</th>@endforeach<th>Observación</th></tr></thead>
        <tbody>
        @foreach($ins->secciones as $sec)
            <tr><td colspan="5" style="background:#f1f6f5"><b>{{ $sec->codigo }}. {{ $sec->nombre }}</b></td></tr>
            @foreach($sec->dimensiones as $dim)
                @php($v = $vals->get($dim->id))
                <tr>
                    <td><b>{{ $dim->codigo }}</b> {{ $dim->nombre }}</td>
                    @foreach(\App\Services\Aiken::CRITERIOS as $c => $etq)
                        <td class="c"><select name="v[{{ $dim->id }}][{{ $c }}]" @disabled(! $editar) aria-label="{{ $etq }} {{ $dim->codigo }}">
                            <option value="">—</option>
                            @foreach(\App\Services\Aiken::ETIQUETAS as $n => $e)<option value="{{ $n }}" @selected(($v?->$c) == $n)>{{ $n }}</option>@endforeach
                        </select></td>
                    @endforeach
                    <td><input type="text" name="v[{{ $dim->id }}][observacion]" value="{{ $v?->observacion }}" @disabled(! $editar)></td>
                </tr>
            @endforeach
        @endforeach
        </tbody>
    </table>
    @if($editar)<div class="acciones" style="margin-top:1rem"><button>Guardar valoraciones</button><a class="boton sec" href="{{ route('validacion') }}">Cancelar</a></div>@endif
</form>
@endsection
