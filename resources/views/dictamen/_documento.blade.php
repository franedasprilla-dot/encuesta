@php($pend = $doc->pendientes())
@php($vig = $doc->cargaVigente)
@php($editar = auth()->user()->puedeEditar())
<div id="doc-{{ $doc->id }}" style="border:1px solid {{ $vig ? '#9fd0ad' : '#e3ddd0' }};border-radius:8px;padding:.6rem .8rem;margin:.5rem 0;background:{{ $vig ? '#f3faf5' : '#fffdf8' }}">
    <div style="display:flex;gap:.5rem;align-items:center;flex-wrap:wrap">
        <b>{{ $doc->codigo }}</b> · {{ $doc->titulo }}
        <span class="etq {{ ['borrador'=>'pendiente','listo'=>'','firmado'=>'valido'][$doc->estado] }}">{{ etiquetaEstado($doc->estado) }}</span>
        @if($pend && ! $vig)<span class="etq excluido" title="Datos entre corchetes que hay que completar">{{ $pend }} dato(s) por completar</span>@endif
        <span style="margin-left:auto;display:flex;gap:.4rem">
            <a class="boton sec mini" href="{{ route('dictamen.documento', $doc) }}" target="_blank">Formato en blanco ↗</a>
            <a class="boton sec mini" href="{{ route('dictamen.documento', [$doc, 'word' => 1]) }}">⬇ Word</a>
        </span>
    </div>

    {{-- Soporte diligenciado y firmado --}}
    <div style="margin-top:.5rem;padding:.5rem .6rem;border-radius:6px;background:{{ $vig ? '#e2f3e7' : '#fbf3dc' }}">
        @if($vig)
            <b>✔ Soporte firmado cargado</b>
            <a class="boton mini" href="{{ route('dictamen.carga.ver', $vig) }}" target="_blank">Ver soporte ↗</a>
            <div class="suave" style="font-size:.82rem;margin-top:.25rem">{{ $vig->archivo_nombre }} · firmado el {{ $vig->fecha_firma->format('d/m/Y') }} · cargado el {{ $vig->created_at->format('d/m/Y H:i') }} por {{ $vig->usuario?->name ?? '—' }} · {{ number_format($vig->tamano / 1024, 0, ',', '.') }} KB · huella SHA-256 <code title="{{ $vig->sha256 }}">{{ substr($vig->sha256, 0, 16) }}…</code>
                @if($vig->observaciones)<br>Observaciones: {{ $vig->observaciones }}@endif</div>
        @else
            <b>Pendiente:</b> imprima el formato, diligéncielo, hágalo firmar y cargue aquí el escaneo (PDF, JPG o PNG).
        @endif
        @if($editar)
        <details style="margin-top:.4rem" @if(! $vig && $errors->any() && old('_doc') == $doc->id) open @endif>
            <summary class="suave">{{ $vig ? 'Cargar una versión nueva (la anterior queda en el historial)' : '⬆ Cargar formato diligenciado y firmado' }}</summary>
            <form method="post" action="{{ route('dictamen.documento.cargar', $doc) }}" enctype="multipart/form-data" style="margin-top:.4rem">@csrf
                <input type="hidden" name="_doc" value="{{ $doc->id }}">
                <div class="fila-form">
                    <div><label>Archivo escaneado</label><input type="file" name="archivo" accept=".pdf,.jpg,.jpeg,.png" required></div>
                    <div><label>Fecha de la firma</label><input type="date" name="fecha_firma" max="{{ now()->format('Y-m-d') }}" required></div>
                </div>
                <div class="campo"><label>Observaciones (opcional)</label><input type="text" name="observaciones" placeholder="Ej.: el participante marcó solo «Solo un código»"></div>
                <p class="ayuda">Revise antes que el escaneo esté completo y legible. Si el documento tiene datos de identidad de terceros que no deben circular, cúbralos. El archivo solo lo ven los usuarios de la app.</p>
                <button class="mini">Cargar soporte</button>
            </form>
        </details>
        @endif
        @if($doc->cargas->count() > ($vig ? 1 : 0))
        <details style="margin-top:.3rem"><summary class="suave">Historial de cargas ({{ $doc->cargas->count() }})</summary>
            <table style="font-size:.82rem;margin-top:.3rem">
                <tr><th>Archivo</th><th>Firma</th><th>Cargado</th><th>Estado</th><th></th></tr>
                @foreach($doc->cargas as $c)
                <tr><td><a href="{{ route('dictamen.carga.ver', $c) }}" target="_blank">{{ $c->archivo_nombre }}</a></td>
                    <td>{{ $c->fecha_firma->format('d/m/Y') }}</td><td>{{ $c->created_at->format('d/m/Y H:i') }}</td>
                    <td>@if($c->anulada)<span class="etq excluido" title="{{ $c->motivo_anulacion }}">Anulada</span>@elseif($vig && $c->id === $vig->id)<span class="etq valido">Vigente</span>@else Reemplazada @endif</td>
                    <td>@if(! $c->anulada && $editar)
                        <form method="post" action="{{ route('dictamen.carga.anular', $c) }}" class="acciones" onsubmit="return this.motivo_anulacion.value.trim() !== ''">@csrf @method('PUT')
                            <input type="text" name="motivo_anulacion" placeholder="Motivo para anular" style="width:11rem"><button class="sec mini">Anular</button></form>
                    @endif</td></tr>
                @endforeach
            </table>
        </details>
        @elseif($vig && $editar)
        <details style="margin-top:.3rem"><summary class="suave">Anular esta carga (si se subió por error)</summary>
            <form method="post" action="{{ route('dictamen.carga.anular', $vig) }}" class="acciones" style="margin-top:.3rem">@csrf @method('PUT')
                <input type="text" name="motivo_anulacion" placeholder="Motivo" required><button class="sec mini">Anular</button></form>
        </details>
        @endif
    </div>

    @if($editar && ! $vig)
    <details style="margin-top:.4rem"><summary class="suave">Editar texto del formato</summary>
        <p class="ayuda">Formato: <code># título</code>, <code>## subtítulo</code>, <code>- viñeta</code>, <code>[ ] casilla</code>, <code>| tabla |</code>, <code>FIRMA: nombre · cargo</code>, <code>**negrita**</code>. Lo que va entre <code>[corchetes]</code> se resalta como dato por completar.</p>
        <form method="post" action="{{ route('dictamen.documento.guardar', $doc) }}">@csrf @method('PUT')
            <textarea name="contenido" rows="18" style="font-family:monospace;font-size:.85rem">{{ $doc->contenido }}</textarea>
            <div class="fila-form"><div><label>Estado</label><select name="estado">@foreach(['borrador','listo'] as $e)<option value="{{ $e }}" @selected($doc->estado === $e)>{{ etiquetaEstado($e) }}</option>@endforeach</select></div>
            <div style="align-self:end"><button class="mini">Guardar</button></div></div>
        </form>
    </details>
    @endif
</div>
