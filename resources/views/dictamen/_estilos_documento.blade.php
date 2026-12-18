<style>
@page { size: letter; margin: 2cm 2.2cm 2.2cm 2.8cm; }
* { box-sizing: border-box; }
body { font-family: Cambria, 'Times New Roman', Georgia, serif; font-size: 11.5pt; line-height: 1.5; color: #1d1d1b; margin: 0; @unless($word) background: #e7e4dc; @endunless }
.hoja { position: relative; @unless($word) background: #fff; width: 21.6cm; min-height: 27.9cm; margin: 0 auto 2rem; padding: 2cm 2.2cm 2.2cm 2.8cm; box-shadow: 0 2px 14px rgba(40,35,20,.18); border-radius: 2px; @endunless }

/* Encabezado institucional */
table.membrete { width: 100%; border-collapse: collapse; margin-bottom: 18pt; border: 1.2pt solid #1f5c4a; }
table.membrete td { padding: 6pt 9pt; vertical-align: middle; font-size: 8.5pt; line-height: 1.35; }
table.membrete .sello { width: 18%; background: #1f5c4a; color: #fff; text-align: center; font-family: Calibri, Arial, sans-serif; font-weight: bold; font-size: 15pt; letter-spacing: 1pt; }
table.membrete .sello small { display: block; font-size: 6.5pt; font-weight: normal; letter-spacing: .3pt; margin-top: 2pt; }
table.membrete .inst { border-right: 1pt solid #1f5c4a; color: #333; }
table.membrete .inst b { color: #1f5c4a; font-size: 9.5pt; }
table.membrete .meta { width: 27%; font-family: Calibri, Arial, sans-serif; }
table.membrete .meta span { color: #777; display: inline-block; width: 52pt; }

h1 { font-family: Calibri, Arial, sans-serif; font-size: 15pt; text-align: center; color: #1f5c4a; margin: 0 0 4pt; letter-spacing: .4pt; text-transform: uppercase; }
.subtitulo { text-align: center; font-size: 9.5pt; color: #6b6b66; margin: 0 0 16pt; padding-bottom: 10pt; border-bottom: .8pt solid #c9c2b0; }
h2 { font-family: Calibri, Arial, sans-serif; font-size: 11.5pt; color: #1f5c4a; margin: 16pt 0 6pt; padding: 3pt 0 3pt 8pt; border-left: 3.5pt solid #b88a2e; background: #f5f1e6; page-break-after: avoid; }
p { margin: 0 0 8pt; text-align: justify; }
ul { margin: 0 0 9pt 16pt; padding: 0; } li { margin-bottom: 3pt; }
b { color: #111; }

table.datos { border-collapse: collapse; width: 100%; margin: 4pt 0 12pt; font-family: Calibri, Arial, sans-serif; font-size: 9.5pt; page-break-inside: avoid; }
table.datos th { background: #1f5c4a; color: #fff; text-align: left; padding: 5pt 6pt; border: .6pt solid #1f5c4a; font-weight: bold; }
table.datos td { padding: 4pt 6pt; border: .6pt solid #c9c2b0; vertical-align: top; }
table.datos tr.par td { background: #f7f5ef; }

table.casilla { border-collapse: collapse; margin: 0 0 6pt 4pt; width: 98%; page-break-inside: avoid; }
table.casilla td { vertical-align: top; padding: 1pt 0; }
table.casilla td.caja { width: 22pt; padding-top: 3pt; }
.box { display: inline-block; width: 10pt; height: 10pt; border: 1pt solid #1d1d1b; line-height: 8pt; font-size: 6pt; vertical-align: -1pt; }

.renglon { display: inline-block; border-bottom: .8pt solid #1d1d1b; height: 1.05em; vertical-align: -2pt; margin: 0 2pt; }
table.datos tr.manual td { height: 24pt; vertical-align: bottom; }
table.datos td .renglon { min-width: 85% !important; }
.box + .renglon, .renglon + .box { margin-left: 4pt; }
p .box { margin: 0 3pt 0 6pt; }
.completar { background: #fff3b0; border-bottom: 1pt dashed #b88a2e; padding: 0 2pt; color: #7a5a12; font-style: italic; }

table.firmas { width: 100%; border-collapse: collapse; margin-top: 30pt; page-break-inside: avoid; }
table.firmas td { width: 50%; vertical-align: top; padding: 0 14pt 26pt 0; font-size: 10pt; line-height: 1.4; }
table.firmas .raya { border-bottom: 1pt solid #1d1d1b; height: 38pt; margin-bottom: 4pt; }
table.firmas .cargo { color: #555; font-size: 9pt; }
table.firmas .campo-firma { color: #666; font-size: 8.5pt; font-family: Calibri, Arial, sans-serif; }

.pie { margin-top: 22pt; font-family: Calibri, Arial, sans-serif; font-size: 7.5pt; color: #8a867a; border-top: .6pt solid #c9c2b0; padding-top: 5pt; display: flex; justify-content: space-between; }
.marca-agua { position: absolute; top: 40%; left: 0; right: 0; text-align: center; font: bold 88pt Calibri, Arial, sans-serif; color: rgba(184,138,46,.09); transform: rotate(-28deg); pointer-events: none; letter-spacing: 6pt; }

/* Barra de trabajo en pantalla */
.barra { position: sticky; top: 0; z-index: 5; background: #1f3d34; color: #e9efe9; font-family: system-ui, 'Segoe UI', sans-serif; font-size: .86rem; box-shadow: 0 2px 8px rgba(0,0,0,.2); margin-bottom: 1.4rem; }
.barra .fila { max-width: 21.6cm; margin: 0 auto; display: flex; gap: .5rem; align-items: center; padding: .55rem 0; flex-wrap: wrap; }
.barra .doc { font-weight: 600; margin-right: auto; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 45%; }
.barra .doc small { display: block; font-weight: 400; color: #a9bdb3; font-size: .76rem; }
.barra a, .barra button { background: #2f6b58; color: #fff; border: 0; border-radius: 6px; padding: .42rem .75rem; text-decoration: none; cursor: pointer; font-size: .84rem; font-family: inherit; }
.barra a:hover, .barra button:hover { background: #3c8169; }
.barra .prim { background: #b88a2e; } .barra .prim:hover { background: #cf9d38; }
.barra .nav { background: transparent; border: 1px solid #4b7466; }
.barra .nav.off { opacity: .35; pointer-events: none; }
.chip { display: inline-block; border-radius: 999px; padding: .12rem .55rem; font-size: .74rem; font-weight: 600; }
.chip.borrador { background: #f3d58a; color: #5a4108; } .chip.listo { background: #cfe3f5; color: #173c5c; } .chip.firmado { background: #bfe6cc; color: #134a26; }
.panel-pend { max-width: 21.6cm; margin: -.6rem auto 1rem; background: #fdf6e1; border: 1px solid #ecd9a2; border-radius: 8px; padding: .6rem .9rem; font-family: system-ui, 'Segoe UI', sans-serif; font-size: .84rem; color: #5a4108; }
.panel-pend b { color: #5a4108; }
.panel-pend .lista { display: flex; flex-wrap: wrap; gap: .35rem; margin-top: .4rem; }
.panel-pend .lista button { background: #fff; border: 1px solid #e0c77c; color: #6d5212; border-radius: 999px; padding: .15rem .6rem; cursor: pointer; font-size: .78rem; font-family: inherit; }
.panel-pend .lista button:hover { background: #fff3b0; }
.completar.foco { outline: 2px solid #b88a2e; outline-offset: 2px; background: #ffe680; }

@media (max-width: 900px) { .hoja { width: auto; min-height: 0; margin: 0 .5rem 1rem; padding: 1.2rem; } .barra .fila, .panel-pend { margin-left: .5rem; margin-right: .5rem; } }
@media print {
  body { background: #fff; font-size: 11pt; }
  .barra, .panel-pend, .marca-agua { display: none; }
  .hoja { box-shadow: none; margin: 0; padding: 0; width: auto; min-height: 0; }
  .completar { background: none; color: #999; font-style: normal; border-bottom: .8pt solid #555; font-size: 8pt; padding: 0 18pt 0 2pt; }
  h2, table.datos th { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
  table.membrete .sello, table.datos tr.par td { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
}
</style>