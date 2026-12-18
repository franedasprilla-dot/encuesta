{{-- Lista y alta de evidencias. Variables: $evidencias, $destino (['aplicacion_id' => x] o ['registro_id' => x]) --}}
@php($editar = auth()->user()->puedeEditar())
<table>
    <thead><tr><th>Evidencia</th><th>Tipo</th><th>Fecha</th><th>Referencia</th><th>Archivo</th>@if($editar)<th></th>@endif</tr></thead>
    <tbody>
    @forelse($evidencias as $e)
        <tr>
            <td><b>{{ $e->titulo }}</b>@if($e->descripcion)<br><small style="word-break:break-word">{{ enlazar($e->descripcion) }}</small>@endif</td>
            <td><small>{{ \App\Models\Evidencia::TIPOS[$e->tipo] ?? $e->tipo }}</small></td>
            <td>{{ $e->fecha?->format('d/m/Y') ?? '—' }}</td>
            <td><small>{{ $e->referencia ?: '—' }}</small></td>
            <td>
                @if($e->archivo)
                    <a href="{{ route('evidencias.ver', $e) }}" target="_blank">{{ \Illuminate\Support\Str::limit($e->archivo_nombre, 28) }}</a>
                    @if($e->sha256)<br><small class="suave" title="{{ $e->sha256 }}" style="font-family:Consolas,monospace">SHA-256 {{ substr($e->sha256, 0, 16) }}…</small>@endif
                    @if($editar)
                    <details class="acciones-archivo" style="margin-top:.25rem"><summary class="enlace" style="font-size:.78rem">Cambiar archivo</summary>
                        <form method="post" action="{{ route('evidencias.adjuntar', $e) }}" enctype="multipart/form-data" style="margin-top:.3rem">@csrf
                            <input type="file" name="archivo" required style="font-size:.75rem"><button class="mini sec" style="margin-top:.2rem">Reemplazar</button>
                        </form>
                        <form method="post" action="{{ route('evidencias.quitar', $e) }}" data-confirmar="¿Quitar el archivo? El soporte queda «Por adjuntar» para volver a cargarlo." style="margin-top:.3rem">@csrf<button class="enlace peligro" style="font-size:.78rem">Quitar archivo</button></form>
                    </details>
                    @endif
                    @if($e->esImagen())<br><a href="{{ route('evidencias.ver', $e) }}" target="_blank"><img src="{{ route('evidencias.ver', $e) }}" alt="{{ $e->titulo }}" style="max-width:140px;max-height:90px;border:1px solid var(--linea);border-radius:6px;margin-top:.3rem"></a>@endif
                @else
                    <span class="etq pendiente">Por adjuntar</span>
                    @if($editar)
                    <form method="post" action="{{ route('evidencias.adjuntar', $e) }}" enctype="multipart/form-data" style="margin-top:.3rem">@csrf
                        <input type="file" name="archivo" required style="font-size:.75rem"><button class="mini sec" style="margin-top:.2rem">Adjuntar</button>
                    </form>
                    @endif
                @endif
            </td>
            @if($editar)<td><form method="post" action="{{ route('evidencias.eliminar', $e) }}" data-confirmar="¿Eliminar el soporte completo (título, descripción y archivo)? Si solo quiere cambiar o volver a cargar el archivo, use «Cambiar archivo».">@csrf @method('DELETE')<button class="enlace peligro" title="Elimina el soporte completo">eliminar soporte</button></form></td>@endif
        </tr>
    @empty
        <tr><td colspan="6" class="suave">Sin evidencias registradas.</td></tr>
    @endforelse
    </tbody>
</table>
@if($editar)
<details class="editor" style="margin-top:.6rem"><summary>+ Agregar evidencia</summary>
    <form method="post" action="{{ route('evidencias.crear') }}" enctype="multipart/form-data">@csrf
        @foreach($destino as $k => $v)<input type="hidden" name="{{ $k }}" value="{{ $v }}">@endforeach
        <div class="fila-form">
            <div><label>Tipo</label><select name="tipo">@foreach(\App\Models\Evidencia::TIPOS as $k => $t)<option value="{{ $k }}">{{ $t }}</option>@endforeach</select></div>
            <div style="grid-column: span 2"><label>Título</label><input type="text" name="titulo" required placeholder="p. ej. Mensaje de convocatoria en el grupo de WhatsApp"></div>
            <div><label>Fecha</label><input type="date" name="fecha"></div>
        </div>
        <div class="fila-form" style="margin-top:.5rem">
            <div style="grid-column: span 2"><label>Descripción</label><input type="text" name="descripcion"></div>
            <div><label>Referencia en la tesis</label><input type="text" name="referencia" placeholder="Apéndice D, Figura D1"></div>
            <div><label>Archivo (imagen, PDF, audio…)</label><input type="file" name="archivo"></div>
        </div>
        <p class="ayuda">No suba capturas que muestren nombres, documentos, firmas o teléfonos de participantes: recórtelas o tápelas antes.</p>
        <button class="mini">Guardar evidencia</button>
    </form>
</details>
@endif
