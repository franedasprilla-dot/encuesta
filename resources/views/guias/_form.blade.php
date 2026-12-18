<form method="post" action="{{ $g ? route('guias.actualizar', $g) : route('guias.crear') }}">
    @csrf @if($g) @method('PUT') @endif
    <div class="fila-form">
        <div><label>Código</label><input type="text" name="codigo" value="{{ $g->codigo ?? '' }}" required></div>
        <div style="grid-column: span 2"><label>Nombre</label><input type="text" name="nombre" value="{{ $g->nombre ?? '' }}" required></div>
        <div><label>Tiempo estimado</label><input type="text" name="tiempo_estimado" value="{{ $g->tiempo_estimado ?? '90–120 minutos' }}"></div>
    </div>
    <div class="campo" style="margin-top:.5rem"><label>Técnica</label><input type="text" name="tecnica" value="{{ $g->tecnica ?? 'Grupo focal' }}" required></div>
    <div class="campo"><label>Perfil de participantes</label><textarea name="perfil" rows="2">{{ $g->perfil ?? '' }}</textarea></div>
    <div class="campo"><label>Objetivo</label><textarea name="objetivo" rows="2">{{ $g->objetivo ?? '' }}</textarea></div>
    <div class="campo"><label>Consideraciones éticas</label><textarea name="consideraciones_eticas" rows="2">{{ $g->consideraciones_eticas ?? '' }}</textarea></div>
    <button class="mini">Guardar guía</button>
</form>
