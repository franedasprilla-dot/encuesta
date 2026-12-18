@extends('layouts.app')
@section('titulo', 'Análisis psicométrico')
@section('subtitulo', 'Confiabilidad interna, descriptivos por ítem y dimensión, correlaciones y comparación por grupo de edad')
@php($colores = ['var(--l1)', 'var(--l2)', 'var(--l3)', 'var(--l4)', 'var(--l5)'])
@section('contenido')
<form class="tarjeta fila-form" method="get">
    <div><label>Aplicación</label><select name="aplicacion"><option value="">Todas</option>@foreach($apps as $a)<option value="{{ $a->id }}" @selected($aplicacionId == $a->id)>{{ $a->nombre }}</option>@endforeach</select></div>
    <div><label>Registros incluidos <a class="ayuda" href="{{ route('participantes') }}#estados">(¿qué significa cada estado?)</a></label>
        <div class="acciones">@foreach(['valido','contraste','pendiente'] as $e)<label class="check" style="margin:0"><input type="checkbox" name="estados[]" value="{{ $e }}" @checked(in_array($e, $estados))> {{ etiquetaEstado($e) }}</label>@endforeach</div></div>
    <div><button>Calcular</button></div>
    <div class="suave" style="text-align:right"><b style="font-size:1.4rem;color:var(--primario)">n = {{ number_format($n, 0, ',', '.') }}</b><br>participantes con respuestas</div>
</form>

@if($n === 0)
    <div class="alerta aviso">No hay respuestas con estos filtros.</div>
@else
<div class="tarjeta">
    <h2>Confiabilidad y descriptivos por dimensión</h2>
    <table>
        <thead><tr><th>Dimensión</th><th class="n">Ítems</th><th class="n">n</th><th class="n">Media</th><th class="n">DE</th><th style="width:28%">Media (1–5)</th><th class="n">α de Cronbach</th><th>Interpretación</th></tr></thead>
        <tbody>
        @foreach($dims as $d)
            @php($nivel = \App\Services\Psicometria::nivelAlfa($d['alfa']))
            <tr>
                <td><b>{{ $d['codigo'] }}</b> {{ $d['nombre'] }}</td>
                <td class="n">{{ $d['k'] }}</td><td class="n">{{ $d['n'] }}</td>
                <td class="n">{{ num($d['media']) }}</td><td class="n">{{ num($d['de']) }}</td>
                <td><div class="barras"><span class="pista" style="display:block"><span class="relleno" style="display:block;width:{{ $d['media'] ? ($d['media'] - $rango[0]) / ($rango[1] - $rango[0]) * 100 : 0 }}%"></span></span></div></td>
                <td class="n"><b>{{ num($d['alfa'], 3) }}</b></td>
                <td><span class="etq {{ $nivel }}">{{ ucfirst(str_replace('-', ' ', $nivel)) }}</span></td>
            </tr>
        @endforeach
        </tbody>
    </table>
    <p class="ayuda">α se calcula con los casos completos de cada dimensión. Criterio de George y Mallery: ≥ 0,9 excelente; ≥ 0,8 bueno; ≥ 0,7 aceptable; ≥ 0,6 cuestionable. Las dimensiones de 2 ítems tienden a dar α más bajos. El omega de McDonald y el análisis factorial confirmatorio se reportan en los apéndices estadísticos de la tesis.</p>
</div>

<div class="tarjeta">
    <div class="titulo"><h2>Análisis de ítems</h2><input type="text" placeholder="Buscar ítem…" data-filtrar="#tabla-items-a" style="max-width:240px"></div>
    <div class="leyenda">@foreach($ins->escala as $i => $op)<span><i style="background: {{ $colores[$i] ?? '#999' }}"></i>{{ $op->valor }} {{ $op->etiqueta }}</span>@endforeach</div>
    <div class="tabla-scroll">
    <table id="tabla-items-a">
        <thead><tr><th>Ítem</th><th>Afirmación</th><th class="n">n</th><th class="n">Media</th><th class="n">DE</th><th>Distribución de respuestas</th><th class="n">% acuerdo (4–5)</th><th class="n">r ítem-total corregida</th></tr></thead>
        <tbody>
        @foreach($items as $iid => $it)
            @php($rit = $dims[$it['dimension_id']]['item_total'][$iid] ?? null)
            <tr>
                <td><b>{{ $it['codigo'] }}</b></td>
                <td style="max-width:380px">{{ $it['enunciado'] }}</td>
                <td class="n">{{ $it['n'] }}</td>
                <td class="n">{{ num($it['media']) }}</td>
                <td class="n">{{ num($it['de']) }}</td>
                <td><div class="likert-barra" title="{{ collect($it['distribucion'])->map(fn($c, $v) => "$v: $c")->implode(' · ') }}">
                    @foreach($it['distribucion'] as $v => $c)<span style="width: {{ $it['n'] ? $c / $it['n'] * 100 : 0 }}%; background: {{ $colores[$v - $rango[0]] ?? '#999' }}"></span>@endforeach
                </div></td>
                <td class="n">{{ pct($it['acuerdo']) }}</td>
                <td class="n"><span class="{{ $rit !== null && $rit < 0.30 ? 'etq revisar' : '' }}">{{ num($rit) }}</span></td>
            </tr>
        @endforeach
        </tbody>
    </table>
    </div>
    <p class="ayuda">r ítem-total corregida: correlación del ítem con la suma de los demás ítems de su dimensión. Valores &lt; 0,30 se marcan para revisión.</p>
</div>

<div class="tarjeta">
    <h2>Correlaciones de Pearson entre dimensiones</h2>
    <div class="tabla-scroll">
    <table class="mapa">
        <thead><tr><th></th>@foreach($dims as $d)<th title="{{ $d['nombre'] }}">{{ $d['codigo'] }}</th>@endforeach</tr></thead>
        <tbody>
        @foreach($dims as $a => $da)
            <tr><th style="text-align:left" title="{{ $da['nombre'] }}">{{ $da['codigo'] }}</th>
            @foreach($dims as $b => $db)
                @php($r = $corr[$a][$b] ?? null)
                <td style="background: {{ $r === null ? '#fff' : 'rgba(14,92,99,'.number_format(max(0, $r) * 0.85, 2, '.', '').')' }}; color: {{ $r !== null && $r > 0.55 ? '#fff' : 'inherit' }}">{{ $a === $b ? '—' : num($r) }}</td>
            @endforeach</tr>
        @endforeach
        </tbody>
    </table>
    </div>
    <p class="ayuda">Puntuación de dimensión = media de sus ítems. Asociación, no causalidad (diseño no experimental y transversal).</p>
</div>

<div class="tarjeta">
    <h2>Media por dimensión y grupo de edad</h2>
    <div class="tabla-scroll">
    <table>
        <thead><tr><th>Dimensión</th>@foreach($grupos as $g => $_)<th class="n">{{ $g }}<br><span style="text-transform:none;font-weight:400">n = {{ collect($grupos[$g])->max('n') }}</span></th>@endforeach</tr></thead>
        <tbody>
        @foreach($dims as $did => $d)
            <tr><td><b>{{ $d['codigo'] }}</b> {{ $d['nombre'] }}</td>@foreach($grupos as $g => $porDim)<td class="n">{{ num($porDim[$did]['media'] ?? null) }}</td>@endforeach</tr>
        @endforeach
        </tbody>
    </table>
    </div>
</div>
@endif
@endsection
