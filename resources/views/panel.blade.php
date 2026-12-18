@extends('layouts.app')
@section('titulo', 'Panel general')
@section('subtitulo', 'Instrumento, método de validación, procedimiento de aplicación y componente cualitativo')
@section('contenido')
@include('partials.alerta_dictamen')
@if(auth()->user()->esAdmin())
    @php $ultResp = \App\Services\Respaldo::lista()[0] ?? null; @endphp
    @if(! $ultResp || time() - $ultResp['fecha'] > 26 * 3600)
        <div class="alerta aviso">🛟 {{ $ultResp ? 'El último respaldo es del '.date('d/m/Y H:i', $ultResp['fecha']).'.' : 'Todavía no hay copias de seguridad.' }} <a href="{{ route('respaldos') }}">Crear un respaldo ahora →</a></div>
    @endif
@endif
@if(! $ins)
    <div class="alerta aviso">No hay instrumento cargado. Ejecute <code>php artisan db:seed</code>.</div>
@else
@php
    $validos = $conteo['valido'] ?? 0; $total = $conteo->sum();
    $alfas = collect($psico['dims'])->pluck('alfa')->filter(fn($a) => $a !== null);
@endphp
<div class="rejilla r4" style="margin-bottom:1.1rem">
    <div class="kpi"><div class="e">Estructura del instrumento</div><div class="v">{{ $items }} ítems</div><div class="d">{{ $dimensiones }} dimensiones · escala Likert 1–5 · <span class="etq {{ $ins->estado }}">{{ etiquetaEstado($ins->estado) }}</span></div></div>
    <div class="kpi"><div class="e">V de Aiken global</div><div class="v">{{ num($aiken['global']) }}</div><div class="d">{{ $aiken['jueces'] }} juez(es) con valoraciones digitadas</div></div>
    <div class="kpi"><div class="e">Muestra principal (válidos)</div><div class="v">{{ number_format($validos, 0, ',', '.') }}</div><div class="d">de {{ number_format($total, 0, ',', '.') }} registros · contraste {{ $conteo['contraste'] ?? 0 }} · pendientes {{ $conteo['pendiente'] ?? 0 }}</div></div>
    <div class="kpi"><div class="e">Alfa de Cronbach (rango por dimensión)</div><div class="v">{{ $alfas->isEmpty() ? '—' : num($alfas->min()).'–'.num($alfas->max()) }}</div><div class="d">sobre la muestra válida (n = {{ $psico['n'] }})</div></div>
</div>

<div class="rejilla r2">
    <div class="tarjeta">
        <div class="titulo"><h2>Media por dimensión (muestra válida)</h2><a class="boton sec mini" href="{{ route('analisis') }}">Ver análisis completo</a></div>
        @if($psico['n'] === 0)
            <p class="suave">Aún no hay respuestas válidas. Importe la base seudonimizada en <a href="{{ route('aplicaciones') }}">Procedimiento de aplicación</a> o abra una aplicación.</p>
        @else
        <div class="barras">
            @foreach($psico['dims'] as $d)
                <div class="fila">
                    <span class="nombre" title="{{ $d['nombre'] }}"><b>{{ $d['codigo'] }}</b> {{ $d['nombre'] }}</span>
                    <span class="pista"><span class="relleno" style="width: {{ $d['media'] ? ($d['media'] - 1) / 4 * 100 : 0 }}%"></span></span>
                    <span class="n">{{ num($d['media']) }}</span>
                </div>
            @endforeach
        </div>
        <p class="ayuda">Escala de 1 a 5. La barra parte de 1 (totalmente en desacuerdo).</p>
        @endif
    </div>
    <div>
        <div class="tarjeta">
            <div class="titulo"><h2>Aplicaciones</h2><a class="boton sec mini" href="{{ route('aplicaciones') }}">Gestionar</a></div>
            <table>
                <thead><tr><th>Aplicación</th><th>Estado</th><th>Periodo</th></tr></thead>
                <tbody>
                @forelse($aplicaciones as $a)
                    <tr><td><a href="{{ route('aplicaciones.show', $a) }}">{{ $a->nombre }}</a></td><td><span class="etq {{ $a->estado }}">{{ etiquetaEstado($a->estado) }}</span></td>
                        <td>{{ $a->fecha_inicio?->format('d/m/Y') ?? '—' }} – {{ $a->fecha_fin?->format('d/m/Y') ?? '—' }}</td></tr>
                @empty <tr><td colspan="3" class="suave">Sin aplicaciones.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="tarjeta">
            <div class="titulo"><h2>Componente cualitativo</h2><a class="boton sec mini" href="{{ route('campo') }}">Trabajo de campo</a></div>
            <p>{{ $guias->count() }} guías: @foreach($guias as $g)<a href="{{ route('guias.show', $g) }}">{{ $g->codigo }}</a> ({{ $g->categorias_count }} categorías)@if(!$loop->last), @endif @endforeach</p>
            <p>Registros de campo: <b>{{ $registros->where('estado', 'conservado')->sum('n') }}</b> conservados
               ({{ $registros->where('estado', 'conservado')->where('evidencia', true)->sum('n') }} usados como evidencia) ·
               <b>{{ $registros->where('estado', 'no_recuperable')->sum('n') }}</b> no recuperables.</p>
        </div>
    </div>
</div>
@endif
@endsection
