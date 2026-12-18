@extends('layouts.app')
@section('miga')<a href="{{ route('campo') }}">Trabajo de campo</a> ›@endsection
@section('titulo', $registro->codigo.' · '.$registro->nombreVisible())
@section('subtitulo', $registro->tecnica.' · '.($registro->fecha?->format('d/m/Y') ?? $registro->fecha_texto ?? 'sin fecha'))
@php($editar = auth()->user()->puedeEditar())
@section('contenido')
@if(! $registro->nombre_autorizado)
    <div class="alerta aviso">Sin autorización escrita para nombrar al participante: en informes y citas use solo el código <b>{{ $registro->codigo }}</b>.</div>
@endif
@if($registro->estado === 'no_recuperable')
    <div class="alerta error">Material no recuperable: no se usa como evidencia.</div>
@endif
<div class="rejilla r2">
    <div class="tarjeta">
        <dl class="ficha" style="margin:0">
            <dt>Guía</dt><dd>@if($registro->guia)<a href="{{ route('guias.show', $registro->guia) }}">{{ $registro->guia->codigo }} {{ $registro->guia->nombre }}</a>@else — @endif</dd>
            <dt>Perfil</dt><dd>{{ $registro->perfil ?: '—' }}</dd>
            <dt>Soporte conservado</dt><dd>{{ $registro->soporte ?: '—' }}</dd>
            <dt>Transcripción</dt><dd>{{ $registro->transcripcion ?: '—' }}</dd>
            <dt>Autorización</dt><dd>{{ $registro->autorizacion ?: '—' }}</dd>
            <dt>Ratificación escrita</dt><dd><span class="etq {{ $registro->ratificacion === 'ratificada' ? 'valido' : ($registro->ratificacion === 'no_aplica' ? '' : 'pendiente') }}">{{ etiquetaEstado($registro->ratificacion) }}</span>@if($registro->ratificacion !== 'ratificada' && $registro->fragmentos->isNotEmpty()) <small class="suave">Sus fragmentos no se citan textualmente hasta confirmar la ratificación.</small>@endif</dd>
            <dt>Herramienta de transcripción</dt><dd>@if($registro->herramienta_transcripcion){{ $registro->herramienta_transcripcion }}@elseif($registro->transcripcion && $registro->transcripcion !== 'No aplica')<span class="etq pendiente">Por identificar (dictamen, cond. 8)</span>@else — @endif</dd>
            <dt>Convocatoria y acceso</dt><dd>@if($registro->convocatoria){{ $registro->convocatoria }}@else<span class="etq pendiente">Por registrar</span>@endif</dd>
            <dt>Categorías aplicadas</dt><dd>{{ $registro->categorias_aplicadas ?: '—' }}</dd>
            <dt>Uso analítico</dt><dd>{{ $registro->uso_analitico ?: '—' }}</dd>
            @if($registro->notas)<dt>Notas</dt><dd>{{ $registro->notas }}</dd>@endif
        </dl>
        @if($editar)
        <details class="editor"><summary>Editar registro</summary>
            @include('campo._form', ['reg' => $registro])
            <form method="post" action="{{ route('campo.eliminar', $registro) }}" data-confirmar="¿Eliminar el registro {{ $registro->codigo }} y sus fragmentos?">@csrf @method('DELETE')<button class="enlace peligro">Eliminar registro</button></form>
        </details>
        @endif
    </div>
    @if($editar && $registro->estado === 'conservado')
    <div class="tarjeta">
        <h2>Codificar fragmento</h2>
        @php($sinCat = $registro->fragmentos->whereNull('categoria_id')->count())
        @if($registro->fragmentos->isNotEmpty())
            <div class="alerta info">Este formulario sirve para <b>agregar un fragmento nuevo</b>, por eso está vacío.
                Los <b>{{ $registro->fragmentos->count() }}</b> fragmentos ya cargados están en
                <a href="#fragmentos">«Fragmentos codificados» ↓</a>{{ $sinCat ? ', y '.$sinCat.' todavía no tienen categoría de la guía: se la puede asignar allí a cada uno' : '' }}.</div>
        @endif
        <form method="post" action="{{ route('fragmentos.crear', $registro) }}">@csrf
            <div class="campo"><label>Fragmento (texto de la transcripción o síntesis)</label><textarea name="texto" rows="5" required>{{ old('texto') }}</textarea></div>
            <div class="fila-form">
                <div><label>Categoría de la guía</label><select name="categoria_id"><option value="">—</option>
                    @foreach($categorias->groupBy(fn($c) => $c->guia->codigo) as $gcod => $cats)<optgroup label="{{ $gcod }}">@foreach($cats as $c)<option value="{{ $c->id }}">{{ $c->nombre }}</option>@endforeach</optgroup>@endforeach
                </select></div>
                <div><label>o categoría emergente</label><input type="text" name="categoria_emergente" value="{{ old('categoria_emergente') }}" placeholder="p. ej. Memoria colectiva"></div>
                <div><label>Ubicación</label><input type="text" name="ubicacion" placeholder="min 12:30 / pág. 3"></div>
            </div>
            @if($registro->nombre_autorizado && $registro->ratificacion === 'ratificada')<label class="check"><input type="checkbox" name="cita_autorizada" value="1"> El participante autorizó citar este fragmento textualmente</label>@endif
            <button class="mini">Agregar fragmento</button>
        </form>
    </div>
    @endif
