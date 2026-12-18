@extends('layouts.app')
@section('titulo', 'Método de validación')
@section('subtitulo', 'Validez de contenido (revisión docente y juicio de expertos con V de Aiken), pilotaje y evaluación psicométrica')
@php($editar = auth()->user()->puedeEditar())
@section('contenido')

<div class="tarjeta">
    <h2>Fases del proceso de validación</h2>
    <table>
        <thead><tr><th style="width:40px">Fase</th><th>Descripción</th><th style="width:170px">Periodo</th><th style="width:110px">Estado</th></tr></thead>
        <tbody>
        @foreach($fases as $f)
            <tr>
                <td class="c"><b>{{ $f->numero }}</b></td>
                <td><b>{{ $f->titulo }}</b><br><span class="suave">{{ $f->descripcion }}</span>
                    @if($editar)
                    <details class="editor"><summary>Editar fase</summary>
                        <form method="post" action="{{ route('fases.actualizar', $f) }}">@csrf @method('PUT')
                            <div class="campo"><label>Título</label><input type="text" name="titulo" value="{{ $f->titulo }}" required></div>
                            <div class="campo"><label>Descripción</label><textarea name="descripcion" rows="3">{{ $f->descripcion }}</textarea></div>
                            <div class="fila-form">
                                <div><label>Inicio</label><input type="date" name="fecha_inicio" value="{{ $f->fecha_inicio?->format('Y-m-d') }}"></div>
                                <div><label>Fin</label><input type="date" name="fecha_fin" value="{{ $f->fecha_fin?->format('Y-m-d') }}"></div>
                                <div><label>Estado</label><select name="estado">@foreach(['pendiente','en_curso','completada'] as $e)<option value="{{ $e }}" @selected($f->estado === $e)>{{ etiquetaEstado($e) }}</option>@endforeach</select></div>
                                <div><button class="mini">Guardar</button></div>
                            </div>
                        </form>
                    </details>
                    @endif
                </td>
                <td>{{ $f->fecha_inicio?->format('d/m/Y') ?? '—' }} – {{ $f->fecha_fin?->format('d/m/Y') ?? '—' }}</td>
                <td><span class="etq {{ $f->estado }}">{{ etiquetaEstado($f->estado) }}</span></td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>

<div class="tarjeta" id="soportes-fases">
    <div class="titulo"><h2>Soportes de las fases</h2><span class="suave">Fichas, actas, autorizaciones y fotografías de cada fase</span></div>
    @foreach($fases as $f)
        <details class="editor" @if($f->evidencias->isNotEmpty()) open @endif style="margin-bottom:.6rem">
            <summary><b>Fase {{ $f->numero }}.</b> {{ $f->titulo }} <span class="suave">({{ $f->evidencias->count() }} soporte(s))</span></summary>
            @include('partials.evidencias', ['evidencias' => $f->evidencias, 'destino' => ['fase_id' => $f->id]])
        </details>
    @endforeach
</div>

