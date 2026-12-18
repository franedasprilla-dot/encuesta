{{-- Tablero de soportes: avance general, alertas generales y una tarjeta por condición con sus formatos --}}
@php($alertas = collect(\App\Services\AlertasDictamen::calcular($dictamen)))
@php($conds = $dictamen->condiciones()->with(['documentos.cargaVigente', 'evidencias'])->get())
@php($todos = \App\Models\DocumentoSoporte::with('cargaVigente', 'condicion')->orderBy('orden')->get())
@php($estadoDoc = fn ($d) => $d->cargaVigente ? 'firmado' : ($d->pendientes() ? 'completar' : 'listo'))
@php($n = ['completar' => $todos->filter(fn ($d) => $estadoDoc($d) === 'completar')->count(), 'listo' => $todos->filter(fn ($d) => $estadoDoc($d) === 'listo')->count(), 'firmado' => $todos->filter(fn ($d) => $estadoDoc($d) === 'firmado')->count()])
@php($pct = $todos->count() ? round(100 * $n['firmado'] / $todos->count()) : 0)
@php($criticas = $alertas->where('nivel', 'critica'))
@php($generales = $alertas->whereNull('condicion'))
@php($etiq = ['completar' => ['Por completar', '✎'], 'listo' => ['Listo para firmar', '🖨'], 'firmado' => ['Firmado y cargado', '✔']])

