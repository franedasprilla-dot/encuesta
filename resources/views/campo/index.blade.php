@extends('layouts.app')
@section('titulo', 'Trabajo de campo cualitativo')
@section('subtitulo', 'Inventario de evidencias (código, fecha, técnica, soporte, transcripción y autorización) y codificación temática')
@section('contenido')
<div class="tarjeta">
    <div class="titulo"><h2>Inventario de registros</h2><input type="text" placeholder="Buscar…" data-filtrar="#tabla-campo" style="max-width:240px"></div>
    <div class="tabla-scroll">
    <table id="tabla-campo">
        <thead><tr><th>Código</th><th>Participante y perfil</th><th>Fecha</th><th>Técnica</th><th>Soporte</th><th>Transcripción</th><th>Autorización</th><th class="n">Evid.</th><th class="n">Fragm.</th><th>Estado</th></tr></thead>
        <tbody>
        @foreach($registros as $r)
            <tr>
                <td><a href="{{ route('campo.show', $r) }}"><b>{{ $r->codigo }}</b></a>@if($r->guia)<br><small>{{ $r->guia->codigo }}</small>@endif</td>
                <td>{{ $r->nombreVisible() }}@if($r->nombre_autorizado && $r->perfil)<br><small>{{ $r->perfil }}</small>@endif</td>
                <td>{{ $r->fecha?->format('d/m/Y') ?? $r->fecha_texto ?? '—' }}</td>
                <td>{{ $r->tecnica }}</td>
                <td><small>{{ $r->soporte }}</small></td>
                <td><small>{{ $r->transcripcion }}</small></td>
                <td><small>{{ $r->autorizacion }}</small></td>
                <td class="n">{{ $r->evidencias_count }}</td><td class="n">{{ $r->fragmentos_count }}</td>
                <td><span class="etq {{ $r->estado }}">{{ etiquetaEstado($r->estado) }}</span>@if($r->estado === 'conservado')<br><small>{{ $r->evidencia ? 'Evidencia' : 'Solo contexto' }}</small>@endif</td>
            </tr>
        @endforeach
        </tbody>
    </table>
    </div>
</div>
@if(auth()->user()->puedeEditar())
<details class="editor tarjeta"><summary>+ Nuevo registro de campo</summary>@include('campo._form', ['reg' => null])</details>
@endif

<div class="tarjeta">
    <h2>Matriz de codificación (fragmentos por categoría y registro)</h2>
    @php($conFrag = $registros->where('fragmentos_count', '>', 0))
    @if($matriz->isEmpty() && $emergentes->isEmpty())
        <p class="suave">Aún no hay fragmentos codificados. Abra un registro y agregue fragmentos de su transcripción asignándoles una categoría de la guía o una categoría emergente.</p>
    @else
    <table class="mapa">
        <thead><tr><th style="text-align:left">Categoría</th>@foreach($conFrag as $r)<th>{{ $r->codigo }}</th>@endforeach<th>Total</th></tr></thead>
        <tbody>
        @foreach([['Categorías de las guías', $matriz], ['Categorías emergentes', $emergentes]] as [$titulo, $grupo])
            @if($grupo->isNotEmpty())
            <tr><td colspan="{{ $conFrag->count() + 2 }}" style="text-align:left;background:#f1f6f5"><b>{{ $titulo }}</b></td></tr>
            @foreach($grupo as $cat => $filas)
                <tr><td style="text-align:left">{{ $cat }}</td>
                    @foreach($conFrag as $r)@php($n = $filas->firstWhere('registro_id', $r->id)?->n)<td style="background: {{ $n ? 'rgba(201,123,42,'.min(.15 + $n * .12, .8).')' : '#fff' }}">{{ $n ?: '' }}</td>@endforeach
                    <td><b>{{ $filas->sum('n') }}</b></td></tr>
            @endforeach
            @endif
        @endforeach
        </tbody>
    </table>
    @endif
</div>
@endsection
