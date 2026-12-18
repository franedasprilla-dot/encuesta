@php($word = false)
<!DOCTYPE html>
<html lang="es"><head><meta charset="utf-8"><meta name="robots" content="noindex"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Formatos del dictamen {{ $dictamen?->folio }} · {{ $titulo }}</title>
@include('dictamen._estilos_documento')
<style>
.portada h1 { margin-top: 1.5cm; } .portada .sub { text-align: center; color: #555; margin-bottom: 18pt; }
.salto { page-break-after: always; break-after: page; height: 0; }
@media screen { .salto { height: 1.2rem; } }
.indice td:first-child { font-weight: bold; white-space: nowrap; }
.control td { height: 20pt; }
</style></head>
<body>
<div class="barra"><div class="fila">
    <div class="doc">{{ $titulo }}<small>{{ $docs->count() }} formato(s) · una página o más por formato · portada con índice y control de entrega</small></div>
    <button class="prim" onclick="window.print()">🖨 Imprimir / guardar PDF</button>
    <a href="{{ route('dictamen.paquete', ['estado' => 'listo']) }}" class="nav">Listos para firmar</a>
    <a href="{{ route('dictamen.paquete') }}" class="nav">Todos</a>
    <a href="{{ route('dictamen') }}#alertas" class="nav">← Volver</a>
</div></div>

<div class="hoja portada">
    <table class="membrete"><tr>
        <td class="sello">UNADE<small>Doctorado en Educación</small></td>
        <td class="inst"><b>Universidad Americana de Europa</b><br>Proyecto «Educación patrimonial, identidad cultural y museología social en jóvenes de Buenaventura»<br>Investigador: Efrén Venté Noviteño · Directora: Dra. Juana Soledad Arriaga Rendón</td>
        <td class="meta"><span>Dictamen</span><b>{{ $dictamen?->folio }}</b><br><span>Generado</span>{{ now()->format('d/m/Y') }}<br><span>Formatos</span>{{ $docs->count() }}</td>
    </tr></table>
    <h1>Formatos de soporte del dictamen</h1>
    <p class="sub">{{ $titulo }}</p>
    <h2>Índice y control de entrega</h2>
    <table class="datos indice control">
        <tr><th>Código</th><th>Formato</th><th>Cond.</th><th>Firmado el</th><th>Escaneado y cargado</th></tr>
        @foreach($docs as $d)
        <tr class="{{ $loop->even ? 'par' : '' }}"><td>{{ $d->codigo }}</td><td>{{ $d->titulo }}</td><td>{{ $d->condicion?->numero ?? '—' }}</td>
            <td>@if($d->cargaVigente){{ $d->cargaVigente->fecha_firma->format('d/m/Y') }}@else<span class="renglon" style="min-width:5em">&nbsp;</span>@endif</td>
            <td>@if($d->cargaVigente)Sí @else<span class="box">&nbsp;</span>@endif</td></tr>
        @endforeach
    </table>
    <p style="font-size:9.5pt;color:#555">Instrucciones: complete a mano las líneas en blanco y las casillas, recoja las firmas, escanee cada formato por separado y cárguelo en la app (Dictamen del Comité → formato → «Cargar formato diligenciado y firmado»). La app registra la fecha de firma y la huella SHA-256 de cada archivo.</p>
</div>
<div class="salto"></div>

@foreach($docs as $doc)
    @include('dictamen._hoja', ['doc' => $doc, 'word' => false])
    @unless($loop->last)<div class="salto"></div>@endunless
@endforeach
</body></html>
