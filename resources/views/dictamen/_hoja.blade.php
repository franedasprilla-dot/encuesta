@php($cond = $doc->condicion)
<div class="hoja">
    @if(! $word && $doc->estado === 'borrador')<div class="marca-agua">BORRADOR</div>@endif
    <table class="membrete"><tr>
        <td class="sello">UNADE<small>Doctorado en Educación</small></td>
        <td class="inst"><b>Universidad Americana de Europa</b><br>Proyecto «Educación patrimonial, identidad cultural y museología social en jóvenes de Buenaventura»<br>Investigador: Efrén Venté Noviteño · Directora: Dra. Juana Soledad Arriaga Rendón</td>
        <td class="meta"><span>Código</span><b>{{ $doc->codigo }}</b><br><span>Versión</span>{{ $doc->updated_at->format('d/m/Y') }}<br>@if($cond)<span>Dictamen</span>{{ $cond->dictamen->folio }}<br><span>Condición</span>{{ $cond->numero }}@endif</td>
    </tr></table>
    {!! preg_replace('~</h1>~', '</h1><p class="subtitulo">'.e($cond ? 'Respuesta a la condición '.$cond->numero.' del dictamen '.$cond->dictamen->folio.' · '.$cond->titulo : $doc->titulo).'</p>', $doc->html(), 1) !!}
    <div class="pie"><span>{{ $doc->codigo }} · {{ $doc->titulo }}</span><span>Una vez firmado, escanéelo y adjúntelo en «Dictamen del Comité»</span></div>
</div>
