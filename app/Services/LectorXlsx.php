<?php

namespace App\Services;

use RuntimeException;
use ZipArchive;

/** Lector mínimo de .xlsx (valores, no fórmulas) con ZipArchive + SimpleXML. */
class LectorXlsx
{
    private array $compartidas = [];
    private array $hojas = []; // nombre => ruta interna

    public function __construct(private string $ruta)
    {
        if (! is_file($ruta)) throw new RuntimeException("No existe el archivo: $ruta");
        $zip = new ZipArchive();
        if ($zip->open($ruta) !== true) throw new RuntimeException("No se pudo abrir: $ruta");

        if (($ss = $zip->getFromName('xl/sharedStrings.xml')) !== false) {
            $x = simplexml_load_string($ss);
            foreach ($x->si as $si) {
                if (isset($si->t)) { $this->compartidas[] = (string) $si->t; continue; }
                $t = ''; foreach ($si->r as $r) $t .= (string) $r->t;
                $this->compartidas[] = $t;
            }
        }
        $rels = [];
        $xr = simplexml_load_string($zip->getFromName('xl/_rels/workbook.xml.rels'));
        foreach ($xr->Relationship as $r) $rels[(string) $r['Id']] = ltrim(preg_replace('#^/?xl/#', '', (string) $r['Target']), '/');
        $wb = simplexml_load_string($zip->getFromName('xl/workbook.xml'));
        foreach ($wb->sheets->sheet as $s) {
            $rid = (string) $s->attributes('http://schemas.openxmlformats.org/officeDocument/2006/relationships')['id'];
            $this->hojas[(string) $s['name']] = 'xl/'.$rels[$rid];
        }
        $zip->close();
    }

    public function nombresHojas(): array { return array_keys($this->hojas); }

    /** Filas de la hoja como arreglos asociativos usando la primera fila como encabezado. */
    public function filas(string $hoja): array
    {
        if (! isset($this->hojas[$hoja])) throw new RuntimeException("La hoja «{$hoja}» no existe.");
        $zip = new ZipArchive(); $zip->open($this->ruta);
        $xml = simplexml_load_string($zip->getFromName($this->hojas[$hoja]));
        $zip->close();

        $tabla = [];
        foreach ($xml->sheetData->row as $row) {
            $fila = [];
            foreach ($row->c as $c) {
                $col = preg_replace('/\d+/', '', (string) $c['r']);
                $t = (string) $c['t'];
                $v = isset($c->v) ? (string) $c->v : (isset($c->is->t) ? (string) $c->is->t : null);
                if ($t === 's' && $v !== null) $v = $this->compartidas[(int) $v] ?? null;
                $fila[self::indice($col)] = $v;
            }
            $tabla[] = $fila;
        }
        if (! $tabla) return [];
        $enc = array_shift($tabla);
        $out = [];
        foreach ($tabla as $f) {
            $r = [];
            foreach ($enc as $i => $nombre) $r[trim((string) $nombre)] = $f[$i] ?? null;
            $out[] = $r;
        }
        return $out;
    }

    private static function indice(string $col): int
    {
        $n = 0;
        foreach (str_split($col) as $ch) $n = $n * 26 + (ord($ch) - 64);
        return $n - 1;
    }
}