</div>
<div class="tarjeta" style="border-left:4px solid var(--acento)">
    <h2>Evidencia de la participación</h2>
    <p class="ayuda">Soportes de cómo se convocó y participó la persona: invitación, constancia o consentimiento firmado, audio, fotografías autorizadas.</p>
    @include('partials.evidencias', ['evidencias' => $registro->evidencias, 'destino' => ['registro_id' => $registro->id]])
</div>
<div class="tarjeta" id="fragmentos">
    <h2>Fragmentos codificados ({{ $registro->fragmentos->count() }})</h2>
    @forelse($registro->fragmentos as $f)
        <div id="frag-{{ $f->id }}" style="border-left:3px solid {{ $f->categoria ? 'var(--acento)' : '#d9a441' }};padding:.3rem .8rem;margin:.6rem 0">
            <div class="acciones"><span class="etq">{{ $f->categoria?->nombre ?? $f->categoria_emergente }}</span>@if($f->categoria_emergente && $f->categoria)<span class="etq">{{ $f->categoria_emergente }}</span>@endif
                @if($f->ubicacion)<small>{{ $f->ubicacion }}</small>@endif
                @if($f->citable())<span class="etq valido">Cita autorizada</span>@elseif($f->cita_autorizada)<span class="etq pendiente">Cita pendiente de ratificación</span>@endif
                @if($editar)<form method="post" action="{{ route('fragmentos.eliminar', $f) }}" data-confirmar="¿Eliminar el fragmento?">@csrf @method('DELETE')<button class="enlace peligro">eliminar</button></form>@endif
            </div>
            <p style="white-space:pre-line">{{ $f->texto }}</p>
            @if($editar)
            <form method="post" action="{{ route('fragmentos.actualizar', $f) }}" class="fila-form" style="align-items:end;margin-bottom:.4rem">@csrf @method('PUT')
                <div><label>Categoría de la guía @unless($f->categoria)<span class="etq pendiente">sin asignar</span>@endunless</label>
                    <select name="categoria_id"><option value="">—</option>
                    @foreach($categorias->groupBy(fn($c) => $c->guia->codigo) as $gcod => $cats)<optgroup label="{{ $gcod }}">@foreach($cats as $c)<option value="{{ $c->id }}" @selected($f->categoria_id === $c->id)>{{ $c->nombre }}</option>@endforeach</optgroup>@endforeach
                    </select></div>
                <div><label>Categoría emergente / sección</label><input type="text" name="categoria_emergente" value="{{ $f->categoria_emergente }}"></div>
                <div><button class="mini">Guardar categoría</button></div>
            </form>
            @endif
        </div>
    @empty <p class="suave">Sin fragmentos.</p>
    @endforelse
</div>
@endsection
