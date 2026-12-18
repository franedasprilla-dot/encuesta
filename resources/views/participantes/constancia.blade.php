<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="robots" content="noindex">
<title>Constancia de consentimiento · {{ $participantes->count() === 1 ? $participantes->first()->codigo : $aplicacion->nombre }}</title>
<style>
    body { font-family: Georgia, 'Times New Roman', serif; color:#1c1c1c; margin:0; background:#eceae4; }
    .hoja { background:#fff; max-width: 720px; margin: 1.5rem auto; padding: 2.2rem 2.6rem; box-shadow:0 1px 4px rgba(0,0,0,.12); page-break-after: always; }
    .hoja:last-of-type { page-break-after: auto; }
    h1 { font-size: 1.15rem; text-align:center; text-transform: uppercase; letter-spacing:.03em; margin:.2rem 0 1.2rem; }
    .inst { text-align:center; font-size:.9rem; color:#444; }
    table { width:100%; border-collapse: collapse; margin: .8rem 0; font-size:.92rem; }
    th, td { border:1px solid #bbb; padding:.4rem .55rem; text-align:left; vertical-align:top; }
    th { width: 38%; background:#f4f2ec; font-weight:600; }
    .nota { font-size:.8rem; color:#555; border-top:1px solid #ccc; margin-top:1.2rem; padding-top:.6rem; }
    .codigo { font-size: 1.6rem; font-weight:bold; text-align:center; letter-spacing:.05em; margin:.4rem 0 1rem; }
    ol { font-size:.9rem; padding-left:1.2rem; } p { font-size:.93rem; line-height:1.45; }
    .barra { max-width:720px; margin:1rem auto 0; display:flex; gap:.6rem; align-items:center; font-family: system-ui, sans-serif; font-size:.9rem; }
    .barra button { padding:.45rem .9rem; border:0; border-radius:6px; background:#1d5c4d; color:#fff; cursor:pointer; }
    .vacio { max-width:720px; margin:2rem auto; font-family: system-ui, sans-serif; background:#fff6e5; padding:1rem 1.2rem; border-radius:8px; }
    @media print { body { background:#fff; } .barra { display:none; } .hoja { box-shadow:none; margin:0 auto; } }
</style>
</head>
<body>
<div class="barra"><button onclick="window.print()">Imprimir / guardar como PDF</button>
    <span>{{ $participantes->count() }} constancia(s) · {{ $aplicacion->nombre }}</span></div>

@forelse($participantes as $p)
@php($tiene = $p->consentimiento_at || $p->firma_at)
<section class="hoja">
    <div class="inst">Universidad Americana de Europa (UNADE) · Tesis doctoral de Efrén Venté Noviteño</div>
    <h1>Constancia de registro del consentimiento informado</h1>
    <div class="codigo">{{ $p->codigo }}</div>
    @if($tiene)
    <p>Se deja constancia de que el participante identificado con el código seudónimo <b>{{ $p->codigo }}</b>
       otorgó su consentimiento informado y firmó electrónicamente la declaración de voluntad antes de responder el cuestionario
       «Encuesta sobre museología, patrimonio cultural e identidad», según el registro de la plataforma del estudio.</p>
    <table>
        <tr><th>Aplicación</th><td>{{ $aplicacion->nombre }}</td></tr>
        <tr><th>Plataforma</th><td>{{ $aplicacion->plataforma ?: '—' }}@if($aplicacion->enlace_original) · {{ $aplicacion->enlace_original }}@endif</td></tr>
        <tr><th>Fecha y hora de aceptación del consentimiento</th><td><b>{{ $p->consentimiento_at?->format('d/m/Y H:i:s') ?? 'No consta en el registro' }}</b></td></tr>
        <tr><th>Fecha y hora de la firma electrónica</th><td><b>{{ $p->firma_at?->format('d/m/Y H:i:s') ?? 'No consta en el registro' }}</b></td></tr>
        <tr><th>Edad declarada / grupo</th><td>{{ $p->edad ?? '—' }} años · {{ $p->grupo_edad ?? '—' }}</td></tr>
        <tr><th>Estado en el estudio</th><td>{{ etiquetaEstado($p->estado) }}{{ $p->motivo_estado ? ' · '.$p->motivo_estado : '' }}</td></tr>
        <tr><th>Texto aceptado</th><td>El de los pasos 1 a 3 del formulario: consentimiento informado, objetivos del proyecto y declaración de voluntad con firma electrónica (tesis, Apéndice D, Figuras D1 a D3).</td></tr>
        <tr><th>Procedencia del dato</th><td>{{ $p->consentimiento_fuente ?: 'Registrado por esta aplicación al responder el cuestionario.' }}</td></tr>
    </table>
    @else
    <p><b>No hay fecha de consentimiento cargada para este código.</b> Esta constancia no puede emitirse hasta importar el registro de la plataforma original.</p>
    @endif
    <div class="nota">
        Documento generado por el sistema de gestión del instrumento el {{ now()->format('d/m/Y H:i') }} por {{ auth()->user()->name ?? auth()->user()->usuario }},
        a partir del registro exportado de la plataforma del estudio. No reemplaza el registro original ni reproduce la firma del participante.
        No contiene datos de identificación: la correspondencia entre código y persona está bajo custodia del investigador (Ley 1581 de 2012; dictamen CEI-UNADE-2026-5).
    </div>
</section>
@empty
<div class="vacio">Todavía no hay registros de consentimiento con fecha en esta aplicación. Importe la exportación de la plataforma desde «Procedimiento de aplicación».</div>
@endforelse
</body>
</html>