<div class="tarjeta tablero" id="alertas">
    <div class="titulo"><h2>Alertas de soportes firmados y cargados</h2>
        <span class="suave">Se actualiza al cargar un soporte o cambiar el estado de una condición</span></div>

    {{-- Avance general --}}
    <div class="tb-resumen">
        <div class="tb-anillo" style="--p: {{ $pct }}"><span><b>{{ $n['firmado'] }}</b>/{{ $todos->count() }}<small>firmados</small></span></div>
        <div class="tb-cifras">
            <button type="button" class="tb-filtro completar" data-f="completar"><b>{{ $n['completar'] }}</b> {{ $etiq['completar'][1] }} por completar</button>
            <button type="button" class="tb-filtro listo" data-f="listo"><b>{{ $n['listo'] }}</b> {{ $etiq['listo'][1] }} listos para firmar</button>
            <button type="button" class="tb-filtro firmado" data-f="firmado"><b>{{ $n['firmado'] }}</b> {{ $etiq['firmado'][1] }} firmados y cargados</button>
            <button type="button" class="tb-filtro todos activo" data-f="">Ver todos</button>
            <div class="tb-barra"><span class="f" style="width: {{ $todos->count() ? 100 * $n['firmado'] / $todos->count() : 0 }}%"></span><span class="l" style="width: {{ $todos->count() ? 100 * $n['listo'] / $todos->count() : 0 }}%"></span></div>
            <div class="tb-acciones">
                <a class="boton mini" href="{{ route('dictamen.paquete', ['estado' => 'listo']) }}" target="_blank">🖨 Imprimir los {{ $n['listo'] }} listos para firmar</a>
                <a class="boton sec mini" href="{{ route('dictamen.paquete') }}" target="_blank">Imprimir todos los formatos</a>
            </div>
        </div>
    </div>

    {{-- Alertas generales (plazo, carta, críticas) --}}
    @foreach($generales->merge($criticas->whereNotNull('condicion')) as $al)
        <div class="tb-aviso {{ $al['nivel'] }}"><span>{{ $al['nivel'] === 'critica' ? '⛔' : '⚠' }}</span> <span>{{ $al['texto'] }}</span> <a href="{{ $al['ancla'] }}" class="ir-alerta">Ir →</a></div>
    @endforeach

    {{-- Una tarjeta por condición --}}
    <div class="tb-conds">
    @foreach($conds as $c)
        @php($docs = $c->documentos)
        @php($firm = $docs->filter->cargaVigente->count())
        @php($otras = $alertas->where('condicion', $c->numero)->where('nivel', '!=', 'critica')->filter(fn ($a) => ! str_starts_with($a['ancla'], '#doc-')))
        @php($cerrada = in_array($c->estado, ['cumplida', 'no_aplica']))
        <section class="tb-cond {{ $cerrada ? 'cerrada' : '' }}" data-estados="{{ $docs->map(fn ($d) => $estadoDoc($d))->unique()->implode(' ') }}">
            <header>
                <span class="num">{{ $c->numero }}</span>
                <div class="tt"><b>{{ $c->titulo }}</b>
                    <small><span class="etq {{ ['cumplida'=>'valido','no_aplica'=>'','en_curso'=>'pendiente','pendiente'=>'excluido'][$c->estado] }}">{{ etiquetaEstado($c->estado) }}</span>
                    @if($docs->isNotEmpty()) · {{ $firm }} de {{ $docs->count() }} formato(s) firmado(s) @endif</small></div>
                <a href="#cond-{{ $c->id }}" class="ir-alerta mini-enlace">Abrir condición →</a>
            </header>
            @if($docs->isNotEmpty())<div class="tb-barra fina"><span class="f" style="width: {{ 100 * $firm / $docs->count() }}%"></span></div>@endif
            <div class="tb-fichas">
            @foreach($docs as $d)
                @php($e = $estadoDoc($d))
                <article class="tb-ficha {{ $e }}" data-estado="{{ $e }}">
                    <div class="cab"><code>{{ $d->codigo }}</code><span class="chip {{ $e }}">{{ $etiq[$e][1] }} {{ $etiq[$e][0] }}</span></div>
                    <div class="nom">{{ $d->titulo }}</div>
                    <div class="det">
                        @if($e === 'firmado') Firmado el {{ $d->cargaVigente->fecha_firma->format('d/m/Y') }} · {{ $d->cargaVigente->archivo_nombre }}
                        @elseif($e === 'completar') Faltan {{ $d->pendientes() }} dato(s): {{ \Illuminate\Support\Str::limit(implode(', ', $d->listaPendientes()), 70) }}
                        @else Imprímalo, llénelo a mano, fírmelo y cargue el escaneo. @endif
                    </div>
                    <div class="acc">
                        @if($e === 'firmado')
                            <a class="boton mini" href="{{ route('dictamen.carga.ver', $d->cargaVigente) }}" target="_blank">Ver soporte ↗</a>
                        @else
                            <a class="boton sec mini" href="{{ route('dictamen.documento', $d) }}" target="_blank">{{ $e === 'completar' ? '✎ Ver qué falta' : '🖨 Imprimir' }}</a>
                            <a class="boton sec mini" href="{{ route('dictamen.documento', [$d, 'word' => 1]) }}">⬇ Word</a>
                            <a class="boton mini ir-alerta" href="#doc-{{ $d->id }}">{{ $e === 'completar' ? 'Editar' : '⬆ Cargar' }}</a>
                        @endif
                    </div>
                </article>
            @endforeach
            </div>
            @if($otras->isNotEmpty())
                <ul class="tb-otras">@foreach($otras as $al)<li class="{{ $al['nivel'] }}">{{ $al['nivel'] === 'lista' ? '✔' : '•' }} {{ $al['texto'] }} <a href="{{ $al['ancla'] }}" class="ir-alerta">Ir →</a></li>@endforeach</ul>
            @endif
        </section>
    @endforeach
    </div>

    {{-- Carta y documentos sin condición --}}
    @php($sueltos = $todos->whereNull('condicion_id'))
    @if($sueltos->isNotEmpty())
        <section class="tb-cond carta">
            <header><span class="num">✉</span><div class="tt"><b>Respuesta al Comité</b><small>Se arma sola con el estado de las 9 condiciones</small></div></header>
            <div class="tb-fichas">
            @foreach($sueltos as $d)
                @php($e = $estadoDoc($d))
                <article class="tb-ficha {{ $e }}" data-estado="{{ $e }}">
                    <div class="cab"><code>{{ $d->codigo }}</code><span class="chip {{ $e }}">{{ $etiq[$e][1] }} {{ $etiq[$e][0] }}</span></div>
                    <div class="nom">{{ $d->titulo }}</div>
                    <div class="det">@if($e === 'completar') Faltan: {{ implode(', ', $d->listaPendientes()) }} @else Fírmela cuando todas las condiciones estén atendidas. @endif</div>
                    <div class="acc"><a class="boton sec mini" href="{{ route('dictamen.documento', $d) }}" target="_blank">Ver carta ↗</a><a class="boton sec mini" href="{{ route('dictamen.documento', [$d, 'word' => 1]) }}">⬇ Word</a><a class="boton mini ir-alerta" href="#doc-{{ $d->id }}">⬆ Cargar</a></div>
                </article>
            @endforeach
            </div>
        </section>
    @endif
</div>

