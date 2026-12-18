<div class="campo"><label>Dato o archivo</label><input type="text" name="dato" value="{{ $c->dato ?? '' }}" required></div>
<div class="fila-form">
    <div><label>Ubicación</label><input type="text" name="ubicacion" value="{{ $c->ubicacion ?? '' }}"></div>
    <div><label>Responsable / acceso</label><input type="text" name="responsable" value="{{ $c->responsable ?? '' }}"></div>
    <div><label>Plazo</label><input type="text" name="plazo" value="{{ $c->plazo ?? '' }}"></div>
</div>
<div class="fila-form">
    <div><label>Fecha prevista</label><input type="date" name="fecha_prevista" value="{{ $c?->fecha_prevista?->format('Y-m-d') }}"></div>
    <div><label>Estado</label><select name="estado">@foreach(['conservado','por_suprimir','suprimido'] as $e)<option value="{{ $e }}" @selected(($c->estado ?? 'conservado') === $e)>{{ etiquetaEstado($e) }}</option>@endforeach</select></div>
    <div><label>Suprimido el</label><input type="date" name="suprimido_at" value="{{ $c?->suprimido_at?->format('Y-m-d') }}"></div>
</div>
<label class="check"><input type="checkbox" name="identifica" value="1" @checked($c->identifica ?? false)> Contiene datos que identifican a personas</label>
<div class="campo"><label>Notas</label><textarea name="notas" rows="2">{{ $c->notas ?? '' }}</textarea></div>
