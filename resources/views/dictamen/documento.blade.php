@php($cond = $doc->condicion)
@php($pend = $doc->listaPendientes())
@php($todos = \App\Models\DocumentoSoporte::orderBy('orden')->get(['id','codigo','titulo','orden']))
@php($pos = $todos->search(fn ($x) => $x->id === $doc->id))
@php($ant = $pos > 0 ? $todos[$pos - 1] : null)
@php($sig = $todos[$pos + 1] ?? null)
@php($estados = ['borrador' => 'Borrador', 'listo' => 'Listo para firmar', 'firmado' => 'Firmado'])
<!DOCTYPE html>
<html lang="es" @if($word) xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:w="urn:schemas-microsoft-com:office:word" @endif>
<head><meta charset="utf-8"><meta name="robots" content="noindex"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ $doc->codigo }} · {{ $doc->titulo }}</title>
@if($word)<!--[if gte mso 9]><xml><w:WordDocument><w:View>Print</w:View><w:Zoom>100</w:Zoom></w:WordDocument></xml><![endif]-->@endif
@include('dictamen._estilos_documento')</head>
<body>
@unless($word)
<div class="barra"><div class="fila">
    <div class="doc">{{ $doc->codigo }} · {{ $doc->titulo }}<small>@if($cond)Condición {{ $cond->numero }}: {{ $cond->titulo }} · @endif<span class="chip {{ $doc->estado }}">{{ $estados[$doc->estado] }}</span></small></div>
    <a class="nav {{ $ant ? '' : 'off' }}" href="{{ $ant ? route('dictamen.documento', $ant) : '#' }}" title="{{ $ant?->titulo }}">◀ {{ $ant?->codigo ?? 'Anterior' }}</a>
    <a class="nav {{ $sig ? '' : 'off' }}" href="{{ $sig ? route('dictamen.documento', $sig) : '#' }}" title="{{ $sig?->titulo }}">{{ $sig?->codigo ?? 'Siguiente' }} ▶</a>
    <button class="prim" onclick="window.print()">🖨 Imprimir / PDF</button>
    <a href="{{ route('dictamen.documento', [$doc, 'word' => 1]) }}">⬇ Word</a>
    <a href="{{ route('dictamen') }}#doc-{{ $doc->id }}" class="nav">✎ Editar</a>
</div></div>
@unless($pend)
<div class="panel-pend" style="background:#eef6fb;border-color:#bcd7ec;color:#1d4a72"><b>Listo para imprimir.</b> Las líneas en blanco <span class="renglon" style="min-width:4em"></span> y las casillas <span class="box"></span> se llenan a mano al firmar.</div>
@endunless
@if($pend)
<div class="panel-pend"><b>{{ count($pend) }} dato(s) por completar antes de firmar.</b> Haga clic en uno para ubicarlo en el documento. Al imprimir quedan como líneas en blanco para llenar a mano.
    <div class="lista">@foreach($pend as $i => $p)<button type="button" data-i="{{ $i }}">{{ \Illuminate\Support\Str::limit($p, 42) }}</button>@endforeach</div>
</div>
@endif
@endunless
@include('dictamen._hoja', ['doc' => $doc, 'word' => $word])
@unless($word)
<script>
(function () {
  const marcas = [...document.querySelectorAll('.hoja .completar')];
  const textos = @json($pend);
  let ult = null;
  document.querySelectorAll('.panel-pend button').forEach(b => b.addEventListener('click', () => {
    const t = textos[+b.dataset.i];
    const cand = marcas.filter(m => m.textContent === t);
    if (!cand.length) return;
    const i = ult && cand.includes(ult) ? (cand.indexOf(ult) + 1) % cand.length : 0;
    marcas.forEach(m => m.classList.remove('foco'));
    ult = cand[i]; ult.classList.add('foco');
    ult.scrollIntoView({ behavior: 'smooth', block: 'center' });
  }));
})();
</script>
@endunless
</body></html>