<style>
.tablero .tb-resumen { display: flex; gap: 1.2rem; align-items: center; padding: .4rem 0 1rem; border-bottom: 1px solid var(--linea); margin-bottom: .8rem; flex-wrap: wrap; }
.tb-anillo { --p: 0; width: 112px; height: 112px; border-radius: 50%; display: grid; place-items: center; flex: none;
  background: radial-gradient(closest-side, #fff 78%, transparent 79% 100%), conic-gradient(var(--ok) calc(var(--p) * 1%), #e7ecea 0); }
.tb-anillo span { text-align: center; font-size: .95rem; color: var(--suave); line-height: 1.1; }
.tb-anillo b { font-size: 1.7rem; color: var(--primario); } .tb-anillo small { display: block; font-size: .72rem; }
.tb-cifras { flex: 1; min-width: 280px; display: flex; flex-wrap: wrap; gap: .45rem; align-items: center; }
.tb-filtro { background: #fff; color: var(--tinta); border: 1px solid var(--linea); border-radius: 999px; padding: .35rem .8rem; font-size: .86rem; }
.tb-filtro b { font-size: 1rem; margin-right: .15rem; }
.tb-filtro.completar { border-color: #e8c27a; background: #fdf6e3; } .tb-filtro.listo { border-color: #9fc3e0; background: #eef5fb; } .tb-filtro.firmado { border-color: #9fd0ad; background: #eef8f1; }
.tb-filtro.activo { outline: 2px solid var(--primario); outline-offset: 1px; }
.tb-barra { flex-basis: 100%; height: 10px; border-radius: 99px; background: #eceeed; overflow: hidden; display: flex; margin-top: .2rem; }
.tb-barra .f { background: var(--ok); } .tb-barra .l { background: #8fb7d9; }
.tb-barra.fina { height: 5px; margin: .1rem 0 .6rem; }
.tb-acciones { flex-basis: 100%; display: flex; gap: .4rem; margin-top: .3rem; flex-wrap: wrap; }
.tb-aviso { display: flex; gap: .5rem; align-items: baseline; padding: .5rem .75rem; border-radius: 8px; margin-bottom: .45rem; font-size: .9rem; background: #fdf3dc; border-left: 4px solid var(--aviso); }
.tb-aviso.critica { background: #fbe4e0; border-left-color: var(--error); }
.tb-aviso a { margin-left: auto; white-space: nowrap; }
.tb-conds { display: grid; gap: .8rem; margin-top: .9rem; }
.tb-cond { border: 1px solid var(--linea); border-radius: 10px; padding: .7rem .8rem .5rem; background: #fcfdfc; }
.tb-cond.cerrada { opacity: .6; }
.tb-cond.carta { margin-top: .8rem; background: #f7f9fb; }
.tb-cond header { display: flex; gap: .7rem; align-items: center; }
.tb-cond .num { width: 2rem; height: 2rem; border-radius: 50%; background: var(--primario); color: #fff; display: grid; place-items: center; font-weight: 700; flex: none; }
.tb-cond .tt { flex: 1; line-height: 1.25; } .tb-cond .tt small { display: block; color: var(--suave); margin-top: .15rem; }
.mini-enlace { font-size: .82rem; white-space: nowrap; }
.tb-fichas { display: grid; grid-template-columns: repeat(auto-fill, minmax(255px, 1fr)); gap: .6rem; }
.tb-ficha { border: 1px solid var(--linea); border-left: 4px solid #e8c27a; border-radius: 8px; padding: .55rem .65rem; background: #fff; display: flex; flex-direction: column; gap: .3rem; }
.tb-ficha.listo { border-left-color: #6d9fcc; } .tb-ficha.firmado { border-left-color: var(--ok); background: #f6fbf7; }
.tb-ficha .cab { display: flex; justify-content: space-between; align-items: center; gap: .4rem; }
.tb-ficha code { font-weight: 700; color: var(--primario); background: none; }
.tb-ficha .nom { font-weight: 600; font-size: .9rem; line-height: 1.3; }
.tb-ficha .det { font-size: .8rem; color: var(--suave); flex: 1; }
.tb-ficha .acc { display: flex; gap: .3rem; flex-wrap: wrap; }
.chip { font-size: .72rem; font-weight: 600; border-radius: 999px; padding: .1rem .5rem; white-space: nowrap; }
.chip.completar { background: #fbecc4; color: #6d4c12; } .chip.listo { background: #dcebf7; color: #1d4a72; } .chip.firmado { background: #d3eedc; color: #1b5a33; }
.tb-otras { list-style: none; margin: .55rem 0 .1rem; padding: 0; font-size: .82rem; color: var(--suave); }
.tb-otras li { padding: .15rem 0; } .tb-otras li.lista { color: var(--ok); font-weight: 600; }
.tb-oculto { display: none !important; }
</style>
<script>
document.querySelectorAll('.tb-filtro').forEach(b => b.addEventListener('click', () => {
  document.querySelectorAll('.tb-filtro').forEach(x => x.classList.toggle('activo', x === b));
  const f = b.dataset.f;
  document.querySelectorAll('.tb-ficha').forEach(x => x.classList.toggle('tb-oculto', !!f && x.dataset.estado !== f));
  document.querySelectorAll('.tb-cond').forEach(s => s.classList.toggle('tb-oculto', !!f && !s.querySelector('.tb-ficha:not(.tb-oculto)')));
}));
document.querySelectorAll('.ir-alerta').forEach(a => a.addEventListener('click', () => {
  setTimeout(() => { const h = document.querySelector(a.getAttribute('href')); let p = h && h.parentElement; while (p) { if (p.tagName === 'DETAILS') p.open = true; p = p.parentElement; } if (h && h.tagName === 'DETAILS') h.open = true; if (a.textContent.includes('Cargar')) h?.querySelectorAll('details').forEach(d => { if (d.querySelector(':scope > form[action*="/cargar"]')) d.open = true; }); h?.scrollIntoView({block: 'start'}); }, 0);
}));
</script>
