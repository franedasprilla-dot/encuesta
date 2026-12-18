@php($dic = \App\Models\Dictamen::actual())
@if($dic && $dic->condiciones()->whereNotIn('estado', ['cumplida','no_aplica'])->exists())
    @php($pend = $dic->condiciones()->whereNotIn('estado', ['cumplida','no_aplica'])->count())
    <div class="alerta aviso">Dictamen {{ $dic->folio }} ({{ \App\Models\Dictamen::RESULTADOS[$dic->resultado] }}): <b>{{ $pend }}</b> condición(es) sin atender{{ $dic->fecha_limite ? ' · plazo hasta el '.$dic->fecha_limite->format('d/m/Y') : '' }}.
        @unless(\App\Models\Dictamen::permiteRecoleccion()) No se autoriza ninguna nueva recolección de datos. @endunless
        @php($res = \App\Services\AlertasDictamen::resumen($dic))
        <br>Soportes: <b>{{ $res['critica'] }}</b> alerta(s) crítica(s), <b>{{ $res['aviso'] }}</b> por resolver, <b>{{ $res['lista'] }}</b> condición(es) lista(s) para cerrar.
        <a href="{{ route('dictamen') }}#alertas">Ver alertas →</a></div>
@endif
