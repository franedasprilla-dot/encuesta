@extends('layouts.app')
@section('titulo', 'Procedimiento de aplicación')
@section('subtitulo', 'Cortes de recolección del cuestionario: enlace público, consentimiento, criterios de inclusión y base seudonimizada')
@section('contenido')
@include('partials.alerta_dictamen')
<div class="tarjeta">
    <table>
        <thead><tr><th>Aplicación</th><th>Modalidad / canales</th><th>Periodo</th><th class="c">Edad</th><th class="n">Registros</th><th class="n">Válidos</th><th class="n">Pendientes</th><th>Estado</th></tr></thead>
        <tbody>
        @forelse($apps as $a)
            <tr>
                <td><a href="{{ route('aplicaciones.show', $a) }}"><b>{{ $a->nombre }}</b></a></td>
                <td>{{ ucfirst($a->modalidad) }}<br><small>{{ $a->canales }}</small></td>
                <td>{{ $a->fecha_inicio?->format('d/m/Y') ?? '—' }} – {{ $a->fecha_fin?->format('d/m/Y') ?? '—' }}</td>
                <td class="c">{{ $a->admite_menores ? 14 : $a->edad_minima }}–{{ $a->edad_maxima }}</td>
                <td class="n">{{ $a->participantes_count }}</td>
                <td class="n">{{ $a->validos_count }}</td>
                <td class="n">{{ $a->pendientes_count }}</td>
                <td><span class="etq {{ $a->estado }}">{{ etiquetaEstado($a->estado) }}</span></td>
            </tr>
        @empty
            <tr><td colspan="8" class="suave">No hay aplicaciones.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@if(auth()->user()->puedeEditar())
<details class="editor tarjeta" @if($errors->any()) open @endif>
    <summary>+ Nueva aplicación</summary>
    @include('aplicaciones._form', ['a' => null])
</details>
@endif
<div class="tarjeta">
    <h2>Cómo funciona el procedimiento</h2>
    <ol>
        <li><b>Preparación:</b> defina periodo, canales, rango de edad y el texto del consentimiento. El contacto del investigador y del Comité es obligatorio para abrir.</li>
        <li><b>Difusión:</b> al abrir la aplicación se genera un enlace público para compartir por WhatsApp o correo. Los formatos en papel se digitan desde la aplicación.</li>
        <li><b>Consentimiento:</b> nadie ve el cuestionario sin aceptar el consentimiento. Los menores de 14 años no pueden participar; los de 14 a 17 solo si la aplicación los admite, con asentimiento y datos del representante, y quedan <i>pendientes</i> hasta que el administrador verifique la autorización.</li>
        <li><b>Seudonimización:</b> cada cuestionario recibe un código (EVN-001…). A los adultos no se les pide nombre ni documento. Los datos del representante se guardan cifrados y separados, y solo los ve el administrador.</li>
        <li><b>Depuración:</b> el estado de cada registro (válido, contraste, pendiente, excluido) aplica los criterios de inclusión; solo los válidos entran al análisis principal.</li>
    </ol>
</div>
@endsection
