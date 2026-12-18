<?php

namespace Database\Seeders;

use App\Models\Aplicacion;
use App\Models\Dimension;
use App\Models\Evidencia;
use App\Models\Juez;
use App\Models\RegistroCampo;
use App\Models\ValoracionJuez;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

/**
 * Adjunta las figuras de los Apéndices D, E, H y J de la tesis a las evidencias de la app
 * y digita las valoraciones de los jueces expertos desde sus constancias (Figuras H6 a H9).
 * Uso: php artisan db:seed --class=EvidenciasTesisSeeder   (variable TESIS_MEDIA = carpeta word/media del .docx)
 */
class EvidenciasTesisSeeder extends Seeder
{
    private string $media;

    // Figura => archivo dentro de word/media del .docx «TESIS EFREN v2 dictamen CEI limpia»
    private const FIGURAS = [
        'D1' => 'image11.png', 'D2' => 'image12.png', 'D3' => 'image13.png', 'D4' => 'image14.png',
        'E1' => 'image16.png', 'E2' => 'image17.png', 'E3' => 'image18.png',
        'H1' => 'image25.jpeg', 'H2' => 'image26.jpeg', 'H3' => 'image27.jpeg', 'H4' => 'image28.jpeg', 'H5' => 'image29.jpeg',
        'H6' => 'image30.jpeg', 'H7' => 'image31.jpeg', 'H8' => 'image32.jpeg', 'H9' => 'image33.jpeg',
        'H10' => 'image34.jpeg', 'H11' => 'image35.jpeg', 'H12' => 'image36.jpeg', 'H13' => 'image37.jpeg',
        'H14' => 'image38.jpeg', 'H15' => 'image39.jpeg', 'H16' => 'image40.jpeg', 'H17' => 'image41.jpeg',
        'H18' => 'image42.jpeg', 'H19' => 'image43.jpeg', 'H20' => 'image44.jpeg',
        'H21' => 'image45.jpeg', 'H22' => 'image46.jpeg', 'H23' => 'image47.jpeg',
        'J1' => 'image53.jpeg', 'J2' => 'image54.jpeg',
    ];

    public function run(): void
    {
        $this->media = rtrim(env('TESIS_MEDIA', ''), '/\\');
        if (! is_dir($this->media)) throw new RuntimeException('Defina TESIS_MEDIA con la carpeta word/media extraída de la tesis.');

        // --- Apéndices D y E: aplicación de la encuesta ---
        $app = Aplicacion::orderBy('id')->firstOrFail();
        foreach (['D1', 'D2', 'D3', 'D4', 'E1', 'E2', 'E3'] as $f) {
            $ref = ($f[0] === 'D' ? 'Apéndice D' : 'Apéndice E').", Figura {$f}";
            $e = $app->evidencias()->where('referencia', $ref)->first();
            if ($e) $this->adjuntar($e, $f);
        }

        // --- Apéndice H: constancias de validación ---
        $porJuez = [
            'Edgar Eduardo Castillo Rodríguez' => ['H1'], 'Jhon Edier Lerma Riascos' => ['H2'],
            'Juan Manuel Hurtado Angulo' => ['H3'], 'Waldis Natalia Conrado' => ['H4'], 'Eliecer Candelo Viáfara' => ['H5'],
            'Félix Suárez Reyes' => ['H6', 'H7'], 'Martha Cecilia Posso Rosero' => ['H8', 'H9'],
        ];
        foreach ($porJuez as $nombre => $figs) {
            $j = Juez::where('nombre', $nombre)->first();
            if (! $j) continue;
            foreach ($figs as $i => $f) {
                $pag = count($figs) > 1 ? ' (página '.($i + 1).')' : '';
                $tipo = $j->tipo === 'juez_experto' ? 'juicio de expertos' : 'validación previa';
                $e = Evidencia::firstOrCreate(['juez_id' => $j->id, 'referencia' => "Apéndice H, Figura {$f}"],
                    ['tipo' => 'constancia', 'titulo' => "Constancia de {$tipo}: {$nombre}{$pag}"]);
                $this->adjuntar($e, $f);
            }
        }

        // --- Apéndices H y J: trabajo de campo ---
        $campo = [
            'EC-01a' => [['H20', 'Constancia de participación como sabedor y gestor cultural'], ['H23', 'Ratificación del consentimiento informado (EC-01a y EC-01b)'], ['J1', 'Conversatorio «Contemos Historias»: ponencia sobre la historia del turismo en Buenaventura'], ['J2', 'Diapositiva del conversatorio sobre el turismo en Buenaventura a finales de la década de 1940']],
            'EC-01b' => [['H20', 'Constancia de participación como sabedor y gestor cultural'], ['H23', 'Ratificación del consentimiento informado (EC-01a y EC-01b)']],
            'EC-02' => [['H19', 'Constancia de participación como sabedor y gestor cultural'], ['H22', 'Ratificación del consentimiento informado (EC-02)']],
            'EC-03' => [['H18', 'Constancia de participación como sabedor y gestor cultural'], ['H21', 'Ratificación del consentimiento informado (EC-03)']],
        ];
        for ($k = 10; $k <= 17; $k++) {
            $campo['TCC'][] = ["H{$k}", 'Autorización de uso de imágenes: estudiante '.($k - 9).($k === 15 ? ' (nombre omitido por no autorizar su mención)' : '')];
        }
        foreach ($campo as $codigo => $figs) {
            $r = RegistroCampo::where('codigo', $codigo)->first();
            if (! $r) continue;
            // Reemplaza los soportes genéricos sembrados antes por uno por figura
            $r->evidencias()->whereNull('archivo')->where(fn ($q) => $q->where('referencia', 'like', '%a H17')->orWhere('referencia', 'like', '%J1 y J2'))->delete();
            foreach ($figs as [$f, $titulo]) {
                $ref = ($f[0] === 'J' ? 'Apéndice J' : 'Apéndice H').", Figura {$f}";
                $e = $r->evidencias()->where('referencia', $ref)->first()
                    ?? $r->evidencias()->create(['tipo' => $f[0] === 'J' ? 'otro' : 'constancia', 'titulo' => $titulo, 'referencia' => $ref]);
                $e->update(['titulo' => $titulo]);
                $this->adjuntar($e, $f);
            }
        }

        $this->valoraciones();
    }

