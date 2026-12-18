<form method="post" action="{{ $reg ? route('campo.actualizar', $reg) : route('campo.crear') }}">
    @csrf @if($reg) @method('PUT') @endif
    <div class="fila-form">
        <div><label>Código</label><input type="text" name="codigo" value="{{ $reg->codigo ?? '' }}" required placeholder="EC-04"></div>
        <div><label>Guía que lo orienta</label><select name="guia_id"><option value="">—</option>@foreach($guias as $g)<option value="{{ $g->id }}" @selected(($reg->guia_id ?? null) == $g->id)>{{ $g->codigo }} {{ $g->nombre }}</option>@endforeach</select></div>
        <div><label>Técnica</label><input type="text" name="tecnica" value="{{ $reg->tecnica ?? 'Entrevista semiestructurada' }}" required></div>
        <div><label>Estado</label><select name="estado">@foreach(['conservado','no_recuperable'] as $e)<option value="{{ $e }}" @selected(($reg->estado ?? 'conservado') === $e)>{{ etiquetaEstado($e) }}</option>@endforeach</select></div>
    </div>
    <div class="fila-form" style="margin-top:.5rem">
        <div style="grid-column: span 2"><label>Participante (nombre o descripción)</label><input type="text" name="participante" value="{{ $reg->participante ?? '' }}" required></div>
        <div><label>Perfil</label><input type="text" name="perfil" value="{{ $reg->perfil ?? '' }}"></div>
        <div><label class="check" style="margin-top:1.4rem"><input type="checkbox" name="nombre_autorizado" value="1" @checked($reg->nombre_autorizado ?? false)> Autorizó por escrito ser nombrado(a)</label></div>
    </div>
    <div class="fila-form" style="margin-top:.5rem">
        <div><label>Fecha</label><input type="date" name="fecha" value="{{ $reg?->fecha?->format('Y-m-d') }}"></div>
        <div><label>Fecha (texto, si es un rango)</label><input type="text" name="fecha_texto" value="{{ $reg->fecha_texto ?? '' }}"></div>
        <div><label>Soporte conservado</label><input type="text" name="soporte" value="{{ $reg->soporte ?? '' }}" placeholder="Audio, transcripción, fotos…"></div>
        <div><label>Transcripción</label><input type="text" name="transcripcion" value="{{ $reg->transcripcion ?? '' }}"></div>
    </div>
    <div class="campo" style="margin-top:.5rem"><label>Autorización / consentimiento</label><input type="text" name="autorizacion" value="{{ $reg->autorizacion ?? '' }}"></div>
    <div class="fila-form" style="margin-top:.5rem">
        <div><label>Ratificación escrita</label><select name="ratificacion">@foreach(['ratificada','por_confirmar','sin_ratificacion','no_aplica'] as $e)<option value="{{ $e }}" @selected(($reg->ratificacion ?? 'no_aplica') === $e)>{{ etiquetaEstado($e) }}</option>@endforeach</select></div>
        <div><label>Herramienta de transcripción automática / IA</label><input type="text" name="herramienta_transcripcion" value="{{ $reg->herramienta_transcripcion ?? '' }}" placeholder="Nombre y versión; si subió audio a plataformas externas"></div>
    </div>
    <div class="campo"><label>Convocatoria y acceso <span class="ayuda">(cómo se contactó a la persona, por qué medio, dónde y cuándo se realizó)</span></label><textarea name="convocatoria" rows="2">{{ $reg->convocatoria ?? '' }}</textarea></div>
    <div class="rejilla r2">
        <div class="campo"><label>Categorías aplicadas</label><textarea name="categorias_aplicadas" rows="2">{{ $reg->categorias_aplicadas ?? '' }}</textarea></div>
        <div class="campo"><label>Uso analítico</label><textarea name="uso_analitico" rows="2">{{ $reg->uso_analitico ?? '' }}</textarea></div>
    </div>
    <div class="campo"><label>Notas</label><textarea name="notas" rows="2">{{ $reg->notas ?? '' }}</textarea></div>
    <label class="check"><input type="checkbox" name="evidencia" value="1" @checked($reg->evidencia ?? true)> Se usa como evidencia analítica (solo si está conservado)</label>
    <button class="mini">Guardar registro</button>
</form>