<div class="tarjeta">
    <div class="titulo">
        <h2>Coeficiente V de Aiken por dimensión y criterio</h2>
        <span class="suave">Escala de los jueces: 1 (no cumple) a 4 (cumple alto) · V = S / [n (c − 1)]</span>
    </div>
    @if($aiken['jueces'] === 0)
        <div class="alerta aviso">Aún no hay valoraciones de jueces expertos digitadas. Use «Digitar valoraciones» en cada juez (abajo) para registrar las calificaciones de sus constancias; la tabla se calcula sola.</div>
    @endif
    <div class="rejilla r4" style="margin-bottom:.8rem">
        @foreach(\App\Services\Aiken::CRITERIOS as $c => $etq)
            <div class="kpi"><div class="e">{{ $etq }}</div><div class="v">{{ num($aiken['por_criterio'][$c]) }}</div></div>
        @endforeach
        <div class="kpi"><div class="e">Global</div><div class="v">{{ num($aiken['global']) }}</div><div class="d"><span class="etq {{ \App\Services\Aiken::nivel($aiken['global']) }}">{{ ['bueno'=>'Válido (≥ 0,80)','revisar'=>'Revisar','bajo'=>'Deficiente','sin-dato'=>'Sin datos'][\App\Services\Aiken::nivel($aiken['global'])] }}</span></div></div>
    </div>
    <div class="tabla-scroll">
    <table>
        <thead><tr><th>Dimensión</th><th class="c">Jueces</th>@foreach(\App\Services\Aiken::CRITERIOS as $etq)<th class="c">{{ $etq }}<br><span style="text-transform:none;font-weight:400">V [IC 95 %]</span></th>@endforeach<th class="c">Media</th></tr></thead>
        <tbody>
        @foreach($aiken['filas'] as $f)
            <tr>
                <td><b>{{ $f['dimension']->codigo }}</b> {{ $f['dimension']->nombre }}</td>
                <td class="c">{{ $f['n'] }}</td>
                @foreach(\App\Services\Aiken::CRITERIOS as $c => $etq)
                    @php($cel = $f['criterios'][$c])
                    <td class="c"><span class="etq {{ \App\Services\Aiken::nivel($cel['v']) }}">{{ num($cel['v']) }}</span>
                        @if($cel['ic'])<br><small>[{{ num($cel['ic'][0]) }}; {{ num($cel['ic'][1]) }}]</small>@endif</td>
                @endforeach
                <td class="c"><b>{{ num($f['media']) }}</b></td>
            </tr>
        @endforeach
        </tbody>
    </table>
    </div>
    <p class="ayuda">Criterio usual: V ≥ 0,80 válido; 0,70–0,79 revisar; &lt; 0,70 deficiente. Con dos jueces y escala 1–4, los valores posibles son 0, 0,17, 0,33, 0,50, 0,67, 0,83 y 1; el intervalo de confianza (Penfield y Giacobbi, 2004) es amplio con tan pocos jueces.</p>
</div>

<div class="rejilla r2">
    <div class="tarjeta">
        <h2>Jueces expertos ({{ $jueces->count() }})</h2>
        <table>
            <thead><tr><th>Juez</th><th>Concepto</th><th class="c">Dimensiones valoradas</th><th></th></tr></thead>
            <tbody>
            @foreach($jueces as $j)
                <tr>
                    <td><b>{{ $j->nombre }}</b><br><small>{{ $j->formacion }} · {{ $j->institucion }}</small>
                        @if($j->observaciones)<br><small class="suave">{{ $j->observaciones }}</small>@endif
                        <div style="margin-top:.3rem">@include('validacion._constancias', ['j' => $j])</div></td>
                    <td>{{ $j->concepto ?? '—' }}<br><small>{{ $j->fecha_valoracion?->format('d/m/Y') }}</small></td>
                    <td class="c">{{ $j->valoraciones_count }} / {{ $totalDimensiones }}</td>
                    <td>
                        <a class="boton mini {{ $j->valoraciones_count ? 'sec' : '' }}" href="{{ route('validacion.valoraciones', $j) }}">{{ $editar ? 'Digitar valoraciones' : 'Ver valoraciones' }}</a>
                        @if($editar)@include('validacion._form_juez', ['j' => $j])@endif
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
        @if($editar)@include('validacion._form_juez', ['j' => null, 'tipo' => 'juez_experto'])@endif
    </div>
    <div class="tarjeta">
        <h2>Docentes revisores ({{ $docentes->count() }})</h2>
        <p class="suave">Revisaron la versión preliminar (claridad, pertinencia, coherencia y adecuación al contexto) antes de la difusión.</p>
        <table>
            <thead><tr><th>Docente</th><th class="c">Constancia</th><th></th></tr></thead>
            <tbody>
            @foreach($docentes as $j)
                <tr>
                    <td><b>{{ $j->nombre }}</b><br><small>{{ $j->formacion }} · {{ $j->institucion }}</small>
                        <div style="margin-top:.3rem">@include('validacion._constancias', ['j' => $j])</div></td>
                    <td class="c">{!! $j->constancia_firmada ? '<span class="etq valido">Firmada</span>' : '<span class="etq pendiente">Pendiente</span>' !!}</td>
                    <td>@if($editar)@include('validacion._form_juez', ['j' => $j])@endif</td>
                </tr>
            @endforeach
            </tbody>
        </table>
        @if($editar)@include('validacion._form_juez', ['j' => null, 'tipo' => 'docente_revisor'])@endif
    </div>
</div>
@endsection