    private function adjuntar(Evidencia $e, string $fig): void
    {
        $origen = $this->media.DIRECTORY_SEPARATOR.self::FIGURAS[$fig];
        $ext = pathinfo($origen, PATHINFO_EXTENSION);
        $destino = "evidencias/tesis_figura_{$fig}.{$ext}";
        Storage::disk('local')->put($destino, file_get_contents($origen));
        $e->update(['archivo' => $destino, 'archivo_nombre' => "Figura {$fig}.{$ext}"]);
    }

    /** Valoraciones tal como aparecen en las constancias (Figuras H6–H9). Orden: claridad, coherencia, pertinencia. */
    private function valoraciones(): void
    {
        $notas = [
            'Félix Suárez Reyes' => [
                'A1' => [4, 4, 4], 'A2' => [4, 4, 4], 'A3' => [4, 4, 4], 'A4' => [3, 4, 3], 'A5' => [4, 4, 4], 'A6' => [4, 4, 4],
                'B1.1' => [4, 4, 4], 'B1.2' => [4, 4, 4], 'B1.3' => [3, 4, 4], 'B3' => [4, 4, 4], 'B2' => [3, 4, 3], 'B5' => [4, 4, 4], 'B4' => [4, 4, 3],
            ],
            'Martha Cecilia Posso Rosero' => [
                'A1' => [4, 3, 4], 'A2' => [4, 4, 4], 'A3' => [4, 3, 4], 'A4' => [4, 3, 3], 'A5' => [4, 4, 4], 'A6' => [4, 3, 3],
                'B1.1' => [4, 3, 3], 'B1.2' => [4, 4, 4], 'B1.3' => [4, 3, 3], 'B3' => [4, 4, 4], 'B2' => [4, 3, 3], 'B5' => [4, 4, 4], 'B4' => [4, 4, 4],
            ],
        ];
        $figs = ['Félix Suárez Reyes' => 'H6–H7', 'Martha Cecilia Posso Rosero' => 'H8–H9'];
        foreach ($notas as $nombre => $porDim) {
            $j = Juez::where('nombre', $nombre)->where('tipo', 'juez_experto')->firstOrFail();
            foreach ($porDim as $cod => [$cl, $co, $pe]) {
                $dim = Dimension::where('codigo', $cod)->firstOrFail();
                ValoracionJuez::updateOrCreate(['juez_id' => $j->id, 'dimension_id' => $dim->id], ['claridad' => $cl, 'coherencia' => $co, 'pertinencia' => $pe]);
            }
            $j->update([
                'concepto' => 'Aplicable', 'constancia_firmada' => true, 'fecha_valoracion' => '2026-03-18',
                'observaciones' => "Revisión entre el 16 y el 18 de marzo de 2026 (versión previa a la aplicación). Valoraciones digitadas de la constancia (Apéndice H, Figuras {$figs[$nombre]}), expedida el 19 de octubre de 2026. Autorizó ser nombrado(a). Sin ítems recomendados para ajustar.",
            ]);
        }
    }
}
