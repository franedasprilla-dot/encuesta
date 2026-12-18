<details class="editor"><summary>{{ $j ? 'Editar' : '+ Agregar '.etiquetaEstado($tipo ?? 'juez_experto') }}</summary>
    <form method="post" action="{{ $j ? route('jueces.actualizar', $j) : route('jueces.crear') }}" style="min-width:300px">
        @csrf @if($j) @method('PUT') @endif
        <div class="campo"><label>Tipo</label><select name="tipo">@foreach(['juez_experto','docente_revisor'] as $t)<option value="{{ $t }}" @selected(($j->tipo ?? $tipo) === $t)>{{ etiquetaEstado($t) }}</option>@endforeach</select></div>
        <div class="campo"><label>Nombre</label><input type="text" name="nombre" value="{{ $j->nombre ?? '' }}" required></div>
        <div class="campo"><label>Formación</label><input type="text" name="formacion" value="{{ $j->formacion ?? '' }}"></div>
        <div class="campo"><label>Institución</label><input type="text" name="institucion" value="{{ $j->institucion ?? '' }}"></div>
        <div class="fila-form">
            <div><label>Fecha de valoración</label><input type="date" name="fecha_valoracion" value="{{ $j?->fecha_valoracion?->format('Y-m-d') }}"></div>
            <div><label>Concepto</label><input type="text" name="concepto" value="{{ $j->concepto ?? '' }}" placeholder="Aplicable"></div>
        </div>
        <div class="campo"><label>Observaciones</label><textarea name="observaciones" rows="2">{{ $j->observaciones ?? '' }}</textarea></div>
        <label class="check"><input type="checkbox" name="constancia_firmada" value="1" @checked($j->constancia_firmada ?? false)> Constancia firmada</label>
        <button class="mini">Guardar</button>
    </form>
    @if($j)
    <form method="post" action="{{ route('jueces.eliminar', $j) }}" data-confirmar="¿Eliminar a {{ $j->nombre }} y sus valoraciones?">@csrf @method('DELETE')<button class="enlace peligro">Eliminar</button></form>
    @endif
</details>
