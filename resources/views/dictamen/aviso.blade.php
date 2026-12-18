<!DOCTYPE html>
<html lang="es"><head><meta charset="utf-8"><meta name="robots" content="noindex"><title>Aviso a los participantes · {{ $aviso->dictamen->folio }}</title>
<style>body{font-family:Georgia,serif;background:#eceae4;margin:0}.hoja{background:#fff;max-width:720px;margin:1.5rem auto;padding:2.2rem 2.6rem;line-height:1.5;white-space:pre-line}.marca{max-width:720px;margin:1rem auto 0;font-family:system-ui;font-size:.85rem;color:#6d4c12;background:#fdf5e4;padding:.5rem .8rem;border-radius:6px}@media print{body{background:#fff}.marca{display:none}.hoja{margin:0 auto}}</style></head>
<body>
@unless(in_array($aviso->estado, ['aprobado','difundido']))<div class="marca">BORRADOR: este aviso aún no ha sido aprobado por el Comité de Ética y no debe difundirse.</div>@endunless
<div class="hoja">{{ $aviso->texto }}</div>
</body></html>
