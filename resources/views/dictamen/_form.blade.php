<form method="post" action="{{ $d ? route('dictamen.actualizar', $d) : route('dictamen.crear') }}" enctype="multipart/form-data">@csrf @if($d) @method('PUT') @endif
    <div class="fila-form">
        <div><label>Folio</label><input type="text" name="folio" value="{{ $d->folio ?? '' }}" required></div>
        <div><label>Resultado</label><select name="resultado">@foreach(\App\Models\Dictamen::RESULTADOS as $k => $v)<option value="{{ $k }}" @selected(($d->resultado ?? '') === $k)>{{ $v }}</option>@endforeach</select></div>
        <div><label>Riesgo</label><input type="text" name="riesgo" value="{{ $d->riesgo ?? '' }}"></div>
    </div>
    <div class="fila-form">
        <div><label>Emisión</label><input type="date" name="fecha_emision" value="{{ $d?->fecha_emision?->format('Y-m-d') }}" required></div>
        <div><label>Notificación</label><input type="date" name="fecha_notificacion" value="{{ $d?->fecha_notificacion?->format('Y-m-d') }}"></div>
        <div><label>Plazo (días hábiles)</label><input type="number" name="plazo_dias_habiles" value="{{ $d->plazo_dias_habiles ?? '' }}"></div>
        <div><label>Fecha límite</label><input type="date" name="fecha_limite" value="{{ $d?->fecha_limite?->format('Y-m-d') }}"></div>
    </div>
    <label class="check"><input type="checkbox" name="autoriza_recoleccion" value="1" @checked($d->autoriza_recoleccion ?? false)> El dictamen autoriza expresamente nuevas recolecciones de datos (solo cuenta si es favorable o favorable condicionado)</label>
    <div class="campo"><label>Resumen</label><textarea name="resumen" rows="4">{{ $d->resumen ?? '' }}</textarea></div>
    <div class="campo"><label>Documento del dictamen (PDF)</label><input type="file" name="archivo" accept=".pdf"></div>
    <button class="mini">Guardar dictamen</button>
</form>
