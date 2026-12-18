<details class="editor" style="display:inline-block;border:0;padding:0;margin:0 0 0 .3rem;background:none"><summary style="font-size:.75rem">editar</summary>
    <form method="post" action="{{ route('preguntas.actualizar', [$p->categoria_id, $p]) }}" style="min-width:320px">@csrf @method('PUT')
        <div class="fila-form"><div><label>Tipo</label><select name="tipo"><option value="principal" @selected($p->tipo==='principal')>Pregunta</option><option value="repregunta" @selected($p->tipo==='repregunta')>Repregunta</option></select></div><div><label>Orden</label><input type="number" name="orden" value="{{ $p->orden }}"></div></div>
        <div class="campo"><textarea name="texto" rows="2" required>{{ $p->texto }}</textarea></div>
        <button class="mini">Guardar</button>
    </form>
    <form method="post" action="{{ route('preguntas.eliminar', $p) }}" data-confirmar="¿Eliminar esta pregunta?">@csrf @method('DELETE')<button class="enlace peligro">Eliminar</button></form>
</details>
